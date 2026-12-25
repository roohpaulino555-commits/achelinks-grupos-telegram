<?php
declare(strict_types=1);
require __DIR__ . '/lib.php';

$key = (string)(cfg()['cron_key'] ?? '');
$isCli = PHP_SAPI === 'cli';
if (!$isCli && ($key === '' || !hash_equals($key, (string)($_GET['key'] ?? '')))) { http_response_code(403); exit('forbidden'); }

// Revalida links públicos do Telegram e marca os que sumiram.
$rows = db()->query("SELECT id, tg_username FROM items WHERE status='active' AND tg_username IS NOT NULL AND (link_checked_at IS NULL OR link_checked_at < datetime('now','-1 day')) LIMIT 40")->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    $prev = fetch_tg_preview((string)$r['tg_username']);
    db()->prepare("UPDATE items SET link_ok = ?, link_checked_at = datetime('now') WHERE id = ?")
        ->execute([$prev ? 1 : 0, (int)$r['id']]);
}
echo "cron ok: " . count($rows) . " links revalidados\n";
