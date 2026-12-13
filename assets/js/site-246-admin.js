/* D.A.M.C Web 2.42.6 — image picker for the home editor. */
(function(){'use strict';
  function boot(){
    var input=document.querySelector('#damc-246-image');
    if(!input)return;
    var preview=document.querySelector('[data-damc-246-preview]');
    var pick=document.querySelector('[data-damc-246-pick]');
    var clear=document.querySelector('[data-damc-246-clear]');
    var frame=null;
    if(pick)pick.addEventListener('click',function(){
      if(!window.wp||!wp.media)return;
      if(!frame){
        frame=wp.media({title:'Seleccionar fondo de portada',button:{text:'Usar imagen'},library:{type:'image'},multiple:false});
        frame.on('select',function(){
          var data=frame.state().get('selection').first().toJSON();
          input.value=data.id||'';
          if(preview){var image=document.createElement('img');image.src=(data.sizes&&data.sizes.medium_large?data.sizes.medium_large.url:data.url);image.alt='Vista previa de portada';preview.replaceChildren(image);}
        });
      }
      frame.open();
    });
    if(clear)clear.addEventListener('click',function(){input.value='';if(preview){var p=document.createElement('p');p.textContent='No hay imagen; se conserva el fondo original.';preview.replaceChildren(p);}});
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',boot,{once:true});else boot();
})();
