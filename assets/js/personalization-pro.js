(function(){
  'use strict';
  var picker=document.querySelector('[data-damc-accent-picker]');
  if(!picker)return;
  var root=document.documentElement;
  var options={
    'text-scale':{key:'damc-text-scale',attr:'data-damc-text-scale',values:['normal','large'],fallback:'normal'},
    'density':{key:'damc-density',attr:'data-damc-density',values:['normal','compact'],fallback:'normal'},
    'motion':{key:'damc-motion',attr:'data-damc-motion',values:['system','reduce'],fallback:'system'}
  };
  function safeValue(name,value){var o=options[name];return o.values.indexOf(value)>-1?value:o.fallback;}
  function read(name){try{return safeValue(name,localStorage.getItem(options[name].key));}catch(e){return options[name].fallback;}}
  function update(name,value,save){
    var o=options[name];value=safeValue(name,value);
    if(value===o.fallback)root.removeAttribute(o.attr);else root.setAttribute(o.attr,value);
    var input=picker.querySelector('[data-damc-visual-choice="'+name+'"]');
    if(input)input.value=value;
    if(save){try{if(value===o.fallback)localStorage.removeItem(o.key);else localStorage.setItem(o.key,value);}catch(e){}}
  }
  Object.keys(options).forEach(function(name){
    update(name,read(name),false);
    var input=picker.querySelector('[data-damc-visual-choice="'+name+'"]');
    if(input)input.addEventListener('change',function(){update(name,input.value,true);});
  });
  var reset=picker.querySelector('[data-damc-visual-reset]');
  if(reset)reset.addEventListener('click',function(){Object.keys(options).forEach(function(name){update(name,options[name].fallback,true);});});
  window.addEventListener('storage',function(e){Object.keys(options).forEach(function(name){if(e.key===options[name].key || e.key===null)update(name,read(name),false);});});
})();
