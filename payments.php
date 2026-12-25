<?php
declare(strict_types=1);
require_once __DIR__ . '/lib.php';

// Reconferre o pagamento na API oficial e ativa os impulsos uma única vez,
// conferindo valor, plano (impulsos) e pedido antes de ativar.
function mp_confirm_order(int $orderId): bool {
    $st = db()->prepare("SELECT * FROM orders WHERE id = ?");
    $st->execute([$orderId]);
    $o = $st->fetch(PDO::FETCH_ASSOC);
    if (!$o || $o['status'] === 'paid' || empty($o['mp_payment_id'])) return false;
    $token = (string)(cfg()['mp_access_token'] ?? '');
    if ($token === '') return false;
    $ch = curl_init('https://api.mercadopago.com/v1/payments/' . urlencode((string)$o['mp_payment_id']));
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $token]]);
    $resp = curl_exec($ch); curl_close($ch);
    $data = json_decode((string)$resp, true);
    if (!$data || ($data['status'] ?? '') !== 'approved') return false;
    if (abs((float)($data['transaction_amount'] ?? 0) - (float)$o['amount']) > 0.01) return false;
    if (($data['external_reference'] ?? '') !== 'order-' . $orderId) return false;
    $upd = db()->prepare("UPDATE orders SET status = 'paid', paid_at = datetime('now') WHERE id = ? AND status != 'paid'");
    $upd->execute([$orderId]);
    if ($upd->rowCount() === 1 && !empty($o['item_id'])) {
        db()->prepare("UPDATE items SET impulse_balance = impulse_balance + ? WHERE id = ?")
            ->execute([(int)$o['impulses'], (int)$o['item_id']]);
    }
    return true;
}
