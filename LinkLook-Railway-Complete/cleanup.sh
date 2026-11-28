#!/bin/sh
set -eu
DATA_DIR="${DATA_DIR:-./data}"
echo "This removes LinkLook runtime logs, saved locations and uploaded snapshots from: $DATA_DIR"
if [ -d "$DATA_DIR" ]; then
  find "$DATA_DIR" -type f -delete
  find "$DATA_DIR" -mindepth 1 -type d -empty -delete
fi
echo "Cleanup complete."
