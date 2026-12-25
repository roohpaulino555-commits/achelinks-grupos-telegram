<?php
// Arquivo de EXEMPLO. O config.php real vive SÓ no servidor (nunca no GitHub),
// criado na publicação com as credenciais do site.
return [
    'site_url'        => 'https://grupostelegram.achelinks.com.br',
    'site_name'       => 'AcheLinks Grupos Telegram',
    'owner_email'     => 'roohpaulino555@gmail.com',
    'db_path'         => __DIR__ . '/data/app.sqlite',
    'mp_access_token' => '', // credencial de pagamento: só no servidor
    'cron_key'        => '', // chave dos scripts internos: só no servidor
    'watch_key'       => '', // chave do vigia de inscritos: só no servidor
    'gsc_verification'=> '', // tag de verificação do Google Search Console
    'mail_from'       => 'no-reply@grupostelegram.achelinks.com.br',
];
