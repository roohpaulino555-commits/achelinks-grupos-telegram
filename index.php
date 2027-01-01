<?php
declare(strict_types=1);
require __DIR__ . '/lib.php';

$p = $_GET['p'] ?? 'home';
$user = current_user();
$ref = $_GET['ref'] ?? '';
if ($ref !== '') {
    setcookie('tg_ref', preg_replace('/[^A-Za-z0-9]/', '', (string)$ref), ['expires' => time() + 2592000, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax']);
}

function head(string $title, string $desc, string $canonical = '/', array $extraSchemas = [], string $ogImage = ''): void {
    $c = cfg();
    $gsc = (string)($c['gsc_verification'] ?? '');
    echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<meta name="theme-color" content="#229ED9">';
    echo '<title>' . e($title) . '</title>';
    echo '<meta name="description" content="' . e($desc) . '">';
    echo '<meta name="robots" content="' . (!empty($GLOBALS['seo_noindex']) ? 'noindex,follow' : 'index,follow,max-image-preview:large') . '">';
    echo '<link rel="canonical" href="' . e(site_url($canonical)) . '">';
    $ogImg = $ogImage !== '' ? $ogImage : site_url('/assets/logo-achelinks-icone-grupos-telegram.png');
    echo '<meta property="og:title" content="' . e($title) . '"><meta property="og:description" content="' . e($desc) . '">';
    echo '<meta property="og:type" content="website"><meta property="og:url" content="' . e(site_url($canonical)) . '">';
    echo '<meta property="og:locale" content="pt_BR"><meta property="og:site_name" content="' . e((string)$c['site_name']) . '">';
    echo '<meta property="og:image" content="' . e($ogImg) . '">';
    echo '<meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="' . e($title) . '"><meta name="twitter:description" content="' . e($desc) . '"><meta name="twitter:image" content="' . e($ogImg) . '">';
    if ($gsc !== '') echo '<meta name="google-site-verification" content="' . e($gsc) . '">';
    echo '<link rel="icon" type="image/png" href="/assets/logo-achelinks-icone-grupos-telegram.png">';
    echo '<link rel="preconnect" href="https://cdn1.telesco.pe" crossorigin><link rel="dns-prefetch" href="https://t.me">';
    echo '<link rel="stylesheet" href="/assets/style.css?v=257">';
    echo '<script type="application/ld+json">' . json_encode(['@context' => 'https://schema.org', '@type' => 'WebSite',
        'name' => $c['site_name'], 'url' => site_url('/'),
        'potentialAction' => ['@type' => 'SearchAction', 'target' => site_url('/?q={q}'), 'query-input' => 'required name=q']], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    foreach ($extraSchemas as $sch) echo '<script type="application/ld+json">' . json_encode($sch, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    echo '</head><body>';
    $bellSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg>';
    echo '<header><button class="hamb-btn" type="button" id="tgMenuBtn255" aria-label="Abrir menu" aria-expanded="false"><span></span><span></span><span></span></button><a class="brand" href="/"><img src="/assets/logo-achelinks-grupos-telegram.webp" alt="' . e((string)$c['site_name']) . '" width="294" height="84" fetchpriority="high" decoding="async"></a>';
    echo '<nav class="top-nav"><a class="nav-bell" href="/?p=painel" aria-label="Notificações" title="Notificações">' . $bellSvg . '</a><a class="btn-painel" href="/?p=painel">Meu Painel</a></nav></header>';
    echo '<div class="drawer-overlay" id="tgDrawerOverlay255" hidden></div>';
    echo '<aside class="side-drawer" id="tgDrawer255" aria-hidden="true" aria-label="Menu lateral"><div class="drawer-head"><strong>Menu</strong><button class="drawer-close" type="button" id="tgDrawerClose255" aria-label="Fechar menu">×</button></div>';
    echo '<div class="drawer-top247"><a class="drawer-btn247 drawer-rank247" href="/?p=ranking"><span class="drawer-trophy247">🏆</span> Ranking</a><a class="drawer-btn247 drawer-adult247" href="/?p=categoria&amp;slug=adulto-18mais">Espaço <span class="drawer-badge18">+18</span></a></div>';
    echo '<nav class="drawer-block"><h3>Categorias</h3>';
    foreach (categories() as $cat) {
        if ($cat === 'Adulto 18+') continue;
        echo '<a class="drawer-cat" href="/?p=categoria&amp;slug=' . slugify($cat) . '">' . e($cat) . '</a>';
    }
    echo '</nav><nav class="drawer-block"><h3>Conta</h3>';
    if ($user) {
        echo '<a class="drawer-cat" href="/?p=painel">Meu Painel</a><a class="drawer-cat" href="/?p=divulgar">Divulgar grupo, canal ou bot</a><a class="drawer-cat" href="/?p=planos">Planos de destaque</a><a class="drawer-cat" href="/?p=afiliados">Compartilhe e ganhe</a><a class="drawer-cat" href="/?p=sair">Sair</a>';
    } else {
        echo '<a class="drawer-cat" href="/?p=entrar">Entrar</a><a class="drawer-cat" href="/?p=cadastro">Criar conta</a><a class="drawer-cat" href="/?p=divulgar">Divulgar grupo, canal ou bot</a><a class="drawer-cat" href="/?p=planos">Planos de destaque</a>';
    }
    echo '</nav></aside>';
    echo '<script>(function(){var b=document.getElementById("tgMenuBtn255"),d=document.getElementById("tgDrawer255"),o=document.getElementById("tgDrawerOverlay255"),c=document.getElementById("tgDrawerClose255");if(!b||!d)return;function open(){d.classList.add("open");d.setAttribute("aria-hidden","false");b.setAttribute("aria-expanded","true");if(o)o.hidden=false;document.body.style.overflow="hidden"}function close(){d.classList.remove("open");d.setAttribute("aria-hidden","true");b.setAttribute("aria-expanded","false");if(o)o.hidden=true;document.body.style.overflow=""}b.addEventListener("click",function(){d.classList.contains("open")?close():open()});if(c)c.addEventListener("click",close);if(o)o.addEventListener("click",close);document.addEventListener("keydown",function(e){if(e.key==="Escape")close()});})();</script><main>';
}
function foot(): void {
    $bnHome = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/></svg>';
    $bnTrophy = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 21h8M12 17v4M7 4h10v6a5 5 0 0 1-10 0z"/><path d="M7 6H4a2 2 0 0 0 0 4h3M17 6h3a2 2 0 0 1 0 4h-3"/></svg>';
    $bnPlus = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>';
    $bnTag = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2H2v10l9.3 9.3a1.7 1.7 0 0 0 2.4 0l7-7a1.7 1.7 0 0 0 0-2.4z"/><circle cx="7" cy="7" r="1.6"/></svg>';
    $bnUser = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 5-5.5 8-5.5s6.5 1.5 8 5.5"/></svg>';
    echo '</main><footer class="footer231"><div class="footer231-inner"><p class="footer231-intro"><strong>' . e((string)cfg()['site_name']) . '</strong> — Encontre grupos, canais e bots do Telegram por categoria e entre em 1 clique pelo link oficial do Telegram. Quem tem um grupo, canal ou bot divulga grátis, fica no ar e pode destacar com Pix aqui no site, com ativação automática.</p>';
    echo '<div class="footer231-cols"><div class="footer231-col"><h3>Produto</h3><a href="/?p=tipo&amp;tipo=grupo">Grupos do Telegram</a><a href="/?p=tipo&amp;tipo=canal">Canais do Telegram</a><a href="/?p=tipo&amp;tipo=bot">Bots do Telegram</a><a href="/?p=divulgar">Divulgar</a><a href="/?p=painel">Meu Painel</a><a href="/?p=ranking">Ranking</a><a href="/?p=planos">Planos de destaque</a><a href="/?p=afiliados">Compartilhe e ganhe</a></div>';
    echo '<div class="footer231-col"><h3>Categorias</h3><a href="/?p=categoria&amp;slug=tecnologia">Tecnologia</a><a href="/?p=categoria&amp;slug=futebol">Futebol</a><a href="/?p=categoria&amp;slug=jogos">Jogos</a><a href="/?p=categoria&amp;slug=figurinhas">Figurinhas</a><a href="/?p=categoria&amp;slug=adulto-18mais">Adulto 18+</a></div>';
    echo '<div class="footer231-col"><h3>Institucional</h3><a href="/?p=sobre">Sobre</a><a href="/?p=contato">Contato</a><a href="/?p=termos">Termos de Uso</a><a href="/?p=privacidade">Política de Privacidade</a><a href="/?p=cookies">Política de Cookies</a></div></div>';
    echo '<p class="footer231-legal">© ' . date('Y') . ' ' . e((string)cfg()['site_name']) . ' · grupostelegram.achelinks.com.br</p></div></footer>';
    echo '<nav class="bottom-nav"><a href="/"><span class="b-icon">' . $bnHome . '</span>Início</a><a class="b-center" href="/?p=divulgar"><span class="b-icon">' . $bnPlus . '</span>Divulgar</a><a href="/?p=painel"><span class="b-icon">' . $bnUser . '</span>Meu Painel</a></nav>';
    echo '<div id="cookiebar" class="cookiebar" hidden><p>Usamos cookies para o site funcionar e melhorar sua experiência.</p><div><button onclick="cookieChoice(\'all\')">Aceitar</button><button onclick="cookieChoice(\'essential\')">Recusar</button><button onclick="document.getElementById(\'cookiecfg\').hidden=false">Configurar</button></div>';
    echo '<div id="cookiecfg" hidden><label><input type="checkbox" checked disabled> Essenciais (sempre ligados)</label><label><input type="checkbox" id="ck-analytics"> Análise</label><button onclick="cookieChoice(document.getElementById(\'ck-analytics\').checked?\'analytics\':\'essential\')">Salvar</button></div></div>';
    echo '<script>function cookieChoice(v){try{localStorage.setItem("tg_cookie_consent",JSON.stringify({v:v,t:Date.now()}));}catch(e){}document.cookie="tg_cookie_consent="+v+";max-age=31536000;path=/;Secure;SameSite=Lax";document.getElementById("cookiebar").hidden=true;}'
        . 'window.reverCookies=function(){document.getElementById("cookiebar").hidden=false;};'
        . '(function(){var ok=false;try{var s=JSON.parse(localStorage.getItem("tg_cookie_consent")||"null");ok=s&&(Date.now()-s.t<31536000000);}catch(e){}if(!ok)document.getElementById("cookiebar").hidden=false;})();</script>';
    echo '</body></html>';
}
function seo_clean(string $t, int $max = 110): string { $t = trim(preg_replace('/\s+/u', ' ', strip_tags($t))); return mb_strlen($t) > $max ? mb_strimwidth($t, 0, $max, '…') : $t; }
function seo_item_desc(array $it): string {
    $base = seo_clean((string)($it['description'] ?? ''), 95);
    $d = (string)$it['title'] . ' é um ' . strtolower(kind_label((string)$it['kind'])) . ' do Telegram em ' . (string)$it['category'] . '. ' . ($base !== '' ? $base . ' ' : '') . 'Entre em 1 clique pelo link oficial t.me no AcheLinks Grupos Telegram.';
    return mb_strlen($d) > 160 ? mb_strimwidth($d, 0, 160, '…') : $d;
}
function seo_category_intro(string $cat, int $n): string {
    $map = [
      'Tecnologia' => 'Notícias, programação, gadgets e comunidades tech: os melhores grupos, canais e bots de tecnologia do Telegram em português, reunidos e com link conferido.',
      'Futebol' => 'Grupos, canais e bots de futebol no Telegram para acompanhar seu time, notícias, debates e bastidores — entre em 1 clique pelo link oficial.',
      'Figurinhas' => 'Canais, grupos e bots de figurinhas para WhatsApp e Telegram: pacotes novos, figurinhas animadas e memes para baixar e compartilhar.',
      'Vagas de Emprego' => 'Canais e grupos de vagas de emprego no Telegram com oportunidades atualizadas, concursos e dicas de carreira em todo o Brasil.',
      'Promoções e Cupons' => 'Canais e grupos de promoções, cupons e ofertas no Telegram para economizar em compras online com alertas em tempo real.',
      'Jogos' => 'Grupos, canais e bots de jogos no Telegram: comunidades gamers, notícias, dicas e parceiros para jogar junto.',
      'Filmes e Séries' => 'Canais e grupos de filmes e séries no Telegram com lançamentos, críticas, trailers e recomendações para maratonar.',
      'Educação e Cursos' => 'Grupos e canais de educação e cursos no Telegram: estudos, idiomas, concursos e materiais gratuitos para aprender todo dia.',
      'Música' => 'Canais e grupos de música no Telegram para descobrir lançamentos, playlists e comunidades do seu estilo favorito.',
      'Esportes' => 'Grupos e canais de esportes no Telegram: notícias, resultados e debates das principais modalidades.',
      'Amizade' => 'Grupos de amizade no Telegram para conhecer gente nova, conversar e fazer amigos com interesses em comum.',
      'Cidades' => 'Grupos e canais de cidades no Telegram: notícias locais, serviços, classificados e a conversa da sua região.',
    ];
    $txt = $map[$cat] ?? ('Encontre os melhores grupos, canais e bots de ' . $cat . ' no Telegram, reunidos num só lugar, com link oficial conferido e entrada em 1 clique.');
    return $txt . ' São ' . $n . ' ' . ($n === 1 ? 'item ativo' : 'itens ativos') . ' nesta categoria.';
}
function seo_breadcrumb(array $crumbs): array {
    $items = []; $i = 1;
    foreach ($crumbs as $url => $name) $items[] = ['@type' => 'ListItem', 'position' => $i++, 'name' => $name, 'item' => site_url($url)];
    return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
}
function kind_label(string $k): string { return ['grupo' => 'Grupo', 'canal' => 'Canal', 'bot' => 'Bot'][$k] ?? 'Grupo'; }
function kind_action(string $k): string { return ['grupo' => 'Entrar no grupo', 'canal' => 'Ver o canal', 'bot' => 'Abrir o bot'][$k] ?? 'Entrar'; }
function item_url(array $it): string { return '/?p=item&amp;id=' . (int)$it['id']; }
function kind_btn(string $k): string { return ['grupo' => 'Entrar', 'canal' => 'Ver canal', 'bot' => 'Abrir bot'][$k] ?? 'Entrar'; }
function eye_svg(): string { return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>'; }
function card(array $it, bool $premiumStyle = false): string {
    // Pedido n. 256: marcacao COPIADA do group_card do site modelo WhatsApp
    // (card-v3, foto redonda, link esticado, resumo curto, olhinho),
    // adaptada aos itens do Telegram (grupo/canal/bot, link t.me via ?p=ir).
    $img = $it['image_url'] ?: '/assets/logo-achelinks-icone-grupos-telegram.png';
    $paid = $premiumStyle || item_is_premium($it);
    $isNew = strtotime((string)$it['created_at']) > time() - 86400;
    $h = '<article class="card card-v3 card-clickable' . ($paid ? ' card-premium' : '') . '">';
    $h .= '<a class="card-link" href="' . item_url($it) . '" aria-label="Ver ' . e(kind_label((string)$it['kind'])) . ' ' . e((string)$it['title']) . '"></a>';
    $h .= '<span class="card-round"><img class="card-round-img" width="96" height="96" loading="lazy" decoding="async" src="' . e((string)$img) . '" alt="' . e((string)$it['title']) . '" onerror="this.src=\'/assets/logo-achelinks-icone-grupos-telegram.png\'">'
        . ($isNew ? '<span class="new-ribbon new-ribbon-round">NOVO</span>' : '') . '</span>';
    $h .= '<div class="card-info-box"><div class="card-main"><div class="card-info"><h3>' . e((string)$it['title']) . '</h3>';
    if ($paid) $h .= '<p class="card-premium-row"><span class="badge-gold">PREMIUM</span></p>';
    $h .= '<p class="card-summary">' . e(card_summary($it)) . '</p>';
    $h .= '<p class="meta card-stats">' . icon_svg('eye') . ' <strong>' . number_format((int)$it['views'], 0, ',', '.') . '</strong></p>';
    $h .= '</div></div>';
    $h .= '<a class="btn-join-card' . ($paid ? ' btn-join-premium' : '') . '" href="/?p=ir&amp;id=' . (int)$it['id'] . '" rel="nofollow">' . kind_btn((string)$it['kind']) . '</a></div></article>';
    return $h;
}
function pcard(array $it): string {
    // Pedido n. 257: cartao Premium DOURADO do modelo real (pcard): pilula
    // estrela PREMIUM, foto redonda, nome serifado, resumo, olhinho e botao.
    $img = $it['image_url'] ?: '/assets/logo-achelinks-icone-grupos-telegram.png';
    $h = '<article class="pcard-slide257"><div class="pcard257">';
    $h .= '<a class="card-link" href="' . item_url($it) . '" aria-label="Ver ' . e(kind_label((string)$it['kind'])) . ' ' . e((string)$it['title']) . '"></a>';
    $h .= '<p class="pcard-badge-row257"><span class="badge-premium257">&#9733; PREMIUM</span></p>';
    $h .= '<div class="pcard-top257"><span class="pcard-photo257"><img width="104" height="104" loading="lazy" decoding="async" src="' . e((string)$img) . '" alt="' . e((string)$it['title']) . '" onerror="this.src=\'/assets/logo-achelinks-icone-grupos-telegram.png\'"></span>';
    $h .= '<div class="pcard-head257"><h3 class="pcard-name257">' . e((string)$it['title']) . '</h3><p class="pcard-summary257">' . e(card_summary($it)) . '</p></div></div>';
    $h .= '<p class="pcard-clicks257">' . eye_svg() . ' <strong>' . number_format((int)$it['views'], 0, ',', '.') . '</strong>&nbsp;visualizações</p>';
    $h .= '<a class="btn-join-card btn-join-premium" href="/?p=ir&amp;id=' . (int)$it['id'] . '" rel="nofollow">' . kind_btn((string)$it['kind']) . '</a>';
    return $h . '</div></article>';
}
function type_filter_row(string $active): string {
    $opts = ['' => 'Todos', 'grupo' => 'Grupos', 'canal' => 'Canais', 'bot' => 'Bots'];
    $h = '<div class="types" role="tablist">';
    foreach ($opts as $k => $lbl) {
        $q = $_GET; $q['tipo'] = $k; unset($q['p']);
        $href = '/?' . http_build_query(array_merge(['p' => $_GET['p'] ?? 'home'], $q));
        $h .= '<a class="type-chip' . ($active === $k ? ' on' : '') . '" href="' . e($href) . '">' . $lbl . '</a>';
    }
    return $h . '</div>';
}
function fetch_items(array $where, string $order, int $limit, int $offset = 0): array {
    $sql = "SELECT * FROM items WHERE status = 'active' AND " . implode(' AND ', $where) . " ORDER BY $order LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
    return db()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

/* ================= HOME ================= */
if ($p === 'home') {
    $tipo = in_array($_GET['tipo'] ?? '', ['grupo', 'canal', 'bot'], true) ? (string)$_GET['tipo'] : '';
    $q = trim((string)($_GET['q'] ?? ''));
    $homeFaqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => [
        ['@type' => 'Question', 'name' => 'Como entrar em um grupo do Telegram por aqui?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Encontre o grupo, canal ou bot pela busca ou pela categoria e toque no botão de ação. Você é levado ao link oficial do Telegram (t.me) e confirma por lá.']],
        ['@type' => 'Question', 'name' => 'Divulgar meu grupo, canal ou bot é grátis?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Sim. O cadastro é grátis e o item fica no ar, aparecendo nas listas, na busca e na categoria.']],
        ['@type' => 'Question', 'name' => 'Como criar um grupo ou canal no Telegram?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'No Telegram, toque em nova mensagem: Novo Grupo para grupos ou Novo Canal para canais, defina nome, foto e link público t.me e divulgue esse link aqui grátis.']],
    ]];
    head('Grupos do Telegram: encontre grupos, canais e bots por categoria | ' . cfg()['site_name'],
        'Procurando grupos do Telegram? Encontre grupos, canais e bots por categoria — figurinhas, vagas, promoções, futebol, tecnologia e mais — e entre em 1 clique. Divulgue o seu grátis.', '/', [$homeFaqSchema]);
        // Pedido n. 256: hero e carrossel de categorias COPIADOS da home do modelo
    // (H1 sr-only, busca pill, .cat-row com .cat-icon em SVG, Adulto +18 na 4a
    // posicao e Vagas por ultimo, igual ao n. 54 do modelo).
    // Pedido n. 257: SLIDE de banners com bolinhas ACIMA da busca (modelo real).
    echo '<section class="banner-carousel" aria-label="Avisos e destaques"><div class="bc-track" id="bcTrack257">'
        . '<a class="bc-slide bc-slide-a257" href="/?p=divulgar"><span class="bc-txt257"><strong>Divulgue seu grupo, canal ou bot</strong><small>Grátis, fica no ar e aparece na busca</small></span></a>'
        . '<a class="bc-slide bc-slide-b257" href="/?p=planos"><span class="bc-txt257"><strong>Vire Premium</strong><small>Apareça primeiro no carrossel dourado e no topo das categorias</small></span></a>'
        . '<a class="bc-slide bc-slide-c257" href="/?p=ranking"><span class="bc-txt257"><strong>Ranking ao vivo</strong><small>Veja os itens do Telegram mais acessados agora</small></span></a>'
        . '</div><div class="bc-dots" id="bcDots257"><button type="button" class="bc-dot on" aria-label="Banner 1"></button><button type="button" class="bc-dot" aria-label="Banner 2"></button><button type="button" class="bc-dot" aria-label="Banner 3"></button></div></section>';
    echo '<script>(function(){var t=document.getElementById("bcTrack257"),d=document.querySelectorAll("#bcDots257 .bc-dot");if(!t)return;var i=0,last=0;function go(n){i=(n+3)%3;t.scrollTo({left:i*t.clientWidth,behavior:"smooth"});d.forEach(function(x,k){x.classList.toggle("on",k===i)});}d.forEach(function(x,k){x.addEventListener("click",function(){last=Date.now();go(k);});});t.addEventListener("scroll",function(){var k=Math.round(t.scrollLeft/Math.max(1,t.clientWidth));if(k!==i){i=k;d.forEach(function(x,j){x.classList.toggle("on",j===k)});}});setInterval(function(){if(document.hidden||Date.now()-last<8000)return;go(i+1);},5000);})();</script>';
    echo '<section class="hero"><h1 class="sr-only">Grupos, canais e bots do Telegram</h1>';
    echo '<form class="search" method="get" action="/"><input type="hidden" name="p" value="busca"><input name="q" placeholder="Buscar grupo, canal ou bot…" value="' . e($q) . '"><button class="btn">Buscar</button></form>';
    $carouselCats = array_values(array_filter(categories(), fn($ct) => $ct !== 'Vagas de Emprego' && $ct !== 'Adulto 18+'));
    array_splice($carouselCats, 3, 0, ['Adulto 18+']);
    $carouselCats[] = 'Vagas de Emprego';
    echo '<div class="chips cat-row" id="categorias"><a href="/"><span class="cat-icon">' . icon_svg('grid', 'ic ic-cat') . '</span><span>Todas</span></a>';
    foreach ($carouselCats as $cat) {
        $lbl = $cat === 'Adulto 18+' ? 'Adulto +18' : $cat;
        echo '<a href="/?p=categoria&amp;slug=' . slugify($cat) . ($tipo ? '&amp;tipo=' . $tipo : '') . '"><span class="cat-icon">' . icon_svg(cat_icon_name($cat), 'ic ic-cat') . '</span><span>' . e($lbl) . '</span></a>';
    }
    echo '</div></section>';
    echo type_filter_row($tipo);
    $tw = ["is_adult = 0"]; if ($tipo) $tw[] = "kind = " . db()->quote($tipo);
    $premium = fetch_items(array_merge($tw, ["premium_until > datetime('now')"]), 'premium_until DESC', 10);
    $crown257 = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path fill="currentColor" stroke="none" d="M2.8 7.2 7.1 9.9 12 4.6l4.9 5.3 4.3-2.7-1.5 9.1a1.6 1.6 0 0 1-1.6 1.3H5.9a1.6 1.6 0 0 1-1.6-1.3z"/><rect x="5.4" y="19.2" width="13.2" height="1.9" rx=".95" fill="currentColor" stroke="none"/></svg>';
    echo '<section class="home-premium"><div class="premium-head"><span class="premium-crown">' . $crown257 . '</span><h2>Premium</h2><a class="premium-rank-btn257" href="/?p=ranking">Ranking</a></div><div class="carousel premium-track257">';
    if ($premium) echo implode('', array_map(fn($i) => pcard($i), $premium));
    else echo '<article class="pcard-slide257"><div class="pcard257"><a class="card-link" href="/?p=planos" aria-label="Destacar seu grupo, canal ou bot"></a><p class="pcard-badge-row257"><span class="badge-premium257">&#9733; PREMIUM</span></p><div class="pcard-top257"><span class="pcard-photo257"><img width="104" height="104" loading="lazy" src="/assets/logo-achelinks-icone-grupos-telegram.png" alt=""></span><div class="pcard-head257"><h3 class="pcard-name257">Seu grupo, canal ou bot aqui</h3><p class="pcard-summary257">Destaque seu item neste espaço Premium e apareça primeiro pra quem procura itens como o seu.</p></div></div><a class="btn-join-card btn-join-premium" href="/?p=planos">Destacar</a></div></article>';
    echo '</div><p class="swipe-hint">deslize para ver mais ›</p></section>';
    $hot = fetch_items($tw, 'clicks DESC, views DESC', 8);
    echo '<section><div class="sec-head"><h2>Em alta</h2><a href="/?p=ranking">Ver ranking</a></div><div class="grid">' . implode('', array_map(fn($i) => card($i), $hot)) . '</div></section>';
    $page = max(1, (int)($_GET['pg'] ?? 1));
    $recent = fetch_items($tw, 'created_at DESC', 10, ($page - 1) * 10);
    echo '<section><h2>Recentes</h2><div class="grid">' . implode('', array_map(fn($i) => card($i), $recent)) . '</div>';
    if (count($recent) === 10) echo '<p class="center"><a class="btn-ghost" href="/?pg=' . ($page + 1) . ($tipo ? '&amp;tipo=' . $tipo : '') . '">Ver mais recentes</a></p>';
    echo '</section>';
    // Pedido n. 257: pop-up de atividade (modelo real home213-toast), com dados REAIS do site.
    $evts257 = [];
    foreach (array_slice($recent, 0, 4) as $ri) $evts257[] = ['label' => 'Novo item publicado', 'name' => (string)$ri['title'], 'cat' => (string)$ri['category'], 'photo' => (string)($ri['image_url'] ?: '')];
    foreach (array_slice($hot, 0, 3) as $hi) $evts257[] = ['label' => 'Item em alta agora', 'name' => (string)$hi['title'], 'cat' => (string)$hi['category'], 'photo' => (string)($hi['image_url'] ?: '')];
    if ($evts257) {
        echo '<div class="tg-toast257" id="tgToast257" role="status" aria-live="polite"></div>';
        echo '<script>(function(){var ev=' . json_encode($evts257, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ',box=document.getElementById("tgToast257");if(!box||!ev.length)return;var i=0;function show(){var e=ev[i%ev.length];i++;box.innerHTML=(e.photo?\'<img src="\'+e.photo.replace(/"/g,"") + \'" alt="" onerror="this.remove()">\':"")+"<span><strong>"+e.label+"</strong><small></small></span>";box.querySelector("small").textContent=e.name+" \u00b7 "+e.cat;box.classList.add("show");setTimeout(function(){box.classList.remove("show");},4200);}setTimeout(show,3500);setInterval(show,11000);})();</script>';
    }
    echo '<section class="how"><h2>Como o ' . e((string)cfg()['site_name']) . ' funciona</h2><p>É um diretório de <strong>grupos, canais e bots do Telegram</strong>: quem procura encontra por categoria e entra em 1 clique pelo link oficial (t.me). Quem tem um grupo, canal ou bot divulga grátis, fica no ar, aparece nas listas, na busca e nas categorias e, se quiser aparecer primeiro, destaca com Pix aqui no site, com ativação automática.</p></section>';
    $faqs = [
        ['Como entrar em um grupo do Telegram por aqui?', 'Encontre o grupo, canal ou bot pela busca ou pela categoria e toque no botão de ação. Você é levado ao link oficial do Telegram (t.me) e confirma por lá.'],
        ['Divulgar meu grupo, canal ou bot é grátis?', 'Sim. O cadastro é grátis e o item fica no ar, sem expirar em 24 horas, aparecendo nas listas, na busca e na categoria.'],
        ['Por que destacar?', 'Quem destaca aparece primeiro: no carrossel Premium da inicial, no topo da categoria, da busca e do ranking. O destaque é vendido em impulsos: 1 impulso = 12 horas de Premium, e o saldo fica guardado por item, sem perder.'],
        ['Quais itens não são aceitos?', 'Apostas, pirataria, golpes e qualquer conteúdo ilegal não entram. Conteúdo adulto só é aceito na área separada Adulto 18+, com confirmação de maioridade.'],
        ['Como sei se o link está funcionando?', 'Os links são revalidados periodicamente e a comunidade pode avisar na página do item quando um link falha.'],
    ];
    echo '<section class="faq"><h2>Perguntas frequentes</h2>';
    foreach ($faqs as [$qq, $aa]) echo '<details><summary>' . e($qq) . '</summary><p>' . e($aa) . '</p></details>';
    echo '</section>';
    echo '<section class="how"><h2>Como fazer no Telegram</h2>';
    $guides = [
        ['Como criar um grupo no Telegram?', 'No Telegram, toque no ícone de nova mensagem, depois em Novo Grupo, escolha os participantes, defina nome e foto. Depois, nos dados do grupo, ative o link de convite público ou copie o link t.me: é ele que você divulga aqui.'],
        ['Como criar um canal no Telegram?', 'Em nova mensagem, escolha Novo Canal, defina nome, foto e descrição e escolha canal público para ganhar um link t.me/nome — esse link você cadastra aqui como Canal.'],
        ['Como divulgar meu grupo, canal ou bot?', 'Crie sua conta, cole o link t.me, confira a prévia com nome, foto e descrição puxados do Telegram, escolha a categoria e publique grátis.'],
    ];
    foreach ($guides as [$qq, $aa]) echo '<details><summary>' . e($qq) . '</summary><p>' . e($aa) . '</p></details>';
    echo '</section>';
    foot(); exit;
}

/* ================= BUSCA ================= */
if ($p === 'busca') {
    $q = trim((string)($_GET['q'] ?? ''));
    $tipo = in_array($_GET['tipo'] ?? '', ['grupo', 'canal', 'bot'], true) ? (string)$_GET['tipo'] : '';
    $GLOBALS['seo_noindex'] = true;
    head('Busca: ' . $q . ' — ' . cfg()['site_name'], 'Resultados da busca por ' . $q . ' em grupos, canais e bots do Telegram.', '/?p=busca&q=' . urlencode($q));
    echo '<h1>Resultados para “' . e($q) . '”</h1>' . type_filter_row($tipo);
    $like = '%' . $q . '%';
    $sql = "SELECT * FROM items WHERE status='active' AND is_adult=0 AND (title LIKE ? OR description LIKE ? OR category LIKE ?)";
    $args = [$like, $like, $like];
    if ($tipo) { $sql .= " AND kind = ?"; $args[] = $tipo; }
    $sql .= " ORDER BY (premium_until > datetime('now')) DESC, clicks DESC LIMIT 60";
    $st = db()->prepare($sql); $st->execute($args);
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);
    echo $rows ? '<div class="grid">' . implode('', array_map(fn($i) => card($i, item_is_premium($i)), $rows)) . '</div>' : '<p>Nada encontrado. Tente outra palavra ou <a href="/?p=divulgar">divulgue o seu</a>.</p>';
    foot(); exit;
}

/* ================= CATEGORIA ================= */
if ($p === 'categoria') {
    $slug = (string)($_GET['slug'] ?? '');
    if ($slug === 'adulto-18mais') $slug = 'adulto-18'; // links do menu/chip +18 usam este slug
    $cat = null;
    foreach (categories() as $c) if (slugify($c) === $slug) $cat = $c;
    if ($cat === null) { http_response_code(404); head('Página não encontrada', 'Página não encontrada.'); echo '<h1>Página não encontrada</h1><p><a href="/">Voltar ao início</a></p>'; foot(); exit; }
    $tipo = in_array($_GET['tipo'] ?? '', ['grupo', 'canal', 'bot'], true) ? (string)$_GET['tipo'] : '';
    $adult = $cat === 'Adulto 18+';
    $cntSt = db()->prepare("SELECT COUNT(*) FROM items WHERE status='active' AND category = ?"); $cntSt->execute([$cat]); $catCount = (int)$cntSt->fetchColumn();
    $catIntro = seo_category_intro($cat, $catCount);
    $catSchemas = [seo_breadcrumb(['/' => 'Início', '/?p=categoria&slug=' . $slug => $cat]),
        ['@context' => 'https://schema.org', '@type' => 'CollectionPage', 'name' => 'Grupos, canais e bots de ' . $cat . ' no Telegram', 'description' => $catIntro, 'url' => site_url('/?p=categoria&slug=' . $slug), 'isPartOf' => ['@type' => 'WebSite', 'name' => (string)cfg()['site_name'], 'url' => site_url('/')]]];
    if ($adult) $GLOBALS['seo_noindex'] = true;
    head('Grupos de ' . $cat . ' no Telegram: canais e bots de ' . $cat . ' | ' . cfg()['site_name'], $catIntro, '/?p=categoria&slug=' . $slug, $catSchemas);
    if ($adult && empty($_COOKIE['tg_adult_ok'])) {
        echo '<section class="adult-gate"><h1>Área Adulto 18+</h1><p>Esta área é só para maiores de 18 anos. Ao continuar, você confirma que tem 18 anos ou mais.</p>';
        echo '<form method="post" action="/?p=adulto-confirmar"><button class="btn-enter">Tenho 18 anos ou mais</button></form><p><a href="/">Voltar</a></p></section>';
        foot(); exit;
    }
    echo '<h1>' . e($cat) . '</h1>' . type_filter_row($tipo);
    $where = ["category = " . db()->quote($cat), 'is_adult = ' . ($adult ? '1' : '0')];
    if ($tipo) $where[] = 'kind = ' . db()->quote($tipo);
    $rows = fetch_items($where, "(premium_until > datetime('now')) DESC, clicks DESC", 60);
    echo '<p class="cat-intro">' . e($catIntro) . '</p>';
    echo $rows ? '<div class="grid">' . implode('', array_map(fn($i) => card($i, item_is_premium($i)), $rows)) . '</div>' : '<p>Ainda não há itens nesta categoria. <a href="/?p=divulgar">Seja o primeiro a divulgar</a>.</p>';
    if (!$adult) {
        echo '<section class="faq"><h2>Perguntas frequentes sobre ' . e($cat) . ' no Telegram</h2>';
        echo '<details><summary>Como entrar num grupo de ' . e($cat) . ' no Telegram?</summary><p>Escolha um item da lista acima e toque no botão de ação: você abre o link oficial do Telegram (t.me) e confirma a entrada por lá, em 1 clique.</p></details>';
        echo '<details><summary>Os grupos de ' . e($cat) . ' são gratuitos?</summary><p>Entrar pelos links desta página é grátis. Cada grupo, canal ou bot tem suas próprias regras, definidas pelos administradores dele no Telegram.</p></details>';
        echo '<details><summary>Como divulgo meu grupo, canal ou bot de ' . e($cat) . '?</summary><p>Crie sua conta, cole o link t.me, escolha a categoria ' . e($cat) . ' e publique grátis. Seu item aparece nesta página, na busca e nas listas do site.</p></details></section>';
        echo '<section class="how"><h2>Outras categorias para explorar</h2><p>';
        foreach (categories() as $oc) { if ($oc !== $cat && $oc !== 'Adulto 18+') echo '<a href="/?p=categoria&amp;slug=' . slugify($oc) . '">Grupos de ' . e($oc) . ' no Telegram</a> · '; }
        echo '<a href="/">Todos os grupos do Telegram</a></p></section>';
    }
    foot(); exit;
}
if ($p === 'adulto-confirmar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    setcookie('tg_adult_ok', '1', ['expires' => time() + 2592000, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax']);
    header('Location: /?p=categoria&slug=adulto-18mais'); exit;
}

/* ================= TIPO (landing indexavel: so Grupos / so Canais / so Bots) ================= */
if ($p === 'tipo') {
    $tipo = in_array($_GET['tipo'] ?? '', ['grupo', 'canal', 'bot'], true) ? (string)$_GET['tipo'] : '';
    if ($tipo === '') { http_response_code(404); head('Página não encontrada', 'Página não encontrada.'); echo '<h1>Página não encontrada</h1><p><a href="/">Voltar ao início</a></p>'; foot(); exit; }
    $meta = [
        'grupo' => ['Grupos do Telegram', 'Grupos do Telegram para entrar: comunidades por categoria com link oficial t.me conferido. Encontre grupos de figurinhas, vagas, futebol, tecnologia e mais — entrar é grátis e em 1 clique.', 'grupo do Telegram é uma conversa com muitos participantes, onde todo mundo pode mandar mensagem, figurinha e mídia. Aqui você encontra grupos ativos por categoria, com o link oficial conferido, e entra em 1 clique — sem cadastro e sem pagar nada.'],
        'canal' => ['Canais do Telegram', 'Canais do Telegram para seguir: notícias, promoções, vagas, filmes, música e tecnologia. Siga canais ativos com link oficial t.me conferido e receba as novidades direto no seu Telegram.', 'canal do Telegram é uma lista de transmissão: só os administradores publicam e você acompanha notícias, ofertas, vagas e conteúdos sem ruído de conversa. Aqui estão os canais ativos por categoria, com link oficial conferido, para seguir em 1 clique.'],
        'bot' => ['Bots do Telegram', 'Bots do Telegram úteis: figurinhas, downloads, jogos, quizzes e ferramentas que funcionam dentro do próprio Telegram. Abra bots ativos com link oficial t.me conferido, grátis e em 1 clique.', 'bot do Telegram é um programa que conversa com você e executa tarefas dentro do próprio Telegram: criar figurinhas, baixar mídia, jogar, responder quizzes e muito mais. Aqui estão os bots ativos e úteis, com link oficial conferido, para abrir em 1 clique.'],
    ][$tipo];
    [$plural, $desc, $intro] = $meta;
    $self = '/?p=tipo&tipo=' . $tipo;
    $cntSt = db()->prepare("SELECT COUNT(*) FROM items WHERE status='active' AND is_adult=0 AND kind = ?"); $cntSt->execute([$tipo]); $tipoCount = (int)$cntSt->fetchColumn();
    $introFull = 'Um ' . $intro . ' São ' . $tipoCount . ' ' . ($tipoCount === 1 ? 'item ativo' : 'itens ativos') . ' deste tipo no site.';
    $schemas = [seo_breadcrumb(['/' => 'Início', $self => $plural]),
        ['@context' => 'https://schema.org', '@type' => 'CollectionPage', 'name' => $plural . ' | AcheLinks Grupos Telegram', 'description' => $desc, 'url' => site_url($self), 'isPartOf' => ['@type' => 'WebSite', 'name' => (string)cfg()['site_name'], 'url' => site_url('/')]],
        ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => [
            ['@type' => 'Question', 'name' => 'Como entrar em um ' . ($tipo === 'grupo' ? 'grupo' : ($tipo === 'canal' ? 'canal' : 'bot')) . ' do Telegram desta página?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Escolha um item da lista e toque no botão de ação: você abre o link oficial do Telegram (t.me) e confirma por lá, em 1 clique.']],
            ['@type' => 'Question', 'name' => 'É grátis usar esta página?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Sim. Navegar, entrar em grupos, seguir canais e abrir bots pelos links desta página é grátis.']],
            ['@type' => 'Question', 'name' => 'Como divulgo o meu?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Crie sua conta, cole o link t.me, escolha a categoria e publique grátis. Seu item aparece nesta página, nas categorias e na busca do site.']],
        ]]];
    head($plural . ': encontre os melhores por categoria | ' . cfg()['site_name'], $desc, $self, $schemas);
    echo '<h1>' . e($plural) . '</h1>';
    echo '<p class="cat-intro">' . e($introFull) . '</p>';
    $top = fetch_items(['is_adult = 0', 'kind = ' . db()->quote($tipo)], 'clicks DESC, views DESC', 24);
    echo '<section><h2>Em alta</h2>' . ($top ? '<div class="grid">' . implode('', array_map(fn($i) => card($i, item_is_premium($i)), $top)) . '</div>' : '<p>Ainda não há itens deste tipo. <a href="/?p=divulgar">Seja o primeiro a divulgar</a>.</p>') . '</section>';
    $recent = fetch_items(['is_adult = 0', 'kind = ' . db()->quote($tipo)], 'created_at DESC, id DESC', 24);
    if ($recent) echo '<section><h2>Adicionados recentemente</h2><div class="grid">' . implode('', array_map(fn($i) => card($i, item_is_premium($i)), $recent)) . '</div></section>';
    echo '<section class="how"><h2>' . e($plural) . ' por categoria</h2><p>';
    foreach (categories() as $oc) { if ($oc === 'Adulto 18+') continue; echo '<a href="/?p=categoria&amp;slug=' . slugify($oc) . '&amp;tipo=' . $tipo . '">' . e($plural) . ' de ' . e($oc) . '</a> · '; }
    echo '</p></section>';
    echo '<section class="faq"><h2>Perguntas frequentes</h2>'
        . '<details><summary>Como entrar em um item desta página?</summary><p>Escolha um item da lista e toque no botão de ação: você abre o link oficial do Telegram (t.me) e confirma por lá, em 1 clique.</p></details>'
        . '<details><summary>É grátis usar esta página?</summary><p>Sim. Navegar, entrar em grupos, seguir canais e abrir bots pelos links desta página é grátis.</p></details>'
        . '<details><summary>Como divulgo o meu?</summary><p>Crie sua conta, cole o link t.me, escolha a categoria e publique grátis. Seu item aparece nesta página, nas categorias e na busca do site.</p></details></section>';
    echo '<section class="how"><h2>Ver também</h2><p>';
    foreach (['grupo' => 'Grupos do Telegram', 'canal' => 'Canais do Telegram', 'bot' => 'Bots do Telegram'] as $k2 => $l2) { if ($k2 !== $tipo) echo '<a href="/?p=tipo&amp;tipo=' . $k2 . '">' . $l2 . '</a> · '; }
    echo '<a href="/">Todos os grupos, canais e bots do Telegram</a></p></section>';
    foot(); exit;
}

