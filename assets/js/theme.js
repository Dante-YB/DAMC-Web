(function(){
  'use strict';

  function damcCleanHostingQuery(){
    try{
      var url=new URL(window.location.href);
      if(!url.searchParams.has('i'))return;
      url.searchParams.delete('i');
      var clean=url.pathname+(url.searchParams.toString()?'?'+url.searchParams.toString():'')+url.hash;
      window.history.replaceState(window.history.state,'',clean);
    }catch(e){}
  }
  damcCleanHostingQuery();


  var root=document.documentElement;
  var body=document.body;
  var menuBtn=document.querySelector('.menu-toggle');
  var nav=document.getElementById('primary-nav');
  var navOverlay=document.querySelector('.nav-overlay');
  var navCloseBtn=document.querySelector('.mobile-nav-close');
  var desktopMega=document.getElementById('desktop-mega-menu');
  var desktopMegaClose=desktopMega?desktopMega.querySelector('.desktop-mega-close'):null;
  var themeBtns=document.querySelectorAll('.theme-toggle');

  function isMobileMenu(){ return window.innerWidth<=1024; }
  function isAnyMenuOpen(){
    return !!((nav&&nav.classList.contains('is-open'))||(desktopMega&&desktopMega.classList.contains('is-open')));
  }
  function setDocumentMenuLock(open){
    if(body)body.classList.toggle('damc-menu-open',open);
    root.classList.toggle('damc-menu-open',open);
  }
  function closeMobileMenu(){
    if(!nav)return;
    nav.classList.remove('is-open');
    nav.setAttribute('aria-hidden','true');
    nav.inert=true;
    if(navOverlay){navOverlay.classList.remove('is-visible');navOverlay.hidden=true;}
  }
  function closeDesktopMenu(){
    if(!desktopMega)return;
    desktopMega.classList.remove('is-open');
    desktopMega.setAttribute('aria-hidden','true');
    desktopMega.inert=true;
    desktopMega.hidden=true;
  }
  function syncMenuA11y(){
    if(!menuBtn||!nav)return;
    if(isMobileMenu()){
      closeDesktopMenu();
      var mobileOpen=nav.classList.contains('is-open');
      nav.setAttribute('aria-hidden',mobileOpen?'false':'true');
      nav.inert=!mobileOpen;
      menuBtn.setAttribute('aria-expanded',mobileOpen?'true':'false');
      menuBtn.classList.toggle('is-active',mobileOpen);
      setDocumentMenuLock(mobileOpen);
    }else{
      closeMobileMenu();
      var desktopOpen=desktopMega&&desktopMega.classList.contains('is-open');
      menuBtn.setAttribute('aria-expanded',desktopOpen?'true':'false');
      menuBtn.classList.toggle('is-active',!!desktopOpen);
      setDocumentMenuLock(!!desktopOpen);
    }
  }
  function openMenu(){
    if(!menuBtn||!nav)return;
    if(isMobileMenu()){
      closeDesktopMenu();
      nav.classList.add('is-open');
      nav.setAttribute('aria-hidden','false');
      nav.inert=false;
      if(navOverlay){navOverlay.hidden=false;navOverlay.classList.add('is-visible');}
      menuBtn.setAttribute('aria-expanded','true');
      menuBtn.classList.add('is-active');
      setDocumentMenuLock(true);
      window.setTimeout(function(){var f=nav.querySelector('a,button:not([disabled])');if(f)f.focus({preventScroll:true});},40);
    }else if(desktopMega){
      closeMobileMenu();
      desktopMega.hidden=false;
      desktopMega.classList.add('is-open');
      desktopMega.setAttribute('aria-hidden','false');
      desktopMega.inert=false;
      menuBtn.setAttribute('aria-expanded','true');
      menuBtn.classList.add('is-active');
      setDocumentMenuLock(true);
      window.setTimeout(function(){var f=desktopMega.querySelector('a,button:not([disabled])');if(f)f.focus({preventScroll:true});},40);
    }
  }
  function closeMenu(restoreFocus){
    closeMobileMenu();
    closeDesktopMenu();
    if(menuBtn){menuBtn.setAttribute('aria-expanded','false');menuBtn.classList.remove('is-active');}
    setDocumentMenuLock(false);
    if(restoreFocus&&menuBtn)menuBtn.focus({preventScroll:true});
  }
  function focusTrap(e,container){
    var nodes=Array.prototype.slice.call(container.querySelectorAll('a[href],button:not([disabled]),input:not([disabled]),select:not([disabled]),textarea:not([disabled]),[tabindex="0"]')).filter(function(el){return el.offsetParent!==null;});
    if(!nodes.length)return;
    var first=nodes[0],last=nodes[nodes.length-1];
    if(e.shiftKey&&document.activeElement===first){e.preventDefault();last.focus();}
    else if(!e.shiftKey&&document.activeElement===last){e.preventDefault();first.focus();}
  }
  if(menuBtn&&nav){
    syncMenuA11y();
    menuBtn.addEventListener('click',function(){if(isAnyMenuOpen())closeMenu(false);else openMenu();});
    if(navCloseBtn){navCloseBtn.addEventListener('click',function(){closeMenu(true);});}
    if(desktopMegaClose){desktopMegaClose.addEventListener('click',function(){closeMenu(true);});}
    if(navOverlay){navOverlay.addEventListener('click',function(){closeMenu(true);});}
    nav.addEventListener('click',function(e){if(e.target.closest('a'))closeMenu(false);});
    if(desktopMega){desktopMega.addEventListener('click',function(e){if(e.target.closest('a'))closeMenu(false);});}
    document.addEventListener('keydown',function(e){
      if(e.key==='Escape'&&isAnyMenuOpen()){e.preventDefault();closeMenu(true);return;}
      if(e.key==='Tab'){
        if(isMobileMenu()&&nav.classList.contains('is-open'))focusTrap(e,nav);
        else if(!isMobileMenu()&&desktopMega&&desktopMega.classList.contains('is-open'))focusTrap(e,desktopMega);
      }
    });
    var menuWasMobile=isMobileMenu();
    window.addEventListener('resize',function(){var mobileNow=isMobileMenu();if(mobileNow!==menuWasMobile){closeMenu(false);syncMenuA11y();menuWasMobile=mobileNow;}});
    window.addEventListener('pageshow',function(){closeMenu(false);syncMenuA11y();});
  }
  function syncThemeButtons(){
    var dark=root.getAttribute('data-theme')==='dark';
    var english=(root.getAttribute('lang')||'').toLowerCase().indexOf('en')===0;
    themeBtns.forEach(function(btn){
      btn.setAttribute('aria-pressed',dark?'true':'false');
      btn.setAttribute('aria-label',english?(dark?'Switch to light mode':'Switch to dark mode'):(dark?'Activar modo claro':'Activar modo oscuro'));
      btn.title=english?(dark?'Switch to light mode':'Switch to dark mode'):(dark?'Activar modo claro':'Activar modo oscuro');
    });
    var themeMeta=document.querySelector('meta[name="theme-color"]');
    if(themeMeta)themeMeta.content=dark?'#091321':'#f7f8fa';
  }
  syncThemeButtons();
  if(themeBtns.length){
    themeBtns.forEach(function(themeBtn){
      themeBtn.addEventListener('click',function(){
        var next=root.getAttribute('data-theme')==='dark'?'light':'dark';
        root.setAttribute('data-theme',next);
        syncThemeButtons();
        try{localStorage.setItem('damc-theme',next);}catch(e){}
      });
    });
  }

  function initGlobalCountdown(){
    var shell=document.querySelector('[data-damc-countdown]');
    if(!shell)return;
    var targetRaw=shell.getAttribute('data-damc-countdown');
    var target=new Date(targetRaw).getTime();
    if(!Number.isFinite(target))return;
    var chileZone=shell.getAttribute('data-damc-timezone')||'America/Santiago';
    var chileClock=shell.querySelector('[data-damc-chile-time]');
    var kicker=shell.querySelector('[data-damc-countdown-kicker]');
    var chileFormatter=null;
    try{
      chileFormatter=new Intl.DateTimeFormat('es-CL',{timeZone:chileZone,hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:false});
    }catch(e){}
    var days=shell.querySelector('[data-damc-cd-days]');
    var daysLabel=shell.querySelector('[data-damc-cd-days-label]');
    var hours=shell.querySelector('[data-damc-cd-hours]');
    var minutes=shell.querySelector('[data-damc-cd-minutes]');
    var seconds=shell.querySelector('[data-damc-cd-seconds]');
    var grid=shell.querySelector('.damc-countdown-grid');
    var finished=shell.querySelector('.damc-countdown-finished');
    var timer=null;
    var reduced=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var previous={days:null,hours:null,minutes:null,seconds:null};
    function pad(n){return String(Math.max(0,n)).padStart(2,'0');}
    function animateValue(el,value,key){
      if(!el)return;
      var next=String(value);
      if(el.textContent!==next) el.textContent=next;
      if(reduced)return;
      var card=el.parentElement;
      if(!card)return;
      card.classList.remove('is-tick');
      void card.offsetWidth;
      card.classList.add('is-tick');
      if(card._damcTickTimer)window.clearTimeout(card._damcTickTimer);
      card._damcTickTimer=window.setTimeout(function(){card.classList.remove('is-tick');},360);
    }
    function setUnit(key,el,value){
      if(previous[key]===value && el && el.textContent===String(value)) return;
      previous[key]=value;
      animateValue(el,value,key);
    }
    function zonedYmd(ms){
      try{
        var f=new Intl.DateTimeFormat('en-US',{timeZone:chileZone,year:'numeric',month:'2-digit',day:'2-digit'});
        var parts=f.formatToParts(new Date(ms));
        var out={};
        parts.forEach(function(part){if(part.type==='year'||part.type==='month'||part.type==='day')out[part.type]=Number(part.value);});
        if(out.year&&out.month&&out.day)return out;
      }catch(e){}
      var fallback=new Date(ms);
      return {year:fallback.getUTCFullYear(),month:fallback.getUTCMonth()+1,day:fallback.getUTCDate()};
    }
    function calendarDayDelta(nowMs,targetMs){
      var a=zonedYmd(nowMs),b=zonedYmd(targetMs);
      return Math.round((Date.UTC(b.year,b.month-1,b.day)-Date.UTC(a.year,a.month-1,a.day))/86400000);
    }
    function update(){
      var now=Date.now();
      if(chileClock&&chileFormatter){
        try{chileClock.textContent=chileFormatter.format(new Date(now));}catch(e){}
      }
      var diff=target-now;
      if(diff<=0){
        setUnit('days',days,'00');
        setUnit('hours',hours,'00');
        setUnit('minutes',minutes,'00');
        setUnit('seconds',seconds,'00');
        if(daysLabel)daysLabel.textContent='Días';
        if(kicker)kicker.textContent='Cuenta regresiva';
        if(grid)grid.hidden=true;
        if(finished)finished.hidden=false;
        shell.classList.add('is-finished');
        if(timer)window.clearInterval(timer);
        return;
      }
      var total=Math.floor(diff/1000);
      var d=Math.floor(total/86400);
      var h=Math.floor((total%86400)/3600);
      var m=Math.floor((total%3600)/60);
      var s=total%60;
      var dayDelta=calendarDayDelta(now,target);

      if(kicker)kicker.textContent=dayDelta===1?'Cuenta regresiva · Mañana':'Cuenta regresiva';
      if(daysLabel)daysLabel.textContent='Días';
      setUnit('days',days,pad(d));
      setUnit('hours',hours,pad(h));
      setUnit('minutes',minutes,pad(m));
      setUnit('seconds',seconds,pad(s));
    }
    update();
    if(!shell.classList.contains('is-finished')) timer=window.setInterval(update,1000);
  }
  initGlobalCountdown();


  function animateNumber(element,target,duration){
    if(!element)return;
    var startTime=null;
    function frame(ts){
      if(startTime===null) startTime=ts;
      var progress=Math.min((ts-startTime)/duration,1);
      var eased=1-Math.pow(1-progress,3);
      element.textContent=Math.round(target*eased)+'%';
      if(progress<1){ requestAnimationFrame(frame); }
    }
    requestAnimationFrame(frame);
  }

  function initReportStatusAnimation(){
    if(!document.querySelector('.report-status-card')) return;
    if(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var card=document.querySelector('.report-status-card');
    var track=card.querySelector('.report-progress-track');
    var fill=card.querySelector('.report-progress-fill');
    var value=card.querySelector('.report-progress-value');
    var target=0;
    if(track){ target=parseInt(track.getAttribute('aria-valuenow')||card.getAttribute('data-report-progress')||'0',10)||0; }
    if(fill){
      fill.style.width='0%';
    }
    if(value){
      value.textContent='0%';
    }
    card.classList.add('is-anim-ready');
    requestAnimationFrame(function(){
      requestAnimationFrame(function(){
        card.classList.add('is-anim-started');
        if(fill){
          fill.style.width=target+'%';
        }
        if(track){
          track.classList.add('is-animating');
        }
        animateNumber(value,target,1100);
      });
    });
  }

  initReportStatusAnimation();


  function syncPublicSiteStatus(){
    if(!document.querySelector('[data-damc-status-shell]'))return;
    var meta=document.querySelector('meta[name="damc-status-endpoint"]');
    if(!meta)return;
    var url=meta.getAttribute('content');
    if(!url)return;
    var sep=url.indexOf('?')===-1?'?':'&';
    fetch(url+sep+'_ts='+Date.now(),{credentials:'same-origin',cache:'no-store',headers:{'Accept':'application/json'}})
      .then(function(r){return r.ok?r.json():null;})
      .then(function(json){
        if(!json||!json.success||!json.data)return;
        var data=json.data;
        document.querySelectorAll('[data-damc-status-label]').forEach(function(el){var en=(root.getAttribute('lang')||'').toLowerCase().indexOf('en')===0;
          var labels={'Todo funcionando':'All systems operational','Todo operativo':'All systems operational','Operativo':'Operational','Incidencia leve':'Minor issue','Servicio degradado':'Degraded service','Interrupción parcial':'Partial outage','Fuera de servicio':'Service unavailable','Mantenimiento':'Maintenance'};
          el.textContent=data.section_maintenance?(en?'Section maintenance':'Mantenimiento por sección'):(en?(labels[data.label]||data.label):data.label);});
        document.querySelectorAll('[data-damc-status-shell="status"]').forEach(function(el){
          ['status-success','status-warning','status-danger','status-info'].forEach(function(c){el.classList.remove(c);});
          el.classList.add('status-'+data.class);
        });
        document.querySelectorAll('[data-damc-status-shell="board"]').forEach(function(el){
          ['status-board-success','status-board-warning','status-board-danger','status-board-info'].forEach(function(c){el.classList.remove(c);});
          el.classList.add('status-board-'+data.class);
        });
        document.querySelectorAll('[data-damc-status-shell="account"]').forEach(function(el){
          ['account-site-status-success','account-site-status-warning','account-site-status-danger','account-site-status-info'].forEach(function(c){el.classList.remove(c);});
          el.classList.add('account-site-status-'+data.class);
        });
      }).catch(function(){});
  }


  function initFormEnhancements(){
    document.querySelectorAll('[data-damc-count]').forEach(function(field){
      var out=document.querySelector('[data-damc-count-output="'+field.id+'"]');
      if(!out)return;
      function update(){out.textContent=String(field.value.length);}
      field.addEventListener('input',update);
      update();
    });
    document.querySelectorAll('input[type="file"][id]').forEach(function(input){
      var label=document.querySelector('[data-damc-file-name="'+input.id+'"]');
      if(!label)return;
      input.addEventListener('change',function(){
        label.textContent=input.files&&input.files[0]?input.files[0].name:'Ningún archivo seleccionado';
      });
    });
  }



  function initLiveStreamingTools(){
    document.querySelectorAll('[data-live-load-player]').forEach(function(button){
      button.addEventListener('click',function(){
        var shell=button.closest('[data-live-lite-player]');
        if(!shell||shell.getAttribute('data-live-loaded')==='1')return;
        var src=shell.getAttribute('data-live-src');
        if(!src)return;
        shell.setAttribute('data-live-loaded','1');
        button.disabled=true;
        button.textContent=button.getAttribute('data-live-loading-label')||'Cargando…';
        var iframe=document.createElement('iframe');
        iframe.src=src;
        iframe.title=shell.getAttribute('data-live-iframe-title')||'D.A.M.C Live';
        iframe.allow='accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
        iframe.allowFullscreen=true;
        iframe.loading='lazy';
        iframe.referrerPolicy='strict-origin-when-cross-origin';
        shell.replaceChildren(iframe);
      },{once:true});
    });

    var countdown=document.querySelector('[data-live-countdown]');
    if(countdown){
      var targetRaw=countdown.getAttribute('data-live-countdown');
      var target=targetRaw?new Date(targetRaw).getTime():NaN;
      var days=countdown.querySelector('[data-live-days]');
      var hours=countdown.querySelector('[data-live-hours]');
      var minutes=countdown.querySelector('[data-live-minutes]');
      var seconds=countdown.querySelector('[data-live-seconds]');
      function pad(n){return String(Math.max(0,n)).padStart(2,'0');}
      function updateCountdown(){
        if(!Number.isFinite(target))return;
        var diff=target-Date.now();
        if(diff<=0){
          countdown.classList.add('is-started');
          if(days) days.textContent=countdown.getAttribute('data-live-started-label')||'La emisión ya debería haber comenzado';
          return;
        }
        var total=Math.floor(diff/1000);
        var d=Math.floor(total/86400);
        var h=Math.floor((total%86400)/3600);
        var m=Math.floor((total%3600)/60);
        var s=total%60;
        if(days)days.textContent=String(d);
        if(hours)hours.textContent=pad(h);
        if(minutes)minutes.textContent=pad(m);
        if(seconds)seconds.textContent=pad(s);
      }
      updateCountdown();
      window.setInterval(updateCountdown,1000);
    }

    var fullscreenBtn=document.querySelector('[data-live-fullscreen]');
    var player=document.getElementById('damc-live-player');
    if(fullscreenBtn&&player){
      fullscreenBtn.addEventListener('click',function(){
        if(document.fullscreenElement){
          if(document.exitFullscreen)document.exitFullscreen();
        }else if(player.requestFullscreen){
          player.requestFullscreen();
        }
      });
      document.addEventListener('fullscreenchange',function(){
        fullscreenBtn.textContent=document.fullscreenElement?(fullscreenBtn.getAttribute('data-live-exit-label')||'Salir de pantalla completa'):(fullscreenBtn.getAttribute('data-live-enter-label')||'Pantalla completa');
      });
    }

    var copyBtn=document.querySelector('[data-live-copy-link]');
    if(copyBtn){
      copyBtn.addEventListener('click',function(){
        var original=copyBtn.textContent;
        var success=copyBtn.getAttribute('data-copy-success')||'Enlace copiado';
        function done(){copyBtn.textContent=success;window.setTimeout(function(){copyBtn.textContent=original;},1600);}
        if(navigator.clipboard&&navigator.clipboard.writeText){
          navigator.clipboard.writeText(window.location.href).then(done).catch(function(){});
        }
      });
    }
  }

  initLiveStreamingTools();

  function initAvanzaSignature(){
    var rootSection=document.querySelector('.avanza-v6');
    var header=document.querySelector('.avanza-site-header');
    if(!rootSection||!header)return;

    var links=Array.prototype.slice.call(document.querySelectorAll('.avanza-primary-nav a[href^="#"]'));
    var sections=Array.prototype.slice.call(document.querySelectorAll('[data-avanza-section][id]'));

    function updateProgress(){
      var doc=document.documentElement;
      var max=Math.max(1,doc.scrollHeight-window.innerHeight);
      var pct=Math.max(0,Math.min(100,(window.scrollY/max)*100));
      header.style.setProperty('--avanza-scroll',pct.toFixed(2)+'%');
    }

    function setCurrent(id){
      links.forEach(function(link){
        var active=link.getAttribute('href')==='#'+id;
        link.classList.toggle('is-current',active);
        if(active)link.setAttribute('aria-current','location');else link.removeAttribute('aria-current');
      });
    }

    if('IntersectionObserver' in window&&sections.length){
      var observer=new IntersectionObserver(function(entries){
        var visible=entries.filter(function(entry){return entry.isIntersecting;}).sort(function(a,b){return b.intersectionRatio-a.intersectionRatio;});
        if(visible[0]&&visible[0].target.id)setCurrent(visible[0].target.id);
      },{rootMargin:'-22% 0px -58% 0px',threshold:[0.05,.2,.45,.7]});
      sections.forEach(function(section){observer.observe(section);});
    }

    links.forEach(function(link){link.addEventListener('click',function(){var id=(link.getAttribute('href')||'').slice(1);if(id)setCurrent(id);});});
    updateProgress();
    window.addEventListener('scroll',updateProgress,{passive:true});
    window.addEventListener('resize',updateProgress);
  }

  initAvanzaSignature();

  initFormEnhancements();
  // El estado se sincroniza fuera de la ruta crítica para no competir con el primer render.
  if(document.querySelector('meta[name="damc-status-endpoint"]')){
    if('requestIdleCallback' in window){
      window.requestIdleCallback(syncPublicSiteStatus,{timeout:1400});
    }else{
      window.setTimeout(syncPublicSiteStatus,450);
    }
  }


  function initServerHealth(){
    var shell=document.querySelector('[data-server-health]');
    if(!shell)return;
    var url=shell.getAttribute('data-health-url');
    if(!url)return;
    var badge=shell.querySelector('[data-server-badge]');
    var state=shell.querySelector('[data-server-state]');
    var latency=shell.querySelector('[data-server-latency]');
    var checked=shell.querySelector('[data-server-checked]');
    var country=shell.querySelector('[data-server-country]');
    var countryNote=shell.querySelector('[data-server-country-note]');
    var asn=shell.querySelector('[data-server-asn]');
    var networkProvider=shell.querySelector('[data-server-provider]');
    var ram=shell.querySelector('[data-server-ram]');
    var ramNote=shell.querySelector('[data-server-ram-note]');
    var serverTime=shell.querySelector('[data-server-time]');
    var serverTimeNote=shell.querySelector('[data-server-time-note]');
    var phpMax=shell.querySelector('[data-server-php-max]');
    var message=shell.querySelector('[data-server-message]');
    var refresh=shell.querySelector('[data-server-refresh]');
    var inline=document.querySelector('[data-server-health-inline]');
    var formatter=null;
    try{formatter=new Intl.DateTimeFormat('es-CL',{timeZone:'America/Santiago',hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:false});}catch(e){}
    function setOnline(ms){
      shell.classList.remove('is-offline');
      if(badge){badge.classList.remove('is-offline');badge.classList.add('is-online');}
      if(state)state.textContent='En línea';
      if(inline){inline.textContent='En línea';inline.style.color='var(--success)';}
      if(latency)latency.textContent=Math.max(1,Math.round(ms))+' ms';
      if(checked)checked.textContent=formatter?formatter.format(new Date()):'Ahora';
      if(message)message.textContent='El servidor está respondiendo correctamente.';
    }
    function setOffline(){
      shell.classList.add('is-offline');
      if(badge){badge.classList.remove('is-online');badge.classList.add('is-offline');}
      if(state)state.textContent='Sin respuesta';
      if(inline){inline.textContent='Sin respuesta';inline.style.color='var(--danger)';}
      if(latency)latency.textContent='No disponible';
      if(checked)checked.textContent=formatter?formatter.format(new Date()):'Ahora';
      if(message)message.textContent='No se pudo completar la comprobación del servidor.';
    }
    function check(){
      if(refresh){refresh.disabled=true;refresh.textContent='Comprobando…';}
      var start=(window.performance&&performance.now)?performance.now():Date.now();
      var sep=url.indexOf('?')===-1?'?':'&';
      fetch(url+sep+'_ts='+Date.now(),{cache:'no-store',credentials:'same-origin',headers:{'Accept':'application/json'}})
        .then(function(r){if(!r.ok)throw new Error('HTTP '+r.status);return r.json();})
        .then(function(data){
          var end=(window.performance&&performance.now)?performance.now():Date.now();
          if(data&&data.ok){
            setOnline(end-start);
            if(country){
              var place='';
              if(data.city&&data.country)place=data.city+', '+data.country;
              else place=data.country||data.city||'No detectado';
              var label=(data.country_flag?data.country_flag+' ':'')+place;
              country.textContent=label;
            }
            if(countryNote){countryNote.textContent=data.country_source==='estimated'?'Ubicación estimada del hosting':'Ubicación no disponible';}
            if(asn){asn.textContent=data.asn||'No disponible';}
            if(networkProvider){networkProvider.textContent=data.network_provider&&data.network_provider!=='No disponible'?data.network_provider:'Proveedor de red no disponible';}
            if(ram&&data.ram)ram.textContent=data.ram;
            if(ramNote&&data.ram_note)ramNote.textContent=data.ram_note;
            if(serverTime&&data.server_time)serverTime.textContent=data.server_time;
            if(serverTimeNote){serverTimeNote.textContent=(data.server_date?data.server_date+' · ':'')+(data.server_timezone||data.timezone||'UTC');}
            if(phpMax&&data.php_max_execution)phpMax.textContent=data.php_max_execution;
          }else setOffline();
        })
        .catch(setOffline)
        .finally(function(){if(refresh){refresh.disabled=false;refresh.textContent='Comprobar ahora';}});
    }
    if(refresh)refresh.addEventListener('click',check);
    check();
    window.setInterval(check,60000);
  }
  initServerHealth();

  function initLiveChileClock(){
    var clocks=document.querySelectorAll('[data-live-chile-clock]');
    if(!clocks.length)return;
    var root=document.querySelector('.live-hq');
    var locale=root&&root.getAttribute('data-live-locale')?root.getAttribute('data-live-locale'):'es-CL';
    var formatter=null;
    var timer=null;
    try{
      formatter=new Intl.DateTimeFormat(locale,{timeZone:'America/Santiago',hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:false});
    }catch(e){}
    function update(){
      var value=formatter?formatter.format(new Date()):new Date().toLocaleTimeString(locale);
      clocks.forEach(function(el){el.textContent=value;});
    }
    function start(){if(timer)window.clearInterval(timer);update();timer=window.setInterval(update,1000);}
    function stop(){if(timer){window.clearInterval(timer);timer=null;}}
    if(document.hidden)update();else start();
    document.addEventListener('visibilitychange',function(){if(document.hidden)stop();else start();});
  }
  initLiveChileClock();

})();
