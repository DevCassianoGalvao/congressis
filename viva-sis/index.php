<?php
$page_title = 'Viva SIS - Vivências Congressis';
$page_desc  = 'Imersões e vivências práticas de autocuidado e saúde integrativa. Próxima imersão: 20 de março de 2027.';
$page_path  = '/viva-sis/';
$page_og    = '/assets/img/evento/vivencia-sound-healing.webp';
$nav_active = 'eventos';
require __DIR__ . '/../partials/header.php';

$fotos = [
  ['vivencia-sound-healing', 'Vivência Sound Healing', 1800, 1200],
  ['palestrante-handpan', 'Vivência com handpan', 1100, 1650],
  ['vivencia-mindfulness', 'Vivência Mindfulness', 1800, 1200],
  ['vivencia-escuro', 'Momento de vivência', 1800, 1200],
  ['abraco-palco', 'Conexão e acolhimento', 1800, 1200],
  ['celebracao', 'Celebração coletiva', 1800, 1200],
];
?>

<section class="phero">
  <div class="phero-bg"><img src="/assets/img/evento/vivencia-sound-healing.webp" alt="" width="1800" height="1200"></div>
  <div class="wrap">
    <nav class="crumbs" aria-label="Você está em"><a href="/">Início</a> / <a href="/#eventos">Eventos e experiências</a> / Viva SIS</nav>
    <span class="eyebrow">Imersões</span>
    <h1>Viva SIS – Vivências <em>Congressis</em></h1>
    <p class="lead">Experiências práticas que levam o autocuidado do conceito para o corpo. Vivências integrativas conduzidas com responsabilidade, ciência e acolhimento.</p>
  </div>
</section>

<section class="sec bg-cream-2">
  <div class="wrap split">
    <div class="split-body reveal">
      <span class="eyebrow">A experiência</span>
      <h2 style="margin:1.1rem 0 1.4rem">Aprender sentindo, <em>cuidar vivendo</em></h2>
      <p>As vivências Viva SIS nasceram dos momentos mais marcantes do congresso: práticas como mindfulness e sound healing, em que o público deixa de apenas ouvir sobre saúde e passa a experimentar o cuidado.</p>
      <p>Cada imersão combina conteúdo, prática e conexão em um ambiente pensado para desacelerar.</p>
      <ul class="checks">
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>Práticas integrativas responsáveis</li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>Condução por profissionais convidados</li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>Aberto a profissionais e à comunidade</li>
      </ul>
    </div>
    <div class="split-media reveal reveal-d1"><img src="/assets/img/pilares/autocuidado.webp" alt="Mulher meditando ao ar livre" width="1100" height="1650" loading="lazy"></div>
  </div>
</section>

<section class="sec bg-green">
  <div class="wrap">
    <div class="head reveal">
      <span class="eyebrow">Fotos e vídeos</span>
      <h2>Vivências que já <em>aconteceram</em></h2>
    </div>
    <div class="gallery">
      <?php foreach ($fotos as [$slug, $legenda, $w, $hgt]): ?>
      <figure data-lb class="reveal">
        <img src="/assets/img/evento/<?= $slug ?>.webp" alt="<?= e($legenda) ?>" width="<?= $w ?>" height="<?= $hgt ?>" loading="lazy">
        <figcaption><?= e($legenda) ?></figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec bg-cream-2">
  <div class="wrap">
    <div class="save reveal">
      <div class="save-date"><span class="d">20</span><span class="m">março · 2027</span></div>
      <div>
        <span class="eyebrow">Próxima imersão</span>
        <h2 style="margin-top:.8rem">A próxima vivência já tem data</h2>
        <p>Em breve, mais informações. Entre no canal de avisos para garantir sua vaga primeiro.</p>
      </div>
      <a class="btn btn-gold" href="<?= SITE_WA_GROUP ?>" target="_blank" rel="noopener">Quero ser avisado <span class="arr">→</span></a>
    </div>
  </div>
</section>

<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Foto ampliada">
  <img src="" alt="">
  <button class="lb-btn lb-close" aria-label="Fechar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
  <button class="lb-btn lb-prev" aria-label="Foto anterior"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="m15 18-6-6 6-6"/></svg></button>
  <button class="lb-btn lb-next" aria-label="Próxima foto"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="m9 18 6-6-6-6"/></svg></button>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
