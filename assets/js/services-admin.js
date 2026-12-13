/* D.A.M.C Web 2.42.0: native admin rule controls and WordPress media selection. */
(function(){
  'use strict';
  var form=document.querySelector('[data-section-form]');
  if(form){
    var list=form.querySelector('[data-section-rules]'),template=form.querySelector('[data-section-template]'),add=form.querySelector('[data-section-add]'),status=form.querySelector('[data-section-admin-status]');
    var next=Number(list.getAttribute('data-next-index'))||0;
    function update(){add.disabled=list.querySelectorAll('[data-section-rule]').length>=32;}
    add.addEventListener('click',function(){
      if(list.querySelectorAll('[data-section-rule]').length>=32)return;
      var fragment=document.createElement('template');fragment.innerHTML=template.innerHTML.replace(/__DAMC_INDEX__/g,String(next++));list.appendChild(fragment.content.cloneNode(true));update();
      var row=list.lastElementChild;row.querySelector('select').focus();status.textContent='Sección añadida. Guarda para aplicar. / Section added. Save to apply.';
    });
    list.addEventListener('click',function(event){
      var button=event.target.closest('[data-section-remove]');if(!button)return;
      var row=button.closest('[data-section-rule]');row.remove();update();add.focus();status.textContent='Sección quitada del formulario. Guarda para aplicar. / Section removed from the form. Save to apply.';
    });
    update();
  }
  document.querySelectorAll('[data-press-media]').forEach(function(box){
    var input=box.querySelector('[data-media-id]'),name=box.querySelector('[data-media-name]'),button=box.querySelector('[data-media-select]'),remove=box.querySelector('[data-media-remove]'),frame;
    button.addEventListener('click',function(){
      if(!window.wp||!window.wp.media)return;
      if(frame){frame.open();return;}
      var mime=button.getAttribute('data-media-mime');
      frame=window.wp.media({title:'Archivo público / Public file',button:{text:'Usar archivo / Use file'},multiple:false,library:{type:mime||['image','application/pdf','application/zip','application/x-zip-compressed','video/mp4']}});
      frame.on('select',function(){
        var selected=frame.state().get('selection').first();if(!selected)return;
        var attachment=selected.toJSON();var id=Number(attachment.id);
        if(!Number.isInteger(id)||id<=0)return;
        input.value=String(id);name.textContent=String(attachment.filename||attachment.title||'Archivo / File');
      });frame.open();
    });
    remove.addEventListener('click',function(){input.value='0';name.textContent='Sin archivo / No file';});
  });
})();
