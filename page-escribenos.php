<?php
if (!defined('ABSPATH')) exit;
get_header();
?>
<main class="writehub-page">

  <section class="writehub-hero" id="inicio" data-damc-animate="panel">
    <div class="writehub-hero-grid" aria-hidden="true" data-damc-animate="panel"></div>
    <div class="writehub-glow writehub-glow-a" aria-hidden="true"></div>
    <div class="writehub-glow writehub-glow-b" aria-hidden="true"></div>

    <div class="container writehub-hero-inner" data-damc-animate="panel">
      <div class="writehub-hero-copy" data-damc-animate="panel">
        <div class="writehub-eyebrow">
          <span class="writehub-eyebrow-dot" aria-hidden="true"></span>
          ESCRÍBENOS · D.A.M.C WEB
        </div>

        <h1 data-damc-animate="heading">Estamos aquí<br>para <em>leerte.</em></h1>

        <p>Elige cómo quieres escribirnos. Puedes enviar un mensaje, revisar un caso existente o preparar una carta más extensa.</p>

        <div class="writehub-hero-actions" data-damc-animate="panel">
          <a class="writehub-btn writehub-btn-primary" href="#opciones">
            <span>Elegir una opción</span>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"></path></svg>
          </a>
          <a class="writehub-btn writehub-btn-ghost" href="<?php echo esc_url(home_url('/escribenos/seguimiento/')); ?>">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l3 2"></path></svg>
            <span>Consultar un caso</span>
          </a>
        </div>

        <div class="writehub-hero-stats" data-damc-animate="panel">
          <div>
            <small>CANAL</small>
            <strong><i aria-hidden="true"></i> Disponible</strong>
          </div>
          <div>
            <small>PRIVACIDAD</small>
            <strong>Mensajes privados</strong>
          </div>
          <div>
            <small>SEGUIMIENTO</small>
            <strong>Código DAMC-MSG</strong>
          </div>
        </div>
      </div>

      <aside class="writehub-command" aria-label="Panel de Escríbenos">
        <div class="writehub-command-top">
          <span><i aria-hidden="true"></i> ESCRÍBENOS ACTIVO</span>
          <strong>D.A.M.C / MENSAJES</strong>
        </div>

        <div class="writehub-command-visual">
          <div class="writehub-command-ring ring-one" aria-hidden="true"></div>
          <div class="writehub-command-ring ring-two" aria-hidden="true"></div>
          <div class="writehub-command-icon">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"></rect><path d="m4.5 7 7.5 6 7.5-6"></path></svg>
          </div>
          <span class="writehub-command-code">D.A.M.C</span>
        </div>

        <div class="writehub-command-copy" data-damc-animate="panel">
          <small>ESCRÍBENOS D.A.M.C</small>
          <strong>Tu mensaje empieza aquí.</strong>
          <p>Tres formas de escribirnos, un solo lugar.</p>
        </div>

        <div class="writehub-command-meta">
          <div><small>01</small><strong>Mensaje</strong></div>
          <div><small>02</small><strong>Seguimiento</strong></div>
          <div><small>03</small><strong>Carta</strong></div>
        </div>
      </aside>
    </div>

    <div class="container writehub-scroll">
      <span aria-hidden="true"></span>
      <small>Explora las opciones de Escríbenos</small>
    </div>
  </section>

  <section class="writehub-options-section" id="opciones">
    <div class="container">
      <header class="writehub-section-head" data-damc-animate="panel">
        <div>
          <span class="writehub-section-index">01</span>
          <span class="writehub-section-label">ELIGE CÓMO ESCRIBIRNOS</span>
        </div>
        <h2 data-damc-animate="heading">Tres formas de comunicarte.</h2>
        <p>Cada opción tiene su propia página y está pensada para un tipo distinto de mensaje.</p>
      </header>

      <div class="writehub-options">
        <a class="writehub-option is-message" href="<?php echo esc_url(home_url('/escribenos/mensaje/')); ?>">
          <div class="writehub-option-accent" aria-hidden="true"></div>
          <div class="writehub-option-head">
            <span class="writehub-option-icon">
              <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"></rect><path d="m4.5 7 7.5 6 7.5-6"></path></svg>
            </span>
            <span class="writehub-option-number">01</span>
          </div>
          <div class="writehub-option-copy" data-damc-animate="panel">
            <small>MENSAJE D.A.M.C</small>
            <strong>Escríbenos directamente</strong>
            <p>Para consultas, ideas, solicitudes, felicitaciones o colaboraciones.</p>
          </div>
          <div class="writehub-option-footer">
            <span>Abrir formulario</span>
            <b>→</b>
          </div>
        </a>

        <a class="writehub-option is-track" href="<?php echo esc_url(home_url('/escribenos/seguimiento/')); ?>">
          <div class="writehub-option-accent" aria-hidden="true"></div>
          <div class="writehub-option-head">
            <span class="writehub-option-icon">
              <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l3 2"></path></svg>
            </span>
            <span class="writehub-option-number">02</span>
          </div>
          <div class="writehub-option-copy" data-damc-animate="panel">
            <small>SEGUIMIENTO D.A.M.C</small>
            <strong>Revisa tu mensaje</strong>
            <p>Consulta el estado de un caso usando tu código privado DAMC-MSG.</p>
          </div>
          <div class="writehub-option-footer">
            <span>Consultar estado</span>
            <b>→</b>
          </div>
        </a>

        <a class="writehub-option is-letter" href="<?php echo esc_url(home_url('/escribenos/carta/')); ?>">
          <div class="writehub-option-accent" aria-hidden="true"></div>
          <div class="writehub-option-head">
            <span class="writehub-option-icon">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h9l3 3v15H6z"></path><path d="M15 3v4h4M9 11h6M9 15h6"></path></svg>
            </span>
            <span class="writehub-option-number">03</span>
          </div>
          <div class="writehub-option-copy" data-damc-animate="panel">
            <small>CARTA D.A.M.C</small>
            <strong>Escribe algo más personal</strong>
            <p>Ideal para mensajes más extensos, saludos o historias que necesitan más espacio.</p>
          </div>
          <div class="writehub-option-footer">
            <span>Preparar carta</span>
            <b>→</b>
          </div>
        </a>
      </div>
    </div>
  </section>

  <section class="writehub-trust">
    <div class="container writehub-trust-layout">
      <div class="writehub-trust-copy" data-damc-animate="panel">
        <div>
          <span class="writehub-section-index">02</span>
          <span class="writehub-section-label">SEGURIDAD Y PRIVACIDAD</span>
        </div>
        <h2 data-damc-animate="heading">Un canal pensado para conversar con confianza.</h2>
        <p>Los mensajes enviados desde este centro de contacto se gestionan de forma privada y no se publican automáticamente en D.A.M.C Web.</p>
      </div>

      <div class="writehub-trust-grid">
        <article>
          <span class="writehub-trust-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24"><path d="M7 11V8a5 5 0 0 1 10 0v3"></path><rect x="5" y="11" width="14" height="9" rx="2"></rect></svg>
          </span>
          <small>PRIVACIDAD</small>
          <strong>Mensajes privados</strong>
          <p>Tu mensaje no aparece públicamente en el sitio.</p>
        </article>

        <article>
          <span class="writehub-trust-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24"><path d="M4 12h4l2-5 4 10 2-5h4"></path></svg>
          </span>
          <small>SEGUIMIENTO</small>
          <strong>Estado del caso</strong>
          <p>Con el código DAMC-MSG puedes revisar el avance de tu mensaje.</p>
        </article>

        <article>
          <span class="writehub-trust-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24"><path d="M12 3 5 6v5c0 5 3 8 7 10 4-2 7-5 7-10V6z"></path><path d="m9 12 2 2 4-4"></path></svg>
          </span>
          <small>PROTECCIÓN</small>
          <strong>Verificación anti-bot</strong>
          <p>Los formularios usan la protección configurada en D.A.M.C Web.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="writehub-shortcuts">
    <div class="container">
      <header class="writehub-section-head is-compact" data-damc-animate="panel">
        <div>
          <span class="writehub-section-index">03</span>
          <span class="writehub-section-label">OTRAS VÍAS</span>
        </div>
        <h2 data-damc-animate="heading">También puedes ir directo.</h2>
      </header>

      <div class="writehub-shortcut-grid">
        <a href="<?php echo esc_url(damc_web_page_url('contacto')); ?>">
          <div><small>CONTACTO</small><strong>Información general</strong></div>
          <span>→</span>
        </a>
        <a href="<?php echo esc_url(damc_web_page_url('reportar-error')); ?>">
          <div><small>SOPORTE</small><strong>Reportar un error</strong></div>
          <span>→</span>
        </a>
        <a href="<?php echo esc_url(damc_web_page_url('politica-de-privacidad')); ?>">
          <div><small>PRIVACIDAD</small><strong>Tratamiento de datos</strong></div>
          <span>→</span>
        </a>
      </div>
    </div>
  </section>

  <section class="writehub-final">
    <div class="container">
      <div class="writehub-final-card" data-damc-animate="panel">
        <div>
          <span>ESCRÍBENOS · D.A.M.C WEB</span>
          <h2 data-damc-animate="heading">Tu mensaje también forma parte de este espacio.</h2>
          <p>Elige una opción y comienza tu mensaje cuando quieras.</p>
        </div>
        <a href="<?php echo esc_url(home_url('/escribenos/mensaje/')); ?>">
          <span>Escribir ahora</span>
          <b>→</b>
        </a>
      </div>
    </div>
  </section>

</main>
<?php get_footer(); ?>
