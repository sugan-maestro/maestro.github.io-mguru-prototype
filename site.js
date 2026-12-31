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
})();
