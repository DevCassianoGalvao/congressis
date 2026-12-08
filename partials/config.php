<?php
// Dados de contato e links usados em todas as páginas do site institucional.
const SITE_URL      = 'https://congressis.com.br';
const SITE_EMAIL    = 'congressis.br@gmail.com';
const SITE_INSTA    = 'congressis_brasil';
const SITE_WA_GROUP = 'https://chat.whatsapp.com/CdQbWQYc9qs5hDwysBxfKf';

function asset(string $path): string {
    $file = __DIR__ . '/..' . $path;
    $v = is_file($file) ? substr(md5_file($file), 0, 8) : '1';
    return $path . '?v=' . $v;
}
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
