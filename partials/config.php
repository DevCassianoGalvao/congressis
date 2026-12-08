<?php
// Dados de contato e links usados em todas as páginas do site institucional.
const SITE_URL      = 'https://congressis.com.br';
const SITE_EMAIL    = 'congressis.br@gmail.com';
const SITE_INSTA    = 'congressis_brasil';
const SITE_WA_GROUP = 'https://chat.whatsapp.com/CdQbWQYc9qs5hDwysBxfKf';

// Número do WhatsApp da equipe (DDI+DDD+número, só dígitos). Usado no botão "Seja um parceiro".
const SITE_WA_PHONE = '5522981112585';
const SITE_WA_MSG   = 'Quero ser parceiro do Congressis';
define('SITE_WA_PARTNER', SITE_WA_PHONE !== ''
    ? 'https://wa.me/' . SITE_WA_PHONE . '?text=' . rawurlencode(SITE_WA_MSG)
    : 'mailto:' . SITE_EMAIL . '?subject=' . rawurlencode('Parceria Congressis') . '&body=' . rawurlencode(SITE_WA_MSG));

// Ícone oficial do WhatsApp (o mesmo do botão flutuante).
function wa_icon(string $cls = ''): string {
    return '<svg class="' . $cls . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1-.3-.1-.5-.1-.7.1-.2.3-.8 1-.9 1.2-.2.2-.3.2-.6.1-.3-.1-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6l.4-.5c.2-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.1 2.9 1.2 3.1c.1.2 2.1 3.2 5.1 4.5.7.3 1.3.5 1.7.6.7.2 1.4.2 1.9.1.6-.1 1.8-.7 2-1.4.2-.7.2-1.3.2-1.4-.1-.1-.3-.2-.6-.3ZM12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2c-1.5 0-3-.4-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Z"/></svg>';
}

function asset(string $path): string {
    $file = __DIR__ . '/..' . $path;
    $v = is_file($file) ? substr(md5_file($file), 0, 8) : '1';
    return $path . '?v=' . $v;
}
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
