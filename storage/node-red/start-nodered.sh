#!/bin/bash

echo "=== Starting Node-RED ==="
node-red --userDir "$(dirname "$0")" --settings "$(dirname "$0")/settings.js"
