/* WizeGo Rent A Car — etkileşimler (kütüphanesiz) */
(function () {
  'use strict';

  /* Sticky header */
  const header = document.getElementById('siteHeader');
  const backToTop = document.getElementById('backToTop');
  function onScroll() {
    const y = window.scrollY;
    if (header) header.classList.toggle('is-scrolled', y > 40);
    if (backToTop) backToTop.classList.toggle('is-visible', y > 500);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if (backToTop) {
    backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  /* Mobil menü */
  const navToggle = document.getElementById('navToggle');
  const mainNav = document.getElementById('mainNav');
  if (navToggle && mainNav) {
    navToggle.addEventListener('click', () => {
      const open = mainNav.classList.toggle('is-open');
      navToggle.classList.toggle('is-open', open);
      navToggle.setAttribute('aria-expanded', String(open));
      document.body.style.overflow = open ? 'hidden' : '';
    });
    mainNav.querySelectorAll('a').forEach((a) =>
      a.addEventListener('click', () => {
        mainNav.classList.remove('is-open');
        navToggle.classList.remove('is-open');
        document.body.style.overflow = '';
      })
    );
  }

  /* Hero slider */
  const slides = document.querySelectorAll('.hero-slide');
  const dots = document.querySelectorAll('.hero-dot');
  if (slides.length > 1) {
    let current = 0;
    let timer = null;
    function goTo(i) {
      slides[current].classList.remove('is-active');
      if (dots[current]) dots[current].classList.remove('is-active');
      current = (i + slides.length) % slides.length;
      slides[current].classList.add('is-active');
      if (dots[current]) dots[current].classList.add('is-active');
    }
    function autoplay() {
      clearInterval(timer);
      timer = setInterval(() => goTo(current + 1), 6000);
    }
    dots.forEach((d) =>
      d.addEventListener('click', () => {
        goTo(parseInt(d.dataset.slide, 10));
        autoplay();
      })
    );
    autoplay();
  }

  /* Scroll reveal */
  const revealEls = document.querySelectorAll('[data-reveal]');
  if ('IntersectionObserver' in window && revealEls.length) {
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const delay = entry.target.dataset.revealDelay || 0;
            entry.target.style.setProperty('--reveal-delay', delay + 'ms');
            entry.target.classList.add('is-revealed');
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    );
    revealEls.forEach((el) => io.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('is-revealed'));
  }

  /* Sayaç animasyonu */
  const counters = document.querySelectorAll('.stat-num[data-count]');
  if ('IntersectionObserver' in window && counters.length) {
    const cio = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          const el = entry.target;
          const target = parseInt(el.dataset.count, 10) || 0;
          const duration = 1800;
          const start = performance.now();
          function tick(now) {
            const p = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(target * eased).toLocaleString('tr-TR');
            if (p < 1) requestAnimationFrame(tick);
          }
          requestAnimationFrame(tick);
          cio.unobserve(el);
        });
      },
      { threshold: 0.4 }
    );
    counters.forEach((el) => cio.observe(el));
  }

  /* Hızlı rezervasyon → WhatsApp */
  const qb = document.getElementById('quickBook');
  if (qb) {
    const today = new Date().toISOString().split('T')[0];
    const start = document.getElementById('qbStart');
    const end = document.getElementById('qbEnd');
    if (start) start.min = today;
    if (end) end.min = today;
    qb.addEventListener('submit', (ev) => {
      ev.preventDefault();
      const loc = document.getElementById('qbLocation').value;
      const type = document.getElementById('qbType').value;
      const msg =
        'Merhaba, rezervasyon yapmak istiyorum.\n' +
        'Alış yeri: ' + loc + '\n' +
        'Alış tarihi: ' + (start ? start.value : '') + '\n' +
        'İade tarihi: ' + (end ? end.value : '') + '\n' +
        'Araç tipi: ' + type;
      window.open(qb.dataset.wa + '?text=' + encodeURIComponent(msg), '_blank', 'noopener');
    });
  }
})();
