<?php
declare(strict_types=1);
require __DIR__ . '/lib.php';
header('Content-Type: application/xml; charset=UTF-8');
$today = date('Y-m-d');
$urls = [];
$urls[] = ['/', $today, 'daily', '1.0'];
$urls[] = ['/?p=ranking', $today, 'daily', '0.8'];
foreach (['grupo', 'canal', 'bot'] as $tp) $urls[] = ['/?p=tipo&tipo=' . $tp, $today, 'daily', '0.9'];
$urls[] = ['/?p=planos', $today, 'weekly', '0.6'];
foreach (['sobre', 'contato', 'termos', 'privacidade', 'cookies'] as $sp) $urls[] = ['/?p=' . $sp, $today, 'monthly', '0.4'];
foreach (categories() as $c) { if ($c === 'Adulto 18+') continue; $urls[] = ['/?p=categoria&slug=' . slugify($c), $today, 'daily', '0.9']; }
foreach (db()->query("SELECT id, created_at FROM items WHERE status='active' AND is_adult=0 ORDER BY id")->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $lm = substr((string)($row['created_at'] ?? ''), 0, 10); if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $lm)) $lm = $today;
    $urls[] = ['/?p=item&id=' . (int)$row['id'], $lm, 'weekly', '0.7'];
}
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach ($urls as [$u, $lm, $cf, $pr]) echo '<url><loc>' . e(site_url($u)) . '</loc><lastmod>' . $lm . '</lastmod><changefreq>' . $cf . '</changefreq><priority>' . $pr . '</priority></url>';
echo '</urlset>';
