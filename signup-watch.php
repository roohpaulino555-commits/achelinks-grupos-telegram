<?php
declare(strict_types=1);
require __DIR__ . '/lib.php';

// Vigia de novos inscritos: endpoint protegido por chave, lido pela Central.
$key = (string)(cfg()['watch_key'] ?? '');
if ($key === '' || !hash_equals($key, (string)($_GET['key'] ?? ''))) { http_response_code(403); exit('forbidden'); }
header('Content-Type: application/json');
$rows = db()->query("SELECT id, name, email, created_at FROM users ORDER BY id DESC LIMIT 100")->fetchAll(PDO::FETCH_ASSOC);
echo json_encode(['site' => cfg()['site_name'], 'users' => $rows]);
