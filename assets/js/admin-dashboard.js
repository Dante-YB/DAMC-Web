(function(){
  'use strict';

  function refreshDashboardColumns(){
    var body=document.body;
    if(!body || !body.classList.contains('damc-admin-dashboard')) return;
    var wrap=document.getElementById('dashboard-widgets-wrap');
    if(!wrap) return;
    var containers=wrap.querySelectorAll('.postbox-container');
    var count=0;
    containers.forEach(function(container){
      var hasBox=!!container.querySelector('.postbox');
      container.classList.toggle('damc-empty-dashboard-column',!hasBox);
      if(hasBox) count++;
    });
    body.classList.toggle('damc-dashboard-no-widgets',count===0);
  }

  function updateChileClock(){
    var clock=document.querySelector('[data-damc-admin-live-time]');
    var greeting=document.querySelector('[data-damc-admin-greeting]');
    if(!clock && !greeting) return;
    try{
      var now=new Date();
      var time=new Intl.DateTimeFormat('es-CL',{
        timeZone:'America/Santiago',hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:false
      }).format(now);
      if(clock) clock.textContent=time;

      var parts=new Intl.DateTimeFormat('en-US',{
        timeZone:'America/Santiago',hour:'numeric',hour12:false
      }).formatToParts(now);
      var hour=0;
      parts.forEach(function(part){if(part.type==='hour') hour=parseInt(part.value,10)||0;});
      if(greeting) greeting.textContent=hour<12?'Buenos días':(hour<20?'Buenas tardes':'Buenas noches');
    }catch(e){}
  }

  var clockTimer=null;
  function startClock(){
    if(clockTimer) window.clearInterval(clockTimer);
    updateChileClock();
    clockTimer=window.setInterval(updateChileClock,1000);
  }
  function stopClock(){
    if(clockTimer){window.clearInterval(clockTimer);clockTimer=null;}
  }
  function boot(){
    refreshDashboardColumns();
    if(document.hidden) updateChileClock();
    else startClock();
    document.addEventListener('visibilitychange',function(){
      if(document.hidden) stopClock();
      else startClock();
    });
  }

  if(document.readyState==='loading') document.addEventListener('DOMContentLoaded',boot);
  else boot();
  window.addEventListener('load',refreshDashboardColumns);
})();
