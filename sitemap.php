<?php
declare(strict_types=1);
require __DIR__ . '/lib.php';
header('Content-Type: application/xml; charset=UTF-8');
$urls = ['/', '/?p=ranking', '/?p=planos', '/?p=sobre', '/?p=contato', '/?p=termos', '/?p=privacidade', '/?p=cookies'];
foreach (categories() as $c) $urls[] = '/?p=categoria&slug=' . slugify($c);
foreach (db()->query("SELECT id FROM items WHERE status='active'")->fetchAll(PDO::FETCH_COLUMN) as $id) $urls[] = '/?p=item&id=' . (int)$id;
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach ($urls as $u) echo '<url><loc>' . e(site_url($u)) . '</loc></url>';
echo '</urlset>';
