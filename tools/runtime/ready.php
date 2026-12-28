<?php
// Only the local controller can open a startup round. Never bootstrap Laravel or a session here.
$dir = dirname(__DIR__);
$round = $dir.'/starting';
$key = $_SERVER['HTTP_X_LAB_START'] ?? '';
if (!is_file($round) || time() - filemtime($round) > 30 || !preg_match('/^[a-f0-9]{32}$/D', $key) ||
    !hash_equals(trim((string) @file_get_contents($round)), $key)) {
    http_response_code(404);
    exit;
}
if (!extension_loaded('pdo_mysql') || !extension_loaded('mbstring') || PHP_VERSION_ID < 80601) {
    http_response_code(503);
    exit;
}
$signal = $dir.'/ready-'.$key.'-'.getmypid();
touch($signal);
$end = hrtime(true) + 12000000000;
while (hrtime(true) < $end) {
    clearstatcache(true, $round);
    if (!is_file($round) || time() - filemtime($round) > 30 || count(glob($dir.'/ready-'.$key.'-*')) >= (int) getenv('LAB_POOL_SIZE')) break;
    usleep(50000);
}
echo getmypid();
