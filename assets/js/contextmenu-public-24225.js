/** D.A.M.C Web v2.42.25 — solo en sitio público y solo cuando el admin lo habilita. */
(function () {
  'use strict';

  function canUseNativeMenu(node) {
    if (!node || typeof node.closest !== 'function') return false;
    return Boolean(node.closest('input, textarea, select, option, [contenteditable=""], [contenteditable="true"], [role="textbox"], [data-allow-contextmenu]'));
  }

  document.addEventListener('contextmenu', function (event) {
    // No interceptar la tecla de menú / Shift+F10 ni otras acciones accesibles.
    if (event.button !== 2 || event.shiftKey) return;
    // No impedir la interacción táctil ni el lápiz, si el navegador lo informa.
    if (event.pointerType && event.pointerType !== 'mouse') return;
    if (canUseNativeMenu(event.target)) return;
    event.preventDefault();
  }, { capture: true });
})();
