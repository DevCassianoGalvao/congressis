(function () {
  'use strict';

  // Header sólido ao rolar (páginas com hero escuro)
  var hd = document.getElementById('hd');
  if (hd) {
    var onScroll = function () { hd.classList.toggle('is-solid', window.scrollY > 40); };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  // Menu mobile
  var mm = document.getElementById('mmenu');
  var burger = document.getElementById('burger');
  var mmClose = document.getElementById('mmClose');
  function setMenu(open) {
    if (!mm) return;
    mm.classList.toggle('open', open);
    document.body.style.overflow = open ? 'hidden' : '';
    if (burger) burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open && mmClose) mmClose.focus();
  }
  if (burger) burger.addEventListener('click', function () { setMenu(true); });
  if (mmClose) mmClose.addEventListener('click', function () { setMenu(false); });
  if (mm) mm.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { setMenu(false); closeLb(); } });

  // Revelar ao rolar
  var els = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    els.forEach(function (el) { io.observe(el); });
  } else {
    els.forEach(function (el) { el.classList.add('in'); });
  }

  // Galeria com lightbox (usa só as fotos visíveis, respeitando o filtro)
  var lb = document.getElementById('lightbox');
  var lbImg = lb ? lb.querySelector('img') : null;
  var lbCount = document.getElementById('lbCount');
  var items = [];
  var idx = 0;
  function visibleItems() {
    return Array.prototype.slice.call(document.querySelectorAll('[data-lb]')).filter(function (f) { return f.offsetParent !== null; });
  }
  function show(i) {
    if (!lb || !items.length) return;
    idx = (i + items.length) % items.length;
    var img = items[idx].querySelector('img');
    lbImg.src = items[idx].getAttribute('data-full') || img.currentSrc || img.src;
    lbImg.alt = img.alt;
    if (lbCount) lbCount.textContent = (idx + 1) + ' / ' + items.length;
  }
  function openLb(fig) { if (!lb) return; items = visibleItems(); show(items.indexOf(fig)); lb.classList.add('open'); document.body.style.overflow = 'hidden'; }
  function closeLb() { if (!lb || !lb.classList.contains('open')) return; lb.classList.remove('open'); document.body.style.overflow = ''; lbImg.removeAttribute('src'); }
  document.querySelectorAll('[data-lb]').forEach(function (fig) {
    fig.setAttribute('tabindex', '0');
    fig.setAttribute('role', 'button');
    fig.addEventListener('click', function () { openLb(fig); });
    fig.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openLb(fig); } });
  });
  if (lb) {
    lb.querySelector('.lb-close').addEventListener('click', closeLb);
    lb.querySelector('.lb-prev').addEventListener('click', function (e) { e.stopPropagation(); show(idx - 1); });
    lb.querySelector('.lb-next').addEventListener('click', function (e) { e.stopPropagation(); show(idx + 1); });
    lb.addEventListener('click', function (e) { if (e.target === lb) closeLb(); });
    document.addEventListener('keydown', function (e) {
      if (!lb.classList.contains('open')) return;
      if (e.key === 'ArrowLeft') show(idx - 1);
      if (e.key === 'ArrowRight') show(idx + 1);
    });
    // Deslizar para trocar de foto (celular)
    var sx = null;
    lb.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', function (e) {
      if (sx === null) return;
      var dx = e.changedTouches[0].clientX - sx; sx = null;
      if (Math.abs(dx) > 50) show(idx + (dx < 0 ? 1 : -1));
    });
  }

  // Filtros da galeria completa
  var chips = document.getElementById('chips');
  if (chips) {
    var secs = document.querySelectorAll('[data-sec]');
    chips.addEventListener('click', function (e) {
      var b = e.target.closest('.chip'); if (!b) return;
      var c = b.getAttribute('data-cat');
      chips.querySelectorAll('.chip').forEach(function (x) {
        var on = x === b; x.classList.toggle('is-on', on); x.setAttribute('aria-selected', on ? 'true' : 'false');
      });
      secs.forEach(function (s) { s.hidden = !(c === 'todas' || s.getAttribute('data-sec') === c); });
      var top = chips.getBoundingClientRect().top + window.scrollY - 90;
      window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
    });
  }

  // Ler mais (bio das fundadoras no celular)
  document.querySelectorAll('[data-more]').forEach(function (b) {
    b.addEventListener('click', function () {
      var t = b.previousElementSibling; var open = t.classList.toggle('open');
      b.setAttribute('aria-expanded', open ? 'true' : 'false');
      b.textContent = open ? 'Mostrar menos' : 'Ler trajetória completa';
    });
  });

  // Ano no rodapé
  var y = document.getElementById('year');
  if (y) y.textContent = new Date().getFullYear();
})();
