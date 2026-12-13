<?php
if (!defined('ABSPATH')) exit;
get_header();
$report_result=isset($_GET['reporte'])?sanitize_key(wp_unslash($_GET['reporte'])):'';
$recaptcha_enabled=function_exists('damc_web_recaptcha_is_enabled') && damc_web_recaptcha_is_enabled();
?>
<section class="report-create-hero" data-damc-animate="panel">
  <div class="report-create-hero-bg" aria-hidden="true" data-damc-animate="panel"></div>
  <div class="container report-create-hero-inner" data-damc-animate="panel">
    <div class="report-create-hero-copy" data-damc-animate="panel">
      <span class="report-create-kicker"><span aria-hidden="true"></span>Soporte técnico D.A.M.C</span>
      <h1 data-damc-animate="heading"><?php the_title(); ?></h1>
      <p>Describe el problema con claridad, adjunta una captura si ayuda y recibe un ID único para seguir el estado del reporte.</p>
      <div class="report-create-trust">
        <span>🆔 ID único</span>
        <span>🔒 Datos privados</span>
        <span>🛡️ <?php echo $recaptcha_enabled?'Google reCAPTCHA':'Protección anti-bot'; ?></span>
      </div>
    </div>
    <div class="report-create-hero-visual" aria-hidden="true" data-damc-animate="panel">
      <span class="report-create-orbit"></span>
      <div class="report-create-ticket">
        <span>REPORTE</span>
        <strong>#</strong>
        <i></i><i></i><i></i>
      </div>
    </div>
  </div>
</section>

