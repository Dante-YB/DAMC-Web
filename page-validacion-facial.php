<?php
if (!defined('ABSPATH')) exit;
get_header();
$current=is_user_logged_in()?wp_get_current_user():null;
$configured=$current?is_array(get_user_meta($current->ID,'_damc_webauthn_credential',true)):false;
$rest_base=esc_url_raw(rest_url('damc/v1/passkey'));
$rest_nonce=is_user_logged_in()?wp_create_nonce('wp_rest'):'';
$login_url=damc_web_page_url('login');
?>
<main class="damc-bio-page" data-damc-bio data-rest="<?php echo esc_attr($rest_base); ?>" data-nonce="<?php echo esc_attr($rest_nonce); ?>">
  <div class="damc-bio-grid" aria-hidden="true"></div>
  <div class="damc-bio-glow damc-bio-glow-a" aria-hidden="true"></div>
  <div class="damc-bio-glow damc-bio-glow-b" aria-hidden="true"></div>

  <div class="damc-bio-shell">
    <header class="damc-bio-topbar">
      <a href="<?php echo esc_url($login_url); ?>" class="damc-bio-brand">
        <span class="damc-bio-brand-mark">D</span>
        <span><strong>D.A.M.C Access</strong><small>Recuperación biométrica</small></span>
      </a>
      <span class="damc-bio-secure"><i></i>WEBAUTHN · PROTEGIDO</span>
    </header>

    <section class="damc-bio-layout">
      <div class="damc-bio-copy" data-damc-animate="panel">
        <span class="damc-bio-eyebrow">VALIDACIÓN DEL DISPOSITIVO</span>
        <?php if($current): ?>
          <h1 data-damc-animate="heading">Configura tu<br><em>acceso biométrico.</em></h1>
          <p>Registra la biometría segura de este dispositivo para recuperar tu cuenta si algún día olvidas la contraseña.</p>
        <?php else: ?>
          <h1 data-damc-animate="heading">¿Olvidaste tu contraseña?<br><em>Valida tu identidad.</em></h1>
          <p>Si ya configuraste esta función, tu dispositivo puede confirmar tu identidad con Windows Hello, rostro, huella o PIN seguro y permitirte crear una contraseña nueva.</p>
        <?php endif; ?>

        <div class="damc-bio-privacy">
          <span class="damc-bio-privacy-icon">◎</span>
          <div><strong>Tu rostro no se envía a D.A.M.C Web.</strong><p>La verificación ocurre dentro de tu dispositivo. El sitio solo recibe una confirmación criptográfica de WebAuthn.</p></div>
        </div>

        <div class="damc-bio-features">
          <div><i>01</i><span><strong>Biometría local</strong><small>Rostro, huella o Windows Hello según tu equipo.</small></span></div>
          <div><i>02</i><span><strong>Sin imagen facial</strong><small>No sube ni guarda fotografías de tu cara.</small></span></div>
          <div><i>03</i><span><strong>Recuperación segura</strong><small>Tras validar, podrás crear una contraseña nueva.</small></span></div>
        </div>
      </div>

      <section class="damc-bio-card" aria-label="Validación biométrica" data-damc-animate="panel">
        <div class="damc-bio-card-head" data-damc-animate="panel">
          <div class="damc-bio-face-icon" aria-hidden="true"><span></span><b>◎</b></div>
          <div><span>IDENTIDAD D.A.M.C</span><h2 data-damc-animate="heading"><?php echo $current?'Configurar biometría':'Recuperar con biometría'; ?></h2></div>
        </div>

        <div class="damc-bio-status" data-bio-status data-state="idle">
          <i></i><div><strong>Comprobando compatibilidad…</strong><small>Espera un momento.</small></div>
        </div>

        <?php if($current): ?>
          <div class="damc-bio-account">
            <small>CUENTA ACTUAL</small>
            <strong><?php echo esc_html($current->display_name?:$current->user_login); ?></strong>
            <span><?php echo esc_html($current->user_email); ?></span>
          </div>
          <div class="damc-bio-config-state <?php echo $configured?'is-on':'is-off'; ?>">
            <i></i><span><?php echo $configured?'Validación biométrica configurada':'Aún no está configurada'; ?></span>
          </div>
          <button class="damc-bio-primary" type="button" data-bio-register><?php echo $configured?'Configurar de nuevo':'Configurar validación biométrica'; ?><span>→</span></button>
          <?php if($configured): ?><button class="damc-bio-secondary is-danger" type="button" data-bio-remove>Eliminar validación de este dispositivo</button><?php endif; ?>
          <a class="damc-bio-link" href="<?php echo esc_url($login_url); ?>">← Volver al portal de acceso</a>
        <?php else: ?>
          <form class="damc-bio-form" data-bio-form>
            <label for="damc-bio-user">Usuario o correo</label>
            <div class="damc-bio-input-wrap">
              <span aria-hidden="true">@</span>
              <input id="damc-bio-user" type="text" autocomplete="username webauthn" autocapitalize="none" spellcheck="false" required placeholder="Tu usuario o correo">
            </div>
            <button class="damc-bio-primary" type="submit" data-bio-auth>Validar con rostro / biometría <span>◎</span></button>
          </form>
          <a class="damc-bio-link" href="<?php echo esc_url($login_url); ?>">← Volver a Iniciar sesión</a>
        <?php endif; ?>

        <div class="damc-bio-note"><i>i</i><span>Requiere HTTPS y un navegador compatible con WebAuthn. El método exacto lo decide tu dispositivo.</span></div>
      </section>
    </section>
  </div>
