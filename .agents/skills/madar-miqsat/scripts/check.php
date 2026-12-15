<?php

if ($argc !== 3 || ! is_file($argv[1]) || ! is_file($argv[2])) {
    fwrite(STDERR, "Usage: php check.php scope.json changed-paths.txt\n");
    exit(2);
}
$scope = json_decode(file_get_contents($argv[1]), true, 512, JSON_THROW_ON_ERROR);
$paths = file($argv[2], FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
if (! $paths || empty($scope['allowed'])) {
    fwrite(STDERR, "Empty evidence or empty scope.\n");
    exit(2);
}
$bad = [];
foreach ($paths as $path) {
    $path = str_replace('\\', '/', $path);
    if (preg_match('~(^/|:|(^|/)(\.{1,2}|\.env|vendor|node_modules|\.git)(/|$)|\.(sqlite|pem|key)$)~i', $path)) {
        $bad[] = $path;

        continue;
    }
    foreach ($scope['allowed'] as $rule) {
        if ($path === $rule || (str_ends_with($rule, '/') && str_starts_with($path, $rule))) {
            continue 2;
        }
    }
    $bad[] = $path;
}
echo 'feature='.$scope['feature'].' paths='.count($paths).' outside='.count($bad)."\n";
foreach ($bad as $path) {
    echo "REVIEW $path\n";
}
exit($bad ? 1 : 0);
