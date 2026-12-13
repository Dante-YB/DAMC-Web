/* D.A.M.C Web 2.39.0 — optional navigation for the bilingual 404. */
(function(){
  'use strict';
  var back=document.querySelector('[data-damc-404-back]');
  if(!back)return;
  function canGoBack(){
    if(window.history.length<2 || !document.referrer)return false;
    try{
      var previous=new URL(document.referrer);
      return previous.origin===window.location.origin && previous.href!==window.location.href && /^https?:$/.test(previous.protocol);
    }catch(e){return false;}
  }
  function update(){back.hidden=!canGoBack();}
  back.addEventListener('click',function(){if(canGoBack())window.history.back();else update();});
  window.addEventListener('pageshow',update);
  update();
})();
