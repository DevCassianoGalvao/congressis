<?php
$page_title = 'Assim foi o lançamento do Congressis – Saúde Integrativa na Serra';
$page_desc  = 'Fotos e depoimentos da edição de lançamento do Congressis em Nova Friburgo (RJ). Próxima edição: 19 de junho de 2027.';
$page_path  = '/lancamento/';
$page_og    = '/assets/img/evento/grupo-final.webp';
$nav_active = 'eventos';
require __DIR__ . '/../partials/header.php';

$fotos = [
  ['grupo-final', 'Participantes reunidos no encerramento', 1800, 1200],
  ['abertura-fundadoras', 'Abertura oficial com as fundadoras', 1800, 1200],
  ['palco-do-conhecimento', 'Palco do Conhecimento', 1100, 1650],
  ['plateia-cheia', 'Auditório lotado', 1800, 1200],
  ['palestra-fala', 'Palestra no palco principal', 1800, 1200],
  ['detalhe-credencial', 'Credencial de participante', 1100, 1650],
  ['celebracao', 'Celebração ao final do dia', 1800, 1200],
  ['vivencia-mindfulness', 'Vivência Mindfulness', 1800, 1200],
  ['palestrante', 'Palestra sobre cuidado integral', 1100, 1650],
  ['networking', 'Networking entre profissionais', 1800, 1200],
  ['plateia-close', 'Público atento às palestras', 1800, 1200],
  ['abraco-palco', 'Encontro e emoção no palco', 1800, 1200],
  ['palestrante-handpan', 'Vivência com handpan', 1100, 1650],
  ['expositores', 'Feira de expositores', 1800, 1200],
  ['vivencia-sound-healing', 'Vivência Sound Healing', 1800, 1200],
  ['detalhe-copo', 'Detalhes da identidade Congressis', 1100, 1650],
  ['aplausos', 'Aplausos ao final das palestras', 1800, 1200],
  ['fundadoras', 'As fundadoras do Congressis', 1800, 1200],
  ['plateia-atenta', 'Plateia', 1800, 1200],
  ['vivencia-escuro', 'Vivência integrativa', 1800, 1200],
  ['plateia-palco', 'Visão do auditório', 1800, 1200],
];
?>

<section class="phero phero--split">
  <div class="phero-bg" aria-hidden="true"><img src="/assets/brand/textura.webp" alt="" width="2400" height="1642"></div>
  <div class="wrap phero-grid">
    <div class="phero-copy">
      <nav class="crumbs" aria-label="Você está em"><a href="/">Início</a> / <a href="/#eventos">Eventos e experiências</a> / Lançamento</nav>
      <span class="eyebrow">Edição de lançamento · Nova Friburgo (RJ)</span>
      <h1>Assim foi o lançamento do Congressis – Saúde Integrativa na <em>Serra</em></h1>
      <p class="lead">Um dia de imersão em ciência, práticas integrativas e conexões. Profissionais, estudantes e comunidade reunidos em torno de uma visão mais humana e integrada da saúde.</p>
      <div class="phero-cta">
        <a class="btn btn-gold" href="/lancamento/fotos/">Ver todas as fotos <span class="arr">→</span></a>
        <a class="btn btn-ghost" href="#galeria">Ver destaques</a>
      </div>
    </div>
    <div class="phero-visual">
      <figure class="pv-main"><img src="/assets/img/evento/celebracao.webp" alt="Celebração ao final do dia na edição de lançamento do Congressis" width="1800" height="1200" fetchpriority="high"></figure>
      <figure class="pv-sec"><img src="/assets/img/evento/abertura-fundadoras.webp" alt="Abertura oficial com as fundadoras" width="1800" height="1200"></figure>
      <div class="pv-badge"><span class="pv-d">29</span><span class="pv-t"><small>Edição de lançamento</small><b>Agosto de 2026</b></span></div>
    </div>
  </div>
</section>

<section class="sec bg-cream-2" id="galeria">
  <div class="wrap">
    <div class="head reveal">
      <span class="eyebrow">Galeria</span>
      <h2>Momentos que ficaram</h2>
      <p class="lead">Toque em uma foto para ampliar.</p>
    </div>
    <div class="gallery">
      <?php foreach ($fotos as [$slug, $legenda, $w, $hgt]): ?>
      <figure data-lb class="reveal">
        <img src="/assets/img/evento/<?= $slug ?>.webp" alt="<?= e($legenda) ?>" width="<?= $w ?>" height="<?= $hgt ?>" loading="lazy">
        <figcaption><?= e($legenda) ?></figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
    <div class="gallery-more reveal">
      <p>Essas são algumas das fotos favoritas do dia. Quer ver tudo?</p>
      <a class="btn btn-gold" href="/lancamento/fotos/">Ver todas as fotos (<?= count(require __DIR__ . '/../partials/galeria-2026.php') ?>) <span class="arr">→</span></a>
    </div>
  </div>
</section>

<section class="sec bg-green">
  <div class="wrap">
    <div class="head reveal">
      <span class="eyebrow">Depoimentos</span>
      <h2>Quem viveu, <em>conta</em></h2>
      <p class="lead">Vídeos com depoimentos de participantes, palestrantes e parceiros da edição de lançamento.</p>
    </div>
    <div class="videos">
      <div class="video-slot reveal">
        <img src="/assets/img/evento/networking.webp" alt="" loading="lazy">
        <span class="play"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7Z"/></svg></span>
        <b>Depoimento em breve</b><span>Participantes</span>
      </div>
      <div class="video-slot reveal reveal-d1">
        <img src="/assets/img/evento/palestrante.webp" alt="" loading="lazy">
        <span class="play"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7Z"/></svg></span>
        <b>Depoimento em breve</b><span>Palestrantes</span>
      </div>
      <div class="video-slot reveal reveal-d2">
        <img src="/assets/img/evento/expositores.webp" alt="" loading="lazy">
        <span class="play"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7Z"/></svg></span>
        <b>Depoimento em breve</b><span>Parceiros e expositores</span>
      </div>
    </div>
  </div>
</section>

<section class="sec bg-cream-2">
  <div class="wrap">
    <div class="save reveal">
      <div class="save-date"><span class="d">19</span><span class="m">junho · 2027</span></div>
      <div>
        <span class="eyebrow">Aguardem a edição 2027</span>
        <h2 style="margin-top:.8rem">O próximo encontro já tem data</h2>
        <p>Em breve, mais informações. Entre no canal de avisos para saber primeiro.</p>
      </div>
      <a class="btn btn-gold" href="<?= SITE_WA_GROUP ?>" target="_blank" rel="noopener">Quero ser avisado <span class="arr">→</span></a>
    </div>
    <p class="reveal" style="margin-top:2rem;text-align:center;max-width:none;color:var(--ink-soft)">Quer rever a página oficial da edição 2026? <a class="link-arrow" href="/2026/">Acessar o site da edição 2026 →</a></p>
  </div>
</section>

<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Foto ampliada">
  <img src="" alt="">
  <button class="lb-btn lb-close" aria-label="Fechar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
  <button class="lb-btn lb-prev" aria-label="Foto anterior"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="m15 18-6-6 6-6"/></svg></button>
  <button class="lb-btn lb-next" aria-label="Próxima foto"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="m9 18 6-6-6-6"/></svg></button>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
