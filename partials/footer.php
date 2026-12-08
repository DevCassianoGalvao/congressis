</main>

<footer class="ft">
  <div class="wrap">
    <div class="ft-grid">
      <div class="ft-brand">
        <img src="/assets/brand/logo-vertical-branca.webp" alt="Congressis" width="157" height="200" loading="lazy">
        <p>Conhecimento que conecta. Saúde que transforma.</p>
      </div>
      <div>
        <h4>Institucional</h4>
        <ul>
          <li><a href="/#quem-somos">Quem somos</a></li>
          <li><a href="/#pilares">Nossos pilares</a></li>
          <li><a href="/#fundadoras">Fundadoras</a></li>
          <li><a href="/#parceiros">Parceiros</a></li>
        </ul>
      </div>
      <div>
        <h4>Experiências</h4>
        <ul>
          <li><a href="/lancamento/">Assim foi o lançamento</a></li>
          <li><a href="/movimento/">Movimento Congressis</a></li>
          <li><a href="/viva-sis/">Viva SIS – Vivências</a></li>
          <li><a href="/2026/">Edição 2026</a></li>
        </ul>
      </div>
      <div>
        <h4>Contato</h4>
        <ul>
          <li><a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></li>
          <li><a href="https://www.instagram.com/<?= SITE_INSTA ?>" target="_blank" rel="noopener">@<?= SITE_INSTA ?></a></li>
          <li><a class="ft-wa" href="<?= SITE_WA_GROUP ?>" target="_blank" rel="noopener"><?= wa_icon() ?>Canal de avisos no WhatsApp</a></li>
        </ul>
      </div>
    </div>
    <div class="ft-bottom">
      <div>© <?= date('Y') ?> Congressis. Todos os direitos reservados.<br>Realização: Dra. Adryelle Huber Puga e Dra. Aretuza Pires dos Santos Lattanzi.</div>
      <div><a href="/2026/politica-de-cancelamento.html#privacidade">Política de Privacidade</a> · Site desenvolvido por <a href="https://www.instagram.com/cassianogalvao.web/" target="_blank" rel="noopener">@cassianogalvao.web</a></div>
    </div>
  </div>
</footer>

<a class="wa-float" href="<?= SITE_WA_GROUP ?>" target="_blank" rel="noopener" aria-label="Canal de avisos do Congressis no WhatsApp">
  <?= wa_icon() ?>
</a>

<script src="<?= asset('/assets/js/site.js') ?>" defer></script>
</body>
</html>
