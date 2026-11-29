#!/usr/bin/env python3
"""Create a deterministic Composer ZIP from the prepared package tree."""

import argparse
import hashlib
import json
from pathlib import Path
from zipfile import ZIP_DEFLATED, ZipFile, ZipInfo

ROOT = Path(__file__).resolve().parent.parent

parser = argparse.ArgumentParser(description=__doc__)
parser.add_argument("output", type=Path)
args = parser.parse_args()
args.output.parent.mkdir(parents=True, exist_ok=True)

assets = ROOT / "resources/assets"
manifest = json.loads((assets / "manifest.json").read_text(encoding="utf-8"))
expected = {"manifest.json", *(item["path"] for item in manifest["artifacts"].values())}
actual = {file.relative_to(assets).as_posix() for file in assets.rglob("*") if file.is_file()}
if expected != actual:
    raise SystemExit("The packaged asset graph is incomplete or has unexpected files.")
for item in manifest["artifacts"].values():
    if hashlib.sha256((assets / item["path"]).read_bytes()).hexdigest() != item["sha256"]:
        raise SystemExit(f"Asset integrity mismatch: {item['path']}")

files = [ROOT / name for name in ("composer.json", "README.md", "CONTRIBUTING.md", "CHANGELOG.md", "SECURITY.md", "LICENSE")]
for directory in ("src", "resources", "docs"):
    files.extend(path for path in (ROOT / directory).rglob("*") if path.is_file())

with ZipFile(args.output, "w") as archive:
    for file in sorted(files):
        if file.is_symlink():
            raise SystemExit(f"Symlinks may not enter the Composer archive: {file.relative_to(ROOT)}")
        entry = ZipInfo("ui-razor/" + file.relative_to(ROOT).as_posix(), (1980, 1, 1, 0, 0, 0))
        entry.create_system = 3
        entry.external_attr = 0o100644 << 16
        archive.writestr(entry, file.read_bytes(), ZIP_DEFLATED, compresslevel=9)

print(hashlib.sha256(args.output.read_bytes()).hexdigest(), args.output)
