<?php
if (!defined('ABSPATH')) exit;
get_header();

$redirect_to='';
if(isset($_GET['redirect_to'])){
  $candidate=esc_url_raw(wp_unslash($_GET['redirect_to']));
  $redirect_to=wp_validate_redirect($candidate,'');
}
$login_state=isset($_GET['login'])?sanitize_key(wp_unslash($_GET['login'])):'';
$mode=isset($_GET['mode'])?sanitize_key(wp_unslash($_GET['mode'])):'login';
$allowed_modes=array('login','facial','biometric','lostpassword','check-code','check-email','reset','reset-success');
if(!in_array($mode,$allowed_modes,true))$mode='login';
if($mode==='biometric')$mode='facial';

$reset_key=isset($_GET['key'])?sanitize_text_field(wp_unslash($_GET['key'])):'';
$reset_login=isset($_GET['user'])?sanitize_text_field(wp_unslash($_GET['user'])):'';
$reset_user=null;
$reset_error='';
if($mode==='reset'){
  if($reset_key==='' || $reset_login===''){
    $reset_error='El enlace de recuperación está incompleto.';
  }else{
    $checked=check_password_reset_key($reset_key,$reset_login);
    if(is_wp_error($checked)){
      $reset_error='Este enlace de recuperación no es válido o ya venció. Solicita uno nuevo.';
    }else{
      $reset_user=$checked;
    }
  }
}
$recovery_state=isset($_GET['recovery'])?sanitize_key(wp_unslash($_GET['recovery'])):'';
$recovery_flow=isset($_GET['flow'])?sanitize_text_field(wp_unslash($_GET['flow'])):'';
?>
<section class="damc-login-page damc-login-v213" aria-labelledby="damc-login-title">
  <span class="damc-login-glow" aria-hidden="true"></span>
  <div class="container">
    <div class="damc-login-portalbar" aria-label="Estado del portal de acceso">
      <div class="damc-login-portalbar-brand">
        <span class="damc-login-portalbar-mark" aria-hidden="true">D</span>
        <span><strong>D.A.M.C Access</strong><small>Portal seguro</small></span>
      </div>
      <div class="damc-login-portalbar-info">
        <span class="damc-login-portal-status status-<?php echo esc_attr(damc_web_status_class()); ?>"><i aria-hidden="true"></i><?php echo esc_html(damc_web_status_label()); ?></span>
        <span class="damc-login-portal-clock">Chile <strong data-damc-login-chile-time>--:--:--</strong></span>
        <span class="damc-login-portal-version">v<?php echo esc_html(wp_get_theme()->get('Version')); ?></span>
      </div>
    </div>

    <?php if($mode==='facial'):
      $face_current=is_user_logged_in()?wp_get_current_user():null;
      $face_record=$face_current?get_user_meta($face_current->ID,'_damc_face_template',true):null;
      $face_configured=is_string($face_record) && $face_record!=='';
      $face_rest=esc_url_raw(rest_url('damc/v1/face'));
      $face_nonce=is_user_logged_in()?wp_create_nonce('wp_rest'):'';
    ?>
      <section class="damc-face-page" data-damc-face data-rest="<?php echo esc_attr($face_rest); ?>" data-nonce="<?php echo esc_attr($face_nonce); ?>" data-models="https://cdn.jsdelivr.net/gh/justadudewhohacks/face-api.js@0.22.2/weights" aria-label="Validación facial">
        <div class="damc-face-head">
          <a class="damc-face-back" href="<?php echo esc_url(damc_web_page_url('login')); ?>">← Volver al login</a>
          <span class="damc-face-secure"><i></i>VALIDACIÓN FACIAL · CÁMARA</span>
        </div>

        <div class="damc-face-layout">
          <section class="damc-face-copy" data-damc-animate="panel">
            <span class="eyebrow">D.A.M.C FACE ID</span>
            <?php if($face_current): ?>
              <h1 id="damc-login-title" data-damc-animate="heading">Registra<br><em>tu rostro.</em></h1>
              <p>La cámara toma varias mediciones de tu rostro y genera un descriptor numérico. No se guarda una fotografía facial en WordPress.</p>
            <?php else: ?>
              <h1 id="damc-login-title" data-damc-animate="heading">¿Olvidaste tu contraseña?<br><em>Recupérala con tu rostro.</em></h1>
              <p>Enciende la cámara y mira al frente. Si tu rostro coincide con el registrado, enviaremos un código al correo de la cuenta para que puedas crear una contraseña nueva.</p>
            <?php endif; ?>

            <div class="damc-face-security">
              <article><b>01</b><div><strong>Cámara del navegador</strong><small>No usa Windows Hello. La captura se realiza directamente desde esta página.</small></div></article>
              <article><b>02</b><div><strong>Patrón facial</strong><small>Se almacena un descriptor cifrado, no una foto de tu cara.</small></div></article>
              <article><b>03</b><div><strong>Segundo paso por correo</strong><small>Una coincidencia facial por sí sola no cambia la contraseña.</small></div></article>
            </div>

            <div class="damc-face-warning">
              <i>!</i><span>Este sistema de reconocimiento desde navegador es una capa adicional de recuperación, no reemplaza una solución biométrica certificada. Necesita HTTPS, cámara y conexión a Internet para cargar el modelo facial.</span>
            </div>
          </section>

          <section class="damc-face-card" data-damc-animate="panel">
            <div class="damc-face-camera" data-face-camera>
              <video data-face-video autoplay muted playsinline></video>
              <canvas data-face-canvas hidden></canvas>
              <div class="damc-face-guide" aria-hidden="true">
                <span class="damc-face-oval"></span>
                <span class="damc-face-corners"></span>
              </div>
              <div class="damc-face-camera-placeholder" data-face-placeholder>
                <span>◎</span><strong>Cámara apagada</strong><small>Pulsa “Iniciar cámara” para continuar.</small>
              </div>
              <div class="damc-face-scanline" aria-hidden="true"></div>
            </div>

            <div class="damc-face-status" data-face-status data-state="idle">
              <i></i><div><strong>Cargando reconocimiento facial…</strong><small>Preparando el modelo.</small></div>
            </div>

            <?php if($face_current): ?>
              <div class="damc-face-account">
                <small>CUENTA</small>
                <strong><?php echo esc_html($face_current->display_name?:$face_current->user_login); ?></strong>
                <span><?php echo esc_html($face_current->user_email); ?></span>
              </div>
              <div class="damc-face-config <?php echo $face_configured?'is-on':'is-off'; ?>">
                <i></i><span><?php echo $face_configured?'Rostro registrado':'Todavía no has registrado tu rostro'; ?></span>
              </div>
              <button type="button" class="damc-face-btn is-camera" data-face-start>Iniciar cámara <span>◉</span></button>
              <button type="button" class="damc-face-btn is-primary" data-face-enroll disabled><?php echo $face_configured?'Registrar rostro de nuevo':'Registrar mi rostro'; ?> <span>→</span></button>
              <?php if($face_configured): ?>
                <button type="button" class="damc-face-btn is-test" data-face-test disabled>Probar reconocimiento facial</button>
                <button type="button" class="damc-face-btn is-danger" data-face-remove>Eliminar rostro registrado</button>
              <?php endif; ?>
            <?php else: ?>
              <div class="damc-face-form">
                <label for="damc-face-user">Usuario o correo</label>
                <input id="damc-face-user" type="text" autocomplete="username" autocapitalize="none" spellcheck="false" placeholder="Tu usuario o correo" required>
                <button type="button" class="damc-face-btn is-camera" data-face-start>Iniciar cámara <span>◉</span></button>
                <button type="button" class="damc-face-btn is-primary" data-face-verify disabled>Validar mi rostro <span>◎</span></button>
              </div>
            <?php endif; ?>

            <div class="damc-face-privacy">
              <span>🔒</span><small>D.A.M.C Web no necesita guardar una fotografía de tu cara para realizar la comparación.</small>
            </div>
          </section>
        </div>
      </section>

    <?php elseif($mode==='lostpassword' && !is_user_logged_in()): ?>
      <section class="damc-recovery-card" aria-label="Recuperar contraseña" data-damc-animate="panel">
        <div class="damc-recovery-top">
          <div><span class="eyebrow">Recuperación segura</span><h1 id="damc-login-title" data-damc-animate="heading">Recupera tu cuenta.</h1><p>Escribe el usuario o correo asociado a tu cuenta. Si existe, enviaremos un código de 6 dígitos para continuar con la recuperación.</p></div>
          <span class="damc-recovery-icon" aria-hidden="true">✉</span>
        </div>
        <?php if($recovery_state==='empty'): ?><div class="damc-login-notice damc-recovery-error" role="alert"><i aria-hidden="true"></i><span>Escribe tu usuario o correo antes de continuar.</span></div><?php endif; ?>
        <?php if($recovery_state==='limited'): ?><div class="damc-login-notice damc-recovery-error" role="alert"><i aria-hidden="true"></i><span>Se solicitaron demasiados enlaces desde este dispositivo. Intenta nuevamente en unos minutos.</span></div><?php endif; ?>
        <form class="damc-recovery-form" method="post" action="<?php echo esc_url(damc_web_page_url('login')); ?>">
          <input type="hidden" name="damc_action" value="site_lostpassword">
          <?php wp_nonce_field('damc_site_lostpassword','damc_nonce'); ?>
          <div class="damc-login-field">
            <label for="damc-recovery-user">Usuario o correo</label>
            <input id="damc-recovery-user" name="user_login" type="text" autocomplete="username" autocapitalize="none" spellcheck="false" required placeholder="Tu usuario o correo">
          </div>
          <button class="btn btn-primary damc-recovery-submit" type="submit">Enviar código de recuperación <span aria-hidden="true">→</span></button>
        </form>
        <div class="damc-recovery-info"><i aria-hidden="true"></i><span>Por privacidad, la respuesta será la misma aunque el usuario o correo no exista.</span></div>

        <div class="damc-recovery-alt">
          <span>¿Tienes biometría configurada?</span>
          <a class="damc-recovery-biometric-btn" href="<?php echo esc_url(add_query_arg('mode','facial',damc_web_page_url('login'))); ?>">
            <span class="damc-recovery-biometric-icon">◎</span>
            <span><strong>Validar con rostro</strong><small>Usar la cámara para comprobar el rostro registrado</small></span>
            <b>→</b>
          </a>
        </div>

        <div class="damc-recovery-back"><a href="<?php echo esc_url(damc_web_page_url('login')); ?>">← Volver a Iniciar sesión</a></div>
      </section>

    <?php elseif($mode==='check-code' && !is_user_logged_in()): ?>
      <section class="damc-recovery-card" aria-label="Verificar código de recuperación" data-damc-animate="panel">
        <div class="damc-recovery-top">
          <div><span class="eyebrow">Verificación de identidad</span><h1 id="damc-login-title" data-damc-animate="heading">Ingresa el código.</h1><p>Si encontramos la cuenta, enviamos un código de <strong>6 dígitos</strong> al correo asociado. El código vence en 15 minutos.</p></div>
          <span class="damc-recovery-icon" aria-hidden="true">#</span>
        </div>
        <?php if($recovery_state==='invalid-code'): ?><div class="damc-login-notice damc-recovery-error" role="alert"><i aria-hidden="true"></i><span>El código no es correcto. Revísalo e intenta nuevamente.</span></div><?php endif; ?>
        <?php if($recovery_state==='expired-code'): ?><div class="damc-login-notice damc-recovery-error" role="alert"><i aria-hidden="true"></i><span>El código venció o el proceso ya no está disponible. Solicita uno nuevo.</span></div><?php endif; ?>
        <?php if($recovery_state==='resent'): ?><div class="notice success"><strong>Código reenviado.</strong> Revisa tu correo y también Spam.</div><?php endif; ?>
        <?php if($recovery_state==='wait-resend'): ?><div class="damc-login-notice damc-recovery-error" role="alert"><i aria-hidden="true"></i><span>Espera aproximadamente 1 minuto antes de pedir otro código.</span></div><?php endif; ?>
        <form class="damc-recovery-form" method="post" action="<?php echo esc_url(damc_web_page_url('login')); ?>">
          <input type="hidden" name="damc_action" value="site_verify_recovery_code">
          <input type="hidden" name="flow" value="<?php echo esc_attr($recovery_flow); ?>">
          <?php wp_nonce_field('damc_site_verify_recovery_code','damc_nonce'); ?>
          <div class="damc-login-field damc-recovery-code-wrap">
            <label for="damc-recovery-code">Código de 6 dígitos</label>
            <input class="damc-recovery-code-input" id="damc-recovery-code" name="recovery_code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required placeholder="000000">
            <div class="damc-recovery-code-meta"><span>Vence en <strong>15 minutos</strong>.</span><span>Máximo 5 intentos.</span></div>
          </div>
          <button class="btn btn-primary damc-recovery-submit" type="submit">Verificar código <span aria-hidden="true">→</span></button>
        </form>
        <form method="post" action="<?php echo esc_url(damc_web_page_url('login')); ?>" class="damc-recovery-resend-form">
          <input type="hidden" name="damc_action" value="site_resend_recovery_code">
          <input type="hidden" name="flow" value="<?php echo esc_attr($recovery_flow); ?>">
          <?php wp_nonce_field('damc_site_resend_recovery_code','damc_nonce'); ?>
          <button class="damc-recovery-resend" type="submit">↻ No llegó el código · Reenviar</button>
        </form>
        <div class="damc-recovery-mail-help">Si después de reenviarlo tampoco llega, revisa Spam. Si no aparece, el servidor puede no estar enviando correos; un administrador debe configurar SMTP o el servicio de correo del hosting.</div>
        <div class="damc-recovery-back"><a href="<?php echo esc_url(add_query_arg('mode','lostpassword',damc_web_page_url('login'))); ?>">← Usar otro usuario o correo</a></div>
      </section>

    <?php elseif($mode==='check-email' && !is_user_logged_in()): ?>
      <section class="damc-recovery-card damc-recovery-state" aria-label="Revisa tu correo" data-damc-animate="panel">
        <span class="damc-recovery-icon" aria-hidden="true">✓</span>
        <span class="eyebrow">Solicitud anterior</span>
        <h1 id="damc-login-title" data-damc-animate="heading">Revisa tu correo.</h1>
        <p>Esta pantalla corresponde al flujo anterior por enlace. Si no recibiste nada, solicita un nuevo código de 6 dígitos.</p>
        <div class="damc-recovery-state-actions"><a class="btn btn-primary" href="<?php echo esc_url(add_query_arg('mode','lostpassword',damc_web_page_url('login'))); ?>">Solicitar código</a><a class="btn btn-secondary" href="<?php echo esc_url(damc_web_page_url('login')); ?>">Volver al login</a></div>
      </section>

    <?php elseif($mode==='reset' && !is_user_logged_in()): ?>
      <section class="damc-recovery-card" aria-label="Crear contraseña nueva" data-damc-animate="panel">
        <?php if($reset_error!==''): ?>
          <div class="damc-recovery-state">
            <span class="damc-recovery-icon" aria-hidden="true">!</span>
            <span class="eyebrow">Enlace no disponible</span>
            <h1 id="damc-login-title" data-damc-animate="heading">Necesitas un enlace nuevo.</h1>
            <p><?php echo esc_html($reset_error); ?></p>
            <div class="damc-recovery-state-actions"><a class="btn btn-primary" href="<?php echo esc_url(add_query_arg('mode','lostpassword',damc_web_page_url('login'))); ?>">Solicitar nuevo enlace</a><a class="btn btn-secondary" href="<?php echo esc_url(damc_web_page_url('login')); ?>">Volver al login</a></div>
          </div>
        <?php else: ?>
          <div class="damc-recovery-top">
            <div><span class="eyebrow">Nueva contraseña</span><h1 id="damc-login-title" data-damc-animate="heading">Protege tu cuenta.</h1><p>Crea una contraseña nueva para <strong><?php echo esc_html($reset_user->display_name?:$reset_user->user_login); ?></strong>.</p></div>
            <span class="damc-recovery-icon" aria-hidden="true">🔐</span>
          </div>
          <?php if($recovery_state==='mismatch'): ?><div class="damc-login-notice damc-recovery-error" role="alert"><i aria-hidden="true"></i><span>Las dos contraseñas no coinciden.</span></div><?php endif; ?>
          <?php if($recovery_state==='short'): ?><div class="damc-login-notice damc-recovery-error" role="alert"><i aria-hidden="true"></i><span>Usa una contraseña de al menos 8 caracteres.</span></div><?php endif; ?>
          <?php if($recovery_state==='invalid'): ?><div class="damc-login-notice damc-recovery-error" role="alert"><i aria-hidden="true"></i><span>El enlace dejó de ser válido. Solicita uno nuevo.</span></div><?php endif; ?>
          <form class="damc-recovery-form" method="post" action="<?php echo esc_url(damc_web_page_url('login')); ?>">
            <input type="hidden" name="damc_action" value="site_reset_password">
            <input type="hidden" name="reset_key" value="<?php echo esc_attr($reset_key); ?>">
            <input type="hidden" name="reset_login" value="<?php echo esc_attr($reset_login); ?>">
            <?php wp_nonce_field('damc_site_reset_password','damc_nonce'); ?>
            <div class="damc-login-field">
              <label for="damc-new-password">Contraseña nueva</label>
              <div class="damc-login-password-row">
                <input id="damc-new-password" name="password" type="password" autocomplete="new-password" minlength="8" required placeholder="Mínimo 8 caracteres">
                <button class="damc-login-password-toggle damc-login-eye" type="button" data-password-toggle="damc-new-password" aria-label="Mostrar contraseña" aria-pressed="false"><svg class="is-eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"></path><circle cx="12" cy="12" r="2.5"></circle></svg><svg class="is-eye-closed" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 3 18 18"></path><path d="M9.6 6.5A10.8 10.8 0 0 1 12 6c6 0 9.5 6 9.5 6a15.8 15.8 0 0 1-3.2 3.8"></path><path d="M6.2 6.2C3.8 8 2.5 12 2.5 12s3.5 6 9.5 6a10 10 0 0 0 3-.45"></path></svg></button>
              </div>
              <div class="damc-password-strength" id="damc-password-strength" data-level="0"><div class="damc-password-strength-bars" aria-hidden="true"><i></i><i></i><i></i><i></i></div><small>Seguridad: <strong>Sin evaluar</strong></small></div>
            </div>
            <div class="damc-login-field">
              <label for="damc-repeat-password">Repite la contraseña</label>
              <div class="damc-login-password-row">
                <input id="damc-repeat-password" name="password_confirm" type="password" autocomplete="new-password" minlength="8" required placeholder="Repite la contraseña">
                <button class="damc-login-password-toggle damc-login-eye" type="button" data-password-toggle="damc-repeat-password" aria-label="Mostrar contraseña" aria-pressed="false"><svg class="is-eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"></path><circle cx="12" cy="12" r="2.5"></circle></svg><svg class="is-eye-closed" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 3 18 18"></path><path d="M9.6 6.5A10.8 10.8 0 0 1 12 6c6 0 9.5 6 9.5 6a15.8 15.8 0 0 1-3.2 3.8"></path><path d="M6.2 6.2C3.8 8 2.5 12 2.5 12s3.5 6 9.5 6a10 10 0 0 0 3-.45"></path></svg></button>
              </div>
            </div>
            <button class="btn btn-primary damc-recovery-submit" type="submit">Guardar contraseña nueva <span aria-hidden="true">→</span></button>
          </form>
          <div class="damc-recovery-info"><i aria-hidden="true"></i><span>Al guardar la nueva contraseña, este enlace de recuperación dejará de funcionar.</span></div>
        <?php endif; ?>
      </section>

    <?php elseif($mode==='reset-success' && !is_user_logged_in()): ?>
      <section class="damc-recovery-card damc-recovery-state" aria-label="Contraseña actualizada" data-damc-animate="panel">
        <span class="damc-recovery-icon" aria-hidden="true">✓</span>
        <span class="eyebrow">Cuenta protegida</span>
        <h1 id="damc-login-title" data-damc-animate="heading">Contraseña actualizada.</h1>
        <p>Tu contraseña se cambió correctamente. Ya puedes iniciar sesión en D.A.M.C Web con la nueva contraseña.</p>
        <div class="damc-recovery-state-actions"><a class="btn btn-primary" href="<?php echo esc_url(damc_web_page_url('login')); ?>">Iniciar sesión</a><a class="btn btn-secondary" href="<?php echo esc_url(home_url('/')); ?>">Volver al sitio</a></div>
      </section>

    <?php elseif(is_user_logged_in()): $current=wp_get_current_user(); $is_admin=current_user_can('manage_options'); ?>
      <div class="damc-login-session">
        <div class="damc-login-session-mark" aria-hidden="true">✓</div>
        <span class="eyebrow">Sesión activa</span>
        <h1 id="damc-login-title" data-damc-animate="heading">Ya has iniciado sesión.</h1>
        <p>Estás conectado como <strong><?php echo esc_html($current->display_name?:$current->user_login); ?></strong>.</p>
        <div class="damc-login-session-actions">
          <?php if($is_admin): ?><a class="btn btn-primary" href="<?php echo esc_url($redirect_to?:admin_url()); ?>">Abrir Panel</a><?php else: ?><a class="btn btn-primary" href="<?php echo esc_url($redirect_to?:damc_web_page_url('centro-de-cuenta')); ?>">Abrir Centro de cuenta</a><?php endif; ?>
          <a class="btn btn-secondary" href="<?php echo esc_url(home_url('/')); ?>">Volver al sitio</a>
          <a class="btn btn-secondary" href="<?php echo esc_url(wp_logout_url(damc_web_page_url('login'))); ?>">Cerrar sesión</a>
        </div>
      </div>
    <?php else: ?>
      <div class="damc-login-shell damc-login-shell-pro">
        <section class="damc-login-intro damc-login-intro-pro" aria-label="Acceso D.A.M.C Web">
          <div class="damc-login-brand">
            <span class="damc-login-brand-mark" aria-hidden="true">D</span>
            <span class="damc-login-brand-copy"><small>Identidad digital</small><strong>D.A.M.C Web</strong></span>
          </div>

          <div class="damc-login-hero-copy" data-damc-animate="panel">
            <span class="damc-login-access-pill"><i aria-hidden="true"></i> Acceso privado</span>
            <h1 id="damc-login-title" data-damc-animate="heading"><span data-damc-login-greeting>Bienvenido</span><br><em>de nuevo.</em></h1>
            <p>Accede a tu cuenta, herramientas privadas y panel administrativo desde un portal diseñado para mantener todo en un solo lugar.</p>
          </div>

          <div class="damc-login-command" aria-label="Resumen del portal">
            <div><small>ESTADO</small><strong><i aria-hidden="true"></i><?php echo esc_html(damc_web_status_label()); ?></strong></div>
            <div><small>ENTORNO</small><strong>D.A.M.C Web</strong></div>
            <div><small>ACCESO</small><strong>Protegido</strong></div>
          </div>

          <div class="damc-login-security" aria-label="Protecciones de acceso">
            <div><span class="damc-login-security-icon" aria-hidden="true">01</span><strong>Protección de intentos</strong><span>Bloqueo temporal después de varios accesos fallidos.</span></div>
            <div><span class="damc-login-security-icon" aria-hidden="true">02</span><strong>Sesión segura</strong><span>Autenticación mediante el sistema protegido de WordPress.</span></div>
            <div><span class="damc-login-security-icon" aria-hidden="true">03</span><strong>Privacidad</strong><span>Acceso a contenido y herramientas reservadas para tu cuenta.</span></div>
          </div>
        </section>

        <section class="damc-login-card damc-login-card-pro" aria-label="Formulario de inicio de sesión" data-damc-animate="panel">
          <div class="damc-login-card-topline" aria-hidden="true" data-damc-animate="panel"><span></span><span></span><span></span></div>
          <div class="damc-login-card-head" data-damc-animate="panel">
            <div>
              <span class="eyebrow">Cuenta D.A.M.C</span>
              <h2 data-damc-animate="heading">Iniciar sesión</h2>
              <p>Ingresa tus credenciales para continuar.</p>
            </div>
            <span class="damc-login-lock damc-login-lock-svg" aria-hidden="true">
              <svg viewBox="0 0 24 24"><path d="M7 10V7a5 5 0 0 1 10 0v3"></path><rect x="5" y="10" width="14" height="11" rx="3"></rect><circle cx="12" cy="15.5" r="1"></circle></svg>
            </span>
          </div>

          <?php if($login_state==='error'): ?><div class="damc-login-notice" role="alert"><i aria-hidden="true"></i><span><strong>Acceso no autorizado.</strong><small> Revisa tu usuario/correo y contraseña.</small></span></div><?php endif; ?>
          <?php if($login_state==='locked'): ?><div class="damc-login-notice" role="alert"><i aria-hidden="true"></i><span><strong>Acceso temporalmente bloqueado.</strong><small> Intenta nuevamente más tarde.</small></span></div><?php endif; ?>

          <form class="damc-login-form damc-login-form-pro" method="post" action="<?php echo esc_url(damc_web_page_url('login')); ?>" data-damc-login-form>
            <input type="hidden" name="damc_action" value="site_login">
            <input type="hidden" name="redirect_to" value="<?php echo esc_attr($redirect_to); ?>">
            <?php wp_nonce_field('damc_site_login','damc_nonce'); ?>

            <div class="damc-login-field damc-login-field-icon">
              <label for="damc-login-user">Usuario o correo</label>
              <div class="damc-login-control">
                <span class="damc-login-control-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"></circle><path d="M4.5 20a7.5 7.5 0 0 1 15 0"></path></svg>
                </span>
                <input id="damc-login-user" name="login" type="text" autocomplete="username" autocapitalize="none" spellcheck="false" required placeholder="Tu usuario o correo">
              </div>
            </div>

            <div class="damc-login-field damc-login-field-icon">
              <label for="damc-login-password">Contraseña</label>
              <div class="damc-login-password-row damc-login-control">
                <span class="damc-login-control-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24"><path d="M7 11V8a5 5 0 0 1 10 0v3"></path><rect x="5" y="11" width="14" height="9" rx="2"></rect></svg>
                </span>
                <input id="damc-login-password" name="password" type="password" autocomplete="current-password" required placeholder="Tu contraseña">
                <button class="damc-login-password-toggle damc-login-eye" type="button" data-password-toggle="damc-login-password" aria-label="Mostrar contraseña" aria-pressed="false">
                  <svg class="is-eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"></path><circle cx="12" cy="12" r="2.5"></circle></svg>
                  <svg class="is-eye-closed" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 3 18 18"></path><path d="M9.6 6.5A10.8 10.8 0 0 1 12 6c6 0 9.5 6 9.5 6a15.8 15.8 0 0 1-3.2 3.8"></path><path d="M6.2 6.2C3.8 8 2.5 12 2.5 12s3.5 6 9.5 6a10 10 0 0 0 3-.45"></path></svg>
                </button>
              </div>
            </div>

            <div class="damc-login-options">
              <label class="damc-login-remember"><input type="checkbox" name="remember" value="1"><span>Recordarme</span></label>
              <a class="damc-login-forgot damc-login-forgot-face" href="<?php echo esc_url(add_query_arg('mode','facial',damc_web_page_url('login'))); ?>">¿Olvidaste tu contraseña? <span>Usar facial</span></a>
            </div>

            <button class="btn btn-primary damc-login-submit" type="submit" data-damc-login-submit>
              <span class="damc-login-submit-label">Entrar al portal</span>
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"></path></svg>
            </button>
          </form>

          <a class="damc-login-biometric" href="<?php echo esc_url(add_query_arg('mode','facial',damc_web_page_url('login'))); ?>"><span class="damc-login-biometric-icon">◎</span><span><strong>Validar con rostro</strong><small>Recuperar acceso si olvidaste la contraseña</small></span><b>→</b></a>

          <div class="damc-login-card-meta" data-damc-animate="panel">
            <div><span class="damc-login-meta-dot" aria-hidden="true"></span><strong>Sitio operativo</strong></div>
            <div><span>Hora de Chile</span><strong data-damc-login-card-time>--:--</strong></div>
          </div>

          <div class="damc-login-trust">
            <i aria-hidden="true"></i>
            <span>D.A.M.C Web no muestra ni almacena tu contraseña en texto visible. La autenticación se procesa mediante el sistema seguro del sitio.</span>
          </div>
        </section>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php if($mode==='facial'): ?>
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js" crossorigin="anonymous"></script>
<?php endif; ?>
<script>
(function(){
  document.querySelectorAll('[data-password-toggle]').forEach(function(button){
    var input=document.getElementById(button.getAttribute('data-password-toggle'));
    if(!input)return;
    button.addEventListener('click',function(){
      var show=input.type==='password';
      input.type=show?'text':'password';
      button.setAttribute('aria-label',show?'Ocultar contraseña':'Mostrar contraseña');
      button.setAttribute('aria-pressed',show?'true':'false');
      button.classList.toggle('is-visible',show);
      input.focus({preventScroll:true});
    });
  });

  function updateChileLoginTime(){
    try{
      var now=new Date();
      var formatter=new Intl.DateTimeFormat('es-CL',{timeZone:'America/Santiago',hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:false});
      var shortFormatter=new Intl.DateTimeFormat('es-CL',{timeZone:'America/Santiago',hour:'2-digit',minute:'2-digit',hour12:false});
      document.querySelectorAll('[data-damc-login-chile-time]').forEach(function(el){el.textContent=formatter.format(now);});
      document.querySelectorAll('[data-damc-login-card-time]').forEach(function(el){el.textContent=shortFormatter.format(now);});

      var hourParts=new Intl.DateTimeFormat('en-US',{timeZone:'America/Santiago',hour:'numeric',hour12:false}).formatToParts(now);
      var hour=0;
      hourParts.forEach(function(part){if(part.type==='hour')hour=parseInt(part.value,10)||0;});
      var greeting=hour<12?'Buenos días':(hour<20?'Buenas tardes':'Buenas noches');
      document.querySelectorAll('[data-damc-login-greeting]').forEach(function(el){el.textContent=greeting;});
    }catch(e){}
  }
  updateChileLoginTime();
  window.setInterval(updateChileLoginTime,1000);

  var loginForm=document.querySelector('[data-damc-login-form]');
  if(loginForm){
    loginForm.addEventListener('submit',function(){
      var button=loginForm.querySelector('[data-damc-login-submit]');
      if(!button)return;
      button.classList.add('is-loading');
      button.setAttribute('aria-busy','true');
      var label=button.querySelector('.damc-login-submit-label');
      if(label)label.textContent='Verificando…';
    });
  }
  var password=document.getElementById('damc-new-password');
  var meter=document.getElementById('damc-password-strength');
  if(password&&meter){
    var label=meter.querySelector('strong');
    password.addEventListener('input',function(){
      var value=password.value, score=0;
      if(value.length>=8)score++;
      if(value.length>=12)score++;
      if(/[A-Z]/.test(value)&&/[a-z]/.test(value))score++;
      if(/\d/.test(value)&&/[^A-Za-z0-9]/.test(value))score++;
      score=Math.min(4,score);
      var names=['Sin evaluar','Débil','Aceptable','Buena','Fuerte'];
      meter.setAttribute('data-level',String(score));
      if(label)label.textContent=names[score];
    });
  }



  var facePage=document.querySelector('[data-damc-face]');
  if(facePage){
    var faceBase=facePage.getAttribute('data-rest')||'';
    var faceNonce=facePage.getAttribute('data-nonce')||'';
    var faceModels=facePage.getAttribute('data-models')||'';
    var faceVideo=facePage.querySelector('[data-face-video]');
    var facePlaceholder=facePage.querySelector('[data-face-placeholder]');
    var faceStatus=facePage.querySelector('[data-face-status]');
    var faceStream=null,faceReady=false,modelsReady=false;

    function faceStatusSet(title,desc,state){
      if(!faceStatus)return;
      faceStatus.setAttribute('data-state',state||'idle');
      var s=faceStatus.querySelector('strong'),d=faceStatus.querySelector('small');
      if(s)s.textContent=title;if(d)d.textContent=desc||'';
    }
    async function faceFetch(path,body,auth){
      var headers={'Content-Type':'application/json','Accept':'application/json'};
      if(auth&&faceNonce)headers['X-WP-Nonce']=faceNonce;
      var r=await fetch(faceBase+path,{method:'POST',headers:headers,body:JSON.stringify(body||{}),cache:'no-store'});
      var data={};try{data=await r.json();}catch(e){}
      if(!r.ok)throw new Error(data.message||'No se pudo completar la operación.');
      return data;
    }
    async function loadFaceModels(){
      if(modelsReady)return;
      if(!window.faceapi)throw new Error('No se pudo cargar el motor de reconocimiento facial.');
      faceStatusSet('Cargando modelo facial…','La primera carga puede tardar unos segundos.','working');
      await Promise.all([
        faceapi.nets.tinyFaceDetector.loadFromUri(faceModels),
        faceapi.nets.faceLandmark68TinyNet.loadFromUri(faceModels),
        faceapi.nets.faceRecognitionNet.loadFromUri(faceModels)
      ]);
      modelsReady=true;
      faceStatusSet('Reconocimiento facial listo','Enciende la cámara y coloca tu rostro dentro del óvalo.','ready');
    }
    async function startFaceCamera(){
      if(!navigator.mediaDevices||!navigator.mediaDevices.getUserMedia)throw new Error('Este navegador no permite usar la cámara.');
      await loadFaceModels();
      if(faceStream)return;
      faceStatusSet('Solicitando cámara…','Permite el acceso a la cámara frontal.','working');
      faceStream=await navigator.mediaDevices.getUserMedia({audio:false,video:{facingMode:'user',width:{ideal:720},height:{ideal:720}}});
      faceVideo.srcObject=faceStream;
      await faceVideo.play();
      faceReady=true;
      if(facePlaceholder)facePlaceholder.hidden=true;
      facePage.querySelectorAll('[data-face-enroll],[data-face-test],[data-face-verify]').forEach(function(b){b.disabled=false;});
      faceStatusSet('Cámara lista','Mira al frente con buena iluminación.','ready');
    }
    function faceOptions(){return new faceapi.TinyFaceDetectorOptions({inputSize:320,scoreThreshold:.55});}
    async function oneDescriptor(){
      if(!faceReady)throw new Error('Primero inicia la cámara.');
      var result=await faceapi.detectSingleFace(faceVideo,faceOptions()).withFaceLandmarks(true).withFaceDescriptor();
      if(!result)throw new Error('No pude detectar un rostro. Acércate a la cámara y mejora la iluminación.');
      if(result.detection&&result.detection.score<.65)throw new Error('La detección facial no es suficientemente clara. Mira de frente e intenta otra vez.');
      return Array.from(result.descriptor);
    }
    async function averagedDescriptor(samples){
      samples=samples||3;
      var all=[];
      for(var i=0;i<samples;i++){
        faceStatusSet('Escaneando rostro…','Muestra '+(i+1)+' de '+samples+'. Mantén la cara dentro del óvalo.','working');
        all.push(await oneDescriptor());
        if(i<samples-1)await new Promise(function(r){setTimeout(r,550);});
      }
      var avg=new Array(128).fill(0);
      all.forEach(function(v){for(var j=0;j<128;j++)avg[j]+=Number(v[j]||0);});
      for(var k=0;k<128;k++)avg[k]/=all.length;
      return avg;
    }
    function friendlyCameraError(e){
      if(e&&e.name==='NotAllowedError')return 'La cámara fue bloqueada. Pulsa el candado del navegador y permite Cámara para este sitio.';
      if(e&&e.name==='NotFoundError')return 'No encontré una cámara disponible en este dispositivo.';
      if(e&&e.name==='NotReadableError')return 'La cámara está siendo usada por otra aplicación.';
      return e&&e.message?e.message:'No se pudo usar la cámara.';
    }

    facePage.querySelectorAll('[data-face-start]').forEach(function(btn){
      btn.addEventListener('click',async function(){
        try{btn.disabled=true;await startFaceCamera();btn.textContent='Cámara encendida ✓';}
        catch(e){faceStatusSet('No se pudo abrir la cámara',friendlyCameraError(e),'error');btn.disabled=false;}
      });
    });

    var enroll=facePage.querySelector('[data-face-enroll]');
    if(enroll)enroll.addEventListener('click',async function(){
      try{
        enroll.disabled=true;
        var descriptor=await averagedDescriptor(3);
        await faceFetch('/enroll',{descriptor:descriptor,samples:3},true);
        faceStatusSet('Rostro registrado','El patrón facial cifrado quedó asociado a tu cuenta.','success');
        setTimeout(function(){location.reload();},900);
      }catch(e){faceStatusSet('No se pudo registrar el rostro',e.message||'Intenta nuevamente.','error');enroll.disabled=false;}
    });

    var test=facePage.querySelector('[data-face-test]');
    if(test)test.addEventListener('click',async function(){
      try{
        test.disabled=true;
        var descriptor=await averagedDescriptor(2);
        var done=await faceFetch('/test',{descriptor:descriptor},true);
        faceStatusSet('Reconocimiento correcto','Coincidencia facial: '+Math.round((done.similarity||0)*100)+'%.','success');
      }catch(e){faceStatusSet('El rostro no coincidió',e.message||'Registra tu rostro nuevamente.','error');}
      finally{test.disabled=false;}
    });

    var verify=facePage.querySelector('[data-face-verify]');
    if(verify)verify.addEventListener('click',async function(){
      var identity=(facePage.querySelector('#damc-face-user')||{}).value||'';
      if(!identity.trim()){faceStatusSet('Falta tu usuario o correo','Escríbelo antes de validar el rostro.','error');return;}
      try{
        verify.disabled=true;
        var descriptor=await averagedDescriptor(2);
        var done=await faceFetch('/verify',{identity:identity,descriptor:descriptor},false);
        faceStatusSet('Rostro confirmado','Ahora revisa tu correo: enviamos un código para completar la recuperación.','success');
        if(done.next_url)setTimeout(function(){location.href=done.next_url;},850);
      }catch(e){
        faceStatusSet('No se pudo confirmar tu rostro',e.message||'Verifica la iluminación y vuelve a intentarlo.','error');
        verify.disabled=false;
      }
    });

    var remove=facePage.querySelector('[data-face-remove]');
    if(remove)remove.addEventListener('click',async function(){
      if(!confirm('¿Eliminar el rostro registrado para esta cuenta?'))return;
      try{
        remove.disabled=true;
        await faceFetch('/remove',{},true);
        faceStatusSet('Rostro eliminado','Ya no podrá usarse para recuperar la cuenta.','success');
        setTimeout(function(){location.reload();},700);
      }catch(e){faceStatusSet('No se pudo eliminar',e.message||'Intenta nuevamente.','error');remove.disabled=false;}
    });

    loadFaceModels().catch(function(e){
      faceStatusSet('No se pudo cargar el reconocimiento facial','Comprueba tu conexión a Internet y vuelve a intentarlo.','error');
    });
  }

})();
</script>
<?php get_footer(); ?>
