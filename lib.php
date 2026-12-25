<?php
declare(strict_types=1);

function cfg(): array {
    static $c = null;
    if ($c === null) {
        $f = __DIR__ . '/config.php';
        $c = file_exists($f) ? require $f : require __DIR__ . '/config.example.php';
    }
    return $c;
}
function site_url(string $path = ''): string {
    return rtrim((string)cfg()['site_url'], '/') . $path;
}
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $path = (string)cfg()['db_path'];
        if (!is_dir(dirname($path))) mkdir(dirname($path), 0775, true);
        $pdo = new PDO('sqlite:' . $path);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->exec('PRAGMA journal_mode=WAL');
        db_schema($pdo);
        seed200_once($pdo);
    }
    return $pdo;
}
/* Garimpados do nº 254: aplica a base seed200-data.php UMA vez (marcador
   seed200_v2 em settings), idempotente por tg_url, sem nunca quebrar o site.
   A v2 também remove duplicados de garimpados (mesmo tg_url, fica o mais
   antigo), corrigindo inserção dupla por requisições simultâneas da v1. */
function seed200_once(PDO $pdo): void {
    try {
        $st = $pdo->prepare("SELECT v FROM settings WHERE k = 'seed200_v2'");
        $st->execute();
        if ($st->fetchColumn() !== false) return;
        $pdo->exec("DELETE FROM items WHERE is_seed = 1 AND id NOT IN (SELECT MIN(id) FROM items WHERE is_seed = 1 GROUP BY tg_url)");
        $f = __DIR__ . '/seed200-data.php';
        if (!file_exists($f)) return;
        $seed = require $f;
        if (!is_array($seed)) return;
        $chk = $pdo->prepare("SELECT 1 FROM items WHERE tg_url = ?");
        $ins = $pdo->prepare("INSERT INTO items (kind, title, description, image_url, tg_url, tg_username, category, is_seed) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
        foreach ($seed as $s) {
            $chk->execute([$s[4]]);
            if ($chk->fetchColumn()) continue;
            $ins->execute([$s[0], $s[1], $s[2], $s[3], $s[4], $s[5], $s[6]]);
        }
        $pdo->prepare("INSERT OR REPLACE INTO settings (k, v) VALUES ('seed200_v2', datetime('now'))")->execute();
    } catch (Throwable $e) { /* seed nunca derruba o site */ }
}
function db_schema(PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (k TEXT PRIMARY KEY, v TEXT)");
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL, email TEXT NOT NULL UNIQUE,
        pass_hash TEXT NOT NULL, is_owner INTEGER NOT NULL DEFAULT 0,
        ref_code TEXT, referred_by INTEGER, first_publish_rewarded INTEGER NOT NULL DEFAULT 0,
        device_hash TEXT, created_at TEXT NOT NULL DEFAULT (datetime('now')))");
    $pdo->exec("CREATE TABLE IF NOT EXISTS remember_tokens (
        id INTEGER PRIMARY KEY AUTOINCREMENT, user_id INTEGER NOT NULL,
        token_hash TEXT NOT NULL, expires_at TEXT NOT NULL)");
    $pdo->exec("CREATE TABLE IF NOT EXISTS login_attempts (
        id INTEGER PRIMARY KEY AUTOINCREMENT, email TEXT, ip_hash TEXT, created_at TEXT NOT NULL DEFAULT (datetime('now')))");
    $pdo->exec("CREATE TABLE IF NOT EXISTS reset_codes (
        id INTEGER PRIMARY KEY AUTOINCREMENT, user_id INTEGER NOT NULL, code_hash TEXT NOT NULL,
        expires_at TEXT NOT NULL, used INTEGER NOT NULL DEFAULT 0)");
    $pdo->exec("CREATE TABLE IF NOT EXISTS items (
        id INTEGER PRIMARY KEY AUTOINCREMENT, user_id INTEGER,
        kind TEXT NOT NULL DEFAULT 'grupo', title TEXT NOT NULL, description TEXT,
        image_url TEXT, tg_url TEXT NOT NULL, tg_username TEXT,
        category TEXT NOT NULL, is_adult INTEGER NOT NULL DEFAULT 0,
        is_seed INTEGER NOT NULL DEFAULT 0, status TEXT NOT NULL DEFAULT 'active',
        views INTEGER NOT NULL DEFAULT 0, clicks INTEGER NOT NULL DEFAULT 0,
        premium_until TEXT, impulse_balance INTEGER NOT NULL DEFAULT 0,
        premium_hours_credit INTEGER NOT NULL DEFAULT 0,
        link_ok INTEGER NOT NULL DEFAULT 1, link_checked_at TEXT,
        created_at TEXT NOT NULL DEFAULT (datetime('now')))");
    $pdo->exec("CREATE TABLE IF NOT EXISTS likes (
        user_id INTEGER NOT NULL, item_id INTEGER NOT NULL, PRIMARY KEY (user_id, item_id))");
    $pdo->exec("CREATE TABLE IF NOT EXISTS favorites (
        user_id INTEGER NOT NULL, item_id INTEGER NOT NULL, PRIMARY KEY (user_id, item_id))");
    $pdo->exec("CREATE TABLE IF NOT EXISTS reports (
        id INTEGER PRIMARY KEY AUTOINCREMENT, item_id INTEGER NOT NULL, reason TEXT,
        created_at TEXT NOT NULL DEFAULT (datetime('now')))");
    $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
        id INTEGER PRIMARY KEY AUTOINCREMENT, user_id INTEGER NOT NULL, item_id INTEGER,
        impulses INTEGER NOT NULL, amount REAL NOT NULL, status TEXT NOT NULL DEFAULT 'pending',
        mp_payment_id TEXT, created_at TEXT NOT NULL DEFAULT (datetime('now')), paid_at TEXT)");
    $pdo->exec("CREATE TABLE IF NOT EXISTS referral_rewards (
        id INTEGER PRIMARY KEY AUTOINCREMENT, referrer_id INTEGER NOT NULL, referred_id INTEGER NOT NULL,
        device_hash TEXT, created_at TEXT NOT NULL DEFAULT (datetime('now')))");
    $defaults = [
        'master_price_12h' => '2.90',
        'pack_discount_10' => '15', 'pack_discount_30' => '30', 'pack_discount_60' => '40',
        'referral_hours' => '1', 'referral_monthly_cap' => '48',
        'adult_enabled' => '1',
    ];
    $st = $pdo->prepare("INSERT OR IGNORE INTO settings (k, v) VALUES (?, ?)");
    foreach ($defaults as $k => $v) $st->execute([$k, $v]);
}
function setting(string $k, ?string $default = null): ?string {
    $st = db()->prepare("SELECT v FROM settings WHERE k = ?");
    $st->execute([$k]);
    $v = $st->fetchColumn();
    return $v === false ? $default : (string)$v;
}
function set_setting(string $k, string $v): void {
    db()->prepare("INSERT INTO settings (k, v) VALUES (?, ?) ON CONFLICT(k) DO UPDATE SET v = excluded.v")
        ->execute([$k, $v]);
}
function categories(): array {
    return ['Figurinhas','Amizade','Namoro','Vagas de Emprego','Promoções e Cupons','Achadinhos',
        'Vendas','Esportes','Futebol','Jogos','Tecnologia','Música','Filmes e Séries',
        'Educação e Cursos','Academia e Fitness','Cidades','Divulgação','Adulto 18+'];
}
function slugify(string $s): string {
    $s = iconv('UTF-8', 'ASCII//TRANSLIT', $s) ?: $s;
    $s = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $s) ?? '');
    return trim($s, '-');
}
function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function ip_hash(): string { return hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|achetg'); }
function device_hash(): string {
    $d = $_COOKIE['tg_device'] ?? '';
    if ($d === '') {
        $d = bin2hex(random_bytes(16));
        setcookie('tg_device', $d, ['expires' => time() + 31536000, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax']);
        $_COOKIE['tg_device'] = $d;
    }
    return hash('sha256', $d . '|' . ($_SERVER['HTTP_USER_AGENT'] ?? ''));
}

/* ---------- sessão e login persistente ---------- */
function start_session(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax']);
        session_start();
    }
}
function current_user(): ?array {
    start_session();
    if (!empty($_SESSION['uid'])) {
        $st = db()->prepare("SELECT * FROM users WHERE id = ?");
        $st->execute([(int)$_SESSION['uid']]);
        $u = $st->fetch(PDO::FETCH_ASSOC);
        if ($u) return $u;
    }
    $tok = $_COOKIE['tg_remember'] ?? '';
    if ($tok !== '') {
        $st = db()->prepare("SELECT user_id FROM remember_tokens WHERE token_hash = ? AND expires_at > datetime('now')");
        $st->execute([hash('sha256', $tok)]);
        $uid = $st->fetchColumn();
        if ($uid) {
            $_SESSION['uid'] = (int)$uid;
            $st = db()->prepare("SELECT * FROM users WHERE id = ?");
            $st->execute([(int)$uid]);
            $u = $st->fetch(PDO::FETCH_ASSOC);
            if ($u) return $u;
        }
    }
    return null;
}
function login_user(int $uid, bool $remember): void {
    start_session();
    $_SESSION['uid'] = $uid;
    if ($remember) {
        $tok = bin2hex(random_bytes(32));
        db()->prepare("INSERT INTO remember_tokens (user_id, token_hash, expires_at) VALUES (?, ?, datetime('now', '+90 days'))")
            ->execute([$uid, hash('sha256', $tok)]);
        setcookie('tg_remember', $tok, ['expires' => time() + 7776000, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax']);
    }
}
function logout_user(): void {
    start_session();
    $uid = (int)($_SESSION['uid'] ?? 0);
    if ($uid) db()->prepare("DELETE FROM remember_tokens WHERE user_id = ?")->execute([$uid]);
    setcookie('tg_remember', '', ['expires' => time() - 3600, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax']);
    $_SESSION = [];
    session_destroy();
}
function is_owner(?array $u): bool {
    return $u && (int)$u['is_owner'] === 1 && strtolower((string)$u['email']) === strtolower((string)cfg()['owner_email']);
}

/* ---------- Telegram: validar e puxar dados do link t.me ---------- */
function parse_tg_link(string $url): ?array {
    $url = trim($url);
    if (!preg_match('#^https?://(t\.me|telegram\.me)/(.+)$#i', $url, $m)) return null;
    $path = trim($m[2], '/');
    if (str_starts_with($path, '+') || str_starts_with($path, 'joinchat/')) {
        return ['username' => null, 'invite' => $path, 'url' => 'https://t.me/' . $path];
    }
    $user = explode('/', $path)[0];
    if (!preg_match('/^[A-Za-z0-9_]{4,}$/', $user)) return null;
    return ['username' => $user, 'invite' => null, 'url' => 'https://t.me/' . $user];
}
function fetch_tg_preview(string $username): ?array {
    $ctx = stream_context_create(['http' => ['timeout' => 10, 'user_agent' => 'Mozilla/5.0 AcheLinks']]);
    $html = @file_get_contents('https://t.me/' . $username, false, $ctx);
    if ($html === false || $html === '') return null;
    $get = function (string $prop) use ($html): ?string {
        if (preg_match('/property="og:' . $prop . '" content="([^"]*)"/', $html, $mm)) return html_entity_decode($mm[1], ENT_QUOTES, 'UTF-8');
        return null;
    };
    $title = $get('title'); $desc = $get('description'); $img = $get('image');
    $isBotName = str_ends_with(strtolower($username), 'bot');
    if ($title === null || $title === '') return null;
    if (stripos($title, 'Telegram: Contact') !== false || stripos($title, 'Telegram: Launch') !== false) {
        // Página de bot/contato sem prévia pública: usa o @ como nome inicial (editável na prévia).
        if (!$isBotName && stripos($title, 'Launch') === false) return null;
        $title = '@' . $username;
    }
    $kind = 'grupo';
    if ($isBotName || str_contains($html, 'Start Bot')) $kind = 'bot';
    elseif (preg_match('/subscribers/i', $html)) $kind = 'canal';
    elseif (preg_match('/members/i', $html)) $kind = 'grupo';
    return ['title' => $title, 'description' => $desc ?? '', 'image' => $img ?? '', 'kind' => $kind];
}
function blocked_reason(string $text): ?string {
    $t = mb_strtolower($text);
    $hard = ['aposta', 'bet365', 'blaze', 'tigrinho', 'jogo do bicho', 'rifa', 'pirataria',
        'iptv pirata', 'menor de idade', 'cp ', 'vazado', 'vazados', 'dinheiro fácil', 'renda fácil garantida'];
    foreach ($hard as $w) if (str_contains($t, $w)) return 'Conteúdo não permitido neste site.';
    return null;
}
function price_engine(): array {
    $master = (float)setting('master_price_12h', '2.90');
    $packs = [];
    foreach ([10, 30, 60] as $n) {
        $disc = (float)setting('pack_discount_' . $n, '0');
        $gross = $master * $n;
        $packs[] = ['impulses' => $n, 'gross' => $gross, 'discount' => $disc,
            'price' => round($gross * (1 - $disc / 100), 2), 'hours' => $n * 12];
    }
    // Monte seu pacote cobra o valor-mestre CHEIO por impulso (igual ao modelo
    // WhatsApp, nº 239/240): o desconto existe só nos pacotes prontos.
    return ['master' => $master, 'packs' => $packs,
        'custom_unit' => round($master, 2)];
}
function money(float $v): string { return 'R$ ' . number_format($v, 2, ',', '.'); }
function item_is_premium(array $it): bool {
    return !empty($it['premium_until']) && strtotime((string)$it['premium_until']) > time();
}
function maybe_reward_referral(array $publisher): void {
    if (empty($publisher['referred_by']) || (int)$publisher['first_publish_rewarded'] === 1) return;
    $dh = device_hash();
    $st = db()->prepare("SELECT COUNT(*) FROM referral_rewards WHERE device_hash = ?");
    $st->execute([$dh]);
    if ((int)$st->fetchColumn() > 0) return;
    $cap = (int)setting('referral_monthly_cap', '48');
    $st = db()->prepare("SELECT COUNT(*) FROM referral_rewards WHERE referrer_id = ? AND created_at >= datetime('now', '-30 days')");
    $st->execute([(int)$publisher['referred_by']]);
    if ((int)$st->fetchColumn() >= $cap) return;
    $hours = (int)setting('referral_hours', '1');
    db()->prepare("INSERT INTO referral_rewards (referrer_id, referred_id, device_hash) VALUES (?, ?, ?)")
        ->execute([(int)$publisher['referred_by'], (int)$publisher['id'], $dh]);
    db()->prepare("UPDATE users SET first_publish_rewarded = 1 WHERE id = ?")->execute([(int)$publisher['id']]);
    // O prêmio (impulsos de 1h) fica como crédito de horas Premium guardado por usuário,
    // aplicado no próximo item que cada um impulsionar pelo pop-up "Usar meu saldo".
    set_setting('refcredit_' . (int)$publisher['referred_by'], (string)((int)(setting('refcredit_' . (int)$publisher['referred_by'], '0')) + $hours));
    set_setting('refcredit_' . (int)$publisher['id'], (string)((int)(setting('refcredit_' . (int)$publisher['id'], '0')) + $hours));
}
