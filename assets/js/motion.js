/* D.A.M.C Web 2.38.0: coordinated motion and native in-page navigation. */
(function(){
  'use strict';
  var root=document.documentElement;
  var config=window.damcExperience||{};
  var mode=config.motionMode==='subtle'?'subtle':'balanced';
  var preference=window.matchMedia?window.matchMedia('(prefers-reduced-motion: reduce)'):{matches:false};
  var userPaused=config.motionMode==='off';
  try{var saved=localStorage.getItem('damc-motion');if(saved==='off'||saved==='on')userPaused=saved==='off';}catch(e){}
  var observer=null,played=new WeakSet(),running=new Map(),scanQueued=false;
  var english=(root.getAttribute('lang')||'').toLowerCase().indexOf('en')===0;
  var selector='[data-damc-animate],main h1,.home-hero-copy,.damc-studio-feature,.home-quick-dock-inner,.home-section-head,.home-explore-card,.damc-update-card,.feature-card,.damc-contact-band h2,.english-info-card,.english-sub-hero h1,.english-status-card,.page-hero h1,.footer-nav-group';
  root.setAttribute('data-damc-motion-level',mode);

  function buildPageIndex(){
    if(config.pageIndex===false)return null;
    var candidates=document.querySelectorAll('.damc-article-body,.legal-prose,main article.prose');
    var reader=null,headings=[];
    Array.prototype.some.call(candidates,function(candidate){
      if(candidate.closest('form,[hidden],[aria-hidden="true"]'))return false;
      var visible=Array.prototype.filter.call(candidate.querySelectorAll('h2'),function(heading){
        return heading.textContent.trim() && !heading.closest('nav,form,[hidden],[aria-hidden="true"],details:not([open])') && (!heading.getClientRects || heading.getClientRects().length>0);
      });
      if(visible.length<3)return false;
      reader=candidate;headings=visible;return true;
    });
    if(!reader)return null;
    var nav=document.createElement('nav');nav.className='damc-page-index';
    nav.setAttribute('aria-label',english?'On this page':'En esta página');
    var details=document.createElement('details'),summary=document.createElement('summary');
    var title=document.createElement('span');title.className='damc-index-label';title.textContent=english?'On this page':'En esta página';
    var current=document.createElement('span');current.className='damc-index-current';
    var count=document.createElement('span');count.className='damc-index-count';count.textContent=String(headings.length);count.setAttribute('aria-hidden','true');
    summary.appendChild(title);summary.appendChild(current);summary.appendChild(count);
    var list=document.createElement('ol');list.className='damc-index-list';
    var links=headings.map(function(heading,index){
      if(!heading.id){
        var stem='damc-section-'+(index+1),id=stem,suffix=1;
        while(document.getElementById(id))id=stem+'-'+suffix++;
        heading.id=id;
      }
      if(!heading.hasAttribute('tabindex'))heading.setAttribute('tabindex','-1');
      var item=document.createElement('li'),link=document.createElement('a');
      link.href='#'+encodeURIComponent(heading.id);link.textContent=heading.textContent.trim();
      link.addEventListener('click',function(event){
        if(event.defaultPrevented || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || (typeof event.button==='number' && event.button!==0))return;
        details.open=false;
        // Keep native hash navigation, history and keyboard focus.
        window.requestAnimationFrame(function(){heading.focus({preventScroll:true});});
      });
      item.appendChild(link);list.appendChild(item);return link;
    });
    details.appendChild(summary);details.appendChild(list);nav.appendChild(details);
    reader.insertBefore(nav,reader.firstChild);
    return {reader:reader,headings:headings,links:links,current:current,active:-1};
  }
  var pageIndex=buildPageIndex();
  var footer=document.querySelector('.damc-footer-topline .container') || document.querySelector('.cab2046-footer .cab2046-container,.status-alone-footer,.damc-maintenance-page .footer');
  if(!footer){footer=document.createElement('div');footer.className='damc-pro-motion-dock';document.body.appendChild(footer);}
  var button=document.createElement('button');button.type='button';button.className='damc-motion-toggle';footer.appendChild(button);
  button.addEventListener('click',function(){
    if(preference.matches)return;
    userPaused=!userPaused;
    try{localStorage.setItem('damc-motion',userPaused?'off':'on');}catch(e){}
    configure();
  });
  function animateEntry(node,delay){
    if(played.has(node)||!node.animate)return;
    played.add(node);
    // Descendants share their parent's entrance and must not replay later.
    if(node.querySelectorAll)node.querySelectorAll(selector).forEach(function(child){played.add(child);});
    if(node.contains(document.activeElement))return;
    var heading=node.getAttribute('data-damc-animate')==='heading'||/^H[1-6]$/.test(node.tagName||'');
    var subtle=mode==='subtle';
    try{
      var animation=node.animate([
        {opacity:subtle ? .7 : (heading ? .35 : .42),translate:'0 '+(subtle?8:(heading?14:22))+'px',scale:subtle||heading?'1':'.985'},
        {opacity:1,translate:'0 0',scale:'1'}
      ],{duration:subtle?320:(heading?520:620),delay:delay,easing:'cubic-bezier(.2,.7,.2,1)',fill:'none'});
      running.set(node,animation);
      animation.onfinish=animation.oncancel=function(){running.delete(node);};
    }catch(e){}
  }
  function observeTargets(){
    if(!observer)return;
    var targets=[];
    document.querySelectorAll(selector).forEach(function(node){
      if(played.has(node))return;
      var movingParent=false;
      running.forEach(function(animation,parent){if(parent.contains(node))movingParent=true;});
      if(movingParent){played.add(node);return;}
      if(node.closest && node.closest('nav,.desktop-mega-menu,.primary-nav,[hidden],[aria-hidden="true"],details:not([open])'))return;
      if(node.querySelector && node.querySelector('input,textarea,select,iframe,video,canvas,.leaflet-container,[data-damc-face]'))return;
      if(targets.some(function(parent){return parent.contains(node);}))return;
      targets.push(node);
    });
    targets.forEach(function(node){observer.observe(node);});
  }
  function configure(){
    var paused=preference.matches||userPaused;
    root.setAttribute('data-damc-motion',paused?'off':'on');
    if(observer){observer.disconnect();observer=null;}
    running.forEach(function(animation){animation.cancel();});running.clear();
    button.setAttribute('aria-pressed',paused?'true':'false');button.disabled=preference.matches;
    button.textContent=preference.matches?(english?'Reduced motion · device':'Movimiento reducido · dispositivo'):(paused?(english?'Enable animations':'Activar animaciones'):(english?'Pause animations':'Pausar animaciones'));
    if(paused||!('IntersectionObserver' in window))return;
    var currentObserver=new IntersectionObserver(function(entries){
      if(observer!==currentObserver||root.getAttribute('data-damc-motion')!=='on')return;
      var sequence=0;
      entries.forEach(function(entry){
        if(!entry.isIntersecting)return;
        currentObserver.unobserve(entry.target);
        if(entry.target.closest && entry.target.closest('[hidden],[aria-hidden="true"],details:not([open])'))return;
        animateEntry(entry.target,Math.min(sequence++,3)*(mode==='subtle'?30:65));
      });
    },{threshold:.08});
    observer=currentObserver;observeTargets();
  }
  document.addEventListener('focusin',function(event){
    running.forEach(function(animation,node){if(node.contains(event.target))animation.cancel();});
  });
  if(preference.addEventListener)preference.addEventListener('change',configure);
  else if(preference.addListener)preference.addListener(configure);
  window.addEventListener('storage',function(event){
    if(event.key!=='damc-motion')return;
    userPaused=event.newValue==='off'||(event.newValue!=='on'&&config.motionMode==='off');configure();
  });
  configure();
  var content=document.querySelector('main');
  if(content&&'MutationObserver' in window){
    new MutationObserver(function(records){
      if(!observer||scanQueued)return;
      var changed=records.some(function(record){
        if(record.type==='attributes')return !record.target.closest('nav');
        return Array.prototype.some.call(record.addedNodes,function(node){
          return node.nodeType===1&&!node.closest('nav')&&(node.matches(selector)||node.querySelector(selector));
        });
      });
      if(!changed)return;
      scanQueued=true;window.requestAnimationFrame(function(){scanQueued=false;observeTargets();});
    }).observe(content,{childList:true,subtree:true,attributes:true,attributeFilter:['hidden','aria-hidden','open']});
  }

  // Scroll work shares one passive listener and one paint per frame.
  var header=document.querySelector('.site-header');
  var article=pageIndex?pageIndex.reader:document.querySelector('.damc-article-body,.legal-prose');
  var progress=null,queued=false,headerOffset=0;
  if(!document.body.id)document.body.id='damc-page-top';
  var backTop=document.createElement('a');
  backTop.className='damc-back-top';backTop.href='#'+document.body.id;backTop.textContent='↑';backTop.hidden=true;
  backTop.setAttribute('aria-label',english?'Back to top':'Volver arriba');document.body.appendChild(backTop);
  if(article){progress=document.createElement('div');progress.className='damc-reading-progress';progress.setAttribute('aria-hidden','true');document.body.appendChild(progress);}
  function paint(){
    queued=false;backTop.hidden=window.scrollY<640;
    if(header){
      header.classList.toggle('damc-has-scrolled',window.scrollY>24);
      if(header.getBoundingClientRect&&window.getComputedStyle){
        var position=window.getComputedStyle(header).position;
        var offset=(position==='sticky'||position==='fixed')?Math.max(0,Math.round(header.getBoundingClientRect().bottom)):0;
        if(offset!==headerOffset){headerOffset=offset;if(root.style.setProperty)root.style.setProperty('--damc-header-offset',offset+'px');}
      }
    }
    if(progress){
      var rect=article.getBoundingClientRect(),distance=rect.height-window.innerHeight;
      var amount=distance>0?Math.max(0,Math.min(1,-rect.top/distance)):(rect.top<window.innerHeight?1:0);
      progress.style.transform='scaleX('+amount+')';
    }
    if(pageIndex){
      var active=0;
      pageIndex.headings.forEach(function(heading,index){if(heading.getBoundingClientRect().top<=headerOffset+100)active=index;});
      if(active!==pageIndex.active){
        pageIndex.links.forEach(function(link,index){if(index===active)link.setAttribute('aria-current','location');else link.removeAttribute('aria-current');});
        pageIndex.current.textContent=pageIndex.headings[active].textContent.trim();pageIndex.active=active;
      }
    }
  }
  function schedule(){if(!queued){queued=true;window.requestAnimationFrame(paint);}}
  window.addEventListener('scroll',schedule,{passive:true});window.addEventListener('resize',schedule,{passive:true});window.addEventListener('pageshow',schedule);
  if(article&&'ResizeObserver' in window)new ResizeObserver(schedule).observe(article);
  if(header&&'ResizeObserver' in window)new ResizeObserver(schedule).observe(header);
  paint();
})();