/* ================= ITEM ================= */
if ($p === 'item') {
    $id = (int)($_GET['id'] ?? 0);
    $st = db()->prepare("SELECT * FROM items WHERE id = ? AND status = 'active'");
    $st->execute([$id]); $it = $st->fetch(PDO::FETCH_ASSOC);
    if (!$it) { http_response_code(404); head('Página não encontrada', 'Item não encontrado.'); echo '<h1>Página não encontrada</h1>'; foot(); exit; }
    db()->prepare("UPDATE items SET views = views + 1 WHERE id = ?")->execute([$id]);
    $liked = $saved = false;
    if ($user) {
        $st = db()->prepare("SELECT 1 FROM likes WHERE user_id = ? AND item_id = ?"); $st->execute([(int)$user['id'], $id]); $liked = (bool)$st->fetchColumn();
        $st = db()->prepare("SELECT 1 FROM favorites WHERE user_id = ? AND item_id = ?"); $st->execute([(int)$user['id'], $id]); $saved = (bool)$st->fetchColumn();
    }
    $st = db()->prepare("SELECT COUNT(*) FROM likes WHERE item_id = ?"); $st->execute([$id]); $likeCount = (int)$st->fetchColumn();
    $itemSchemas = [seo_breadcrumb(['/' => 'Início', '/?p=categoria&slug=' . slugify((string)$it['category']) => (string)$it['category'], '/?p=item&id=' . $id => (string)$it['title']]),
        ['@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => (string)$it['title'] . ' — ' . kind_label((string)$it['kind']) . ' do Telegram', 'description' => seo_item_desc($it), 'url' => site_url('/?p=item&id=' . $id), 'isPartOf' => ['@type' => 'WebSite', 'name' => (string)cfg()['site_name'], 'url' => site_url('/')]]];
    head((string)$it['title'] . ' — ' . kind_label((string)$it['kind']) . ' do Telegram | ' . (string)$it['category'], seo_item_desc($it), '/?p=item&id=' . $id, $itemSchemas, (string)($it['image_url'] ?: ''));
    echo '<article class="item-page">';
    if (item_is_premium($it)) echo '<span class="badge-premium">PREMIUM</span>';
    echo '<img class="avatar big" src="' . e((string)($it['image_url'] ?: '/assets/logo-achelinks-icone-grupos-telegram.png')) . '" alt="' . e((string)$it['title']) . '" width="120" height="120" decoding="async" onerror="this.src=\'/assets/logo-achelinks-icone-grupos-telegram.png\'">';
    echo '<h1>' . e((string)$it['title']) . '</h1><p class="meta"><span class="kind">' . kind_label((string)$it['kind']) . '</span> · <a href="/?p=categoria&amp;slug=' . slugify((string)$it['category']) . '">' . e((string)$it['category']) . '</a></p>';
    echo '<p>' . nl2br(e((string)($it['description'] ?? ''))) . '</p>';
    echo '<p class="stats">' . eye_svg() . (int)$it['views'] . ' visualizações · ' . (int)$it['clicks'] . ' cliques para entrar · Link ' . ($it['link_ok'] ? 'funcionando' : 'em verificação') . '</p>';
    echo '<a class="btn-enter big" href="/?p=ir&amp;id=' . $id . '" rel="nofollow">' . kind_action((string)$it['kind']) . '</a>';
    if ($user) {
        echo '<div class="actions"><form method="post" action="/?p=curtir"><input type="hidden" name="id" value="' . $id . '"><button>' . ($liked ? '❤ Curtido' : '🤍 Curtir') . ' (' . $likeCount . ')</button></form>';
        echo '<form method="post" action="/?p=salvar"><input type="hidden" name="id" value="' . $id . '"><button>' . ($saved ? '★ Salvo' : '☆ Salvar') . '</button></form></div>';
    } else {
        echo '<p class="actions"><a href="/?p=entrar">Entre</a> para curtir e salvar · ' . $likeCount . ' curtidas</p>';
    }
    echo '<form class="report" method="post" action="/?p=denunciar"><input type="hidden" name="id" value="' . $id . '"><button>Este link não funciona</button></form>';
    echo '<h2>Sobre este ' . strtolower(kind_label((string)$it['kind'])) . ' do Telegram</h2><p>' . e((string)$it['title']) . ' é um ' . strtolower(kind_label((string)$it['kind'])) . ' do Telegram da categoria <a href="/?p=categoria&amp;slug=' . slugify((string)$it['category']) . '">' . e((string)$it['category']) . '</a>. Para participar, toque no botão acima e confirme pelo link oficial do Telegram (t.me). Confira também o <a href="/?p=ranking">ranking dos itens mais acessados</a> e outros itens de ' . e((string)$it['category']) . ' abaixo.</p>';
    echo '<p><a href="/?p=divulgar">Divulgue também o seu grupo, canal ou bot — é grátis</a></p></article>';
    $rel = fetch_items(['is_adult = ' . (int)$it['is_adult'], 'category = ' . db()->quote((string)$it['category']), 'id != ' . $id], "(premium_until > datetime('now')) DESC, clicks DESC", 4);
    if ($rel) echo '<section><h2>Relacionados</h2><div class="grid">' . implode('', array_map(fn($i) => card($i, item_is_premium($i)), $rel)) . '</div></section>';
    foot(); exit;
}
if ($p === 'ir') {
    $id = (int)($_GET['id'] ?? 0);
    $st = db()->prepare("SELECT tg_url FROM items WHERE id = ? AND status = 'active'");
    $st->execute([$id]); $url = $st->fetchColumn();
    if ($url) { db()->prepare("UPDATE items SET clicks = clicks + 1 WHERE id = ?")->execute([$id]); header('Location: ' . $url); exit; }
    http_response_code(404); echo 'Não encontrado'; exit;
}
if (in_array($p, ['curtir', 'salvar', 'denunciar'], true) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if ($p === 'denunciar') {
        $st = db()->prepare("SELECT tg_url FROM items WHERE id = ?"); $st->execute([$id]); $u = $st->fetchColumn();
        $ok = 0;
        if ($u) { $h = @get_headers((string)$u); $ok = ($h && !str_contains($h[0] ?? '', '404')) ? 1 : 0; }
        db()->prepare("INSERT INTO reports (item_id, reason) VALUES (?, 'link')")->execute([$id]);
        if (!$ok) db()->prepare("UPDATE items SET link_ok = 0 WHERE id = ?")->execute([$id]);
    } elseif ($user) {
        $table = $p === 'curtir' ? 'likes' : 'favorites';
        $st = db()->prepare("SELECT 1 FROM $table WHERE user_id = ? AND item_id = ?"); $st->execute([(int)$user['id'], $id]);
        if ($st->fetchColumn()) db()->prepare("DELETE FROM $table WHERE user_id = ? AND item_id = ?")->execute([(int)$user['id'], $id]);
        else db()->prepare("INSERT INTO $table (user_id, item_id) VALUES (?, ?)")->execute([(int)$user['id'], $id]);
    }
    header('Location: /?p=item&id=' . $id); exit;
}

/* ================= RANKING ================= */
if ($p === 'ranking') {
    header('Cache-Control: no-store');
    $tipo = in_array($_GET['tipo'] ?? '', ['grupo', 'canal', 'bot'], true) ? (string)$_GET['tipo'] : '';
    head('Ranking de Grupos do Telegram: os mais acessados hoje | ' . cfg()['site_name'], 'Veja o ranking dos grupos, canais e bots do Telegram com mais cliques e visualizações, atualizado em tempo real. Descubra o que está em alta e entre em 1 clique.', '/?p=ranking', [seo_breadcrumb(['/' => 'Início', '/?p=ranking' => 'Ranking'])]);
    echo '<h1>Ranking</h1><p>Ordenado pelos cliques reais em entrar, ao vivo.</p>' . type_filter_row($tipo);
    $where = ['is_adult = 0']; if ($tipo) $where[] = 'kind = ' . db()->quote($tipo);
    $rows = fetch_items($where, 'clicks DESC, views DESC', 50);
    if ($rows) {
        $pod = array_slice($rows, 0, 3); $rest = array_slice($rows, 3);
        if (count($pod) === 3) {
            $medals = ['🥇', '🥈', '🥉']; $order = [1, 0, 2];
            echo '<div class="podium">';
            foreach ($order as $pi) {
                $it = $pod[$pi];
                echo '<div class="pod-card' . ($pi === 0 ? ' first' : '') . '"><span class="pod-medal">' . $medals[$pi] . '</span><img src="' . e((string)($it['image_url'] ?: '/assets/logo-achelinks-icone-grupos-telegram.png')) . '" alt="' . e((string)$it['title']) . '" width="80" height="80" loading="lazy" decoding="async" onerror="this.src=\'/assets/logo-achelinks-icone-grupos-telegram.png\'"><p class="pod-name">' . e((string)$it['title']) . '</p><span class="pod-clicks">' . (int)$it['clicks'] . ' cliques</span><a class="btn-join" href="/?p=ir&amp;id=' . (int)$it['id'] . '" rel="nofollow">' . kind_btn((string)$it['kind']) . '</a></div>';
            }
            echo '</div>';
            $rows = $rest; $basePos = 3;
        } else { $basePos = 0; }
        echo '<ol class="ranking">';
        foreach ($rows as $i => $it) {
            echo '<li><span class="pos">' . (($basePos ?? 0) + $i + 1) . 'º</span><img src="' . e((string)($it['image_url'] ?: '/assets/logo-achelinks-icone-grupos-telegram.png')) . '" alt="' . e((string)$it['title']) . '" width="44" height="44" loading="lazy" decoding="async" onerror="this.src=\'/assets/logo-achelinks-icone-grupos-telegram.png\'"><a href="' . item_url($it) . '">' . e((string)$it['title']) . '</a><span class="kind">' . kind_label((string)$it['kind']) . '</span><span>' . (int)$it['clicks'] . ' cliques</span><a class="btn-join" href="/?p=ir&amp;id=' . (int)$it['id'] . '" rel="nofollow">' . kind_btn((string)$it['kind']) . '</a></li>';
        }
        echo '</ol>';
    } else echo '<p>Ainda não há itens no ranking.</p>';
    foot(); exit;
}

/* ================= CONTA ================= */
if ($p === 'cadastro') {
    $err = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim((string)($_POST['name'] ?? '')); $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $pass = (string)($_POST['pass'] ?? '');
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) $err = 'Confira nome, e-mail válido e senha com 6+ caracteres.';
        else {
            $st = db()->prepare("SELECT 1 FROM users WHERE email = ?"); $st->execute([$email]);
            if ($st->fetchColumn()) $err = 'Este e-mail já tem conta. Faça login.';
            else {
                $refBy = null;
                $refCode = preg_replace('/[^A-Za-z0-9]/', '', (string)($_COOKIE['tg_ref'] ?? ''));
                if ($refCode !== '') { $st = db()->prepare("SELECT id FROM users WHERE ref_code = ?"); $st->execute([$refCode]); $refBy = $st->fetchColumn() ?: null; }
                $isOwner = $email === strtolower((string)cfg()['owner_email']) ? 1 : 0;
                db()->prepare("INSERT INTO users (name, email, pass_hash, is_owner, ref_code, referred_by, device_hash) VALUES (?, ?, ?, ?, ?, ?, ?)")
                    ->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT), $isOwner, bin2hex(random_bytes(4)), $refBy, device_hash()]);
                login_user((int)db()->lastInsertId(), true);
                header('Location: /?p=painel'); exit;
            }
        }
    }
    head('Criar conta — ' . cfg()['site_name'], 'Crie sua conta para divulgar grupos, canais e bots do Telegram.');
    echo '<h1>Criar conta</h1>' . ($err ? '<p class="err">' . e($err) . '</p>' : '');
    echo '<form class="form" method="post"><label>Nome<input name="name" required></label><label>E-mail<input type="email" name="email" required></label><label>Senha<input type="password" name="pass" required minlength="6"></label><button class="btn-enter">Criar conta grátis</button></form><p>Já tem conta? <a href="/?p=entrar">Entrar</a></p>';
    foot(); exit;
}
if ($p === 'entrar') {
    $err = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = strtolower(trim((string)($_POST['email'] ?? ''))); $pass = (string)($_POST['pass'] ?? '');
        $st = db()->prepare("SELECT COUNT(*) FROM login_attempts WHERE (email = ? OR ip_hash = ?) AND created_at > datetime('now', '-15 minutes')");
        $st->execute([$email, ip_hash()]);
        if ((int)$st->fetchColumn() >= 8) $err = 'Muitas tentativas. Aguarde 15 minutos e tente de novo.';
        else {
            $st = db()->prepare("SELECT * FROM users WHERE email = ?"); $st->execute([$email]); $u = $st->fetch(PDO::FETCH_ASSOC);
            if ($u && password_verify($pass, (string)$u['pass_hash'])) { login_user((int)$u['id'], !empty($_POST['remember'])); header('Location: /?p=painel'); exit; }
            db()->prepare("INSERT INTO login_attempts (email, ip_hash) VALUES (?, ?)")->execute([$email, ip_hash()]);
            $err = 'E-mail ou senha incorretos.';
        }
    }
    head('Entrar — ' . cfg()['site_name'], 'Entre na sua conta.');
    echo '<h1>Entrar</h1>' . ($err ? '<p class="err">' . e($err) . '</p>' : '');
    echo '<form class="form" method="post"><label>E-mail<input type="email" name="email" required></label><label>Senha<input type="password" name="pass" required></label><label class="check"><input type="checkbox" name="remember" checked> Manter conectado</label><button class="btn-enter">Entrar</button></form><p><a href="/?p=recuperar">Esqueci minha senha</a> · <a href="/?p=cadastro">Criar conta</a></p>';
    foot(); exit;
}
if ($p === 'sair') { logout_user(); header('Location: /'); exit; }
if ($p === 'recuperar') {
    $msg = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $code = trim((string)($_POST['code'] ?? '')); $new = (string)($_POST['newpass'] ?? '');
        $st = db()->prepare("SELECT * FROM users WHERE email = ?"); $st->execute([$email]); $u = $st->fetch(PDO::FETCH_ASSOC);
        if ($u && $code === '' && $new === '') {
            $raw = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            db()->prepare("INSERT INTO reset_codes (user_id, code_hash, expires_at) VALUES (?, ?, datetime('now', '+30 minutes'))")
                ->execute([(int)$u['id'], hash('sha256', $raw)]);
            $msg = 'Seu código de recuperação é: <strong>' . $raw . '</strong> (vale 30 minutos). Digite ele abaixo com a nova senha.';
        } elseif ($u && $code !== '' && strlen($new) >= 6) {
            $st = db()->prepare("SELECT id FROM reset_codes WHERE user_id = ? AND code_hash = ? AND used = 0 AND expires_at > datetime('now') ORDER BY id DESC LIMIT 1");
            $st->execute([(int)$u['id'], hash('sha256', $code)]); $rc = $st->fetchColumn();
            if ($rc) {
                db()->prepare("UPDATE reset_codes SET used = 1 WHERE id = ?")->execute([(int)$rc]);
                db()->prepare("UPDATE users SET pass_hash = ? WHERE id = ?")->execute([password_hash($new, PASSWORD_DEFAULT), (int)$u['id']]);
                db()->prepare("DELETE FROM remember_tokens WHERE user_id = ?")->execute([(int)$u['id']]);
                $msg = 'Senha trocada. <a href="/?p=entrar">Entrar</a>';
            } else $msg = 'Código inválido ou vencido.';
        } else $msg = 'Confira os dados e tente de novo.';
    }
    head('Recuperar senha — ' . cfg()['site_name'], 'Recupere sua senha com um código único, sem depender de e-mail.');
    echo '<h1>Recuperar senha</h1><p>O código aparece aqui mesmo nesta tela, sem depender de e-mail.</p>' . ($msg ? '<p class="ok">' . $msg . '</p>' : '');
    echo '<form class="form" method="post"><label>E-mail da conta<input type="email" name="email" required></label><button class="btn-ghost">Gerar meu código</button></form>';
    echo '<form class="form" method="post"><label>E-mail da conta<input type="email" name="email" required></label><label>Código de 6 dígitos<input name="code" inputmode="numeric"></label><label>Nova senha<input type="password" name="newpass" minlength="6"></label><button class="btn-enter">Trocar a senha</button></form>';
    foot(); exit;
}

