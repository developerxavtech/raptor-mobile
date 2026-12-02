<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
set_time_limit(0);
header('Content-Type: text/html; charset=utf-8');

// Is folder ki saari .php files me se wo file dhoondo jisme new-assets paths hain
$pre  = 'assets/images/new-assets/';
$base = 'https://www.tekrevol.com/new-assets/';
$paths = [];

foreach (glob(__DIR__ . '/*.php') as $f) {
    if (basename($f) === basename(__FILE__)) continue;
    $c = file_get_contents($f);
    if (preg_match_all('#assets/images/new-assets/[^"\'\s)]+#', $c, $m)) {
        echo "Found " . count($m[0]) . " paths in " . basename($f) . "<br>";
        $paths = array_merge($paths, $m[0]);
    }
}
$paths = array_unique($paths);
echo "<b>Total unique: " . count($paths) . "</b><br><br>";

if (!function_exists('curl_init')) die('curl enabled nahi hai server par');

foreach ($paths as $p) {
    $rel  = substr($p, strlen($pre));
    $dest = __DIR__ . '/' . $p;
    if (!is_dir(dirname($dest))) mkdir(dirname($dest), 0755, true);

    $ch = curl_init($base . $rel);
    $fp = fopen($dest, 'w');
    curl_setopt_array($ch, [
        CURLOPT_FILE => $fp,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_USERAGENT => 'Mozilla/5.0',
        CURLOPT_FAILONERROR => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT => 60,
    ]);
    $ok = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    fclose($fp);
    if (!$ok) @unlink($dest);
    echo ($ok ? 'OK   ' : 'FAIL ') . $rel . ($ok ? '' : " ($err)") . "<br>";
    flush();
}
echo "<br>Done";