</main>
<script>
(function(){
  'use strict';
  var page=document.querySelector('[data-damc-bio]');if(!page)return;
  var base=page.getAttribute('data-rest')||'', nonce=page.getAttribute('data-nonce')||'';
  var status=page.querySelector('[data-bio-status]');
  function setStatus(title,desc,state){if(!status)return;status.setAttribute('data-state',state||'idle');status.querySelector('strong').textContent=title;status.querySelector('small').textContent=desc||'';}
  function b64urlToBuf(s){s=s.replace(/-/g,'+').replace(/_/g,'/');while(s.length%4)s+='=';var bin=atob(s),u=new Uint8Array(bin.length);for(var i=0;i<bin.length;i++)u[i]=bin.charCodeAt(i);return u.buffer;}
  function bufToB64url(buf){var u=new Uint8Array(buf),bin='';for(var i=0;i<u.length;i++)bin+=String.fromCharCode(u[i]);return btoa(bin).replace(/\+/g,'-').replace(/\//g,'_').replace(/=+$/,'');}
  async function jsonFetch(path,options){options=options||{};options.headers=Object.assign({'Content-Type':'application/json','Accept':'application/json'},options.headers||{});if(nonce)options.headers['X-WP-Nonce']=nonce;var r=await fetch(base+path,options);var data={};try{data=await r.json();}catch(e){}if(!r.ok)throw new Error(data.message||'No se pudo completar la solicitud.');return data;}
  async function supported(){if(!window.isSecureContext||!window.PublicKeyCredential)return false;try{return await PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable();}catch(e){return false;}}
  supported().then(function(ok){setStatus(ok?'Biometría disponible':'La página funciona, pero este dispositivo no ofrece biometría',ok?'Pulsa el botón para abrir Windows Hello, rostro, huella o PIN seguro.':'Para abrir la validación del dispositivo necesitas HTTPS y WebAuthn.',ok?'ready':'error');var btn=page.querySelector('[data-bio-auth], [data-bio-register]');if(btn){btn.disabled=!ok;btn.title=ok?'Abrir validación del dispositivo':'WebAuthn no está disponible en este dispositivo o conexión';}});

  var reg=page.querySelector('[data-bio-register]');
  if(reg)reg.addEventListener('click',async function(){
    try{
      reg.disabled=true;setStatus('Preparando Windows Hello / biometría…','Tu dispositivo solicitará confirmación.','working');
      var o=await jsonFetch('/register/begin',{method:'POST',body:'{}'});
      var pk=o.publicKey;pk.challenge=b64urlToBuf(pk.challenge);pk.user.id=b64urlToBuf(pk.user.id);
      var cred=await navigator.credentials.create({publicKey:pk});if(!cred)throw new Error('No se creó la credencial.');
      var res=cred.response;
      if(typeof res.getPublicKey!=='function')throw new Error('Tu navegador no permite extraer la clave pública necesaria.');
      var authData=typeof res.getAuthenticatorData==='function'?res.getAuthenticatorData():null;
      var payload={token:o.token,id:cred.id,rawId:bufToB64url(cred.rawId),clientDataJSON:bufToB64url(res.clientDataJSON),publicKey:bufToB64url(res.getPublicKey()),algorithm:typeof res.getPublicKeyAlgorithm==='function'?res.getPublicKeyAlgorithm():-7,authenticatorData:authData?bufToB64url(authData):''};
      await jsonFetch('/register/finish',{method:'POST',body:JSON.stringify(payload)});
      setStatus('Validación configurada','Ya puedes recuperar tu contraseña usando este dispositivo.','success');
      setTimeout(function(){location.reload();},900);
    }catch(e){setStatus('No se pudo configurar',e.message||'Intenta nuevamente.','error');reg.disabled=false;}
  });

  var form=page.querySelector('[data-bio-form]');
  if(form)form.addEventListener('submit',async function(ev){
    ev.preventDefault();var btn=form.querySelector('[data-bio-auth]'),input=form.querySelector('#damc-bio-user');
    try{
      btn.disabled=true;setStatus('Preparando validación…','Confirma tu identidad en el dispositivo.','working');
      var o=await jsonFetch('/auth/begin',{method:'POST',body:JSON.stringify({identity:input.value})});
      var pk=o.publicKey;pk.challenge=b64urlToBuf(pk.challenge);pk.allowCredentials=(pk.allowCredentials||[]).map(function(c){c.id=b64urlToBuf(c.id);return c;});
      var cred=await navigator.credentials.get({publicKey:pk});if(!cred)throw new Error('No se recibió la validación.');
      var res=cred.response;
      var payload={token:o.token,id:cred.id,rawId:bufToB64url(cred.rawId),clientDataJSON:bufToB64url(res.clientDataJSON),authenticatorData:bufToB64url(res.authenticatorData),signature:bufToB64url(res.signature),userHandle:res.userHandle?bufToB64url(res.userHandle):''};
      var done=await jsonFetch('/auth/finish',{method:'POST',body:JSON.stringify(payload)});
      setStatus('Identidad confirmada','Ahora puedes crear una contraseña nueva.','success');
      if(done.reset_url)setTimeout(function(){location.href=done.reset_url;},600);
    }catch(e){setStatus('No se pudo validar',e.message||'Comprueba tu cuenta e intenta de nuevo.','error');btn.disabled=false;}
  });

  var remove=page.querySelector('[data-bio-remove]');
  if(remove)remove.addEventListener('click',async function(){
    if(!confirm('¿Eliminar la validación biométrica configurada para tu cuenta?'))return;
    try{remove.disabled=true;await jsonFetch('/remove',{method:'POST',body:'{}'});setStatus('Validación eliminada','Puedes configurarla nuevamente cuando quieras.','success');setTimeout(function(){location.reload();},700);}catch(e){setStatus('No se pudo eliminar',e.message||'Intenta nuevamente.','error');remove.disabled=false;}
  });
})();
</script>
<?php get_footer(); ?>
