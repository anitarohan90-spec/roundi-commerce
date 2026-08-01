<?php
$path = __DIR__ . '/logs/laravel.log';
if (!file_exists($path)) {
    echo "MISSING\n";
    exit(1);
}
$lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$tail = array_slice($lines, -120);
foreach ($tail as $line) {
    echo $line . PHP_EOL;
}
