# LinkLook — Railway deployment

This package keeps the original LinkLook Zoom-style waiting-room page and PHP endpoint names, adapted for Railway. The original visitor-data text dumps are intentionally not bundled; runtime records are written to `DATA_DIR`.

## Included original project files

- `Zoom2.html` — original waiting-room layout, CSS and SVG artwork, with transparent permission controls.
- `template.php`, `ip.php`, `location.php`, `post.php`, `debug_log.php`, `cleanup.sh`, `linklook.sh`, `preview.jpg`.
- Original saved-data filenames are retained as empty files; new runtime data is stored under `DATA_DIR`.

## Privacy and device access

The page discloses that basic request metadata (IP address and browser user-agent) is logged. Camera and location are optional. The browser camera is activated only after the visitor checks the camera option and continues. Camera preview stays in the browser; a still image is uploaded only after the visitor presses **Share snapshot**. Location is requested only after the visitor checks the location option and continues. The APIs reject location/image submissions without an explicit `consent=1` field.

## Deploy on Railway

1. Extract this ZIP and push the folder contents to a GitHub repository.
2. In Railway choose **New Project → Deploy from GitHub Repo** and select the repository.
3. Railway detects `Dockerfile`; deploy it.
4. In the service **Settings → Networking**, select **Generate Domain**.
5. (Recommended) Add a Railway Volume mounted at `/data`, then set service variable `DATA_DIR=/data`. This keeps logs, location records and snapshots persistent across redeploys.
6. Open your generated domain. Health check: `/health.php`.

No Cloudflare Tunnel or ngrok is used. Railway supplies `PORT`; the container configures Apache to listen on it.

## Local run

Requires PHP 8.3+:

```sh
chmod +x linklook.sh cleanup.sh
./linklook.sh
```

Then open `http://localhost:8080` (or the port shown). Correct the accidental `a` if copied: run `./linklook.sh`.

## Runtime data

With `DATA_DIR=/data`, files are created there:

- `access.jsonl` — timestamp, request IP, user-agent and path.
- `locations.jsonl`, `saved.locations.txt` — only locations explicitly shared by the visitor.
- `uploads/` and `uploads.jsonl` — only snapshots explicitly submitted with the Share snapshot button.
- `debug.log` — diagnostic messages posted to the debug endpoint.

Use `sh cleanup.sh` with `DATA_DIR=/data` to clear runtime data. Protect the Railway service and its volume; do not expose the data directory as a public static path.

## Notes

- Browser camera and geolocation APIs require HTTPS; Railway generated domains provide HTTPS.
- The page is a waiting-room interface/demo, not a real Zoom integration.
- Obtain informed permission and comply with local privacy and data-protection requirements before collecting or retaining any personal data.
