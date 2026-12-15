<?php

// Compare English entries to the literal Arabic UI copy without reading any member data.
$root = dirname(__DIR__, 4);
$path = $argv[1] ?? "$root/lang/en.json";
$dictionary = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
$failures = 0;
$keys = [];
foreach (['resources/views', 'app/Http', 'app/Models', 'app/Services'] as $dir) {
    $sources = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$root/$dir"));
    foreach ($sources as $source) {
        if ($source->getExtension() !== 'php') {
            continue;
        }
        preg_match_all("/'([\\x{0600}-\\x{06FF}][^'\\n]*)'/u", file_get_contents($source->getPathname()), $found);
        foreach ($found[1] as $key) {
            if ($key !== 'العربية') {
                $keys[$key] = true;
            }
        }
    }
}
foreach (array_keys($keys) as $key) {
    if (empty($dictionary[$key])) {
        echo 'missing='.substr(hash('sha256', $key), 0, 8)."\n";
        $failures++;
    }
}
function placeholders(string $text): array
{
    preg_match_all('/:[a-zA-Z_]+/', $text, $results);
    sort($results[0]);

    return $results[0];
}
foreach ($dictionary as $key => $value) {
    if (placeholders($key) !== placeholders($value)) {
        echo 'placeholder mismatch='.implode(',', placeholders($key))."\n";
        $failures++;
    }
}
echo 'catalog='.count($dictionary).' literals='.count($keys)." failures=$failures\n";
exit($failures ? 1 : 0);
