/* D.A.M.C Web 2.42.0: optional reopening countdown and shared theme preference. */
(function(){
  'use strict';
  var root=document.documentElement,theme=document.querySelector('[data-section-theme]'),retry=document.querySelector('[data-section-retry]');
  if(theme)theme.addEventListener('click',function(){var next=root.getAttribute('data-theme')==='dark'?'light':'dark';root.setAttribute('data-theme',next);try{localStorage.setItem('damc-theme',next);}catch(e){}});
  if(retry)retry.addEventListener('click',function(){window.location.reload();});
  window.addEventListener('storage',function(event){if(event.key==='damc-theme'&&(event.newValue==='light'||event.newValue==='dark'))root.setAttribute('data-theme',event.newValue);});
  var box=document.querySelector('[data-section-countdown]');if(!box)return;
  var end=Number(box.getAttribute('data-end')),timer=null,reloaded=false;
  if(!Number.isFinite(end)||end<=0)return;
  function set(unit,value){var node=box.querySelector('[data-unit="'+unit+'"]');if(node)node.textContent=String(Math.max(0,value)).padStart(2,'0');}
  function tick(){
    var seconds=Math.max(0,Math.ceil((end-Date.now())/1000));
    set('days',Math.floor(seconds/86400));set('hours',Math.floor(seconds%86400/3600));set('minutes',Math.floor(seconds%3600/60));set('seconds',seconds%60);
    if(seconds===0){if(!reloaded){reloaded=true;window.location.reload();}return;}
    timer=window.setTimeout(tick,1000);
  }
  tick();
  window.addEventListener('pagehide',function(){if(timer!==null){window.clearTimeout(timer);timer=null;}});
  window.addEventListener('pageshow',function(event){if(event.persisted&&!reloaded){if(timer!==null)window.clearTimeout(timer);tick();}});
})();