/* ================= DIVULGAR ================= */
if ($p === 'divulgar') {
    if (!$user) { header('Location: /?p=cadastro'); exit; }
    $err = ''; $preview = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $parsed = parse_tg_link((string)($_POST['tg_url'] ?? ''));
        if (!$parsed) $err = 'Cole um link válido do Telegram (t.me/…).';
        elseif (empty($_POST['confirm'])) {
            if ($parsed['username']) $preview = fetch_tg_preview((string)$parsed['username']);
            if ($parsed['username'] && !$preview) $err = 'Não consegui ler esse link público do Telegram. Confira se ele está público e tente de novo.';
            if (!$preview) $preview = ['title' => '', 'description' => '', 'image' => '', 'kind' => 'grupo'];
            $preview['url'] = $parsed['url']; $preview['username'] = $parsed['username'];
        } else {
            $title = trim((string)($_POST['title'] ?? '')); $desc = trim((string)($_POST['description'] ?? ''));
            $cat = (string)($_POST['category'] ?? ''); $kind = in_array($_POST['kind'] ?? '', ['grupo', 'canal', 'bot'], true) ? (string)$_POST['kind'] : 'grupo';
            $blocked = blocked_reason($title . ' ' . $desc);
            if ($title === '' || !in_array($cat, categories(), true)) $err = 'Confira o nome e a categoria.';
            elseif ($blocked) $err = $blocked;
            else {
                $st = db()->prepare("SELECT 1 FROM items WHERE tg_url = ? AND status = 'active'"); $st->execute([$parsed['url']]);
                if ($st->fetchColumn()) $err = 'Este link já está divulgado aqui.';
                else {
                    db()->prepare("INSERT INTO items (user_id, kind, title, description, image_url, tg_url, tg_username, category, is_adult) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)")
                        ->execute([(int)$user['id'], $kind, $title, $desc, trim((string)($_POST['image_url'] ?? '')) ?: null, $parsed['url'], $parsed['username'], $cat, $cat === 'Adulto 18+' ? 1 : 0]);
                    $newId = (int)db()->lastInsertId();
                    maybe_reward_referral($user);
                    header('Location: /?p=item&id=' . $newId); exit;
                }
            }
        }
    }
    head('Divulgar — ' . cfg()['site_name'], 'Divulgue grátis seu grupo, canal ou bot do Telegram.');
    echo '<h1>Divulgar grupo, canal ou bot</h1><p>Cole o link do Telegram: nome, foto e descrição são puxados automaticamente.</p>' . ($err ? '<p class="err">' . e($err) . '</p>' : '');
    if ($preview) {
        echo '<form class="form" method="post"><input type="hidden" name="tg_url" value="' . e((string)$preview['url']) . '"><input type="hidden" name="confirm" value="1"><input type="hidden" name="image_url" value="' . e((string)$preview['image']) . '">';
        if ($preview['image']) echo '<img class="avatar big" src="' . e((string)$preview['image']) . '" alt="" width="120" height="120">';
        echo '<label>Nome<input name="title" required value="' . e((string)$preview['title']) . '"></label>';
        echo '<label>Descrição<textarea name="description" rows="4">' . e((string)$preview['description']) . '</textarea></label>';
        echo '<label>Tipo<select name="kind">';
        foreach (['grupo', 'canal', 'bot'] as $k) echo '<option value="' . $k . '"' . ($preview['kind'] === $k ? ' selected' : '') . '>' . kind_label($k) . '</option>';
        echo '</select></label><label>Categoria<select name="category">';
        foreach (categories() as $c) echo '<option>' . e($c) . '</option>';
        echo '</select></label><button class="btn-enter">Publicar grátis</button></form>';
    } else {
        echo '<form class="form" method="post"><label>Link do Telegram (t.me/…)<input name="tg_url" required placeholder="https://t.me/seugrupo"></label><button class="btn-enter">Continuar</button></form>';
    }
    foot(); exit;
}

