"""Read-only release verifier. Run the trusted base version against a candidate."""
import argparse
import hashlib
import json
from pathlib import Path
import subprocess
import sys

SEAL = Path('specs/014-hardening/seal.json')


def digest(path):
    content = path.read_bytes()
    if path.name == 'START-MADAR.cmd':
        content = content.replace(b'\r\n', b'\n')
    return hashlib.sha256(content).hexdigest()


def git(*args):
    return subprocess.check_output(['git', *args]).decode('utf-8')


def inventory(base):
    listed = set(git('ls-files', '-z').split('\0')[:-1])
    changes = git('diff', '--name-status', '-M', '-z', base, '--').split('\0')[:-1]
    while changes:
        status = changes.pop(0)
        names = [changes.pop(0) for _ in range(2 if status[0] in 'RC' else 1)]
        print(status, *names)
        listed.update(names)
    for name in git('ls-files', '--others', '--exclude-standard', '-z').split('\0')[:-1]:
        print('?', name)
        listed.add(name)
    return listed


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument('--base', help='Trusted Git commit, required for change detection')
    parser.add_argument('--seal', type=Path, default=SEAL)
    args = parser.parse_args()
    policy = json.loads(args.seal.read_text(encoding='utf8'))
    expected = policy['files']
    if not expected:
        sys.exit("BLOCK empty content reference")
    if args.base:
        listed = inventory(args.base)
    else:
        print('Extracted copy: checking sealed files only. No Git delta.')
        listed = set(expected)
    errors = []
    if not SEAL.is_file() or SEAL.is_symlink() or digest(args.seal) != digest(SEAL):
        errors.append('candidate seal differs from trusted reference')
    for name in sorted(listed | set(expected)):
        item = Path(name)
        if item == SEAL:
            continue
        if item.is_symlink():
            errors.append('symlink '+name)
        elif name in expected:
            if not item.is_file() or digest(item) != expected[name]:
                errors.append('missing or changed '+name)
        elif not (name=='report.pdf' or (name.startswith('docs/') and item.suffix in
                   ('.md','.txt','.json','.paths','.png','.jpg','.patch','.diff','.csv'))):
            errors.append('unapproved path '+name)
    if errors:
        sys.exit('\n'.join('BLOCK '+e for e in errors))
    print('PASS |',len(expected),'sealed paths | no runtime, test, policy or schema drift')


if __name__ == '__main__':
    main()
