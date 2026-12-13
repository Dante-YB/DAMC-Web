/* D.A.M.C Web v2.43.5: accessible link copy on public identity panel. */
(function(){'use strict';
  document.addEventListener('click',function(event){
    var button=event.target.closest&&event.target.closest('.damc-trust-copy');
    if(!button || !button.closest('#damc-identidad'))return;
    var url=button.getAttribute('data-damc-trust-copy');
    if(!url)return;
    var feedback=button.closest('.damc-trust-content-in').querySelector('.damc-trust-feedback');
    var label=button.querySelector('span');
    var normal=button.getAttribute('data-damc-trust-default')||'Copiar';
    var success=button.getAttribute('data-damc-trust-done')||'Copiado';
    var failure=button.getAttribute('data-damc-trust-error')||'Copia la dirección desde el navegador';
    function copied(){label.textContent=success;if(feedback)feedback.textContent=success+' '+url;}
    function failed(){label.textContent=normal;if(feedback)feedback.textContent=failure;}
    if(navigator.clipboard && window.isSecureContext && navigator.clipboard.writeText){
      navigator.clipboard.writeText(url).then(copied,failed);
      return;
    }
    try{
      var temporary=document.createElement('textarea');temporary.value=url;temporary.setAttribute('readonly','');temporary.style.cssText='position:fixed;left:-9999px;top:0;opacity:0';document.body.appendChild(temporary);temporary.select();
      var ok=document.execCommand&&document.execCommand('copy');temporary.remove();if(ok)copied();else failed();
    }catch(error){failed();}
  });
})();
