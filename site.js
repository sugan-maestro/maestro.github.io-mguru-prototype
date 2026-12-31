(function () {
  window.mguru = 1;
  // Smooth wheel scrolling. Touch screens and reduced motion keep the normal scroll.
  var calm = matchMedia('(prefers-reduced-motion:reduce)').matches, lenis = null;
  if (window.Lenis && !calm) lenis = new Lenis({ autoRaf: true, lerp: 0.11 });
  function goTo(el, now) { if (lenis) lenis.scrollTo(el, { offset: now ? -84 : 0, immediate: !!now, force: true }); else el.scrollIntoView(); }
  // Full-screen menu: opens as a circle from the button, closes back into it.
  var burger = document.querySelector('.burger'), om = document.querySelector('.om');
  function shut(then) {
    if (!om.open || om.classList.contains('bye')) return;
    om.classList.add('bye');
    setTimeout(function () { om.classList.remove('bye', 'go'); om.close(); if (lenis) lenis.start(); if (then) then(); }, calm ? 0 : 420);
  }
  burger.addEventListener('click', function () {
    var r = burger.getBoundingClientRect();
    om.style.setProperty('--x', r.left + r.width / 2 + 'px'); om.style.setProperty('--y', r.top + r.height / 2 + 'px');
    om.showModal(); void om.offsetWidth; om.classList.add('go'); if (lenis) lenis.stop();
  });
  om.addEventListener('cancel', function (e) { e.preventDefault(); shut(); });
  om.querySelector('.omx').addEventListener('click', function () { shut(); });
  addEventListener('pageshow', function (e) { if (e.persisted && om.open) { om.classList.remove('bye', 'go'); om.close(); if (lenis) lenis.start(); } });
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
    if (matchMedia('(hover:hover)').matches) document.querySelectorAll('.flow li').forEach(function (li) {
      li.addEventListener('mouseenter', function () {
        if (!li.classList.contains('on')) return;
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
    var hw = document.querySelector('.hero .ht') || document.querySelector('.hero .wrap'), ho = document.querySelector('.hero');
    if (hw && matchMedia('(min-width:1000px)').matches) M.scroll(M.animate(hw, { y: [0, 70] }, { ease: 'linear' }), { target: ho, offset: ['start start', 'end start'] });
  }
  // The 12 weeks: the stage in the middle of the screen is marked, and the large number rolls to match.
  var stages = [].slice.call(document.querySelectorAll('.sr>li')), strip = document.querySelector('.wkroll');
  if (strip && 'IntersectionObserver' in window) {
    var mark = function (k) {
      stages.forEach(function (li, i) { li.classList.toggle('now', i === k); });
      strip.style.transform = 'translateY(' + -100 * k / stages.length + '%)';
    };
    mark(0);
    var so2 = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) mark(stages.indexOf(e.target)); });
    }, { rootMargin: '-46% 0px -53% 0px' });
    stages.forEach(function (li) { so2.observe(li); });
  }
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
    if (matchMedia('(min-width:821px)').matches) {
      var sc = [].slice.call(document.querySelectorAll('.stack>li')), so = document.querySelector('.stack');
      if (so) M.scroll(function (p) {
        var st = p * (sc.length - 1);
        sc.forEach(function (li, i) { var d = Math.min(3, Math.max(0, st - i)), up = Math.min(1, Math.max(0, i - st)); li.style.scale = (1 - d * 0.03).toFixed(4); li.style.rotate = ((i % 2 ? -1 : 1) * up * 2.2).toFixed(2) + 'deg'; });
      }, { target: so, offset: ['start 0.45', 'end 0.75'] });
    }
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
  // The signal flow chart runs in order: each box plays, then its arrow draws to the next.
  var flow = [].slice.call(document.querySelectorAll('.flow li'));
  if (still || !('IntersectionObserver' in window)) flow.forEach(function (li) { li.classList.add('on'); });
  else if (flow.length) {
    var seen = 0, run = 0, busyFlow = false;
    var step = function () {
      if (run >= seen) { busyFlow = false; if (run === flow.length) setTimeout(live, 1200); return; }
      busyFlow = true; var li = flow[run++]; li.classList.add('on'); li.querySelectorAll('.oee strong').forEach(count); setTimeout(step, 850);
    };
    var fo = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { seen = Math.max(seen, flow.indexOf(e.target) + 1); fo.unobserve(e.target); } });
      if (!busyFlow) step();
    }, { rootMargin: '0px 0px -18% 0px' });
    flow.forEach(function (li) { fo.observe(li); });
    // Then one part after another travels the chart: the same count reaches every box in turn.
    var chart = document.querySelector('.flow'), N = 182, inView = false, all = function (li, q, v) { li.querySelectorAll(q).forEach(function (e) { e.textContent = v; }); };
    new IntersectionObserver(function (es) { inView = es[0].isIntersecting; }).observe(chart);
    var hex = function (v) { return ('0' + v.toString(16).toUpperCase()).slice(-2); };
    var crc = function (f) { var r = 0xFFFF; f.forEach(function (x) { r ^= x; for (var i = 0; i < 8; i++) r = r & 1 ? (r >> 1) ^ 0xA001 : r >> 1; }); return hex(r & 255) + ' ' + hex(r >> 8); };
    var pct = function (v) { return (v * 100).toFixed(1) + '%'; };
    var hit = function (el, k) { el.classList.remove(k); void el.offsetWidth; el.classList.add(k); };
    var put = [null,
      function (li, n) { all(li, '.nv', n); },
      function (li, n) { all(li, '.nh', hex(n >> 8) + ' ' + hex(n & 255)); all(li, '.nc', crc([1, 3, 2, n >> 8, n & 255])); all(li, '.nv', n); },
      function (li, n) { all(li, '.nv', n); },
      function (li, n) {
        var r = li.querySelector('.rows'), s = r.lastElementChild, t = 10 * 3600 + 42 * 60 + 8 + (n - 182) * 36, z = function (v) { return ('0' + v).slice(-2); };
        s.innerHTML = z(Math.floor(t / 3600)) + ':' + z(Math.floor(t / 60) % 60) + ':' + z(t % 60) + '  press01  <b>' + n + '</b>    good';
        r.prepend(s); hit(r, 'new');
      },
      function (li, n) {
        var a = 108 / 120, p = n * 0.5 / 108, q = (n - 4) / n, v = [a * p * q, a, p, q];
        li.querySelectorAll('.oee>div').forEach(function (d, i) { d.querySelector('strong').textContent = pct(v[i]); d.style.setProperty('--v', v[i].toFixed(3)); });
      }];
    var part = function () {
      if (!inView || document.hidden) return;
      N = N >= 205 ? 182 : N + 1; var n = N;
      flow.forEach(function (li, k) {
        setTimeout(function () {
          if (put[k]) put[k](li, n); hit(li, 'hit');
          var ar = li.querySelector('.ar'); if (ar) setTimeout(function () { hit(ar, 'go'); }, 350);
        }, k * 750);
      });
    };
    var live = function () { part(); setInterval(part, 5400); };
  }
  var parts = document.querySelectorAll('.wbar,.scale .track,.ai12,.day');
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
  }

  // The lab bench and the data path only move while they are on screen.
  if (!still && 'IntersectionObserver' in window) document.querySelectorAll('.why').forEach(function (w) { new IntersectionObserver(function (es) { w.classList.toggle('live', es[0].isIntersecting); }).observe(w); });

  // Jobs: choosing one opens its details beside the list (large screens) or under it (small ones).
  document.querySelectorAll('.jx').forEach(function (x) {
    var li = [].slice.call(x.children), side = matchMedia('(min-width:901px)'), hl = document.createElement('li');
    hl.className = 'jh'; hl.setAttribute('aria-hidden', 'true'); hl.setAttribute('role', 'presentation');
    var place = function () { var o = x.querySelector('.on'); if (!o) return; hl.style.transform = 'translateY(' + o.offsetTop + 'px)'; hl.style.height = o.offsetHeight + 'px'; };
    var open = function (o) { li.forEach(function (l) { var y = l === o; l.classList.toggle('on', y); l.querySelector('button').setAttribute('aria-expanded', y); }); place(); };
    li.forEach(function (l) {
      var b = l.querySelector('button');
      b.addEventListener('click', function () { open(!side.matches && l.classList.contains('on') ? null : l); });
      b.addEventListener('pointerenter', function (e) { if (side.matches && e.pointerType === 'mouse') open(l); });
    });
    side.addEventListener('change', function () { if (!x.querySelector('.on')) open(li[0]); place(); });
    // Until someone chooses a job, the list moves on by itself while it is on screen.
    if (!still && 'IntersectionObserver' in window) {
      var at = 0, timer = null, stop = function () { clearInterval(timer); timer = 'off'; x.classList.remove('auto'); };
      var tick = function () { hl.classList.remove('run'); void hl.offsetWidth; hl.classList.add('run'); };
      new IntersectionObserver(function (es) {
        var seen = es[0].isIntersecting; x.classList.toggle('live', seen);
        if (timer === 'off') return; clearInterval(timer); timer = null; x.classList.toggle('auto', seen && side.matches);
        if (seen && side.matches) { tick(); timer = setInterval(function () { if (document.hidden) return; at = (at + 1) % li.length; open(li[at]); tick(); }, 6500); }
      }, { threshold: 0.35 }).observe(x);
      ['pointerover', 'pointerdown', 'focusin'].forEach(function (n) { x.addEventListener(n, stop); });
    }
    x.append(hl); place(); addEventListener('resize', place); if (document.fonts) document.fonts.ready.then(place);
  });

  // Typed line in the hero: runs through the list once, then rests on the last one.
  var ty = document.querySelector('[data-words]');
  if (ty && !still) {
    var ws = ty.dataset.words.split('|'), wi = 0, ci = 0, del = false; ty.textContent = ''; ty.classList.add('typing');
    (function step() {
      var w = ws[wi]; ci += del ? -1 : 1; ty.textContent = w.slice(0, ci);
      var wait = del ? 24 : 52;
      if (!del && ci === w.length) { if (wi === ws.length - 1) { ty.classList.remove('typing'); return; } del = true; wait = 1300; }
      else if (del && ci === 0) { del = false; wi++; wait = 260; }
      setTimeout(step, wait);
    })();
  }

  // Hero aurora: soft bands of light that drift and part around the pointer. Drawn small and scaled up, so it is cheap.
  // Without WebGL the CSS gradient on .hero shows instead.
  var sky = document.querySelector('.hero');
  if (sky) (function () {
    var cv = document.createElement('canvas'), gl = cv.getContext('webgl', { antialias: false, powerPreference: 'low-power' }); if (!gl) return;
    cv.className = 'au'; cv.setAttribute('aria-hidden', 'true');
    var vs = 'attribute vec2 a;void main(){gl_Position=vec4(a,0.,1.);}';
    var fs = 'precision highp float;uniform vec2 r,m;uniform float t,o;' +
      'float h(vec2 p){p=fract(p*vec2(123.34,456.21));p+=dot(p,p+45.32);return fract(p.x*p.y);}' +
      'float n(vec2 p){vec2 i=floor(p),f=fract(p);f=f*f*f*(f*(f*6.-15.)+10.);return mix(mix(h(i),h(i+vec2(1,0)),f.x),mix(h(i+vec2(0,1)),h(i+vec2(1,1)),f.x),f.y);}' +
      // one curtain: a wavy lower edge with light fading upwards, uneven along its length
      'float c(vec2 p,float y,float k,float s){float e=y+.30*(n(vec2(p.x*.9+k,t*s))-.5)+.12*(n(vec2(p.x*2.1-k,t*s*1.6))-.5);float d=p.y-e;' +
      'float v=d>0.?exp(-d*2.7):exp(d*9.);return v*(.45+.55*n(vec2(p.x*2.6+k*3.+d*.5,t*s*2.2)));}' +
      'void main(){vec2 u=gl_FragCoord.xy/r;vec2 p=vec2(u.x*min(r.x/r.y,2.4),u.y),q=vec2(m.x*min(r.x/r.y,2.4),m.y),d=p-q;' +
      'p-=d*o*.45*exp(-dot(d,d)*7.);p.y+=p.x*.10-.1;' +
      'float a=c(p,.12,1.7,.10),b=c(p,.40,5.3,.075),g=c(p,.66,9.1,.06);' +
      'vec3 k=mix(vec3(.945,.961,.984),vec3(.914,.941,.973),u.y);' +
      'k=mix(k,vec3(.690,.788,.918),a*.78);k=mix(k,vec3(.824,.792,.933),b*.62);k=mix(k,vec3(.730,.824,.933),g*.62);' +
      'k+=(h(gl_FragCoord.xy)-.5)/200.;gl_FragColor=vec4(k,1.);}';
    var pr = gl.createProgram();
    [[gl.VERTEX_SHADER, vs], [gl.FRAGMENT_SHADER, fs]].forEach(function (x) { var k = gl.createShader(x[0]); gl.shaderSource(k, x[1]); gl.compileShader(k); gl.attachShader(pr, k); });
    gl.linkProgram(pr); if (!gl.getProgramParameter(pr, gl.LINK_STATUS)) return;
    gl.useProgram(pr); gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer()); gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
    gl.enableVertexAttribArray(0); gl.bindAttribLocation(pr, 0, 'a'); gl.vertexAttribPointer(gl.getAttribLocation(pr, 'a'), 2, gl.FLOAT, false, 0, 0);
    var U = {}; ['r', 'm', 't', 'o'].forEach(function (x) { U[x] = gl.getUniformLocation(pr, x); });
    sky.prepend(cv);
    var tx = 0.5, ty2 = 0.5, x = 0.5, y = 0.5, on = 0, to = 0, id = 0, seen = false, prev = 0;
    var size = function () { cv.width = Math.max(1, sky.clientWidth / 2 | 0); cv.height = Math.max(1, sky.clientHeight / 2 | 0); gl.viewport(0, 0, cv.width, cv.height); };
    var paint = function (now) {
      x += (tx - x) * 0.05; y += (ty2 - y) * 0.05; on += (to - on) * 0.04;
      gl.uniform2f(U.r, cv.width, cv.height); gl.uniform2f(U.m, x, y); gl.uniform1f(U.t, 20 + now / 1000); gl.uniform1f(U.o, on); gl.drawArrays(gl.TRIANGLES, 0, 3);
    };
    var loop = function (now) { if (now - prev > 30) { prev = now; paint(now); } id = seen ? requestAnimationFrame(loop) : 0; };
    size(); paint(0);
    new ResizeObserver(function () { size(); paint(still ? 0 : performance.now()); }).observe(sky);
    cv.addEventListener('webglcontextlost', function () { seen = false; cv.remove(); });
    if (still) return;
    sky.addEventListener('pointermove', function (e) { if (e.pointerType !== 'mouse') return; var b = sky.getBoundingClientRect(); tx = (e.clientX - b.left) / b.width; ty2 = 1 - (e.clientY - b.top) / b.height; if (!to && on < 0.02) { x = tx; y = ty2; } to = 1; });
    sky.addEventListener('pointerleave', function () { to = 0; });
    new IntersectionObserver(function (es) { seen = es[0].isIntersecting; if (seen && !id) id = requestAnimationFrame(loop); }).observe(sky);
  })();

  // Hero photos: cross-fade with a slow drift. Stops off screen.
  var hp = document.querySelector('.hpic');
  if (hp && !still) addEventListener('load', function () {
    var im = [].slice.call(hp.children), at = 0, out = false;
    im.forEach(function (g) { if (g.dataset.src) g.src = g.dataset.src; }); hp.classList.add('go');
    new IntersectionObserver(function (es) { out = !es[0].isIntersecting; }).observe(hp);
    setInterval(function () {
      var n = (at + 1) % im.length; if (out || document.hidden || !im[n].naturalWidth) return;
      im[at].classList.remove('in'); at = n; im[at].classList.add('in');
    }, 6000);
  });

  // Hero figures: each digit rolls into place like an odometer.
  if (!still) document.querySelectorAll('.odo b').forEach(function (b, k) {
    var v = b.textContent.trim(), w = document.createElement('span'); w.setAttribute('aria-hidden', 'true'); w.className = 'reel';
    var fit = document.createElement('span'); fit.style.cssText = 'position:absolute;visibility:hidden'; b.append(fit);
    v.split('').forEach(function (d, i) {
      var c = document.createElement('i'); c.innerHTML = '<s>' + '0123456789'.split('').join('</s><s>') + '</s>'; c.style.transitionDelay = 0.5 + k * 0.09 + i * 0.08 + 's'; fit.textContent = d; c.style.width = fit.getBoundingClientRect().width + 'px'; w.append(c);
      requestAnimationFrame(function () { requestAnimationFrame(function () { c.style.transform = 'translateY(' + -d * 10 + '%)'; }); });
    });
    b.innerHTML = '<span class="vh">' + v + '</span>'; b.append(w);
  });

  // Brochure reader: turn the sheet by button, click, drag, swipe or arrow keys.
  var flip = document.querySelector('.flip');
  if (flip) {
    var leaf = flip.querySelector('.leaf'), book = flip.querySelector('.fbook'), stage = flip.querySelector('.fstage'), at = 0, pos = 0, anim = null, zoom = 1;
    var q = function (n) { return flip.querySelector('[data-f=' + n + ']'); };
    var set = function (v) { pos = v; leaf.style.setProperty('--r', v); leaf.classList.toggle('over', v > 0.5); };
    var go = function (n) {
      n = Math.max(0, Math.min(1, n)); at = n; flip.querySelector('.fno').textContent = 'Page ' + (n + 1) + ' of 2';
      q('prev').disabled = n === 0; q('next').disabled = n === 1; if (anim) anim.stop();
      if (still || !M) set(n); else anim = M.animate(pos, n, { type: 'spring', stiffness: 70, damping: 17, onUpdate: function (v) { set(Math.max(0, Math.min(1, v))); } });
    };
    var zm = function (z) { zoom = z; book.style.setProperty('--z', z); stage.classList.toggle('zoomed', z > 1); q('zoom').textContent = z > 1 ? 'Zoom out' : 'Zoom in'; q('zoom').setAttribute('aria-pressed', z > 1); };
    q('prev').onclick = function () { go(0); }; q('next').onclick = function () { go(1); }; q('zoom').onclick = function () { zm(zoom > 1 ? 1 : 1.7); };
    if (flip.requestFullscreen) q('full').onclick = function () { if (document.fullscreenElement) document.exitFullscreen(); else flip.requestFullscreen(); }; else q('full').hidden = true;
    document.addEventListener('fullscreenchange', function () { q('full').textContent = document.fullscreenElement ? 'Exit full screen' : 'Full screen'; });
    flip.addEventListener('keydown', function (e) { if (e.key === 'ArrowRight') go(1); else if (e.key === 'ArrowLeft') go(0); else return; e.preventDefault(); });
    var x0 = null, moved = 0;
    stage.addEventListener('pointerdown', function (e) { if (zoom > 1 || e.button) return; x0 = e.clientX; moved = 0; if (anim) anim.stop(); });
    addEventListener('pointermove', function (e) { if (x0 === null) return; moved = e.clientX - x0; if (Math.abs(moved) > 6) set(Math.max(0, Math.min(1, at - moved / leaf.clientWidth))); });
    addEventListener('pointerup', function () { if (x0 === null) return; x0 = null; if (Math.abs(moved) < 7) go(at ? 0 : 1); else go(pos > (at ? 0.75 : 0.25) ? 1 : 0); });
    addEventListener('pointercancel', function () { if (x0 !== null) { x0 = null; go(at); } });
    go(0);
  }

  // Class photos: slides travel along a shallow curve while each picture shifts inside its frame.
  // Add a photo by adding a list item; the count and the loop follow.
  // Student videos: a silent preview on hover, then the card opens and plays with sound.
  var cards = [].slice.call(document.querySelectorAll('.stuc')), clock = function (s) { s = Math.floor(s || 0); return Math.floor(s / 60) + ':' + ('0' + s % 60).slice(-2); };
  cards.forEach(function (c) {
    var q = function (s) { return c.querySelector(s); }, v = q('video'), hit = q('.stuh'), bar = q('.stus'), tag = q('.stul'), name = q('strong').textContent, nap, tx = 0, ty = 0, lx = 0, ly = 0, raf = 0;
    v.removeAttribute('controls'); v.tabIndex = -1;
    var is = function (k) { return c.classList.contains(k); };
    var play = function () { var p = v.play(); if (p) p.catch(function () { if (!is('open')) c.classList.remove('peek'); else sync(); }); };
    var wake = function () { c.classList.remove('idle'); clearTimeout(nap); if (is('open') && !v.paused) nap = setTimeout(function () { if (!q('.stub').contains(document.activeElement) || !document.activeElement.matches(':focus-visible')) c.classList.add('idle'); }, 2600); };
    var sync = function () { var p = v.paused; c.classList.toggle('paused', p); q('.stut').setAttribute('aria-label', p ? 'Play' : 'Pause'); hit.setAttribute('aria-label', (is('open') && !p ? 'Pause ' : 'Play ') + name + "'s video"); wake(); };
    var paint = function () { var d = v.duration || 0, p = d ? v.currentTime / d * 100 : 0; if (is('open')) { bar.value = p; bar.style.setProperty('--p', p + '%'); bar.setAttribute('aria-valuetext', clock(v.currentTime) + ' of ' + clock(d)); q('.stux').textContent = clock(v.currentTime); } };
    var widen = function () { cards.forEach(function (o) { o.classList.toggle('wide', o === c); }); }, busy = function () { return cards.some(function (o) { return o !== c && o.classList.contains('open') && !o.classList.contains('paused'); }); };
    c.close = function () { c.classList.remove('open', 'peek', 'idle', 'paused'); v.pause(); if (v.readyState) v.currentTime = 0; sync(); c.classList.remove('paused'); };
    var open = function () { cards.forEach(function (o) { if (o !== c) o.close(); }); if (v.readyState) v.currentTime = 0; v.muted = false; q('.stum').setAttribute('aria-pressed', 'false'); c.classList.remove('peek', 'mute'); c.classList.add('open'); widen(); play(); sync(); };
    var toggle = function () { if (!is('open')) open(); else if (v.paused) play(); else v.pause(); };
    hit.addEventListener('click', toggle); q('.stut').addEventListener('click', toggle);
    q('.stum').addEventListener('click', function () { v.muted = !v.muted; c.classList.toggle('mute', v.muted); this.setAttribute('aria-pressed', v.muted); });
    bar.addEventListener('input', function () { if (v.duration) v.currentTime = bar.value / 100 * v.duration; paint(); wake(); });
    v.addEventListener('timeupdate', paint);
    ['play', 'pause'].forEach(function (n) { v.addEventListener(n, function () { if (is('open')) sync(); }); });
    v.addEventListener('ended', function () { if (is('open')) c.close(); else v.currentTime = 0; });
    c.addEventListener('pointermove', wake); c.addEventListener('focusin', function (e) { wake(); if (e.target.matches(':focus-visible') && !busy()) widen(); });
    if (!still && matchMedia('(hover:hover)').matches) {
      var follow = function () { lx += (tx - lx) * 0.18; ly += (ty - ly) * 0.18; tag.style.transform = 'translate3d(' + lx.toFixed(1) + 'px,' + ly.toFixed(1) + 'px,0)'; raf = is('peek') ? requestAnimationFrame(follow) : 0; };
      var aim = function (e) { var r = c.getBoundingClientRect(), w = tag.offsetWidth; tx = Math.max(10, Math.min(r.width - w - 10, e.clientX - r.left - w / 2)); ty = Math.max(10, Math.min(r.height - 140, e.clientY - r.top - 56)); };
      c.addEventListener('pointerenter', function (e) { if (is('open') || e.pointerType === 'touch' || busy()) return; widen(); cards.forEach(function (o) { if (o !== c && o.classList.contains('open')) o.close(); }); aim(e); lx = tx; ly = ty; v.muted = true; c.classList.add('peek'); play(); if (!raf) follow(); });
      c.addEventListener('pointermove', aim);
      c.addEventListener('pointerleave', function () { if (!is('open')) { c.classList.remove('peek'); v.pause(); } });
    }
  });
  var ph = document.querySelector('.ph');
  if (ph) {
    var ul = ph.querySelector('ul'), real = ul.children.length, sl, cur = 0, want = 0, mv = null, sx = null, from = 0, far = 0, last = 0, speed = 0;
    while (ul.children.length < 6) [].slice.call(ul.children, 0, real).forEach(function (l) { var k = l.cloneNode(true); k.setAttribute('aria-hidden', 'true'); ul.append(k); });
    sl = [].slice.call(ul.children); ph.classList.add('on');
    var place = function (v) {
      cur = v; var n = sl.length, w = sl[0].offsetWidth, gap = innerWidth < 700 ? 14 : 28;
      sl.forEach(function (l, i) {
        var d = ((i - v + n / 2) % n + n) % n - n / 2, a = Math.min(1.6, Math.abs(d));
        l.style.transform = 'translate3d(' + (d * (w + gap)).toFixed(1) + 'px,' + (a * a * w * 0.045).toFixed(1) + 'px,0) rotate(' + (Math.max(-1.6, Math.min(1.6, d)) * 3).toFixed(2) + 'deg)';
        l.style.visibility = Math.abs(d) > n / 2 - 0.6 ? 'hidden' : '';
        l.firstElementChild.style.transform = 'translate3d(' + (still ? 0 : Math.max(-1, Math.min(1, d)) * -5.5).toFixed(2) + '%,0,0)';
      });
    };
    var show = function (n) {
      want = n; var no = (n % real + real) % real, at = (n % sl.length + sl.length) % sl.length;
      sl.forEach(function (l, i) { l.classList.toggle('at', i === at); });
      document.querySelector('.phb .fno').textContent = 'Photo ' + (no + 1) + ' of ' + real;
      if (mv) mv.stop();
      if (still || !M) place(n); else mv = M.animate(cur, n, { type: 'spring', stiffness: 90, damping: 20, onUpdate: place });
    };
    document.querySelectorAll('.phb button').forEach(function (b) { b.addEventListener('click', function () { show(want + +b.dataset.p); }); });
    ph.addEventListener('keydown', function (e) { if (e.key === 'ArrowRight') show(want + 1); else if (e.key === 'ArrowLeft') show(want - 1); else return; e.preventDefault(); });
    ph.addEventListener('pointerdown', function (e) { if (e.button) return; sx = last = e.clientX; from = cur; far = speed = 0; if (mv) mv.stop(); });
    addEventListener('pointermove', function (e) { if (sx === null) return; far = e.clientX - sx; speed = speed * 0.6 + (e.clientX - last) * 0.4; last = e.clientX; if (Math.abs(far) > 5) place(from - far / sl[0].offsetWidth); });
    addEventListener('pointerup', function (e) {
      if (sx === null) return; sx = null;
      if (Math.abs(far) > 5) { var t = Math.round(cur - speed / 30); show(Math.max(Math.round(from) - 1, Math.min(Math.round(from) + 1, t))); return; }
      var r = ph.getBoundingClientRect(), half = sl[0].offsetWidth / 2, x = e.clientX - r.left - r.width / 2;
      show(x > half ? want + 1 : x < -half ? want - 1 : want);
    });
    addEventListener('pointercancel', function () { if (sx !== null) { sx = null; show(want); } });
    addEventListener('resize', function () { place(cur); });
    show(0); place(0);
  }
})();
