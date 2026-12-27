#!/usr/bin/env python3
"""Answers Anthropic Messages API requests with the Claude Code login of this machine.

FirstPost calls it like the real API (IMAGE_STUDIO_AI_URL), so moving to an API key is an env change.
Claude runs with every tool, MCP server and settings file off: a prompt can only produce text.
Standard library only. Settings come from the environment, see README.md.
"""
import hmac
import json
import os
import re
import subprocess
import sys
import tempfile
import threading
import uuid
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer

MAX_BODY_BYTES = 512 * 1024
MODEL_PATTERN = re.compile(r"^(sonnet|opus|haiku|claude-[a-z0-9-]{1,60})$")

SECRET = os.environ.get("CLAUDE_BRIDGE_SECRET", "")
HOST = os.environ.get("CLAUDE_BRIDGE_HOST", "127.0.0.1")
PORT = int(os.environ.get("CLAUDE_BRIDGE_PORT", "18190"))
CLAUDE = os.environ.get("CLAUDE_BRIDGE_CLAUDE", "claude")
TIMEOUT = int(os.environ.get("CLAUDE_BRIDGE_TIMEOUT", "150"))
SLOTS = threading.BoundedSemaphore(int(os.environ.get("CLAUDE_BRIDGE_CONCURRENCY", "2")))


class BadRequest(Exception):
    pass


def text_of(content):
    """The text of a Messages API content: a string, or a list of text blocks."""
    if isinstance(content, str):
        return content
    if not isinstance(content, list):
        raise BadRequest("content must be text")
    parts = []
    for block in content:
        if not isinstance(block, dict) or block.get("type") != "text" or not isinstance(block.get("text"), str):
            raise BadRequest("only text content is supported")
        parts.append(block["text"])
    return "\n".join(parts)


def parse(body):
    """(model, system, prompt) of a request. One user message only: there is no conversation to replay."""
    if not isinstance(body, dict):
        raise BadRequest("the body must be an object")
    model = body.get("model")
    if not isinstance(model, str) or not MODEL_PATTERN.match(model):
        raise BadRequest("unknown model")
    messages = body.get("messages")
    if not isinstance(messages, list) or len(messages) != 1 or not isinstance(messages[0], dict) or messages[0].get("role") != "user":
        raise BadRequest("send exactly one user message")
    if body.get("tools") or body.get("stream"):
        raise BadRequest("tools and streaming are not supported")
    prompt = text_of(messages[0].get("content"))
    if not prompt.strip():
        raise BadRequest("the message is empty")
    return model, text_of(body.get("system") or ""), prompt


def run_claude(model, system, prompt):
    """Claude's own result object. The prompts travel through stdin and a file, never through a shell."""
    env = {key: value for key, value in os.environ.items() if not key.startswith("CLAUDE_BRIDGE_")}
    with tempfile.TemporaryDirectory(prefix="claude-bridge-") as folder:
        system_file = os.path.join(folder, "system.txt")
        with open(system_file, "w", encoding="utf-8") as file:
            file.write(system or "Answer the user.")
        done = subprocess.run(
            [
                CLAUDE, "-p",
                "--model", model,
                "--system-prompt-file", system_file,
                "--tools", "",
                "--strict-mcp-config",
                "--setting-sources", "",
                "--no-session-persistence",
                "--output-format", "json",
            ],
            input=prompt, capture_output=True, text=True, encoding="utf-8",
            timeout=TIMEOUT, cwd=folder, env=env, check=False,
        )
    try:
        result = json.loads(done.stdout)
    except ValueError:
        result = None
    if done.returncode != 0 or not isinstance(result, dict) or result.get("is_error") or not isinstance(result.get("result"), str):
        detail = result.get("result") if isinstance(result, dict) else done.stderr
        raise RuntimeError(str(detail or "no answer").strip()[:300])
    return result


class Handler(BaseHTTPRequestHandler):
    timeout = 30

    def reply(self, status, payload):
        data = json.dumps(payload).encode()
        self.send_response(status)
        self.send_header("Content-Type", "application/json")
        self.send_header("Content-Length", str(len(data)))
        self.end_headers()
        self.wfile.write(data)

    def fail(self, status, kind, message):
        self.close_connection = True
        self.reply(status, {"type": "error", "error": {"type": kind, "message": message}})

    def do_GET(self):
        if self.path != "/healthz":
            return self.fail(404, "not_found_error", "not found")
        self.reply(200, {"ok": True})

    def do_POST(self):
        if not hmac.compare_digest(self.headers.get("x-api-key", "").encode(), SECRET.encode()):
            return self.fail(401, "authentication_error", "invalid key")
        if self.path != "/v1/messages":
            return self.fail(404, "not_found_error", "not found")
        try:
            length = int(self.headers.get("Content-Length", ""))
        except ValueError:
            return self.fail(411, "invalid_request_error", "Content-Length is required")
        if not 0 < length <= MAX_BODY_BYTES:
            return self.fail(413, "request_too_large", "the request is too large")
        try:
            model, system, prompt = parse(json.loads(self.rfile.read(length)))
        except (ValueError, BadRequest) as error:
            return self.fail(400, "invalid_request_error", str(error))
        if not SLOTS.acquire(blocking=False):
            return self.fail(529, "overloaded_error", "busy, try again shortly")
        try:
            result = run_claude(model, system, prompt)
        except subprocess.TimeoutExpired:
            return self.fail(504, "api_error", "Claude took too long")
        except (RuntimeError, OSError) as error:
            print(f"claude failed: {error}", file=sys.stderr, flush=True)
            return self.fail(502, "api_error", "Claude could not answer")
        finally:
            SLOTS.release()
        usage = result.get("usage") or {}
        self.reply(200, {
            "id": f"msg_{uuid.uuid4().hex}",
            "type": "message",
            "role": "assistant",
            "model": model,
            "content": [{"type": "text", "text": result["result"]}],
            "stop_reason": result.get("stop_reason") or "end_turn",
            "stop_sequence": None,
            "usage": {key: usage.get(key, 0) for key in ("input_tokens", "output_tokens")},
        })


def main():
    if len(SECRET) < 32:
        sys.exit("CLAUDE_BRIDGE_SECRET must be at least 32 characters")
    print(f"claude bridge on {HOST}:{PORT}", file=sys.stderr, flush=True)
    ThreadingHTTPServer((HOST, PORT), Handler).serve_forever()


if __name__ == "__main__":
    main()
