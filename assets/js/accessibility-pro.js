(function(){
  'use strict';
  var root=document.querySelector('[data-damc-a11y]');
  if(!root)return;
  var doc=document.documentElement;
  var open=root.querySelector('[data-damc-a11y-toggle]');
  var close=root.querySelector('[data-damc-a11y-close]');
  var panel=root.querySelector('.damc-245-a11y-panel');
  var reset=root.querySelector('[data-damc-a11y-reset]');
  var controls=root.querySelectorAll('[data-damc-a11y-option]');
  var key='damc-245-access';
  var stored={};
  try{stored=JSON.parse(localStorage.getItem(key)||'{}')||{};}catch(e){stored={};}
  function apply(){
    controls.forEach(function(input){
      var type=input.getAttribute('data-damc-a11y-option');
      input.checked=stored[type]==='on';
      if(input.checked)doc.setAttribute('data-damc-a11y-'+type,'on');
      else doc.removeAttribute('data-damc-a11y-'+type);
    });
    if(stored.motion==='on')doc.setAttribute('data-damc-a11y-motion','reduce');
  }
  function save(){
    try{localStorage.setItem(key,JSON.stringify(stored));}catch(e){}
    apply();
  }
  function show(visible){
    panel.hidden=!visible;
    open.setAttribute('aria-expanded',String(visible));
    if(visible)close.focus();else open.focus();
  }
  open.addEventListener('click',function(){show(panel.hidden);});
  close.addEventListener('click',function(){show(false);});
  controls.forEach(function(input){input.addEventListener('change',function(){
    stored[input.getAttribute('data-damc-a11y-option')]=input.checked?'on':'off';
    save();
  });});
  reset.addEventListener('click',function(){
    stored={};
    try{localStorage.removeItem(key);}catch(e){}
    ['contrast','links','focus','spacing','motion'].forEach(function(n){doc.removeAttribute('data-damc-a11y-'+n);});
    apply();
  });
  document.addEventListener('keydown',function(e){if(e.key==='Escape'&&!panel.hidden)show(false);});
  document.addEventListener('pointerdown',function(e){
    if(!panel.hidden&&!root.contains(e.target)){
      panel.hidden=true;open.setAttribute('aria-expanded','false');
    }
  });
  apply();
})();
