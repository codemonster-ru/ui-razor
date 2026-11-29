#!/usr/bin/env python3
"""Compare the file payloads of the candidate ZIP and a Git/Composer export."""

import argparse
import hashlib
from pathlib import PurePosixPath
import tarfile
import zipfile


def payload(path):
    files = {}

    def add(name, data):
        parts = PurePosixPath(name).parts
        if len(parts) < 2 or parts[0] == '/' or '..' in parts:
            raise SystemExit(f'Unexpected archive path: {name}')
        relative = '/'.join(parts[1:])
        if relative in files:
            raise SystemExit(f'Duplicate archive entry: {relative}')
        files[relative] = hashlib.sha256(data).hexdigest()

    if zipfile.is_zipfile(path):
        with zipfile.ZipFile(path) as archive:
            for item in archive.infolist():
                if not item.is_dir():
                    add(item.filename, archive.read(item))
    else:
        with tarfile.open(path) as archive:
            for item in archive:
                if item.isdir():
                    continue
                if not item.isfile():
                    raise SystemExit(f'Unexpected non-file archive entry: {item.name}')
                with archive.extractfile(item) as file:
                    add(item.name, file.read())
    return files


parser = argparse.ArgumentParser(description=__doc__)
parser.add_argument('candidate')
parser.add_argument('distribution')
args = parser.parse_args()
expected = payload(args.candidate)
actual = payload(args.distribution)
if expected != actual:
    for name in sorted(expected.keys() | actual.keys()):
        if expected.get(name) != actual.get(name):
            print(f'{name}: {expected.get(name, "absent")} -> {actual.get(name, "absent")}')
    raise SystemExit('The distribution payload differs from the candidate ZIP.')
print(f'{len(expected)} production files match by SHA-256.')
