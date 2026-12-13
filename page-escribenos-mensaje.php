<?php
if (!defined('ABSPATH')) exit;
get_header();

$result = isset($_GET['contacto']) ? sanitize_key(wp_unslash($_GET['contacto'])) : '';
$case_id = isset($_GET['caso']) ? sanitize_text_field(wp_unslash($_GET['caso'])) : '';
?>
<main class="damc-write-child damc-write-message-page">
  <section class="damc-write-child-hero" data-damc-animate="panel">
    <div class="container">
      <a class="damc-write-back" href="<?php echo esc_url(home_url('/escribenos/')); ?>">← Volver a Escríbenos</a>
      <span class="damc-write-child-kicker">MENSAJE D.A.M.C · 01</span>
      <h1 data-damc-animate="heading">Escríbenos directamente.</h1>
      <p>Envía una consulta, idea, solicitud o mensaje desde el canal privado de D.A.M.C Web.</p>
    </div>
  </section>

  <section class="damc-write-child-content">
    <div class="container damc-write-child-grid">
      <div class="damc-write-child-copy" data-damc-animate="panel">
        <span class="damc-write-child-index">01</span>
        <h2 data-damc-animate="heading">Tu mensaje, en un solo lugar.</h2>
        <p>Al enviarlo recibirás un código <strong>DAMC-MSG</strong> que podrás usar en la página de seguimiento.</p>

        <div class="damc-write-child-points">
          <div><span>✓</span><p><strong>Privado</strong><small>El mensaje no se publica.</small></p></div>
          <div><span>✓</span><p><strong>Seguimiento</strong><small>Se genera un código único.</small></p></div>
          <div><span>✓</span><p><strong>Protegido</strong><small>Incluye verificación anti-bot.</small></p></div>
        </div>
      </div>

      <div class="damc-write-child-card" data-damc-animate="panel">
        <?php if ($result === 'ok'): ?>
          <div class="damc-write-child-notice is-success">
            <strong>Mensaje recibido.</strong>
            <span>Guarda tu código de seguimiento:</span>
            <?php if ($case_id !== ''): ?><code><?php echo esc_html($case_id); ?></code><?php endif; ?>
            <a href="<?php echo esc_url(add_query_arg('seguimiento',$case_id,home_url('/escribenos/seguimiento/'))); ?>">Consultar estado →</a>
          </div>
        <?php elseif ($result === 'captcha'): ?>
          <div class="damc-write-child-notice is-error"><strong>Falta la verificación.</strong><span>Completa el control anti-bot e inténtalo otra vez.</span></div>
        <?php elseif ($result !== ''): ?>
          <div class="damc-write-child-notice is-error"><strong>No se pudo enviar.</strong><span>Revisa los campos obligatorios.</span></div>
        <?php endif; ?>

        <form class="damc-write-child-form" method="post" action="" data-damc-child-form>
          <input type="hidden" name="damc_action" value="contact">
          <input type="hidden" name="contact_origin" value="escribenos-mensaje">
          <?php wp_nonce_field('damc_contact','damc_nonce'); ?>
          <div class="hp-field" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>

          <div class="damc-write-child-field">
            <label for="dw-name">Nombre completo <span>*</span></label>
            <input id="dw-name" name="name" type="text" required maxlength="120" autocomplete="name">
          </div>

          <div class="damc-write-child-two">
            <div class="damc-write-child-field">
              <label for="dw-email">Correo <span>*</span></label>
              <input id="dw-email" name="email" type="email" required maxlength="190" autocomplete="email">
            </div>
            <div class="damc-write-child-field">
              <label for="dw-topic">Tipo de mensaje <span>*</span></label>
              <select id="dw-topic" name="topic" required>
                <option value="Consulta">Consulta</option>
                <option value="Solicitud">Solicitud</option>
                <option value="Opinión">Opinión o sugerencia</option>
                <option value="Felicitación">Felicitación o saludo</option>
                <option value="Colaboración">Colaboración</option>
                <option value="Otro">Otro</option>
              </select>
            </div>
          </div>

          <div class="damc-write-child-field">
            <div class="damc-write-child-labelrow">
              <label for="dw-message">Mensaje <span>*</span></label>
              <small><b data-damc-child-count>0</b> / 5000</small>
            </div>
            <textarea id="dw-message" name="message" required maxlength="5000" rows="9"></textarea>
          </div>

          <div class="damc-write-child-captcha"><?php damc_web_captcha_field('contact'); ?></div>

          <label class="damc-write-child-consent">
            <input type="checkbox" required>
            <span>Acepto que mis datos sean utilizados para gestionar y responder este mensaje.</span>
          </label>

          <button class="damc-write-child-submit" type="submit" data-damc-child-submit>
            <span>Enviar mensaje</span><b>→</b>
          </button>
        </form>
      </div>
    </div>
  </section>
</main>
<script>
(function(){
  var form=document.querySelector('[data-damc-child-form]');
  if(!form)return;
  var area=form.querySelector('#dw-message');
  var count=form.querySelector('[data-damc-child-count]');
  var button=form.querySelector('[data-damc-child-submit]');
  function update(){if(area&&count)count.textContent=String(area.value.length);}
  if(area){area.addEventListener('input',update);update();}
  form.addEventListener('submit',function(){
    if(!button)return;
    button.disabled=true;
    var span=button.querySelector('span');
    if(span)span.textContent='Enviando…';
  });
})();
</script>
<?php get_footer(); ?>
