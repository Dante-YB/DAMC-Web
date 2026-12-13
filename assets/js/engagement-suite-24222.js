/** D.A.M.C Web v2.42.23 — Votos y reacciones (sin temas Premium). */
(function () {
  'use strict';
  // Restablece únicamente los ajustes del selector Premium eliminado.
  try { localStorage.removeItem('damc-premium-skin'); } catch (error) {}
  document.documentElement.removeAttribute('data-damc-premium');
  var config = window.damcEngage24222;
  if (!config || !config.ajax) return;
  function request(action, parameters) {
    var form = new FormData(); form.append('action',action); form.append('nonce',config.nonce);
    Object.keys(parameters).forEach(function(key){form.append(key,parameters[key]);});
    return fetch(config.ajax,{method:'POST',body:form,credentials:'same-origin',cache:'no-store'})
      .then(function(res){return res.json().catch(function(){throw new Error(config.error);});})
      .then(function(json){if(!json.success)throw new Error((json.data && json.data.message)||config.error);return json.data;});
  }
  document.querySelectorAll('[data-damc-poll]').forEach(function(card){
    var poll = card.getAttribute('data-damc-poll');
    var form = card.querySelector('.damc-poll-form');
    var results = card.querySelector('.damc-poll-results');
    var feedback = card.querySelector('.damc-poll-feedback');
    if (!form) return;
    form.addEventListener('submit',function(event){
      event.preventDefault();
      var selected=form.querySelector('input[name="choice"]:checked');
      if (!selected) {feedback.textContent='Selecciona una opción primero.';return;}
      var button=form.querySelector('button[type="submit"]');
      button.disabled=true;button.textContent='Registrando voto…';feedback.textContent='';
      request('damc24222_vote',{poll:poll,choice:selected.value}).then(function(data){
        button.textContent='Voto enviado ✓';
        form.querySelectorAll('input').forEach(function(input){input.disabled=true;});
        var countTotal=Math.max(0,Number(data.total)||0);
        (data.counts||[]).forEach(function(count,index){
          var pct=countTotal?Math.round(100*Number(count)/countTotal):0;
          var label=card.querySelector('[data-result-percent="'+index+'"]');
          var bar=card.querySelector('[data-result-bar="'+index+'"]');
          if(label)label.textContent=pct+'%';
          if(bar)bar.style.width=pct+'%';
        });
        var total=card.querySelector('[data-total-votes]');if(total)total.textContent=countTotal;
        if(results)results.hidden=false;
        feedback.textContent=data.message||'¡Gracias por participar!';
      }).catch(function(error){
        feedback.textContent=error.message||config.error;
        button.textContent='Enviar mi voto →';
        if(!/Ya participaste/i.test(error.message))button.disabled=false;
      });
    });
  });
  document.querySelectorAll('[data-damc-comment] [data-reaction]').forEach(function(button){
    button.addEventListener('click',function(){
      var card=button.closest('[data-damc-comment]');
      if(!card)return;
      button.disabled=true;
      request('damc24222_react',{comment:card.getAttribute('data-damc-comment'),reaction:button.getAttribute('data-reaction')})
        .then(function(data){
          var count=button.querySelector('b');if(count)count.textContent=String(data.count);
          button.classList.add('is-selected');
        })
        .catch(function(error){
          var status=card.querySelector('.damc-community-feedback');
          if(!status){status=document.createElement('p');status.className='damc-community-feedback';status.setAttribute('role','status');card.appendChild(status);}
          status.textContent=error.message||config.error;
          if(!/Ya reaccionaste/i.test(error.message)) button.disabled=false;
        });
    });
  });
})();
