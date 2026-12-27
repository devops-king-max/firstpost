"""python3 -m unittest docker/claude-bridge/test_bridge.py"""
import http.client
import importlib.util
import json
import os
import pathlib
import stat
import tempfile
import threading
import unittest

HERE = pathlib.Path(__file__).parent
SECRET = "s" * 32
FAKE = """#!/usr/bin/env python3
import json, os, sys, time
prompt = sys.stdin.read()
if prompt == "slow": time.sleep(5)
if prompt == "hold": time.sleep(1)
if prompt == "fail": print(json.dumps({"is_error": True, "result": "limit reached"})); sys.exit(1)
system = open(sys.argv[sys.argv.index("--system-prompt-file") + 1]).read()
print(json.dumps({"is_error": False, "stop_reason": "end_turn", "usage": {"input_tokens": 1, "output_tokens": 2},
  "result": json.dumps({"args": sys.argv[1:], "prompt": prompt, "system": system, "secret": os.environ.get("CLAUDE_BRIDGE_SECRET")})}))
"""


class BridgeTest(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        cls.folder = tempfile.TemporaryDirectory()
        fake = pathlib.Path(cls.folder.name) / "claude"
        fake.write_text(FAKE)
        fake.chmod(fake.stat().st_mode | stat.S_IEXEC)
        os.environ.update(CLAUDE_BRIDGE_SECRET=SECRET, CLAUDE_BRIDGE_CLAUDE=str(fake), CLAUDE_BRIDGE_TIMEOUT="3", CLAUDE_BRIDGE_CONCURRENCY="1")
        spec = importlib.util.spec_from_file_location("bridge", HERE / "bridge.py")
        cls.bridge = importlib.util.module_from_spec(spec)
        spec.loader.exec_module(cls.bridge)
        cls.bridge.Handler.log_message = lambda *args: None
        cls.server = cls.bridge.ThreadingHTTPServer(("127.0.0.1", 0), cls.bridge.Handler)
        threading.Thread(target=cls.server.serve_forever, daemon=True).start()

    @classmethod
    def tearDownClass(cls):
        cls.server.shutdown()
        cls.server.server_close()
        cls.folder.cleanup()

    def post(self, prompt="hi", key=SECRET, **extra):
        connection = http.client.HTTPConnection("127.0.0.1", self.server.server_port, timeout=10)
        body = {"model": "sonnet", "system": "rules", "messages": [{"role": "user", "content": prompt}], **extra}
        connection.request("POST", "/v1/messages", json.dumps(body), {"x-api-key": key})
        response = connection.getresponse()
        answer = response.status, json.loads(response.read())
        connection.close()
        return answer

    def test_answers_like_the_messages_api_with_everything_off(self):
        prompt = 'Quán "cà phê" $(id) `id`; --tools Bash'
        status, body = self.post([{"type": "text", "text": prompt}])
        seen = json.loads(body["content"][0]["text"])
        self.assertEqual((200, "end_turn", prompt, "rules"), (status, body["stop_reason"], seen["prompt"], seen["system"]))
        self.assertEqual("", seen["args"][seen["args"].index("--tools") + 1])
        self.assertIn("--strict-mcp-config", seen["args"])
        self.assertIsNone(seen["secret"])

    def test_refuses_a_wrong_key(self):
        self.assertEqual(401, self.post(key="x")[0])
        self.assertEqual(401, self.post(key="")[0])

    def test_refuses_what_it_does_not_support(self):
        for extra in ({"model": "--help"}, {"tools": [{}]}, {"stream": True}, {"messages": []}):
            self.assertEqual(400, self.post(**extra)[0], extra)
        self.assertEqual(400, self.post([{"type": "image"}])[0])

    def test_reports_a_failure_without_its_detail(self):
        status, body = self.post("fail")
        self.assertEqual(502, status)
        self.assertNotIn("limit", json.dumps(body))

    def test_stops_a_slow_answer(self):
        self.assertEqual(504, self.post("slow")[0])

    def test_refuses_more_than_its_slots(self):
        statuses = []
        threads = [threading.Thread(target=lambda: statuses.append(self.post("hold")[0])) for _ in range(2)]
        [thread.start() for thread in threads]
        [thread.join() for thread in threads]
        self.assertEqual([200, 529], sorted(statuses))


if __name__ == "__main__":
    unittest.main()
