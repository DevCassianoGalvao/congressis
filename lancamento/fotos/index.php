<?php
$page_title = 'Todas as fotos do lançamento — Congressis 2026';
$page_desc  = 'Galeria completa com as fotos da edição de lançamento do Congressis, em Nova Friburgo (RJ): palco, vivências, networking e expositores.';
$page_path  = '/lancamento/fotos/';
$page_og    = '/assets/img/evento/grupo-final.webp';
$nav_active = 'eventos';
require __DIR__ . '/../../partials/header.php';

$fotos = require __DIR__ . '/../../partials/galeria-2026.php';
$cats = [
  'palco'       => ['Palco e palestras',       'Conteúdo, ciência e troca de experiências no palco principal.'],
  'vivencias'   => ['Vivências',               'Mindfulness e sound healing: aprender sentindo.'],
  'networking'  => ['Networking e encontros',  'Conexões, abraços e registros com participantes e convidados.'],
  'expositores' => ['Expositores e ambiente',  'Estandes, produtos, flores e os detalhes do dia.'],
];
$por = [];
foreach ($fotos as $f) { $por[$f[1]][] = $f; }
$total = count($fotos);
?>

<section class="phero phero--compact">
  <div class="phero-bg"><img src="/assets/img/evento/celebracao.webp" alt="" width="1800" height="1200"></div>
  <div class="wrap">
    <nav class="crumbs" aria-label="Você está em"><a href="/">Início</a> / <a href="/#eventos">Eventos e experiências</a> / <a href="/lancamento/">Lançamento</a> / Todas as fotos</nav>
    <span class="eyebrow">Nova Friburgo (RJ) · 29 de agosto de 2026</span>
    <h1>Todas as <em>fotos</em></h1>
    <p class="lead"><?= $total ?> registros do dia, organizados por momento. Toque em uma foto para ampliar.</p>
  </div>
</section>

<section class="sec sec--tight bg-cream-2">
  <div class="wrap">
    <div class="chips" id="chips" role="tablist" aria-label="Filtrar fotos por momento">
      <button class="chip is-on" type="button" role="tab" aria-selected="true" data-cat="todas">Todas <span><?= $total ?></span></button>
      <?php foreach ($cats as $k => [$nome]): if (empty($por[$k])) continue; ?>
      <button class="chip" type="button" role="tab" aria-selected="false" data-cat="<?= $k ?>"><?= e($nome) ?> <span><?= count($por[$k]) ?></span></button>
      <?php endforeach; ?>
    </div>

    <?php foreach ($cats as $k => [$nome, $desc]): if (empty($por[$k])) continue; ?>
    <section class="gsec" data-sec="<?= $k ?>" id="<?= $k ?>">
      <header class="gsec-h">
        <h2><?= e($nome) ?></h2>
        <p><?= e($desc) ?> <b><?= count($por[$k]) ?> fotos</b></p>
      </header>
      <div class="gallery gallery--all">
        <?php foreach ($por[$k] as [$id, , $tw, $th, $gw, $gh]): ?>
        <figure data-lb data-full="/assets/galeria/2026/<?= $id ?>-g.webp">
          <img src="/assets/galeria/2026/<?= $id ?>-t.webp" alt="<?= e($nome) ?> — edição de lançamento" width="<?= $tw ?>" height="<?= $th ?>" loading="lazy" decoding="async">
        </figure>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endforeach; ?>

    <div class="gallery-end">
      <a class="btn btn-line" href="/lancamento/">← Voltar ao lançamento</a>
      <a class="btn btn-gold" href="<?= SITE_WA_GROUP ?>" target="_blank" rel="noopener">Quero ser avisado da edição 2027 <span class="arr">→</span></a>
    </div>
  </div>
</section>

<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Foto ampliada">
  <img src="" alt="">
  <span class="lb-count" id="lbCount" aria-live="polite"></span>
  <button class="lb-btn lb-close" aria-label="Fechar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
  <button class="lb-btn lb-prev" aria-label="Foto anterior"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="m15 18-6-6 6-6"/></svg></button>
  <button class="lb-btn lb-next" aria-label="Próxima foto"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="m9 18 6-6-6-6"/></svg></button>
</div>

<?php require __DIR__ . '/../../partials/footer.php'; ?>
