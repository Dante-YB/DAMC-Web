/* D.A.M.C Web v2.43.14: filtro accesible, solo portada de Gabinete 2046. */
(function () {
  'use strict';
  function normalize(value) {
    var text = String(value || '').toLocaleLowerCase('es').trim();
    return typeof text.normalize === 'function' ? text.normalize('NFD').replace(/[\u0300-\u036f]/g, '') : text;
  }
  function ready() {
    var search = document.getElementById('cab-fusion-search');
    var list = document.getElementById('cab-fusion-items');
    if (!search || !list) return;
    var items = [].slice.call(document.querySelectorAll('[data-cab-fusion-item]'));
    var message = document.getElementById('cab-fusion-results');
    var empty = document.querySelector('[data-cab-fusion-empty]');
    var clear = document.querySelector('[data-cab-fusion-clear]');
    function update() {
      var query = normalize(search.value);
      var count = 0;
      items.forEach(function (el) {
        var term = normalize(el.getAttribute('data-search') + ' ' + el.textContent);
        var visible = !query || term.indexOf(query) !== -1;
        el.hidden = !visible;
        if (visible) count++;
      });
      list.classList.toggle('is-filtered', Boolean(query));
      if (message) message.textContent = count + (count === 1 ? ' sección disponible' : ' secciones disponibles');
      if (empty) empty.hidden = count !== 0;
      if (clear) clear.hidden = !query;
    }
    search.addEventListener('input', update);
    search.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && search.value) { search.value = ''; update(); e.preventDefault(); }
    });
    if (clear) clear.addEventListener('click', function () { search.value = ''; update(); search.focus(); });
    update();
    var shortcuts = [].slice.call(document.querySelectorAll('.cab2046-signature-shortcuts a[href^="#"]'));
    var sections = shortcuts.map(function (link) { return document.getElementById(link.hash.slice(1)); }).filter(Boolean);
    if ('IntersectionObserver' in window && sections.length) {
      var obs = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          shortcuts.forEach(function (link) { link.classList.toggle('is-current', link.hash === '#' + entry.target.id); });
        });
      }, {rootMargin: '-25% 0px -65% 0px'});
      sections.forEach(function (section) { obs.observe(section); });
    }
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ready);
  else ready();
})();
