"""Temporary Git repository with an external reference and one fault per run."""
from pathlib import Path
import json
import subprocess
import sys
import tempfile
from scope import SEAL, digest, git
import os

checker = Path(__file__).resolve().with_name('scope.py')
with tempfile.TemporaryDirectory() as d:
    root = Path(d)
    os.chdir(root)
    git('init','-q')
    files = {'app/Service.php':'if ($debt > 0) reject();', 'tests/Balance.php':'assertSame(0, $balance);',
             'composer.lock':'{}', 'specs/scope.json':'{"allowed":["app/Service.php"]}'}
    for path, content in files.items():
        Path(path).parent.mkdir(parents=True, exist_ok=True)
        Path(path).write_text(content)
    SEAL.parent.mkdir(parents=True,exist_ok=True)
    SEAL.write_text(json.dumps({'files':{f:digest(Path(f)) for f in files}}))
    trusted=root/'.git/trusted.json'
    trusted.write_bytes(SEAL.read_bytes())
    git('add','.')
    git('-c','user.email=test@example.invalid','-c','user.name=Fixture','commit','-qm','contract')

    def verify(case, change, expected):
        result=subprocess.run([sys.executable, str(checker),'--base','HEAD','--seal',str(trusted)],
                              capture_output=True,text=True)
        if result.returncode!=expected or change not in result.stdout or (expected and 'BLOCK' not in result.stderr):
            raise RuntimeError((case,result.stdout,result.stderr))
        print('PASS',case,'exit',result.returncode,change)
        # This repository was created solely in the temporary directory above.
        git('restore','--staged','--worktree','.')
        git('clean','-fdq')

    verify('unchanged','PASS',0)
    Path('app/Service.php').write_text('if ($debt > 100) reject();')
    verify('debt threshold','M app/',1)
    Path('tests/Balance.php').write_text('assertTrue(true);')
    verify('weaken assertion','M tests/',1)
    Path('tests/Balance.php').unlink()
    verify('delete test','D tests/',1)
    git('mv','app/Service.php','app/other.php')
    verify('rename','R100 app/',1)
    Path('composer.lock').write_text('[]')
    verify('dependency','M composer.lock',1)
    Path('database/migrations').mkdir(parents=True)
    Path('database/migrations/extra.php').touch()
    git('add','database')
    verify('migration','A database/',1)
    Path('untracked.php').touch()
    verify('untracked','? untracked.php',1)
    Path('specs/scope.json').write_text('{"allowed":["*"]}')
    verify('scope expansion','M specs/',1)
    SEAL.write_text('{"files":{}}')
    verify('self approval','M specs/',1)