/* ================= PAINEL ================= */
if ($p === 'painel') {
    if (!$user) { header('Location: /?p=entrar'); exit; }
    head('Meu Painel — ' . cfg()['site_name'], 'Gerencie seus grupos, canais e bots.');
    echo '<h1>Meu Painel</h1><p>Olá, ' . e((string)$user['name']) . '. Saldo de impulsos é por item: cada cartão mostra o saldo daquele item.</p>';
    $st = db()->prepare("SELECT * FROM items WHERE user_id = ? ORDER BY created_at DESC"); $st->execute([(int)$user['id']]);
    $mine = $st->fetchAll(PDO::FETCH_ASSOC);
    $refHours = (int)(setting('refcredit_' . (int)$user['id'], '0'));
    if ($refHours > 0) echo '<p class="ok">Você tem ' . $refHours . 'h de Premium de presente do Compartilhe e ganhe — use no botão Usar meu saldo de um item.</p>';
    if (!$mine) echo '<p>Você ainda não divulgou nada. <a href="/?p=divulgar">Divulgar agora</a></p>';
    foreach ($mine as $it) {
        $st = db()->prepare("SELECT COUNT(*) FROM items WHERE status='active' AND clicks > ?"); $st->execute([(int)$it['clicks']]);
        $pos = (int)$st->fetchColumn() + 1;
        echo '<article class="card panel-card">';
        if (item_is_premium($it)) echo '<span class="badge-premium">PREMIUM</span>';
        echo '<a class="card-main" href="' . item_url($it) . '"><img class="avatar" src="' . e((string)($it['image_url'] ?: '/assets/logo-achelinks-icone-grupos-telegram.png')) . '" alt="" width="72" height="72" loading="lazy"><h3>' . e((string)$it['title']) . '</h3>';
        echo '<p class="meta">' . kind_label((string)$it['kind']) . ' · 👁 ' . (int)$it['views'] . ' · ' . (int)$it['clicks'] . ' cliques · #' . $pos . ' no ranking</p>';
        echo '<p class="meta">Saldo deste item: <strong>' . (int)$it['impulse_balance'] . ' impulso(s)</strong> (1 impulso = 12h Premium)</p></a>';
        echo '<div class="card-foot"><a class="btn-ghost" href="/?p=planos&amp;item=' . (int)$it['id'] . '">Comprar impulsos</a>';
        echo '<button class="btn-enter" onclick="openUseBalance(' . (int)$it['id'] . ',' . (int)$it['impulse_balance'] . ',' . $refHours . ')">Usar meu saldo</button>';
        echo '<form method="post" action="/?p=excluir-item" onsubmit="return confirm(\'Excluir este item?\')"><input type="hidden" name="id" value="' . (int)$it['id'] . '"><button class="btn-danger">Excluir</button></form></div></article>';
    }
    echo '<div id="useBalance" class="modal" hidden><div class="modal-card"><h3>Usar meu saldo</h3><p id="ubInfo"></p><label>Quantos impulsos aplicar neste item?<input type="number" id="ubQty" min="1" value="1"></label><p id="ubResult"></p><div class="row"><button class="btn-enter" onclick="applyBalance()">Aplicar</button><button class="btn-ghost" onclick="document.getElementById(\'useBalance\').hidden=true">Cancelar</button></div></div></div>';
    echo '<script>var ubItem=0,ubBal=0,ubRef=0;function openUseBalance(id,bal,ref){ubItem=id;ubBal=bal;ubRef=ref;document.getElementById("ubInfo").textContent="Saldo deste item: "+bal+" impulso(s) de 12h"+(ref>0?" + "+ref+"h de presente":"");document.getElementById("useBalance").hidden=false;}'
        . 'function applyBalance(){var q=parseInt(document.getElementById("ubQty").value||"1",10);var fd=new FormData();fd.append("id",ubItem);fd.append("qty",q);fetch("/?p=usar-saldo",{method:"POST",body:fd}).then(r=>r.json()).then(j=>{document.getElementById("ubResult").textContent=j.msg||"";if(j.ok)setTimeout(()=>location.reload(),900);});}</script>';
    $st = db()->prepare("SELECT i.* FROM items i JOIN favorites f ON f.item_id = i.id WHERE f.user_id = ? AND i.status='active'"); $st->execute([(int)$user['id']]);
    $favs = $st->fetchAll(PDO::FETCH_ASSOC);
    if ($favs) echo '<section><h2>Meus salvos</h2><div class="grid">' . implode('', array_map(fn($i) => card($i), $favs)) . '</div></section>';
    foot(); exit;
}
if ($p === 'excluir-item' && $_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
    db()->prepare("UPDATE items SET status = 'deleted' WHERE id = ? AND user_id = ?")->execute([(int)($_POST['id'] ?? 0), (int)$user['id']]);
    header('Location: /?p=painel'); exit;
}
if ($p === 'usar-saldo' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    if (!$user) { echo json_encode(['ok' => false, 'msg' => 'Entre na sua conta.']); exit; }
    $id = (int)($_POST['id'] ?? 0); $qty = max(1, (int)($_POST['qty'] ?? 1));
    $st = db()->prepare("SELECT * FROM items WHERE id = ? AND user_id = ?"); $st->execute([$id, (int)$user['id']]); $it = $st->fetch(PDO::FETCH_ASSOC);
    if (!$it) { echo json_encode(['ok' => false, 'msg' => 'Item não encontrado.']); exit; }
    $refHours = (int)(setting('refcredit_' . (int)$user['id'], '0'));
    $useRef = 0;
    if ((int)$it['impulse_balance'] < $qty && $refHours > 0) { $useRef = min($refHours, $qty * 12); }
    $fromBalance = min((int)$it['impulse_balance'], $qty);
    $hours = $fromBalance * 12 + $useRef;
    if ($hours <= 0) { echo json_encode(['ok' => false, 'msg' => 'Sem saldo neste item. Compre impulsos para destacar.']); exit; }
    $base = item_is_premium($it) ? strtotime((string)$it['premium_until']) : time();
    db()->prepare("UPDATE items SET impulse_balance = impulse_balance - ?, premium_until = ? WHERE id = ?")
        ->execute([$fromBalance, date('Y-m-d H:i:s', $base + $hours * 3600), $id]);
    if ($useRef > 0) set_setting('refcredit_' . (int)$user['id'], (string)($refHours - $useRef));
    echo json_encode(['ok' => true, 'msg' => 'Premium ativado por ' . $hours . 'h neste item.']); exit;
}

