/* D.A.M.C Web 2.41.0: allowlisted visitor palettes, stored per browser. */
(function(){
  'use strict';
  var root=document.documentElement;
  var picker=document.querySelector('[data-damc-accent-picker]');
  if(!picker)return;
  var english=(root.getAttribute('lang')||'').toLowerCase().indexOf('en')===0;
  var choices=['default','blue','emerald','violet','amber','rose'];
  var radios=picker.querySelectorAll('input[name="damc-accent-choice"]');
  var status=picker.querySelector('[data-accent-status]');
  var target=document.querySelector('.damc-footer-topline .container,.cab2046-footer .cab2046-container,.status-alone-footer,.damc-maintenance-page .footer,.damc-pro-motion-dock');
  if(!target){target=document.createElement('div');target.className='damc-preferences-dock';document.body.appendChild(target);}
  target.appendChild(picker);picker.hidden=false;
  function valid(value){return choices.indexOf(value)!==-1?value:'default';}
  function apply(value,persist,announce){
    value=valid(value);
    if(value==='default')root.removeAttribute('data-damc-accent');
    else root.setAttribute('data-damc-accent',value);
    Array.prototype.forEach.call(radios,function(radio){radio.checked=radio.value===value;});
    var saved=true;
    if(persist){try{if(value==='default')localStorage.removeItem('damc-accent');else localStorage.setItem('damc-accent',value);}catch(e){saved=false;}}
    if(announce)status.textContent=saved?(english?'Color preference saved.':'Preferencia de color guardada.'):(english?'Applied here; this browser could not save the preference.':'Aplicado aquí; este navegador no pudo guardar la preferencia.');
  }
  var selected='default';try{selected=valid(localStorage.getItem('damc-accent'));}catch(e){}
  apply(selected,false,false);
  Array.prototype.forEach.call(radios,function(radio){radio.addEventListener('change',function(){if(radio.checked)apply(radio.value,true,true);});});
  picker.querySelector('[data-accent-reset]').addEventListener('click',function(){apply('default',true,true);});
  window.addEventListener('storage',function(event){if(event.key==='damc-accent'||event.key===null)apply(event.key===null?'default':event.newValue,false,false);});
  picker.querySelector('[data-accent-close]').addEventListener('click',function(){picker.open=false;picker.querySelector('summary').focus();});
  picker.addEventListener('keydown',function(event){if(event.key==='Escape'&&picker.open){picker.open=false;picker.querySelector('summary').focus();}});
  document.addEventListener('pointerdown',function(event){if(picker.open&&!picker.contains(event.target))picker.open=false;});
  document.querySelectorAll('[data-damc-accent-open]').forEach(function(link){
    link.hidden=false;
    link.addEventListener('click',function(event){
      if(event.defaultPrevented||event.ctrlKey||event.metaKey||event.shiftKey||event.altKey||(typeof event.button==='number'&&event.button!==0))return;
      event.preventDefault();picker.open=true;picker.scrollIntoView({block:'center',behavior:'auto'});picker.querySelector('summary').focus({preventScroll:true});
    });
  });
})();
