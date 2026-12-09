#!/usr/bin/env python3
"""Rebuild lifebooks-sync/manifest.json from the site folders in this branch.

Run from the branch root after changing any page file, then commit and push:
    python3 lifebooks-sync/build_manifest.py
The SiteGround server picks up the change within about five minutes.
"""
import hashlib, json, os, time

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SITE_DIRS = ["living-in-agreement"]
ALLOWED_EXT = {"html", "css", "js", "json", "txt", "xml", "jpg", "jpeg", "png", "webp",
               "gif", "svg", "ico", "pdf", "mp4", "webm", "mp3"}

files = {}
for d in SITE_DIRS:
    for base, _, names in os.walk(os.path.join(ROOT, d)):
        for n in sorted(names):
            if n.rsplit(".", 1)[-1].lower() not in ALLOWED_EXT:
                continue
            p = os.path.join(base, n)
            rel = os.path.relpath(p, ROOT).replace(os.sep, "/")
            files[rel] = hashlib.sha256(open(p, "rb").read()).hexdigest()

digest = hashlib.sha256(json.dumps(files, sort_keys=True).encode()).hexdigest()
manifest = {"version": digest, "built": time.strftime("%Y-%m-%dT%H:%M:%SZ", time.gmtime()), "files": dict(sorted(files.items()))}
with open(os.path.join(ROOT, "lifebooks-sync", "manifest.json"), "w") as f:
    json.dump(manifest, f, indent=2)
    f.write("\n")
print(f"{len(files)} files, version {digest[:12]}")
