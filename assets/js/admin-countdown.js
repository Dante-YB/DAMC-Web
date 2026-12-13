(function(){
  'use strict';
  function init(){
    var shell=document.querySelector('[data-damc-admin-countdown]');
    if(!shell)return;
    var target=new Date(shell.getAttribute('data-damc-admin-countdown')).getTime();
    if(!Number.isFinite(target))return;
    var zone=shell.getAttribute('data-damc-timezone')||'America/Santiago';
    var chileClock=shell.querySelector('[data-damc-admin-chile-time]');
    var daysLabel=shell.querySelector('[data-damc-admin-days-label]');
    var formatter=null;
    try{
      formatter=new Intl.DateTimeFormat('es-CL',{timeZone:zone,hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:false});
    }catch(e){}
    var units={
      days:shell.querySelector('[data-damc-admin-days]'),
      hours:shell.querySelector('[data-damc-admin-hours]'),
      minutes:shell.querySelector('[data-damc-admin-minutes]'),
      seconds:shell.querySelector('[data-damc-admin-seconds]')
    };
    var grid=shell.querySelector('.damc-admin-countdown-grid');
    var finished=shell.querySelector('.damc-admin-countdown-finished');
    var reduced=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var previous={days:null,hours:null,minutes:null,seconds:null};
    var timer=null;
    function pad(n){return String(Math.max(0,n)).padStart(2,'0');}
    function setUnit(key,value){
      var el=units[key];
      if(!el)return;
      value=String(value);
      if(previous[key]===value&&el.textContent===value)return;
      previous[key]=value;
      el.textContent=value;
      if(reduced)return;
      var card=el.closest('.damc-admin-countdown-card');
      if(!card)return;
      card.classList.remove('is-tick');
      void card.offsetWidth;
      card.classList.add('is-tick');
      if(card._damcTimer)window.clearTimeout(card._damcTimer);
      card._damcTimer=window.setTimeout(function(){card.classList.remove('is-tick');},360);
    }
    function update(){
      var now=Date.now();
      if(chileClock&&formatter){
        try{chileClock.textContent=formatter.format(new Date(now));}catch(e){}
      }
      var diff=target-now;
      if(diff<=0){
        setUnit('days','00');setUnit('hours','00');setUnit('minutes','00');setUnit('seconds','00');
        if(grid)grid.hidden=true;
        if(finished)finished.hidden=false;
        shell.classList.add('is-finished');
        if(timer)window.clearInterval(timer);
        return;
      }
      var total=Math.floor(diff/1000);

      /* Diferencia real de fecha calendario en Chile. Si el objetivo es mañana,
         mostrar "Mañana" y conservar el conteo exacto de horas/min/seg. */
      var dateFormatter=null;
      try{dateFormatter=new Intl.DateTimeFormat('en-CA',{timeZone:zone,year:'numeric',month:'2-digit',day:'2-digit'});}catch(e){}
      var calendarDays=Math.max(0,Math.ceil(diff/86400000));
      if(dateFormatter){
        try{
          var nowParts=dateFormatter.formatToParts(new Date(now));
          var targetParts=dateFormatter.formatToParts(new Date(target));
          function partsToUtc(parts){
            var map={};
            parts.forEach(function(part){if(part.type!=='literal')map[part.type]=part.value;});
            return Date.UTC(Number(map.year),Number(map.month)-1,Number(map.day));
          }
          calendarDays=Math.max(0,Math.round((partsToUtc(targetParts)-partsToUtc(nowParts))/86400000));
        }catch(e){}
      }
      if(daysLabel)daysLabel.textContent=calendarDays===1?'Mañana':'Días';
      setUnit('days',calendarDays);
      setUnit('hours',pad(Math.floor((total%86400)/3600)));
      setUnit('minutes',pad(Math.floor((total%3600)/60)));
      setUnit('seconds',pad(total%60));
    }
    update();
    timer=window.setInterval(update,1000);
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);
  else init();
})();
