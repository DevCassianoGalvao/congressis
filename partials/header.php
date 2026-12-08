<?php
/**
 * Cabeçalho comum. Antes de incluir, defina:
 *   $page_title, $page_desc, $page_path ('/', '/lancamento/' ...),
 *   $page_og (imagem), $nav_active (id do item ativo), $hd_light (true = header claro desde o topo)
 */
require_once __DIR__ . '/config.php';
$page_title = $page_title ?? 'Congressis — Saúde integrativa, autocuidado e longevidade';
$page_desc  = $page_desc  ?? 'O Congressis é um movimento de educação, conexão e promoção da saúde que aproxima profissionais e comunidade.';
$page_path  = $page_path  ?? '/';
$page_og    = $page_og    ?? '/assets/img/pilares/serra.webp';
$nav_active = $nav_active ?? '';
$hd_light   = $hd_light   ?? false;
$is_home    = $page_path === '/';
$h = $is_home ? '' : '/'; // âncoras da home funcionam a partir das páginas internas

$nav = [
  'quem-somos'   => ['Quem somos', $h . '#quem-somos'],
  'para-quem'    => ['Para quem é', $h . '#para-quem'],
  'pilares'      => ['Pilares', $h . '#pilares'],
  'fundadoras'   => ['Fundadoras', $h . '#fundadoras'],
  'eventos'      => ['Eventos e experiências', $h . '#eventos'],
  'conhecimento' => ['Conhecimento', $h . '#conhecimento'],
  'parceiros'    => ['Parceiros', $h . '#parceiros'],
  'contato'      => ['Contato', $h . '#contato'],
];
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($page_desc) ?>">
<link rel="canonical" href="<?= SITE_URL . e($page_path) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Congressis">
<meta property="og:url" content="<?= SITE_URL . e($page_path) ?>">
<meta property="og:title" content="<?= e($page_title) ?>">
<meta property="og:description" content="<?= e($page_desc) ?>">
<meta property="og:image" content="<?= SITE_URL . e($page_og) ?>">
<meta property="og:locale" content="pt_BR">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#13251B">
<link rel="icon" type="image/png" href="/assets/brand/favicon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Work+Sans:wght@300;400;500;600&display=swap">
<link rel="stylesheet" href="<?= asset('/assets/css/site.css') ?>">
<?php if ($is_home): ?>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"Organization","name":"Congressis","url":"<?= SITE_URL ?>","logo":"<?= SITE_URL ?>/assets/brand/favicon.png","email":"<?= SITE_EMAIL ?>","sameAs":["https://www.instagram.com/<?= SITE_INSTA ?>"],"founder":[{"@type":"Person","name":"Adryelle Huber Puga"},{"@type":"Person","name":"Aretuza Pires dos Santos Lattanzi"}]}</script>
<?php endif; ?>
</head>
<body>
<a class="skip" href="#conteudo">Pular para o conteúdo</a>

<header class="hd<?= $hd_light ? ' hd--light is-solid' : '' ?>" id="hd">
  <div class="wrap">
    <a href="/" class="brand" aria-label="Congressis — página inicial">
      <img class="on-dark" src="/assets/brand/logo-horizontal-branca.webp" alt="Congressis" width="1088" height="432">
      <img class="on-light" src="/assets/brand/logo-horizontal-verde.webp" alt="Congressis" width="1168" height="468">
    </a>
    <nav class="nav" aria-label="Navegação principal">
      <?php foreach ($nav as $id => [$label, $href]): ?>
      <a href="<?= e($href) ?>"<?= $nav_active === $id ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="hd-cta">
      <a class="btn btn-gold" href="<?= SITE_WA_GROUP ?>" target="_blank" rel="noopener">Fazer parte</a>
      <button class="burger" id="burger" aria-label="Abrir menu" aria-controls="mmenu" aria-expanded="false"><span></span><span></span><span></span></button>
    </div>
  </div>
</header>

<div class="mmenu" id="mmenu" role="dialog" aria-modal="true" aria-label="Menu">
  <button class="mmenu-close" id="mmClose" aria-label="Fechar menu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
  <a href="/">Início</a>
  <?php foreach ($nav as $id => [$label, $href]): ?>
  <a href="<?= e($href) ?>"><?= e($label) ?></a>
  <?php endforeach; ?>
  <a class="btn btn-gold" href="<?= SITE_WA_GROUP ?>" target="_blank" rel="noopener">Entrar no canal de avisos</a>
</div>

<main id="conteudo">
