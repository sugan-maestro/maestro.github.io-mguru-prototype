(function () {
  var burger = document.querySelector('.burger'), nav = document.querySelector('.nav'), dd = document.querySelector('.dd');
  function set(el, on) { el.setAttribute('aria-expanded', on); }
  burger.addEventListener('click', function () { var on = nav.classList.toggle('open'); set(burger, on); });
  dd.addEventListener('click', function (e) { e.stopPropagation(); set(dd, dd.getAttribute('aria-expanded') !== 'true'); });
  document.addEventListener('click', function (e) { if (!e.target.closest('.ddw')) set(dd, false); });
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    if (dd.getAttribute('aria-expanded') === 'true') { set(dd, false); dd.focus(); }
    else if (nav.classList.contains('open')) { nav.classList.remove('open'); set(burger, false); burger.focus(); }
  });
  // The batch strip removes itself once the batch has started.
  var s = document.querySelector('.strip');
  if (s && new Date() >= new Date(s.dataset.until + 'T18:00:00+05:30')) s.remove();
  // Syllabus: open the week named in the address, and open or close all weeks.
  var weeks = [].slice.call(document.querySelectorAll('.week')), all = document.querySelector('.openall');
  function openHash() { var w = location.hash && document.getElementById(location.hash.slice(1)); if (w && w.classList.contains('week')) { w.open = true; w.scrollIntoView(); } }
  if (weeks.length) {
    openHash(); addEventListener('hashchange', openHash);
    document.querySelector('.wsel nav').addEventListener('click', function (e) { if (e.target.hash === location.hash) openHash(); });
    all.hidden = false;
    all.addEventListener('click', function () { var on = !weeks.every(function (w) { return w.open; }); weeks.forEach(function (w) { w.open = on; }); });
    weeks.forEach(function (w) { w.addEventListener('toggle', function () { all.textContent = weeks.every(function (x) { return x.open; }) ? 'Close all weeks' : 'Open all weeks'; }); });
  }
  // Forms: check each field, then open the thank-you page. The prototype sends nothing.
  function check(el) {
    var v = el.value.trim(), ok = el.checkValidity() && !(el.required && !v);
    if (ok && el.type === 'tel') ok = /^(91|0)?[6-9]\d{9}$/.test(v.replace(/\D/g, ''));
    var id = el.id + '-err', m = document.getElementById(id);
    if (ok) { if (m) m.remove(); el.removeAttribute('aria-invalid'); el.removeAttribute('aria-describedby'); }
    else if (!m) { m = document.createElement('p'); m.className = 'err'; m.id = id; m.textContent = el.dataset.msg; el.after(m); el.setAttribute('aria-invalid', 'true'); el.setAttribute('aria-describedby', id); }
    return ok;
  }
  document.querySelectorAll('.form').forEach(function (f) {
    var els = [].slice.call(f.querySelectorAll('[data-msg]'));
    f.addEventListener('change', function (e) { // a reply by email needs an email address
      if (e.target.name !== 'callchoice') return;
      f.email.required = e.target.value === 'Email';
      f.email.previousElementSibling.querySelector('span').hidden = f.email.required; check(f.email);
      if (!f.email.value && f.email.required) f.email.focus();
    });
    els.forEach(function (el) { el.addEventListener('input', function () { if (el.getAttribute('aria-invalid')) check(el); }); });
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      var bad = els.filter(function (el) { return !check(el); });
      if (bad.length) bad[0].focus(); else location.href = f.dataset.next;
    });
  });
  // Motion: a header shadow on scroll, and diagrams that switch on when they come into view.
  var top = document.querySelector('header.top');
  function shade() { top.classList.toggle('lift', scrollY > 60); }
  addEventListener('scroll', shade, { passive: true }); shade();
  var still = matchMedia('(prefers-reduced-motion:reduce)').matches;
  function count(el) {
    var end = parseFloat(el.textContent), t0;
    requestAnimationFrame(function step(t) {
      t0 = t0 || t; var p = Math.min((t - t0) / 1100, 1);
      el.textContent = (end * (1 - Math.pow(1 - p, 3))).toFixed(1) + '%';
      if (p < 1) requestAnimationFrame(step);
    });
  }
  var parts = document.querySelectorAll('.sig li,.stages,.wbar,.scale .track,.ai12,.day');
  if (still || !('IntersectionObserver' in window)) parts.forEach(function (el) { el.classList.add('on'); });
  else {
    var io = new IntersectionObserver(function (es) {
      var n = 0;
      es.forEach(function (e) {
        if (!e.isIntersecting) return;
        io.unobserve(e.target);
        setTimeout(function () { e.target.classList.add('on'); e.target.querySelectorAll('.oee strong').forEach(count); }, 320 * n++);
      });
    }, { rootMargin: '0px 0px -22% 0px' });
    parts.forEach(function (el) { io.observe(el); });
    // Pause the hero lines when they are off screen.
    var hero = document.querySelector('.hero');
    if (hero) new IntersectionObserver(function (es) { hero.classList.toggle('off', !es[0].isIntersecting); }).observe(hero);
  }
})();
