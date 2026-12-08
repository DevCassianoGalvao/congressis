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

  // Galeria com lightbox
  var lb = document.getElementById('lightbox');
  var lbImg = lb ? lb.querySelector('img') : null;
  var items = Array.prototype.slice.call(document.querySelectorAll('[data-lb]'));
  var idx = 0;
  function show(i) {
    if (!lb || !items.length) return;
    idx = (i + items.length) % items.length;
    var img = items[idx].querySelector('img');
    lbImg.src = img.currentSrc || img.src;
    lbImg.alt = img.alt;
  }
  function openLb(i) { if (!lb) return; show(i); lb.classList.add('open'); document.body.style.overflow = 'hidden'; }
  function closeLb() { if (!lb || !lb.classList.contains('open')) return; lb.classList.remove('open'); document.body.style.overflow = ''; }
  items.forEach(function (fig, i) {
    fig.setAttribute('tabindex', '0');
    fig.setAttribute('role', 'button');
    fig.addEventListener('click', function () { openLb(i); });
    fig.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openLb(i); } });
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
