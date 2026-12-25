<?php
declare(strict_types=1);
require __DIR__ . '/payments.php';

$body = json_decode((string)file_get_contents('php://input'), true) ?: [];
$paymentId = $body['data']['id'] ?? ($_GET['data_id'] ?? null);
if ($paymentId) {
    $st = db()->prepare("SELECT id FROM orders WHERE mp_payment_id = ?");
    $st->execute([(string)$paymentId]);
    $oid = $st->fetchColumn();
    if ($oid) mp_confirm_order((int)$oid);
}
http_response_code(200);
echo 'ok';