<section class="content-shell report-create-shell">
  <div class="container report-create-layout">
    <main class="report-create-form-card">
      <div class="report-create-form-head">
        <div>
          <span class="eyebrow">Crear reporte</span>
          <h2 data-damc-animate="heading">Cuéntanos qué salió mal</h2>
          <p>Los detalles que entregues ayudan a revisar el problema más rápido.</p>
        </div>
        <span class="report-create-private"><i aria-hidden="true"></i>Reporte privado</span>
      </div>

      <?php if($report_result==='captcha'): ?>
        <div class="notice error report-create-notice" role="alert"><strong>Falta la verificación.</strong><span>Completa Google reCAPTCHA e intenta enviar nuevamente.</span></div>
      <?php elseif($report_result!==''): ?>
        <div class="notice error report-create-notice" role="alert"><strong>No pudimos crear el reporte.</strong><span>Revisa los campos obligatorios e inténtalo otra vez.</span></div>
      <?php endif; ?>

      <div class="report-create-steps" aria-label="Pasos para crear un reporte">
        <div><span>1</span><strong>Identificación</strong><small>Datos de contacto</small></div>
        <div><span>2</span><strong>Problema</strong><small>Detalles y captura</small></div>
        <div><span>3</span><strong>Verificación</strong><small>reCAPTCHA y envío</small></div>
      </div>

      <form class="form-grid report-create-form" method="post" action="" enctype="multipart/form-data">
        <input type="hidden" name="damc_action" value="report"><?php wp_nonce_field('damc_report','damc_nonce'); ?>
        <div class="hp-field" aria-hidden="true"><label>Company<input name="company" tabindex="-1" autocomplete="off"></label></div>

        <section class="report-create-group" aria-labelledby="report-create-contact-title">
          <div class="report-create-group-title"><span>1</span><div><h3 id="report-create-contact-title">Datos de contacto</h3><p>Los usamos únicamente para identificar y gestionar tu reporte.</p></div></div>
          <div class="report-create-fields-2">
            <div class="field report-create-field">
              <label for="report-name">Nombre <span aria-hidden="true">*</span></label>
              <input id="report-name" name="name" required autocomplete="name" maxlength="120" placeholder="Tu nombre">
            </div>
            <div class="field report-create-field">
              <label for="report-email">Correo <span aria-hidden="true">*</span></label>
              <input id="report-email" name="email" type="email" required autocomplete="email" maxlength="190" placeholder="nombre@correo.com">
            </div>
          </div>
        </section>

        <section class="report-create-group" aria-labelledby="report-create-problem-title">
          <div class="report-create-group-title"><span>2</span><div><h3 id="report-create-problem-title">Información del problema</h3><p>Indica dónde ocurrió y qué estabas haciendo.</p></div></div>
          <div class="field report-create-field">
            <label for="report-url">Página donde ocurrió <span class="report-create-optional">Opcional</span></label>
            <input id="report-url" name="page_url" type="url" placeholder="https://..." inputmode="url">
            <small>Pega la URL exacta si el problema ocurre en una página concreta.</small>
          </div>
          <div class="field report-create-field">
            <div class="report-create-label-row"><label for="report-description">¿Qué ocurrió? <span aria-hidden="true">*</span></label><small><span data-damc-count-output="report-description">0</span> / 6000</small></div>
            <textarea id="report-description" name="description" required maxlength="6000" data-damc-count placeholder="Ej.: Abrí la página En Vivo desde mi celular, pulsé el botón y apareció..."></textarea>
            <small>Incluye los pasos para reproducir el error si puedes.</small>
          </div>
          <div class="field report-create-field report-create-upload">
            <label for="report-shot">Captura de pantalla <span class="report-create-optional">Opcional</span></label>
            <div class="report-create-upload-box">
              <div class="report-create-upload-icon" aria-hidden="true">↑</div>
              <div><strong>Adjunta una imagen del problema</strong><small>JPG, PNG o WEBP · máximo 20 MB, sujeto al límite del hosting.</small><span data-damc-file-name="report-shot">Ningún archivo seleccionado</span></div>
              <input id="report-shot" name="screenshot" type="file" accept="image/jpeg,image/png,image/webp">
            </div>
          </div>
        </section>

        <section class="report-create-group report-create-verify" aria-labelledby="report-create-verify-title">
          <div class="report-create-group-title"><span>3</span><div><h3 id="report-create-verify-title">Verificación y envío</h3><p>Confirma que eres una persona antes de crear el reporte.</p></div></div>
          <?php damc_web_captcha_field('report'); ?>
        </section>

        <div class="report-create-submit-row">
          <div class="report-create-submit-copy" data-damc-animate="panel"><span aria-hidden="true">🆔</span><p><strong>Recibirás un ID único.</strong><small>Guárdalo para consultar el avance del reporte después.</small></p></div>
          <button class="btn btn-primary report-create-submit" type="submit">Crear reporte <span aria-hidden="true">→</span></button>
        </div>
      </form>
    </main>

    <aside class="report-create-aside">
      <section class="report-create-side-card report-create-side-primary" data-damc-animate="panel">
        <span class="eyebrow">Antes de enviar</span>
        <h3>Un buen reporte incluye</h3>
        <ul class="report-create-checklist">
          <li><span>✓</span>Qué estabas intentando hacer</li>
          <li><span>✓</span>Qué resultado esperabas</li>
          <li><span>✓</span>Qué ocurrió realmente</li>
          <li><span>✓</span>Una captura, si ayuda a entenderlo</li>
        </ul>
      </section>

      <section class="report-create-side-card" data-damc-animate="panel">
        <div class="report-create-side-icon" aria-hidden="true">🔐</div>
        <h3>Qué se registra</h3>
        <ul class="report-create-info-list">
          <li>ID único del reporte</li>
          <li>Sistema operativo y dispositivo</li>
          <li>Navegador detectado</li>
          <li>IP visible solo para administración</li>
          <li>Captura si decides adjuntarla</li>
        </ul>
        <a class="report-create-text-link" href="<?php echo esc_url(damc_web_page_url('politica-de-privacidad')); ?>">Ver Política de Privacidad <span aria-hidden="true">→</span></a>
      </section>

      <section class="report-create-side-card report-create-status-cta" data-damc-animate="panel">
        <div class="report-create-side-icon" aria-hidden="true">🔎</div>
        <h3>¿Ya tienes un ID?</h3>
        <p>Consulta el progreso, el estado actual y el historial público de tu reporte.</p>
        <a class="btn btn-secondary" href="<?php echo esc_url(damc_web_page_url('estado-reporte')); ?>">Consultar estado</a>
      </section>
    </aside>
  </div>
</section>
<?php get_footer(); ?>
