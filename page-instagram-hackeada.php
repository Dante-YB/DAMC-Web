<?php
if (!defined('ABSPATH')) exit;
get_header();
?>
<main class="damc-ig-alert-page" data-ig-alert>
  <section class="damc-ig-alert-hero" data-damc-animate="panel">
    <div class="damc-ig-alert-grid" aria-hidden="true"></div>
    <div class="damc-ig-alert-glow damc-ig-alert-glow-a" aria-hidden="true"></div>
    <div class="damc-ig-alert-glow damc-ig-alert-glow-b" aria-hidden="true"></div>

    <div class="damc-ig-alert-shell">
      <header class="damc-ig-alert-top">
        <a class="damc-ig-alert-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Volver a D.A.M.C Web">
          <span class="damc-ig-alert-brand-mark">D</span>
          <span><strong>D.A.M.C</strong><small>AVISO DE SEGURIDAD</small></span>
        </a>
        <span class="damc-ig-alert-status is-resolved"><i></i>CUENTA RECUPERADA</span>
      </header>

      <div class="damc-ig-alert-hero-layout" data-damc-animate="panel">
        <div class="damc-ig-alert-copy" data-damc-animate="panel">
          <span class="damc-ig-alert-eyebrow">INSTAGRAM · COMUNICADO OFICIAL</span>
          <h1 data-damc-animate="heading">Mi cuenta de Instagram<br><em>ya fue recuperada.</em></h1>
          <p class="damc-ig-alert-lead">La cuenta fue comprometida a las 15:10 y el acceso fue recuperado a las 15:19. Meta informó que detectó un acceso sin permiso y bloqueó temporalmente la cuenta como medida de seguridad. El incidente está resuelto.</p>

          <div class="damc-ig-alert-actions">
            <a class="damc-ig-alert-primary" href="#que-hacer">Qué hacer ahora</a>
            <a class="damc-ig-alert-secondary" href="<?php echo esc_url(home_url('/')); ?>">Ir a D.A.M.C Web</a>
          </div>
        </div>

        <aside class="damc-ig-alert-incident-card" data-damc-animate="panel">
          <div class="damc-ig-alert-incident-head">
            <span class="damc-ig-alert-igmark">◎</span>
            <div><small>PLATAFORMA</small><strong>Instagram</strong></div>
          </div>
          <div class="damc-ig-alert-incident-state">
            <small>ESTADO ACTUAL</small>
            <strong>Cuenta recuperada</strong>
            <span class="is-resolved"><i></i>Acceso recuperado a las 15:19</span>
          </div>
          <div class="damc-ig-alert-incident-time">
            <span>PERÍODO DEL INCIDENTE</span>
            <strong>15:10–15:19</strong>
            <small>Hora de Chile</small>
          </div>
          <div class="damc-ig-alert-incident-foot">
            <span>Canal oficial de actualización</span>
            <b>D.A.M.C Web</b>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <section class="damc-ig-alert-main" id="que-hacer">
    <div class="damc-ig-alert-shell">
      <div class="damc-ig-alert-section-head" data-damc-animate="panel">
        <span>IMPORTANTE</span>
        <h2 data-damc-animate="heading">Incidente resuelto</h2>
        <p>La cuenta ya fue recuperada. Estas recomendaciones aplican especialmente a mensajes o enlaces recibidos entre las 15:10 y las 15:19.</p>
      </div>

      <div class="damc-ig-alert-warning-grid">
        <article>
          <span class="damc-ig-alert-num">01</span>
          <div class="damc-ig-alert-icon">↗</div>
          <h3>No abras enlaces</h3>
          <p>No ingreses a enlaces enviados por mensaje directo o publicados de forma inesperada desde la cuenta.</p>
        </article>
        <article>
          <span class="damc-ig-alert-num">02</span>
          <div class="damc-ig-alert-icon">#</div>
          <h3>No compartas códigos</h3>
          <p>No entregues contraseñas, códigos de verificación, códigos de recuperación ni información privada.</p>
        </article>
        <article>
          <span class="damc-ig-alert-num">03</span>
          <div class="damc-ig-alert-icon">✓</div>
          <h3>Verifica aquí</h3>
          <p>Cualquier actualización sobre la recuperación de la cuenta será publicada mediante D.A.M.C Web.</p>
        </article>
      </div>

      <div class="damc-ig-alert-message-panel" data-damc-animate="panel">
        <div class="damc-ig-alert-message-copy" data-damc-animate="panel">
          <span>MENSAJE PARA MIS SEGUIDORES</span>
          <h2 data-damc-animate="heading">Si te llegó algo raro<br>entre 15:10 y 15:19, ignóralo.</h2>
          <p>El acceso ya fue recuperado a las 15:19. Si durante el incidente recibiste solicitudes de dinero, códigos, enlaces o mensajes extraños, no los sigas ni compartas información.</p>
        </div>
        <div class="damc-ig-alert-checklist">
          <div><i>✓</i><span>Ignora mensajes sospechosos</span></div>
          <div><i>✓</i><span>No abras enlaces desconocidos</span></div>
          <div><i>✓</i><span>No compartas códigos de seguridad</span></div>
          <div><i>✓</i><span>Revisa D.A.M.C Web para actualizaciones</span></div>
        </div>
      </div>

      <section class="damc-ig-meta-proof" aria-labelledby="damc-meta-title">
        <div class="damc-ig-meta-proof-copy" data-damc-animate="panel">
          <span>META · AVISO DE SEGURIDAD</span>
          <h2 id="damc-meta-title" data-damc-animate="heading">Meta detectó un acceso sin permiso.</h2>
          <p>Durante el incidente, Meta informó que alguien habría accedido a la cuenta sin autorización y que la cuenta fue bloqueada temporalmente para impedir nuevos inicios de sesión mientras se recuperaba el acceso.</p>
          <div class="damc-ig-meta-proof-badges">
            <span><i>✓</i>Aviso recibido de Meta</span>
            <span><i>✓</i>Cuenta recuperada a las 15:19</span>
          </div>
        </div>
        <figure class="damc-ig-meta-proof-image">
          <img src="<?php echo esc_url(get_template_directory_uri().'/assets/images/meta-security-notice.webp'); ?>" width="788" height="239" loading="lazy" decoding="async" alt="Aviso de seguridad recibido de Meta sobre acceso no autorizado a la cuenta">
          <figcaption>Captura del aviso de seguridad recibido durante el incidente.</figcaption>
        </figure>
      </section>

      <div class="damc-ig-alert-update-card" data-damc-animate="panel">
        <div>
          <span>ESTADO FINAL</span>
          <strong>Cuenta recuperada a las 15:19.</strong>
          <p>El incidente comenzó a las 15:10 y terminó a las 15:19, hora de Chile.</p>
        </div>
        <a href="<?php echo esc_url(home_url('/')); ?>">D.A.M.C Web <b>→</b></a>
      </div>
    </div>
  </section>

  <footer class="damc-ig-alert-footer">
    <div class="damc-ig-alert-shell">
      <span>D.A.M.C · Aviso de seguridad</span>
      <small>El aviso de Meta se muestra como referencia del incidente. Esta página pertenece a D.A.M.C Web.</small>
      <a href="<?php echo esc_url(home_url('/')); ?>">Volver al inicio →</a>
    </div>
  </footer>
</main>
<?php get_footer(); ?>
