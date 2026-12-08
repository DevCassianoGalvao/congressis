<?php
$page_title = 'Movimento Congressis - Atividades paralelas';
$page_desc  = 'Aulas online, encontros e atividades paralelas que mantêm o Congressis em movimento ao longo do ano.';
$page_path  = '/movimento/';
$page_og    = '/assets/img/evento/palestra-fala.webp';
$nav_active = 'eventos';
require __DIR__ . '/../partials/header.php';
?>

<section class="phero">
  <div class="phero-bg"><img src="/assets/img/evento/palestra-fala.webp" alt="" width="1800" height="1200"></div>
  <div class="wrap">
    <nav class="crumbs" aria-label="Você está em"><a href="/">Início</a> / <a href="/#eventos">Eventos e experiências</a> / Movimento Congressis</nav>
    <span class="eyebrow">Atividades paralelas</span>
    <h1>Movimento <em>Congressis</em></h1>
    <p class="lead">O conhecimento não para entre uma edição e outra. Aulas online, encontros e conteúdos mantêm a conversa sobre saúde integrativa viva o ano inteiro.</p>
  </div>
</section>

<section class="sec bg-cream-2">
  <div class="wrap split">
    <div class="split-media reveal"><img src="/assets/img/pilares/ciencia.webp" alt="Profissional da saúde estudando" width="1100" height="1650" loading="lazy"></div>
    <div class="split-body reveal reveal-d1">
      <span class="eyebrow">Por que um movimento</span>
      <h2 style="margin:1.1rem 0 1.4rem">Educação em saúde contínua, <em>perto de você</em></h2>
      <p>O Congressis nasceu como congresso, mas o propósito é maior: ser uma plataforma de conexão entre ciência, profissionais e comunidade, com atuação contínua na educação em saúde e na promoção do autocuidado.</p>
      <p>O Movimento Congressis reúne as atividades que acontecem fora do grande encontro anual.</p>
      <ul class="checks">
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>Aulas online com profissionais convidados</li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>Conteúdos baseados em evidências científicas</li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>Temas para profissionais e para a comunidade</li>
      </ul>
    </div>
  </div>
</section>

<section class="sec bg-cream">
  <div class="wrap">
    <div class="head head--center reveal">
      <span class="eyebrow">Aulas online</span>
      <h2>Próximas aulas</h2>
      <p class="lead">A agenda está sendo preparada. Entre no canal de avisos para receber as datas em primeira mão.</p>
    </div>
    <div class="acts">
      <?php for ($i = 1; $i <= 3; $i++): ?>
      <article class="act reveal<?= $i > 1 ? ' reveal-d' . ($i - 1) : '' ?>">
        <div class="act-media"><div class="ph"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="m10 8.5 4 2-4 2Z"/><path d="M8 21h8M12 17v4"/></svg>Aula online<br><em>em breve</em></div></div>
        <div class="act-body">
          <span class="soon" style="margin-top:0">Em breve</span>
          <h3 style="margin-top:1rem">Tema a anunciar</h3>
          <p>Data, horário e convidado serão divulgados no canal de avisos e no Instagram.</p>
        </div>
      </article>
      <?php endfor; ?>
    </div>
    <div class="reveal" style="text-align:center;margin-top:3rem">
      <a class="btn btn-gold" href="<?= SITE_WA_GROUP ?>" target="_blank" rel="noopener">Entrar no canal de avisos <span class="arr">→</span></a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>
