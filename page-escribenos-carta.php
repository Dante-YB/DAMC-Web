<?php
if (!defined('ABSPATH')) exit;
get_header();
?>
<main class="damc-write-child damc-write-letter-page">
  <section class="damc-write-child-hero is-gold" data-damc-animate="panel">
    <div class="container">
      <a class="damc-write-back" href="<?php echo esc_url(home_url('/escribenos/')); ?>">← Volver a Escríbenos</a>
      <span class="damc-write-child-kicker">CARTA D.A.M.C · 03</span>
      <h1 data-damc-animate="heading">Escribe algo más personal.</h1>
      <p>Una página pensada para preparar mensajes más extensos, saludos o cartas con más contexto.</p>
    </div>
  </section>

  <section class="damc-write-child-content">
    <div class="container damc-write-letter-layout">
      <div class="damc-write-letter-intro">
        <span class="damc-write-child-index">03</span>
        <h2 data-damc-animate="heading">Antes de escribir tu carta.</h2>
        <p>Organiza tu mensaje para que sea claro y fácil de leer. No necesitas incluir datos sensibles para que podamos entender lo que quieres comunicar.</p>

        <div class="damc-write-letter-rules">
          <article><span>01</span><div><strong>Preséntate</strong><p>Indica tu nombre y el motivo general de tu mensaje.</p></div></article>
          <article><span>02</span><div><strong>Cuenta lo importante</strong><p>Explica tu idea, historia o solicitud con calma y claridad.</p></div></article>
          <article><span>03</span><div><strong>Evita información sensible</strong><p>No envíes contraseñas, códigos de acceso ni documentos privados innecesarios.</p></div></article>
        </div>
      </div>

      <aside class="damc-write-letter-paper">
        <div class="damc-write-letter-paper-head">
          <span>D.A.M.C WEB</span>
          <small>CARTA · MENSAJE EXTENSO</small>
        </div>
        <h3>Tu mensaje puede empezar así:</h3>
        <div class="damc-write-letter-lines" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
        <p>Cuando estés listo, usa el formulario digital y selecciona el tipo de mensaje que mejor corresponda.</p>
        <a href="<?php echo esc_url(home_url('/escribenos/mensaje/')); ?>">Escribir ahora <span>→</span></a>
      </aside>
    </div>
  </section>
</main>
<?php get_footer(); ?>