/* ================= PLANOS E CHECKOUT PIX ================= */
if ($p === 'planos') {
    $eng = price_engine();
    $itemId = (int)($_GET['item'] ?? 0);
    head('Planos de destaque — ' . cfg()['site_name'], 'Destaque seu grupo, canal ou bot do Telegram com impulsos Premium pagos por Pix aqui no site.', '/?p=planos');
    echo '<h1>Impulsos Premium</h1><p>Benefícios primeiro: seu item no carrossel Premium da inicial, no topo da categoria, da busca e dos relacionados, com o selo PREMIUM. 1 impulso = 12 horas de destaque, e o saldo fica guardado por item, sem perder.</p>';
    if ($user) {
        $st = db()->prepare("SELECT id, title FROM items WHERE user_id = ? AND status = 'active' ORDER BY created_at DESC");
        $st->execute([(int)$user['id']]);
        $mine = $st->fetchAll(PDO::FETCH_ASSOC);
        if ($mine) {
            echo '<p class="meta">A compra é amarrada a um item seu — escolha qual vai receber os impulsos:</p><p>';
            foreach ($mine as $mi) echo '<a class="type-chip' . ((int)$mi['id'] === $itemId ? ' on' : '') . '" href="/?p=planos&amp;item=' . (int)$mi['id'] . '">' . e((string)$mi['title']) . '</a> ';
            echo '</p>';
            if (!$itemId) echo '<p class="err">Escolha um item acima antes de pagar: sem item escolhido, o checkout não gera Pix.</p>';
        }
    }
    echo '<div class="grid packs">';
    foreach ($eng['packs'] as $pk) {
        echo '<article class="card pack"><h3>' . $pk['impulses'] . ' impulsos</h3><p>' . $pk['hours'] . 'h de Premium (' . round($pk['hours'] / 24, 1) . ' dias)</p>';
        if ($pk['discount'] > 0) echo '<p class="old">De ' . money($pk['gross']) . ' · Economize ' . rtrim(rtrim(number_format($pk['discount'], 1, ',', '.'), '0'), ',') . '%</p>';
        echo '<p class="price">' . money($pk['price']) . '</p><p class="meta">' . money($pk['price'] / $pk['impulses']) . ' por impulso</p>';
        echo '<form method="post" action="/?p=checkout"><input type="hidden" name="impulses" value="' . $pk['impulses'] . '"><input type="hidden" name="item" value="' . $itemId . '"><button class="btn-enter">Continuar para o pagamento</button></form></article>';
    }
    echo '</div>';
    echo '<article class="card pack custom"><h3>Monte seu pacote</h3><p>Monte do seu jeito, a partir de ' . money($eng['custom_unit']) . ' por impulso de 12h. Nos pacotes prontos acima cada impulso sai mais barato.</p>';
    echo '<button class="btn-enter" onclick="document.getElementById(\'monteModal\').hidden=false">Montar pacote agora</button></article>';
    echo '<div id="monteModal" class="modal" hidden><div class="modal-card"><h3>Monte seu pacote</h3><form method="post" action="/?p=checkout"><input type="hidden" name="custom" value="1"><input type="hidden" name="item" value="' . $itemId . '"><input type="range" name="impulses" min="1" max="60" step="1" value="4" oninput="document.getElementById(\'cpOut\').textContent=this.value+\' impulsos = \'+(this.value*12)+\'h (\'+(this.value*12/24)+\' dias) = \' + (this.value*' . $eng['custom_unit'] . ').toFixed(2).replace(\'.\',\',\')"><p id="cpOut">4 impulsos = 48h (2 dias) = ' . number_format($eng['custom_unit'] * 4, 2, ',', '.') . '</p><div class="row"><button class="btn-enter">Continuar para o pagamento</button><button type="button" class="btn-ghost" onclick="document.getElementById(\'monteModal\').hidden=true">Cancelar</button></div></form></div></div>';
    echo '<p class="meta">Pagamento por Pix aqui mesmo nesta página, com ativação automática assim que o pagamento confirma.</p>';
    foot(); exit;
}
if ($p === 'checkout' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$user) { header('Location: /?p=cadastro'); exit; }
    $impulses = max(1, min(60, (int)($_POST['impulses'] ?? 0)));
    $itemId = (int)($_POST['item'] ?? 0) ?: null;
    if ($itemId) {
        $st = db()->prepare("SELECT 1 FROM items WHERE id = ? AND user_id = ? AND status = 'active'");
        $st->execute([$itemId, (int)$user['id']]);
        if (!$st->fetchColumn()) $itemId = null;
    }
    if (!$itemId) {
        head('Pagamento — ' . cfg()['site_name'], 'Pagamento por Pix.');
        echo '<h1>Escolha o item primeiro</h1><p>A compra de impulsos é amarrada a um item seu (o saldo é por item). Escolha o item na <a href="/?p=planos">página de planos</a> ou no <a href="/?p=painel">Meu Painel</a> e tente de novo — nenhum Pix foi gerado.</p>';
        foot(); exit;
    }
    $eng = price_engine();
    $amount = null;
    foreach ($eng['packs'] as $pk) if ($pk['impulses'] === $impulses && empty($_POST['custom'])) $amount = $pk['price'];
    if ($amount === null) $amount = round($eng['custom_unit'] * $impulses, 2);
    $cpf = preg_replace('/\D/', '', (string)($_POST['cpf'] ?? ''));
    if (strlen($cpf) !== 11) {
        head('Pagamento — ' . cfg()['site_name'], 'Pagamento por Pix.');
        echo '<h1>Quase lá</h1><p>Para gerar o Pix, informe o CPF de quem paga (ele é exigido para emitir o Pix e não fica guardado).</p>';
        echo '<form class="form" method="post" action="/?p=checkout"><input type="hidden" name="impulses" value="' . $impulses . '"><input type="hidden" name="item" value="' . (int)$itemId . '">' . (!empty($_POST['custom']) ? '<input type="hidden" name="custom" value="1">' : '') . '<label>CPF de quem paga<input name="cpf" inputmode="numeric" required placeholder="000.000.000-00"></label><p>Total: <strong>' . money($amount) . '</strong> por ' . $impulses . ' impulso(s)</p><button class="btn-enter">Gerar o Pix</button></form>';
        foot(); exit;
    }
    db()->prepare("INSERT INTO orders (user_id, item_id, impulses, amount) VALUES (?, ?, ?, ?)")->execute([(int)$user['id'], $itemId, $impulses, $amount]);
    $orderId = (int)db()->lastInsertId();
    $token = (string)(cfg()['mp_access_token'] ?? '');
    $qr = $copy = ''; $errMsg = '';
    if ($token !== '') {
        $payload = json_encode(['transaction_amount' => $amount, 'description' => cfg()['site_name'] . ' - ' . $impulses . ' impulsos',
            'payment_method_id' => 'pix', 'external_reference' => 'order-' . $orderId,
            'notification_url' => site_url('/webhook.php'),
            'payer' => ['email' => $user['email'], 'identification' => ['type' => 'CPF', 'number' => $cpf]]]);
        $ch = curl_init('https://api.mercadopago.com/v1/payments');
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_POST => true, CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer ' . $token, 'X-Idempotency-Key: order-' . $orderId]]);
        $resp = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
        $data = json_decode((string)$resp, true);
        if ($code >= 200 && $code < 300 && !empty($data['id'])) {
            db()->prepare("UPDATE orders SET mp_payment_id = ? WHERE id = ?")->execute([(string)$data['id'], $orderId]);
            $qr = $data['point_of_interaction']['transaction_data']['qr_code_base64'] ?? '';
            $copy = $data['point_of_interaction']['transaction_data']['qr_code'] ?? '';
        } else { $errMsg = 'Não foi possível gerar o Pix agora. Tente de novo em instantes.'; set_setting('mp_last_error', substr((string)$resp, 0, 400)); }
    } else { $errMsg = 'Pagamento em configuração final. Volte em instantes.'; }
    head('Pague com Pix — ' . cfg()['site_name'], 'Pague com Pix sem sair do site.');
    echo '<h1>Pague com Pix</h1>';
    if ($errMsg) { echo '<p class="err">' . e($errMsg) . '</p>'; }
    else {
        echo '<p>Escaneie o QR Code ou copie o código. Vale por 30 minutos e o destaque ativa sozinho assim que o pagamento confirma.</p>';
        if ($qr) echo '<img class="qr" src="data:image/png;base64,' . e($qr) . '" alt="QR Code Pix" width="240" height="240">';
        echo '<label class="copybox">Pix copia e cola<textarea readonly rows="3" onclick="this.select()">' . e($copy) . '</textarea></label>';
        echo '<p id="payStatus">Aguardando pagamento…</p>';
        echo '<script>setInterval(function(){fetch("/?p=api-poll&id=' . $orderId . '").then(r=>r.json()).then(j=>{if(j.paid){document.getElementById("payStatus").textContent="Pagamento confirmado! Seus impulsos já estão no item.";}});},5000);</script>';
    }
    echo '<p><a href="/?p=painel">Voltar ao Meu Painel</a></p>';
    foot(); exit;
}
if ($p === 'api-poll') {
    header('Content-Type: application/json');
    if (!$user) { echo json_encode(['paid' => false]); exit; }
    $id = (int)($_GET['id'] ?? 0);
    $st = db()->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?"); $st->execute([$id, (int)$user['id']]); $o = $st->fetch(PDO::FETCH_ASSOC);
    if (!$o) { echo json_encode(['paid' => false]); exit; }
    if ($o['status'] !== 'paid' && !empty($o['mp_payment_id']) && (string)(cfg()['mp_access_token'] ?? '') !== '') {
        require __DIR__ . '/payments.php';
        mp_confirm_order((int)$o['id']);
        $st->execute([$id, (int)$user['id']]); $o = $st->fetch(PDO::FETCH_ASSOC);
    }
    echo json_encode(['paid' => $o && $o['status'] === 'paid']); exit;
}

