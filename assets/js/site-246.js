/* D.A.M.C Web 2.42.6 — announcement dismissal without blocking page content. */
(function(){'use strict';
  function boot(){
    document.querySelectorAll('[data-damc-246-announcement]').forEach(function(panel){
      var id=panel.getAttribute('data-damc-246-announcement');
      var key='damc-notice-dismissed-'+id;
      try{if(window.localStorage.getItem(key)==='1'){panel.hidden=true;return;}}catch(e){}
      var btn=panel.querySelector('[data-damc-246-dismiss]');
      if(!btn)return;
      btn.addEventListener('click',function(){
        panel.hidden=true;
        try{window.localStorage.setItem(key,'1');}catch(e){}
      });
    });
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',boot,{once:true});else boot();
})();
