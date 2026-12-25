<?php
declare(strict_types=1);
// Otimizador de imagens: roda só via CLI ou com a chave do cron (403 pro público).
require __DIR__ . '/lib.php';
$key = (string)(cfg()['cron_key'] ?? '');
if (PHP_SAPI !== 'cli' && ($key === '' || !hash_equals($key, (string)($_GET['key'] ?? '')))) { http_response_code(403); exit('forbidden'); }
if (!extension_loaded('gd')) { echo "GD indisponível\n"; exit; }
$dir = __DIR__ . '/uploads';
$saved = 0; $count = 0;
foreach (glob($dir . '/*.{jpg,jpeg,png}', GLOB_BRACE) ?: [] as $file) {
    $img = @imagecreatefromstring((string)file_get_contents($file));
    if (!$img) continue;
    $w = imagesx($img); $h = imagesy($img);
    $max = 800;
    if ($w > $max || $h > $max) {
        $scale = $max / max($w, $h);
        $nw = (int)($w * $scale); $nh = (int)($h * $scale);
        $res = imagecreatetruecolor($nw, $nh);
        imagecopyresampled($res, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagedestroy($img); $img = $res;
    }
    $out = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $file);
    $before = filesize($file);
    if (imagewebp($img, $out, 82)) { $saved += max(0, $before - (int)filesize($out)); $count++; if ($out !== $file) @unlink($file); }
    imagedestroy($img);
}
echo "otimizadas: $count, economia: " . round($saved / 1024) . " KB\n";