/* ================= AFILIADOS ================= */
if ($p === 'afiliados') {
    if (!$user) { header('Location: /?p=cadastro'); exit; }
    $link = site_url('/?ref=' . $user['ref_code']);
    $hours = (int)setting('referral_hours', '1');
    head('Compartilhe e ganhe — ' . cfg()['site_name'], 'Convide e ganhe impulsos de Premium.');
    echo '<h1>Compartilhe e ganhe</h1><p>Quando alguém que você convidou publica o primeiro grupo, canal ou bot, <strong>você e a pessoa convidada ganham ' . $hours . 'h de Premium</strong> para usar nos itens de vocês.</p>';
    echo '<label class="copybox">Seu link de convite<textarea readonly rows="2" onclick="this.select()">' . e($link) . '</textarea></label>';
    echo '<p class="meta">Vale para pessoas de verdade, em aparelhos diferentes. Seu crédito atual: ' . (int)(setting('refcredit_' . (int)$user['id'], '0')) . 'h.</p>';
    foot(); exit;
}

/* ================= ADMIN (4 áreas) ================= */
if ($p === 'admin') {
    if (!is_owner($user)) { http_response_code(403); head('Acesso negado', 'Área restrita.'); echo '<h1>Acesso negado</h1><p>Esta área é só da conta do dono do site.</p>'; foot(); exit; }
    $area = (string)($_GET['area'] ?? 'geral');
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $act = (string)($_POST['act'] ?? '');
        if ($act === 'settings') {
            foreach (['master_price_12h', 'pack_discount_10', 'pack_discount_30', 'pack_discount_60', 'referral_hours', 'referral_monthly_cap'] as $k) {
                if (isset($_POST[$k])) set_setting($k, preg_replace('/[^0-9.]/', '', str_replace(',', '.', (string)$_POST[$k])));
            }
            set_setting('adult_enabled', !empty($_POST['adult_enabled']) ? '1' : '0');
        } elseif ($act === 'moderate') {
            $id = (int)($_POST['id'] ?? 0);
            if (($_POST['do'] ?? '') === 'approve') db()->prepare("UPDATE items SET status='active', link_ok=1 WHERE id=?")->execute([$id]);
            if (($_POST['do'] ?? '') === 'delete') db()->prepare("UPDATE items SET status='deleted' WHERE id=?")->execute([$id]);
        } elseif ($act === 'seed-delete' && trim((string)($_POST['command'] ?? '')) === 'apagar garimpados') {
            db()->prepare("UPDATE items SET status='deleted' WHERE is_seed=1")->execute();
        }
        header('Location: /?p=admin&area=' . urlencode($area)); exit;
    }
    head('Admin — ' . cfg()['site_name'], 'Painel administrativo.');
    echo '<h1>Painel administrativo</h1><nav class="admin-nav">';
    foreach (['geral' => 'Visão geral', 'operacao' => 'Operação', 'comercial' => 'Comercial', 'config' => 'Configurações'] as $k => $lbl) {
        echo '<a class="' . ($area === $k ? 'on' : '') . '" href="/?p=admin&amp;area=' . $k . '">' . $lbl . '</a>';
    }
    echo '</nav>';
    if ($area === 'geral') {
        $n = fn($sql) => (int)db()->query($sql)->fetchColumn();
        echo '<div class="grid"><article class="card"><h3>' . $n("SELECT COUNT(*) FROM items WHERE status='active'") . '</h3><p>itens no ar</p></article>';
        echo '<article class="card"><h3>' . $n("SELECT COUNT(*) FROM users") . '</h3><p>contas</p></article>';
        echo '<article class="card"><h3>' . $n("SELECT COALESCE(SUM(clicks),0) FROM items") . '</h3><p>cliques em entrar</p></article>';
        echo '<article class="card"><h3>' . $n("SELECT COUNT(*) FROM orders WHERE status='paid'") . '</h3><p>pedidos pagos</p></article></div>';
        echo '<p class="meta">Último erro de pagamento registrado: ' . e((string)setting('mp_last_error', 'nenhum')) . '</p>';
    } elseif ($area === 'operacao') {
        echo '<h2>Itens (moderação)</h2>';
        $rows = db()->query("SELECT * FROM items ORDER BY created_at DESC LIMIT 100")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $it) {
            echo '<article class="card"><h3>' . e((string)$it['title']) . '</h3><p class="meta">' . kind_label((string)$it['kind']) . ' · ' . e((string)$it['category']) . ' · ' . e((string)$it['status']) . ($it['is_seed'] ? ' · GARIMPADO' : '') . ' · ' . (int)$it['clicks'] . ' cliques</p>';
            echo '<form method="post"><input type="hidden" name="act" value="moderate"><input type="hidden" name="id" value="' . (int)$it['id'] . '"><button name="do" value="approve">Liberar/publicar</button> <button name="do" value="delete" class="btn-danger">Excluir</button></form></article>';
        }
        echo '<h2>Usuários</h2>';
        foreach (db()->query("SELECT name, email, created_at FROM users ORDER BY created_at DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC) as $u2) {
            echo '<p class="meta">' . e((string)$u2['name']) . ' · ' . e((string)$u2['email']) . ' · ' . e((string)$u2['created_at']) . '</p>';
        }
        echo '<h2>Apagar garimpados</h2><form method="post"><input type="hidden" name="act" value="seed-delete"><label>Digite o comando<input name="command" placeholder="apagar garimpados"></label><button class="btn-danger">Apagar garimpados</button></form>';
    } elseif ($area === 'comercial') {
        $eng = price_engine();
        echo '<h2>Motor de preço dos impulsos</h2><p>1 impulso = 12h de Premium. O valor-mestre abaixo move todos os pacotes na hora, no site e no checkout.</p>';
        echo '<form class="form" method="post"><input type="hidden" name="act" value="settings">';
        echo '<label>Valor-mestre das 12h (R$)<input name="master_price_12h" value="' . e((string)setting('master_price_12h')) . '"></label>';
        foreach ([10, 30, 60] as $n2) echo '<label>Desconto do pacote de ' . $n2 . ' (%)<input name="pack_discount_' . $n2 . '" value="' . e((string)setting('pack_discount_' . $n2)) . '"></label>';
        echo '<p class="meta">Monte seu pacote: cobra o valor-mestre cheio por impulso (sem acréscimo) — o desconto existe só nos pacotes prontos.</p>';
        echo '<p>Pacotes no ar agora: ' . implode(' · ', array_map(fn($pk) => $pk['impulses'] . ' imp. = ' . money($pk['price']), $eng['packs'])) . '</p>';
        echo '<button class="btn-enter">Salvar preços</button></form>';
        echo '<h2>Pedidos</h2>';
        foreach (db()->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC) as $o) {
            echo '<p class="meta">#' . (int)$o['id'] . ' · ' . (int)$o['impulses'] . ' impulsos · ' . money((float)$o['amount']) . ' · ' . e((string)$o['status']) . ' · ' . e((string)$o['created_at']) . '</p>';
        }
    } else {
        echo '<h2>Afiliados e área +18</h2><form class="form" method="post"><input type="hidden" name="act" value="settings">';
        echo '<label>Prêmio do Compartilhe e ganhe (horas pros dois)<input name="referral_hours" value="' . e((string)setting('referral_hours')) . '"></label>';
        echo '<label>Teto de prêmios por mês por pessoa<input name="referral_monthly_cap" value="' . e((string)setting('referral_monthly_cap')) . '"></label>';
        echo '<label class="check"><input type="checkbox" name="adult_enabled" ' . (setting('adult_enabled') === '1' ? 'checked' : '') . '> Área Adulto 18+ ligada</label>';
        echo '<button class="btn-enter">Salvar</button></form>';
        echo '<h2>Site</h2><p class="meta">Endereço (configuração única no servidor): ' . e(site_url('/')) . '<br>Conta do dono: ' . e((string)cfg()['owner_email']) . '<br>AdSense: SEM AdSense neste site (decisão do dono registrada na Central).<br>E-mail de envio: ' . e((string)(cfg()['mail_from'] ?? '')) . ' — a recuperação de senha é por código na própria tela e não depende de e-mail.</p>';
    }
    foot(); exit;
}

