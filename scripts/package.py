"""Reproducible ZIP from the committed Git tree, with fixed metadata."""
import hashlib
import io
from pathlib import Path
import subprocess
import sys
import tarfile
import zipfile

target = Path(sys.argv[1]).resolve()
if target.name != "120221684.zip" or target.exists():
    raise SystemExit("Choose a new path ending in 120221684.zip")
tree = subprocess.check_output(["git", "rev-parse", "HEAD^{tree}"]).decode().strip()
archive = subprocess.check_output(["git", "archive", "--format=tar", tree])
with tarfile.open(fileobj=io.BytesIO(archive)) as source, zipfile.ZipFile(target, "x") as dest:
    for item in sorted(source, key=lambda entry: entry.name):
        if item.isdir():
            continue
        if not item.isfile() or item.name.endswith((".zip", "Release-Verification.md")):
            raise ValueError(item.name)
        info = zipfile.ZipInfo(item.name)
        info.create_system = 3
        info.external_attr = (0o100755 if item.mode & 0o111 else 0o100644) << 16
        dest.writestr(info, source.extractfile(item).read())
with zipfile.ZipFile(target) as check:
    bad = check.testzip()
    if bad:
        raise ValueError(bad)
    print(tree, len(check.namelist()), "files CRC OK", target.stat().st_size, "bytes")
print(hashlib.sha256(target.read_bytes()).hexdigest(), target.name)
