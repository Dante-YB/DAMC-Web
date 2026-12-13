<?php
if (!defined('ABSPATH')) exit;
get_header();
$contact_result=isset($_GET['contacto'])?sanitize_key(wp_unslash($_GET['contacto'])):'';
$recaptcha_enabled=function_exists('damc_web_recaptcha_is_enabled') && damc_web_recaptcha_is_enabled();
?>
<section class="contact-pro-hero" data-damc-animate="panel">
  <div class="contact-pro-hero-bg" aria-hidden="true" data-damc-animate="panel"></div>
  <div class="container contact-pro-hero-inner" data-damc-animate="panel">
    <div class="contact-pro-hero-copy" data-damc-animate="panel">
      <span class="contact-pro-kicker"><span aria-hidden="true"></span>Contacto D.A.M.C Web</span>
      <h1 data-damc-animate="heading"><?php the_title(); ?></h1>
      <p>Envíanos tu mensaje de forma privada. El formulario está protegido contra bots y tu información no se publica en el sitio.</p>
      <div class="contact-pro-trust" aria-label="Características del formulario">
        <span>🔒 Mensaje privado</span>
        <span>🛡️ <?php echo $recaptcha_enabled?'Google reCAPTCHA activo':'Protección anti-bot'; ?></span>
        <span>📩 Bandeja administrativa</span>
      </div>
    </div>
    <div class="contact-pro-hero-card" aria-hidden="true" data-damc-animate="panel">
      <div class="contact-pro-mail-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4.5 7 7.5 6 7.5-6"/></svg>
      </div>
      <span>Canal de contacto</span>
      <strong>Escríbenos desde aquí</strong>
      <div class="contact-pro-signal"><i></i><i></i><i></i></div>
    </div>
  </div>
</section>

<section class="content-shell contact-pro-shell">
  <div class="container contact-pro-layout">
    <main class="contact-pro-form-card">
      <div class="contact-pro-form-head">
        <div>
          <span class="eyebrow">Nuevo mensaje</span>
          <h2 data-damc-animate="heading">Cuéntanos en qué podemos ayudarte</h2>
          <p>Completa tus datos, escribe el mensaje y termina la verificación antes de enviarlo.</p>
        </div>
        <span class="contact-pro-secure-badge"><i aria-hidden="true"></i>Formulario seguro</span>
      </div>

      <?php if($contact_result==='ok'): ?>
        <div class="notice success contact-pro-notice" role="status"><strong>✓ Mensaje enviado.</strong><span>Lo recibimos correctamente en la bandeja privada.</span></div>
      <?php elseif($contact_result==='captcha'): ?>
        <div class="notice error contact-pro-notice" role="alert"><strong>Verificación pendiente.</strong><span>Completa Google reCAPTCHA e inténtalo nuevamente.</span></div>
      <?php elseif($contact_result!==''): ?>
        <div class="notice error contact-pro-notice" role="alert"><strong>No se pudo enviar.</strong><span>Revisa los campos obligatorios e inténtalo otra vez.</span></div>
      <?php endif; ?>

      <div class="contact-pro-steps" aria-label="Pasos del formulario">
        <div><span>1</span><strong>Tus datos</strong><small>Nombre y correo</small></div>
        <div><span>2</span><strong>Mensaje</strong><small>Escribe tu consulta</small></div>
        <div><span>3</span><strong>Verificación</strong><small>Confirma y envía</small></div>
      </div>

      <form class="form-grid contact-pro-form" method="post" action="">
        <input type="hidden" name="damc_action" value="contact"><?php wp_nonce_field('damc_contact','damc_nonce'); ?>
        <div class="hp-field" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>

        <div class="contact-pro-fields-2">
          <div class="field contact-pro-field">
            <label for="contact-name">Nombre <span aria-hidden="true">*</span></label>
            <div class="contact-pro-input-wrap"><span aria-hidden="true">👤</span><input id="contact-name" name="name" required autocomplete="name" maxlength="120" placeholder="Tu nombre"></div>
          </div>
          <div class="field contact-pro-field">
            <label for="contact-email">Correo <span aria-hidden="true">*</span></label>
            <div class="contact-pro-input-wrap"><span aria-hidden="true">@</span><input id="contact-email" name="email" type="email" required autocomplete="email" maxlength="190" placeholder="nombre@correo.com"></div>
          </div>
        </div>

        <div class="field contact-pro-field contact-pro-message-field">
          <div class="contact-pro-label-row"><label for="contact-message">Mensaje <span aria-hidden="true">*</span></label><small><span data-damc-count-output="contact-message">0</span> / 5000</small></div>
          <textarea id="contact-message" name="message" required maxlength="5000" data-damc-count placeholder="Escribe tu mensaje con el mayor detalle posible..."></textarea>
          <small>Evita incluir contraseñas, códigos privados u otra información sensible.</small>
        </div>

        <div class="contact-pro-verify-block">
          <div class="contact-pro-section-label"><span>3</span><div><strong>Verificación anti-bot</strong><small>Completa este paso antes de enviar.</small></div></div>
          <?php damc_web_captcha_field('contact'); ?>
        </div>

        <div class="contact-pro-submit-row">
          <div class="contact-pro-submit-note"><span aria-hidden="true">🔐</span><small>Al enviar, tu nombre, correo y mensaje se almacenan de forma privada para poder responderte.</small></div>
          <button class="btn btn-primary contact-pro-submit" type="submit">Enviar mensaje <span aria-hidden="true">→</span></button>
        </div>
      </form>
    </main>

    <aside class="contact-pro-aside">
      <section class="contact-pro-side-card contact-pro-side-highlight" data-damc-animate="panel">
        <span class="eyebrow">Qué ocurre después</span>
        <h3>Tu mensaje entra a una bandeja privada</h3>
        <div class="contact-pro-timeline">
          <div><span>1</span><p><strong>Envías el mensaje</strong><small>La verificación evita envíos automáticos.</small></p></div>
          <div><span>2</span><p><strong>Se guarda de forma privada</strong><small>Solo administración puede revisar la bandeja.</small></p></div>
          <div><span>3</span><p><strong>Podemos responderte</strong><small>Usamos el correo que indicaste.</small></p></div>
        </div>
      </section>

      <section class="contact-pro-side-card" data-damc-animate="panel">
        <div class="contact-pro-side-icon" aria-hidden="true">🔒</div>
        <h3>Privacidad</h3>
        <p>Tu nombre, correo y mensaje no se muestran públicamente.</p>
        <a class="contact-pro-text-link" href="<?php echo esc_url(damc_web_page_url('politica-de-privacidad')); ?>">Leer Política de Privacidad <span aria-hidden="true">→</span></a>
      </section>

      <section class="contact-pro-side-card contact-pro-error-cta" data-damc-animate="panel">
        <div class="contact-pro-side-icon" aria-hidden="true">🐞</div>
        <h3>¿Encontraste un error?</h3>
        <p>Usa el sistema de reportes para recibir un ID y seguir el avance del problema.</p>
        <a class="btn btn-secondary" href="<?php echo esc_url(damc_web_page_url('reportar-error')); ?>">Reportar error del sitio</a>
      </section>

      <?php if(current_user_can('manage_options')): ?>
      <section class="contact-pro-side-card" data-damc-animate="panel">
        <span class="eyebrow">Administración</span>
        <h3>Mensajes privados</h3>
        <a class="btn btn-secondary" href="<?php echo esc_url(damc_web_page_url('mensajes-contacto')); ?>">Abrir bandeja</a>
      </section>
      <?php endif; ?>
    </aside>
  </div>
</section>
<?php get_footer(); ?>
