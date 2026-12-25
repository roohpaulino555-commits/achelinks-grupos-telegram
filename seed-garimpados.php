<?php
declare(strict_types=1);
// Seed inicial de garimpados: só roda via CLI ou com a chave do cron (403 pro público).
// Itens REAIS verificados um a um nas páginas públicas do t.me em 2026-12-25.
// Marcados is_seed=1 (GARIMPADOS fixos): só saem com o comando "apagar garimpados".
require __DIR__ . '/lib.php';
$key = (string)(cfg()['cron_key'] ?? '');
if (PHP_SAPI !== 'cli' && ($key === '' || !hash_equals($key, (string)($_GET['key'] ?? '')))) { http_response_code(403); exit('forbidden'); }

$seed = [
    ['canal', 'Telegram News', 'The official Telegram on Telegram. Much recursion. Very Telegram. Wow.',
        'https://cdn1.telesco.pe/file/VC0pheWZIn0r3izQRanFLGMu71EXvrwblqJFBTEbT_RYpxOG-26_u42AoYmCPRO3z969eWcYp13zUPYxEqRcS4kzl14YcuVPsyTqCeOEl5IYTmD594AWx4HJds2e12GfIorK8_M3-ZbHDqwsoIEy1hovQoTU1SQtYZd_m_Idn4bh8NeFihLxNu_H66dl5Imu7aJ7vC_OI7epdKuLTZEtPHUaNQVXDqZrN3XQQFa307LuuizkUzD6x9j-1LC8sKxWPB8YXSDor6BxcoXQwZFrFkVx-6p6ltY5Lkdn4yNynWdMVcFfgB3UMqD_9Z34Am3AJmfAuFnngizL850j7oTvAA.jpg',
        'https://t.me/telegram', 'telegram', 'Tecnologia'],
    ['canal', 'Pavel Durov', 'Founder/CEO/Owner of Telegram. Founder of TON/Gram.',
        'https://cdn4.telesco.pe/file/ha2msj8uUPYa0fV899GmbrRH-hMT3VNRmsoLq6BD6n_5RWTwb0EwJMQVnbJlQgq8WQuP6RowRnYILQ5_Fao_lSQKVwOK8XJ9-Fi36KOBR26tsA8XL11DbvOb-XNzmSnHIGwr5KWP9b8CO-DkBuZrJpA8rBfET4MIOBV01HMu0kxJp5g4hYWGcLinjYa0UIW3FCHFW08rLL_Ng9Td9jKSByUXazoRZ0SlPywWB9V5D1AwM6sUBj_ZcG18q2V_9P3_41F4yCTTm0ZbeIZ0oGmw5IoBK-vrQk-ayRO0NIZnZHL48cHdIoxRWNogCpnbgHgpUauEcfxj5dY1jN8wb-Rfvw.jpg',
        'https://t.me/durov', 'durov', 'Tecnologia'],
    ['canal', 'Python Brasil', 'Canal para compartilhamento de links, cursos vagas e eventos sobre Python.',
        'https://cdn1.telesco.pe/file/vDiBeR2tJtZHqpJazEPFTGatnYYfAEgBjFGIb-xnbr4gT-xSK7ThAwgcNUZqcxnEXfR1orNWbcZUEyiknca7oSf5-YoQfye2zPk3UGzi_UmIE6gd55jkYTkZVUspNQELyxRTqexYf8WOaSMk0z_gKKpY5rNTl7B59DraDKSX5mwoAfuTjPgian2WpnyDfQKe-GxsWXK5tjGCGqqIkhjVR9cvPtyNeW374D1HQV_Ik-xkTg6uA_t8l6tIDZL-_xZjRNxxyH_U-6RPrN38oWcGbnlkTV3-G0-AIVpGwNMf5xdHfpQqHnM04Frab7UtHepmaIlANcM-7FhYgpIzgbAkZA.jpg',
        'https://t.me/pythonbrasil', 'pythonbrasil', 'Educação e Cursos'],
    ['bot', 'Quiz Bot', 'Create a quiz with several multiple choice questions and test your friends.',
        'https://cdn4.telesco.pe/file/OftAwn8gQgZ5rv3xMuB8B1cDgRTfq3pqR6G5vkNbCQKqevcKDR6yv8dT7AdRyp1fyhFgXWhdgxzC5roKPvMre86_EMnktzv2yAryVVb89nMHf4YaQfCmtvTcp-CkGOUKyFkBA3jeeUqyv-Maovdy99429VnJMwT3T2DiuKMQ0W2P96bmCNDlwkygUqrycfC5Nmz0C-_g_fI8yEddONO9MFVdEKRrg23o9RcPGdbPMUgdtzbK68mXUk0OPCacwX638VwX4DrZ-7XemVL4U1P2Q2gOvFoShaggel5Ps6zjR9lieUiFL5pQQRxvRo49IPNsXyX_avuqojBPEVYsfuE7HA.jpg',
        'https://t.me/QuizBot', 'QuizBot', 'Jogos'],
    ['bot', 'Stickers Bot', 'Create Telegram Stickers and get usage stats for your stickers with this bot.',
        'https://cdn4.telesco.pe/file/NW0_66VY7qyYO9lfJHfLUECTq6t9mNW40Pv0nO9LZgg8SZPw4YJmtDSxk7Pc6oX-ktIVaAH4RKyRf_2au67mq0KOnfOqmN9uIv_B6_Ly39HEdkiqPKf-FHfvH3_lmBEGn5fE2_Tr8xVuvcyQAR89z5-C9ven3zmafk-_KCzjB0kPf1CWGf_BraMvc2N-UerTFbmuvoJkV5h5tS-ZgqislkYVoxXeKlKhdBhUXYBV37rSF0nYOjiUWVfE7rV0nc0tLtAbGY5lnog8cma3eQb4Lu1P06f3Jvx90jBZYD7Np2wxS_hE7RnUSCK6-DORZ9YMCIHk8suRO_kbz18XGEOjw.jpg',
        'https://t.me/Stickers', 'Stickers', 'Figurinhas'],
];
$ins = 0;
$chk = db()->prepare("SELECT 1 FROM items WHERE tg_url = ?");
$st = db()->prepare("INSERT INTO items (kind, title, description, image_url, tg_url, tg_username, category, is_seed) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
foreach ($seed as $s) {
    $chk->execute([$s[4]]);
    if ($chk->fetchColumn()) continue;
    $st->execute([$s[0], $s[1], $s[2], $s[3], $s[4], $s[5], $s[6]]);
    $ins++;
}
echo "seed: $ins itens garimpados inseridos\n";