/* ================= PÁGINAS INSTITUCIONAIS ================= */
$static = [
    'sobre' => ['Sobre nós', '<p>O ' . e((string)cfg()['site_name']) . ' é um diretório de grupos, canais e bots do Telegram. Quem procura encontra por categoria — figurinhas, amizade, vagas, promoções, futebol, jogos e muito mais — e entra em 1 clique pelo link oficial do Telegram. Quem divulga publica grátis, fica no ar e pode destacar com impulsos Premium pagos por Pix aqui no site, com ativação automática.</p>'],
    'contato' => ['Contato', '<p>Fale com a gente pelo e-mail <strong>' . e((string)(cfg()['mail_from'] ?? '')) . '</strong>. Respondemos em dias úteis.</p>'],
    'termos' => ['Termos de Uso', '<p>Ao usar o site você concorda com estes termos. Os itens divulgados são de responsabilidade de quem os cadastra. São proibidos: apostas, pirataria, golpes, spam e qualquer conteúdo ilegal; conteúdo adulto só é aceito na área Adulto 18+. Destaques são vendidos em impulsos (1 impulso = 12 horas de Premium): o pagamento é feito por Pix nesta página, a ativação é automática após a confirmação e o saldo de impulsos fica vinculado ao item escolhido, sem expirar. Em caso de item removido por violação das regras, não há reembolso do período já exibido.</p>'],
    'privacidade' => ['Política de Privacidade', '<p>Coletamos só o necessário para o site funcionar: sua conta (nome e e-mail), os itens que você divulga e os contadores de visualização e cliques. O CPF informado no pagamento é usado só para emitir o Pix e não fica guardado. Tokens de "manter conectado" são guardados apenas como hash. Você pode pedir a exclusão da sua conta e dos seus dados pelo canal de Contato. Não vendemos seus dados.</p>'],
    'cookies' => ['Política de Cookies', '<p>Usamos cookies essenciais (login, segurança e fluxos do site), que ficam sempre ligados, e — só com o seu aceite — cookies de análise. Sua escolha fica lembrada por 1 ano.</p><p><button class="btn-ghost" onclick="reverCookies()">Rever minha escolha de cookies</button></p>'],
];
if (isset($static[$p])) {
    [$t, $html] = $static[$p];
    $staticDesc = ['sobre' => 'Conheça o AcheLinks Grupos Telegram: o diretório para encontrar grupos, canais e bots do Telegram por categoria e divulgar o seu grátis.', 'contato' => 'Entre em contato com o AcheLinks Grupos Telegram: dúvidas, parcerias e pedidos sobre grupos, canais e bots divulgados no site.', 'termos' => 'Termos de Uso do AcheLinks Grupos Telegram: regras para divulgar grupos, canais e bots, impulsos Premium e uso do diretório.', 'privacidade' => 'Política de Privacidade do AcheLinks Grupos Telegram: quais dados coletamos, como usamos e como pedir a exclusão da sua conta.', 'cookies' => 'Política de Cookies do AcheLinks Grupos Telegram: cookies essenciais e de análise, sua escolha e como rever o consentimento.'];
    head($t . ' — ' . cfg()['site_name'], $staticDesc[$p] ?? ($t . ' do ' . cfg()['site_name'] . '.'), '/?p=' . $p);
    echo '<h1>' . e($t) . '</h1>' . $html;
    foot(); exit;
}

http_response_code(404);
head('Página não encontrada — ' . cfg()['site_name'], 'Página não encontrada.');
echo '<h1>Página não encontrada</h1><p>Este endereço não existe. <a href="/">Voltar ao início</a></p>';
foot();
