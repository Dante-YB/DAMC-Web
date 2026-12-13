/* D.A.M.C Web 2.42.31 — self-contained, progressive enhancement for the public MP4 player. */
(function () {
  'use strict';
  var root = document.querySelector('[data-damctv-pro-player]');
  if (!root) return;
  var video = root.querySelector('video[data-damctv-video]');
  var controls = root.querySelector('[data-damctv-controls]');
  if (!video || !controls || !('play' in video)) return;
  function el(name) { return root.querySelector('[data-damctv-' + name + ']'); }
  var bigPlay = el('big-play');
  var play = el('play');
  var back = el('back');
  var forward = el('forward');
  var timeline = el('timeline');
  var currentTime = el('current');
  var duration = el('duration');
  var volume = el('volume');
  var mute = el('mute');
  var rate = el('rate');
  var pip = el('pip');
  var fullscreen = el('fullscreen');
  var theater = el('theater');
  var feedback = el('feedback');
  var lastVolume = 1;
  var lastMessage = '';
  var dragging = false;
  var idleTimer;
  var feedbackTimer;
  var liveAnnounce = el('announcement');
  function format(seconds) {
    if (!Number.isFinite(seconds) || seconds < 0) return '0:00';
    seconds = Math.floor(seconds);
    var hrs = Math.floor(seconds / 3600), mins = Math.floor(seconds % 3600 / 60), sec = seconds % 60;
    return (hrs ? hrs + ':' + String(mins).padStart(2, '0') : String(mins)) + ':' + String(sec).padStart(2, '0');
  }
  function message(text, isError) {
    if (!feedback) return;
    feedback.textContent = text;
    feedback.classList.toggle('is-error', !!isError);
    feedback.classList.add('is-visible');
    if (liveAnnounce && text !== lastMessage) { liveAnnounce.textContent = text; lastMessage = text; }
    window.clearTimeout(feedbackTimer);
    if (!isError) feedbackTimer = window.setTimeout(function () { feedback.classList.remove('is-visible'); }, 1700);
  }
  function setIdle() {
    window.clearTimeout(idleTimer);
    root.classList.remove('is-idle');
    if (!video.paused && !video.ended) idleTimer = window.setTimeout(function () {
      if (!root.matches(':focus-within')) root.classList.add('is-idle');
    }, 3000);
  }
  function updatePlayback() {
    var isPlaying = !video.paused && !video.ended;
    root.classList.toggle('is-playing', isPlaying);
    root.classList.toggle('is-paused', !isPlaying);
    if (play) { play.setAttribute('aria-label', isPlaying ? 'Pausar video' : 'Reproducir video'); play.setAttribute('title', isPlaying ? 'Pausar (K o Espacio)' : 'Reproducir (K o Espacio)'); }
    if (bigPlay) bigPlay.setAttribute('aria-label', 'Reproducir video');
    setIdle();
  }
  function togglePlayback() {
    if (video.paused || video.ended) {
      var promise = video.play();
      if (promise && typeof promise.catch === 'function') promise.catch(function () { message('No se pudo iniciar el video', true); });
    } else video.pause();
  }
  function updateTime() {
    var max = Number.isFinite(video.duration) && video.duration > 0 ? video.duration : 0;
    if (currentTime) currentTime.textContent = format(video.currentTime);
    if (duration) duration.textContent = max ? format(max) : '--:--';
    if (timeline) {
      timeline.disabled = !max;
      if (!dragging) timeline.value = max ? Math.round(1000 * video.currentTime / max) : 0;
      var played = max ? Math.min(100, Math.max(0, 100 * video.currentTime / max)) : 0;
      timeline.style.setProperty('--played', played + '%');
      timeline.setAttribute('aria-valuetext', format(video.currentTime) + ' de ' + (max ? format(max) : 'duración desconocida'));
      var buffered = 0;
      try { if (video.buffered.length) buffered = 100 * video.buffered.end(video.buffered.length - 1) / max; } catch (e) { /* not seekable yet */ }
      timeline.style.setProperty('--buffered', (Number.isFinite(buffered) ? Math.min(100, Math.max(played, buffered)) : 0) + '%');
    }
  }
  function seek(seconds) {
    if (!Number.isFinite(video.duration) || !video.duration) return;
    try { video.currentTime = Math.max(0, Math.min(video.duration, seconds)); } catch (e) { /* browser media restrictions */ }
    updateTime(); setIdle();
  }
  function updateVolume() {
    var isMuted = video.muted || video.volume === 0;
    if (mute) { mute.setAttribute('aria-label', isMuted ? 'Activar sonido' : 'Silenciar'); mute.setAttribute('aria-pressed', String(isMuted)); }
    if (volume) volume.value = isMuted ? 0 : video.volume;
  }
  function isFullscreen() { return !!(document.fullscreenElement || document.webkitFullscreenElement); }
  function updateFullscreen() {
    if (fullscreen) fullscreen.setAttribute('aria-label', isFullscreen() ? 'Salir de pantalla completa' : 'Pantalla completa');
  }
  function toggleFullscreen() {
    if (isFullscreen()) { var exit = document.exitFullscreen || document.webkitExitFullscreen; if (exit) { var ret = exit.call(document); if (ret && ret.catch) ret.catch(function () {}); } return; }
    var enter = root.requestFullscreen || root.webkitRequestFullscreen;
    if (enter) { var promise = enter.call(root); if (promise && promise.catch) promise.catch(function () { message('Pantalla completa no disponible'); }); }
    else if (typeof video.webkitEnterFullscreen === 'function') video.webkitEnterFullscreen();
    else message('Pantalla completa no disponible');
  }
  function togglePiP() {
    if (!document.pictureInPictureEnabled || typeof video.requestPictureInPicture !== 'function') return;
    var p;
    try { p = document.pictureInPictureElement === video ? document.exitPictureInPicture() : video.requestPictureInPicture(); }
    catch (e) { message('Mini reproductor no disponible'); return; }
    if (p && p.catch) p.catch(function () { message('Mini reproductor no disponible'); });
  }
  try {
    // Only replace native controls when all essential custom controls exist.
    if (!play || !timeline || !currentTime || !duration || !bigPlay) return;
    play.addEventListener('click', togglePlayback);
    bigPlay.addEventListener('click', togglePlayback);
    video.addEventListener('click', function () { togglePlayback(); });
    if (back) back.addEventListener('click', function () { seek(video.currentTime - 10); });
    if (forward) forward.addEventListener('click', function () { seek(video.currentTime + 10); });
    timeline.addEventListener('input', function () { dragging = true; if (Number.isFinite(video.duration)) { if (currentTime) currentTime.textContent = format(video.duration * Number(timeline.value) / 1000); timeline.style.setProperty('--played', (100 * Number(timeline.value) / 1000) + '%'); } });
    timeline.addEventListener('change', function () { dragging = false; seek(video.duration * Number(timeline.value) / 1000); });
    timeline.addEventListener('blur', function () { dragging = false; updateTime(); });
    if (mute) mute.addEventListener('click', function () {
      if (video.muted || !video.volume) { video.muted = false; if (!video.volume) video.volume = lastVolume || .8; }
      else { lastVolume = video.volume; video.muted = true; }
      updateVolume();
    });
    if (volume) volume.addEventListener('input', function () { video.volume = Number(volume.value); video.muted = !video.volume; if (video.volume) lastVolume = video.volume; updateVolume(); });
    if (rate) rate.addEventListener('change', function () { video.playbackRate = Number(rate.value) || 1; message('Velocidad ' + rate.value + '×'); });
    if (pip) { if (!document.pictureInPictureEnabled || typeof video.requestPictureInPicture !== 'function') pip.hidden = true; else pip.addEventListener('click', togglePiP); }
    if (fullscreen) fullscreen.addEventListener('click', toggleFullscreen);
    if (theater) theater.addEventListener('click', function () {
      var mode = root.classList.toggle('is-theater');
      theater.setAttribute('aria-pressed', String(mode));
      theater.setAttribute('aria-label', mode ? 'Salir del modo cine' : 'Activar modo cine');
    });
    video.addEventListener('play', updatePlayback);
    video.addEventListener('pause', updatePlayback);
    video.addEventListener('ended', function () { updatePlayback(); message('Reproducción terminada'); });
    video.addEventListener('timeupdate', updateTime);
    video.addEventListener('loadedmetadata', updateTime);
    video.addEventListener('progress', updateTime);
    video.addEventListener('durationchange', updateTime);
    video.addEventListener('volumechange', updateVolume);
    video.addEventListener('waiting', function () { message('Cargando video…'); });
    video.addEventListener('playing', function () { if (feedback) feedback.classList.remove('is-visible'); });
    video.addEventListener('error', function () { message('No se pudo cargar el MP4. Comprueba la URL o el archivo.', true); root.classList.remove('is-idle'); });
    root.addEventListener('pointermove', setIdle);
    root.addEventListener('focusin', setIdle);
    root.addEventListener('pointerleave', function () { setIdle(); });
    root.addEventListener('keydown', function (event) {
      if (event.altKey || event.ctrlKey || event.metaKey) return;
      var tag = event.target && event.target.tagName;
      if (tag === 'INPUT' || tag === 'SELECT' || tag === 'BUTTON' || tag === 'TEXTAREA') return;
      var key = event.key.toLowerCase();
      if (key === ' ' || key === 'k') { event.preventDefault(); togglePlayback(); }
      else if (key === 'arrowleft' || key === 'j') { event.preventDefault(); seek(video.currentTime - (key === 'j' ? 10 : 5)); }
      else if (key === 'arrowright' || key === 'l') { event.preventDefault(); seek(video.currentTime + (key === 'l' ? 10 : 5)); }
      else if (key === 'm') { event.preventDefault(); if (mute) mute.click(); }
      else if (key === 'f') { event.preventDefault(); toggleFullscreen(); }
    });
    document.addEventListener('fullscreenchange', updateFullscreen);
    document.addEventListener('webkitfullscreenchange', updateFullscreen);
    updateTime(); updateVolume(); updatePlayback(); updateFullscreen();
    video.controls = false;
    root.classList.add('is-enhanced');
  } catch (e) {
    video.controls = true;
    root.classList.remove('is-enhanced');
  }
})();
