#!/bin/sh
set -eu
mkdir -p dist
zip -Xq -r dist/chyrp-plandalf-1.0.0.zip plandalf -x '*/.DS_Store'
