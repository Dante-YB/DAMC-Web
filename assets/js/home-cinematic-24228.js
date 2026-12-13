/* D.A.M.C Web 2.42.28 — lightweight pointer highlights; decorative only. */
(function(){
  'use strict';
  function init(){
    var hero=document.querySelector('.damc-24228-cinematic');
    if(!hero) return;
    var root=document.documentElement;
    var reduced=window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var coarse=window.matchMedia && window.matchMedia('(pointer: coarse)').matches;
    var configOff=function(){return reduced||root.getAttribute('data-damc-motion')==='off'||document.body.classList.contains('damc-246-fx-off');};
    var cover=hero.querySelector('.damc-2410-cover');
    var req=0,point=null;
    function move(e){
      if(configOff() || coarse || !cover) return;
      var box=cover.getBoundingClientRect();
      point=[Math.max(0,Math.min(100,(e.clientX-box.left)/box.width*100)),Math.max(0,Math.min(100,(e.clientY-box.top)/box.height*100))];
      if(!req){req=window.requestAnimationFrame(function(){req=0;if(point && !configOff()){cover.style.setProperty('--damc-cine-x',point[0].toFixed(1)+'%');cover.style.setProperty('--damc-cine-y',point[1].toFixed(1)+'%');}});}
    }
    if(cover){
      cover.addEventListener('pointermove',move,{passive:true});
      cover.addEventListener('pointerleave',function(){cover.style.removeProperty('--damc-cine-x');cover.style.removeProperty('--damc-cine-y');},{passive:true});
    }
    var inView=true;
    function update(){hero.classList.toggle('damc-24228-paused',document.hidden || !inView || configOff());}
    document.addEventListener('visibilitychange',update);
    if('IntersectionObserver' in window){
      var observer=new IntersectionObserver(function(entries){inView=entries[0].isIntersecting;update();},{threshold:0});
      observer.observe(hero);
    }
    if('MutationObserver' in window){
      var settings=new MutationObserver(update);
      settings.observe(root,{attributes:true,attributeFilter:['data-damc-motion']});
    }
    update();
  }
  if(document.readyState==='loading') document.addEventListener('DOMContentLoaded',init,{once:true});
  else init();
})();
