/* D.A.M.C Web v2.42.18 — Cuenta regresiva Orbital Glass Pro (solo parte publica).
 * Reloj real: dias completos, horas, minutos y segundos. Sin dependencias.
 */
(function () {
  'use strict';

  function pad(value) { return String(value).padStart(2, '0'); }

  function activate() {
    var banners = document.querySelectorAll('[data-damc-rebrand-target]');
    banners.forEach(function (banner) {
      var targetString = banner.getAttribute('data-damc-rebrand-target');
      var target = new Date(targetString).getTime();
      if (!Number.isFinite(target)) { return; }

      var days = banner.querySelector('[data-rebrand-days]');
      var hours = banner.querySelector('[data-rebrand-hours]');
      var minutes = banner.querySelector('[data-rebrand-minutes]');
      var seconds = banner.querySelector('[data-rebrand-seconds]');
      var progress = banner.querySelector('[data-rebrand-progress]');
      var track = banner.querySelector('.damc-rebrand-progress');
      var timer = banner.querySelector('.damc-rebrand-timer');
      var phaseLabel = banner.querySelector('[data-rebrand-phase]');
      var pctLabel = banner.querySelector('[data-rebrand-percent]');
      var rings = {
        days: banner.querySelector('[data-rebrand-unit="days"]'),
        hours: banner.querySelector('[data-rebrand-unit="hours"]'),
        minutes: banner.querySelector('[data-rebrand-unit="minutes"]'),
        seconds: banner.querySelector('[data-rebrand-unit="seconds"]')
      };
      var en = (document.documentElement.lang || '').toLowerCase().startsWith('en');
      if (!days || !hours || !minutes || !seconds) { return; }

      var last = { days: null, hours: null, minutes: null, seconds: null };
      var timerId = null;
      var motionQuery = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
      var isReducedMotion = !!(motionQuery && motionQuery.matches);
      if (motionQuery && motionQuery.addEventListener) {
        motionQuery.addEventListener('change', function (evt) {
          isReducedMotion = evt.matches;
          if (isReducedMotion) {
            banner.querySelectorAll('[data-previous]').forEach(function (el) {
              el.removeAttribute('data-previous');
            });
          }
        });
      }

      function paintDigit(element, key, value) {
        var text = key === 'days' ? String(value) : pad(value);
        if (last[key] === text) { return; }
        if (isReducedMotion) {
          element.removeAttribute('data-previous');
          element.classList.remove('damc-rebrand-digit-flip');
        }
        if (!isReducedMotion && last[key] !== null) {
          /* El numero previo solo se muestra en una capa visual CSS. */
          element.setAttribute('data-previous', last[key]);
        }
        element.textContent = text;
        last[key] = text;
        if (!isReducedMotion) {
          element.classList.remove('damc-rebrand-digit-flip');
          /* Animacion breve de giro 3D al cambiar el valor. */
          void element.offsetWidth;
          element.classList.add('damc-rebrand-digit-flip');
          if (key === 'seconds') {
            var tile = element.closest('.damc-orbit-slot') || element.closest('.damc-signature-unit') || element.closest('.damc-rebrand-clock-unit');
            if (tile) {
              tile.classList.remove('damc-rebrand-second-bump');
              void tile.offsetWidth;
              tile.classList.add('damc-rebrand-second-bump');
            }
          }
        }
      }

      function update() {
        var remaining = target - Date.now();
        if (remaining <= 0) {
          banner.hidden = true;
          if (timerId !== null) { window.clearInterval(timerId); }
          return;
        }
        /* Detalles especiales solo en el ultimo dia y la ultima hora. */
        banner.classList.toggle('damc-rebrand-week', remaining <= 604800000);
        banner.classList.toggle('damc-rebrand-near', remaining <= 86400000);
        banner.classList.toggle('damc-rebrand-last-hour', remaining <= 3600000);

        /* Los cuatro valores forman una unica duracion exacta. */
        var fullSeconds = Math.floor(remaining / 1000);
        var fullDays = Math.floor(fullSeconds / 86400);
        var h = Math.floor((fullSeconds % 86400) / 3600);
        var m = Math.floor((fullSeconds % 3600) / 60);
        var s = fullSeconds % 60;
        paintDigit(days, 'days', fullDays);
        paintDigit(hours, 'hours', h);
        paintDigit(minutes, 'minutes', m);
        paintDigit(seconds, 'seconds', s);

        /* Barra real del tramo de 24 horas hasta el siguiente cambio de dia.
         * Vuelve a cero cuando disminuye el contador de dias. */
        var remainingInDay = remaining % 86400000;
        var percent = Math.max(0, Math.min(100,
          (1 - remainingInDay / 86400000) * 100));
        if (progress) { progress.style.width = percent.toFixed(3) + '%'; }
        /* Progress of each countdown cycle: shown with 4 light rings. */
        banner.style.setProperty('--damc-rebrand-phase', (percent * 3.6).toFixed(2) + 'deg');
        var weekPercent = (1 - (remaining % 604800000) / 604800000) * 100;
        var hourPercent = (1 - (remaining % 86400000) / 86400000) * 100;
        var minutePercent = (1 - (remaining % 3600000) / 3600000) * 100;
        var secondPercent = (1 - (remaining % 60000) / 60000) * 100;
        [ ['days', weekPercent], ['hours', hourPercent],
          ['minutes', minutePercent], ['seconds', secondPercent] ].forEach(function (entry) {
          if (rings[entry[0]]) {
            rings[entry[0]].style.setProperty('--damc-ring',
              (Math.max(0,Math.min(100,entry[1])) * 3.6).toFixed(2) + 'deg');
            rings[entry[0]].style.setProperty('--damc-fraction',
              (Math.max(0,Math.min(100,entry[1])) / 100).toFixed(4));
          }
        });
        if (pctLabel) { pctLabel.textContent = Math.round(percent) + '%'; }
        var phase = remaining <= 3600000 ? (en ? 'FINAL HOUR' : 'ÚLTIMA HORA') :
                    remaining <= 86400000 ? (en ? 'FINAL DAY' : 'ÚLTIMO DÍA') :
                    remaining <= 604800000 ? (en ? 'FINAL WEEK' : 'RECTA FINAL') :
                    (en ? 'COMING SOON' : 'PRÓXIMAMENTE');
        if (phaseLabel && phaseLabel.textContent !== phase) {
          phaseLabel.textContent = phase;
        }
        if (track) { track.setAttribute('aria-valuenow', String(Math.round(percent))); }

        /* Una etiqueta inteligible para tecnologias de asistencia. */
        if (timer && (last._lastA11yMinute !== fullDays + ':' + h + ':' + m)) {
          timer.setAttribute('aria-label', en ?
            fullDays + ' days, ' + h + ' hours and ' + m + ' minutes remaining' :
            'Faltan ' + fullDays + ' días, ' + h + ' horas y ' + m + ' minutos');
          last._lastA11yMinute = fullDays + ':' + h + ':' + m;
        }
      }

      function startClock() {
        if (timerId !== null) { window.clearInterval(timerId); timerId = null; }
        update();
        if (!banner.hidden && !document.hidden) {
          timerId = window.setInterval(update, 1000);
        }
      }
      startClock();
      document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
          banner.classList.add('damc-rebrand-paused');
          if (timerId !== null) { window.clearInterval(timerId); timerId = null; }
        } else {
          banner.classList.remove('damc-rebrand-paused');
          startClock();
        }
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', activate, { once: true });
  } else { activate(); }
}());
