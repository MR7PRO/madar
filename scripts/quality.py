"""Run from a clean checkout with dev dependencies. Any nonzero status blocks."""
from pathlib import Path
import subprocess
import sys
import tempfile
import os

os.chdir(Path(__file__).resolve().parents[1])
os.environ.update(PYTHONDONTWRITEBYTECODE='1', MADAR_QUERY_REPORT='1')


def check(*args):
    print('>', *args, flush=True)
    subprocess.run(args, check=True)


check('composer','validate','--strict')
check('composer','audit','--locked')
tracked = subprocess.check_output(['git','ls-files','-z']).decode().strip('\0').split('\0')
files = [f for f in tracked if f.endswith('.php') or f=='artisan']
for file in files:
    subprocess.run(['php','-l',file],check=True,stdout=subprocess.DEVNULL)
print('PASS syntax',len(files))
check(sys.executable,'scripts/scope.py','--base',sys.argv[1] if len(sys.argv)>1 else 'HEAD')
check(sys.executable,'scripts/scope_controls.py')
tests = subprocess.check_output(['php','vendor/bin/phpunit','--list-tests']).decode()
names = lambda s: {l.strip() for l in s.splitlines() if l.strip().startswith('- Tests')}
original=names(Path('docs/evidence/hardening/tests.txt').read_text())
current=names(tests)
if len(original)!=32 or original-current:
    raise RuntimeError(('Discovery regression', original-current))
print('PASS discovery',len(original),'retained of',len(current))
check('php','vendor/bin/phpunit')
check('php','scripts/race.php')
check('php','scripts/challenge.php')
check('php','.agents/skills/madar-miratalign/scripts/catalog.php')
with tempfile.TemporaryDirectory() as directory:
    target=str(Path(directory)/'120221684.zip')
    check('git','archive','--format=zip','-o',target,'HEAD')
    check('php','scripts/check-archive.php',target)
