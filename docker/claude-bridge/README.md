# Claude bridge

Lets the FirstPost container use the Claude Code login of its host for "Tạo ảnh" (image studio). It speaks the
Anthropic Messages API (`POST /v1/messages`), one text message at a time, with every Claude tool turned off.

1. On the host, as the user logged in to Claude Code, create `~/.config/firstpost-claude-bridge.env` (`chmod 600`):

    ```
    CLAUDE_BRIDGE_SECRET=<openssl rand -hex 32>
    CLAUDE_BRIDGE_HOST=172.17.0.1
    CLAUDE_BRIDGE_CLAUDE=/home/<user>/.local/bin/claude
    ```

    `172.17.0.1` is Docker's host gateway (`ip addr show docker0`). Never use `0.0.0.0`: the port must not be public.

2. Install it: copy `claude-bridge.service` to `~/.config/systemd/user/`, then
   `systemctl --user daemon-reload && systemctl --user enable --now claude-bridge` and `loginctl enable-linger`.

3. In FirstPost's `.env`: `IMAGE_STUDIO_AI_URL=http://host.docker.internal:18190/v1` and `IMAGE_STUDIO_AI_KEY=<the secret>`.

To use an Anthropic API key instead, leave `IMAGE_STUDIO_AI_URL` out and set `IMAGE_STUDIO_AI_KEY` to the key and
`IMAGE_STUDIO_AI_MODEL` to a full model id. Every image counts toward the limits of the account behind the key or login.

Optional: `CLAUDE_BRIDGE_PORT` (18190), `CLAUDE_BRIDGE_CONCURRENCY` (2), `CLAUDE_BRIDGE_TIMEOUT` (150 seconds).
