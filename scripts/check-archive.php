<?php

if (! extension_loaded('zip')) {
    throw new RuntimeException('Archive check requires ext-zip.');
}
$file = $argv[1] ?? '120221684.zip';
if (basename($file) !== '120221684.zip') {
    throw new RuntimeException('Incorrect filename');
}
$zip = new ZipArchive;
if ($zip->open($file, ZipArchive::CHECKCONS) !== true) {
    throw new RuntimeException('Cannot open archive');
}
$files = [];
for ($i = 0; $i < $zip->numFiles; $i++) {
    $name = str_replace('\\', '/', $zip->getNameIndex($i));
    if (preg_match('~(^/|(^|/)(vendor|node_modules|\.git|\.\.|\.env|auth\.json)(/|$)|\.(sqlite|log|key|pem|zip)$|bootstrap/cache/.*\.php$|storage/framework/.*\.php$)~i', $name)) {
        throw new RuntimeException("Unexpected file $name");
    }
    if (in_array($name, $files, true) || preg_match('~(^|/)(\.env(?!\.example$)|__pycache__|\.phpunit|\.DS_Store)|\.(sqlite3|db|pyc|pfx|bak|tmp)$~i', $name)) {
        throw new RuntimeException("Duplicate or unsafe entry $name");
    }
    $files[] = $name;
}
foreach (['.github/workflows/madar.yml', 'scripts/fixture.php', 'scripts/race.php', 'scripts/scope.py', 'scripts/scope_controls.py', 'scripts/quality.py', 'tests/bootstrap.php', 'tests/Feature/BoundaryTest.php', 'tests/Feature/AccessTest.php', 'specs/014-hardening/seal.json', 'docs/evidence/hardening/tests.txt', 'database/seeders/DatabaseSeeder.php', 'artisan', 'composer.json', 'composer.lock', '.env.example', 'AGENTS.md', 'CLAUDE.md', 'docs/spec.md', 'plans/tasks.md', 'README.md', 'tests/Feature/BillingTest.php', 'report.pdf'] as $name) {
    if (! in_array($name, $files, true)) {
        throw new RuntimeException("Missing $name");
    }
}
foreach (['madar-miqsat', 'madar-qisttrace', 'madar-orbitproof', 'madar-waslshift', 'madar-bidayascope', 'madar-miratalign'] as $skill) {
    foreach (['SKILL.md', 'evals/evals.json'] as $fileName) {
        if (! in_array(".agents/skills/$skill/$fileName", $files, true)) {
            throw new RuntimeException("Missing $skill/$fileName");
        }
    }
}
foreach (['public/assets/mark.png', 'public/assets/studio.png', 'lang/en.json', 'public/assets/desk.css', 'tests/Feature/DisplayTest.php', 'tests/Feature/DeskTest.php', 'specs/013-desk/spec.md', 'start.php', 'START-MADAR.cmd', 'docs/verification.md', 'scripts/challenge.php', 'tests/Feature/HandoffTest.php', 'specs/010-settlement-handoff/spec.md'] as $must) {
    if (! in_array($must, $files, true)) {
        throw new RuntimeException("Missing $must");
    }
}
foreach (['madar_sanadwatch', 'madar_falakclock', 'madar_rasmguard', 'madar_miftahdesk'] as $agent) {
    if (! in_array(".codex/agents/$agent.toml", $files, true)) {
        throw new RuntimeException("Missing $agent");
    }
}
if (count(preg_grep('~^\.codex/agents/.*\.toml$~', $files)) !== 4 || count(preg_grep('~\.pdf$~i', $files)) !== 1 || ! str_starts_with($zip->getFromName('report.pdf'), '%PDF-')) {
    throw new RuntimeException('Agent or report check failed');
}
$seal = json_decode($zip->getFromName('specs/014-hardening/seal.json'), true, 512, JSON_THROW_ON_ERROR);
if (empty($seal['files'])) {
    throw new RuntimeException('Empty seal');
}
foreach ($seal['files'] as $name => $hash) {
    $bytes = $zip->getFromName($name);
    if ($bytes === false || hash('sha256', $name === 'START-MADAR.cmd' ? str_replace("\r\n", "\n", $bytes) : $bytes) !== $hash) {
        throw new RuntimeException("Incorrect sealed content $name");
    }
}
foreach ($files as $name) {
    if (str_ends_with($name, '/') || isset($seal['files'][$name]) || in_array($name, ['report.pdf', 'specs/014-hardening/seal.json'], true) || preg_match('~^docs/.+\.(md|txt|json|diff|paths|png|jpg|patch|csv)$~', $name)) {
        continue;
    }
    throw new RuntimeException("Undeclared entry $name");
}
echo 'PASS | '.count($files)." paths | 6 skills | 4 roles | 1 PDF | no dependency directories or runtime data\n";
