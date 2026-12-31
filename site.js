(function () {
  window.mguru = 1;
  // Smooth wheel scrolling. Touch screens and reduced motion keep the normal scroll.
  var calm = matchMedia('(prefers-reduced-motion:reduce)').matches, lenis = null;
  if (window.Lenis && !calm) lenis = new Lenis({ autoRaf: true, lerp: 0.11 });
  function goTo(el, now) { if (lenis) lenis.scrollTo(el, { offset: now ? -84 : 0, immediate: !!now, force: true }); else el.scrollIntoView(); }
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
  if (s) { // days left, counted in whole days in India
    var left = Math.ceil((new Date(s.dataset.until + 'T00:00:00+05:30') - Date.now()) / 864e5), g = s.querySelector('.togo');
    if (left > 0) { g.textContent = left === 1 ? '1 day to go' : left + ' days to go'; g.hidden = false; }
  }
  if (s && new Date() >= new Date(s.dataset.until + 'T18:00:00+05:30')) s.remove();
  // Syllabus: open the week named in the address, and open or close all weeks.
  var weeks = [].slice.call(document.querySelectorAll('.week')), all = document.querySelector('.openall');
  function openHash(now) { var w = location.hash && document.getElementById(location.hash.slice(1)); if (w && w.classList.contains('week')) { w.open = true; goTo(w, now === true); } }
  if (weeks.length) {
    openHash(true); addEventListener('hashchange', openHash);
    document.querySelector('.wsel nav').addEventListener('click', function (e) {
      if (!e.target.hash || e.ctrlKey || e.metaKey || e.shiftKey) return;
      e.preventDefault(); if (e.target.hash !== location.hash) history.pushState(null, '', e.target.hash); openHash();
    });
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
  var cards = document.querySelectorAll('.card');
  if (still || !('IntersectionObserver' in window)) cards.forEach(function (el) { el.classList.add('in'); });
  else {
    var co = new IntersectionObserver(function (es) {
      var n = 0;
      es.forEach(function (e) {
        if (!e.isIntersecting) return;
        co.unobserve(e.target); e.target.style.setProperty('--d', 90 * n++ + 'ms'); e.target.classList.add('in');
      });
    }, { rootMargin: '0px 0px -8% 0px' });
    cards.forEach(function (el) { co.observe(el); });
    // Point at a step in the signal chain to play it again.
    if (matchMedia('(hover:hover)').matches) document.querySelectorAll('.sig li').forEach(function (li) {
      li.querySelector('.art').addEventListener('mouseenter', function () {
        if (!li.classList.contains('on') || li.closest('.pin')) return;
        li.classList.remove('on'); void li.offsetWidth; li.classList.add('on');
      });
    });
  }
  // ---- Scroll motion, with the Motion library (motion.dev) ----
  var M = window.Motion, heads = document.querySelectorAll('.hero h1,.apply h1,.shead h2,.bandc h2');
  // Headlines rise line by line from behind a mask. The original text goes back when it ends.
  function rise(h, delay) {
    var html = h.innerHTML, inner = [], walk = document.createTreeWalker(h, NodeFilter.SHOW_TEXT), nodes = [];
    while (walk.nextNode()) nodes.push(walk.currentNode);
    nodes.forEach(function (t) {
      var f = document.createDocumentFragment();
      t.data.split(/([ \n]+)/).forEach(function (w) {
        if (!w.trim()) { f.append(w); return; }
        var o = document.createElement('span'), i = document.createElement('span');
        o.className = 'mw'; i.textContent = w; o.append(i); f.append(o); inner.push(i);
      });
      t.replaceWith(f);
    });
    var tops = [];
    var runs = inner.map(function (i) {
      var y = i.parentNode.offsetTop, n = tops.findIndex(function (v) { return Math.abs(v - y) < 12; });
      if (n < 0) n = tops.push(y) - 1;
      return M.animate(i, { y: ['115%', '0%'] }, { type: 'spring', stiffness: 120, damping: 22, delay: delay + n * 0.09 });
    });
    h.classList.add('rv');
    Promise.all(runs.map(function (r) { return r.finished; })).then(function () { h.innerHTML = html; });
  }
  if (still || !M) heads.forEach(function (h) { h.classList.add('rv'); });
  else {
    heads.forEach(function (h) {
      if (h.tagName === 'H1') rise(h, 0.05);
      else M.inView(h, function () { rise(h, 0); }, { margin: '0px 0px -12% 0px' });
    });
    // Dark panels open to full width, and the closing panel grows, as you reach them.
    document.querySelectorAll('.dark').forEach(function (d) {
      M.scroll(M.animate(d, { clipPath: ['inset(0% 5% 0% 5% round 32px)', 'inset(0% 0% 0% 0% round 0px)'] }, { ease: 'linear' }), { target: d, offset: ['start end', 'start 0.3'] });
    });
    document.querySelectorAll('.bandc').forEach(function (b) {
      M.scroll(M.animate(b, { scale: [0.92, 1] }, { ease: 'linear' }), { target: b, offset: ['start end', 'end 0.92'] });
    });
    var hw = document.querySelector('.hero .wrap'), ho = document.querySelector('.hero');
    if (hw && matchMedia('(min-width:1000px)').matches) M.scroll(M.animate(hw, { y: [0, 70] }, { ease: 'linear' }), { target: ho, offset: ['start start', 'end start'] });
  }
  // Week panels: the one you point at or tab to opens, the others make room.
  var xs = [].slice.call(document.querySelectorAll('.xpc'));
  xs.forEach(function (x) {
    function open() { xs.forEach(function (o) { o.classList.toggle('open', o === x); }); }
    x.addEventListener('pointerenter', open); x.addEventListener('focusin', open);
  });
  if (M && !still) {
    // A line runs down the joining steps as you read them.
    document.querySelectorAll('.rail').forEach(function (r) {
      var li = [].slice.call(r.children);
      r.classList.add('go');
      M.scroll(function (p) {
        r.style.setProperty('--p', p.toFixed(3));
        li.forEach(function (x, i) { x.classList.toggle('hit', p >= i / (li.length - 1) - 0.01); });
      }, { target: r, offset: ['start 0.75', 'end 0.65'] });
    });
    // Words light up one after another.
    document.querySelectorAll('.lit').forEach(function (t) {
      var w = [];
      t.querySelectorAll('p').forEach(function (p) {
        var parts = p.textContent.split(' '); p.textContent = '';
        parts.forEach(function (v, i) { var e = document.createElement('span'); e.textContent = v; p.append(i ? ' ' : '', e); w.push(e); });
      });
      M.scroll(function (p) { w.forEach(function (e, i) { e.classList.toggle('lt', i < p * w.length); }); }, { target: t, offset: ['start 0.85', 'end 0.5'] });
    });
  }
  // The signal section holds still on large screens and each step takes over the big panel.
  var ss = document.querySelector('.sigsec'), wide = matchMedia('(min-width:1000px) and (min-height:560px)');
  if (ss && M && !still) {
    var steps = [].slice.call(ss.querySelectorAll('.sig li')), sig = ss.querySelector('.sig'), now = -1;
    var pin = function () {
      var on = wide.matches; ss.classList.toggle('pin', on); now = -1;
      if (on) { // only hold it still when everything fits on the screen
        var box = ss.querySelector('.wrap'), k = box.children, need = k[k.length - 1].getBoundingClientRect().bottom - k[0].getBoundingClientRect().top;
        if (need > box.clientHeight - 16) { on = false; ss.classList.remove('pin'); }
      }
      steps.forEach(function (li) { li.classList.remove('done'); if (!on) li.classList.add('on'); else li.classList.remove('on'); });
    };
    if (wide.matches) pin();
    var rt; addEventListener('resize', function () { clearTimeout(rt); rt = setTimeout(function () { pin(); dispatchEvent(new Event('scroll')); }, 150); });
    M.scroll(function (p) {
      if (!ss.classList.contains('pin')) return;
      sig.style.setProperty('--p', Math.min(1, p * steps.length / (steps.length - 1)).toFixed(4));
      var k = Math.min(steps.length - 1, Math.floor(p * steps.length));
      if (k === now) return;
      now = k;
      steps.forEach(function (li, i) { li.classList.toggle('on', i === k); li.classList.toggle('done', i < k); });
      steps[k].querySelectorAll('.oee strong').forEach(function (el) { el.dataset.v = el.dataset.v || el.textContent; el.textContent = el.dataset.v; count(el); });
    }, { target: ss, offset: ['start start', 'end end'] });
  }
  var parts = document.querySelectorAll('.sigsec:not(.pin) .sig li,.wbar,.scale .track,.ai12,.day');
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
