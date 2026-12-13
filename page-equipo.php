<?php
if (!defined('ABSPATH')) exit;
get_header();
$team_text = trim((string) get_theme_mod('damc_team_text','Personas y roles que colaboran con el proyecto.'));
if ($team_text === '') $team_text = 'Personas y roles que colaboran con el proyecto.';
?>

<section class="team-pro-hero" data-damc-animate="panel">
  <div class="team-pro-hero-bg" aria-hidden="true" data-damc-animate="panel"></div>
  <div class="container team-pro-hero-inner" data-damc-animate="panel">
    <div class="team-pro-hero-copy" data-damc-animate="panel">
      <span class="team-pro-kicker"><span aria-hidden="true"></span>Equipo D.A.M.C Web</span>
      <h1 data-damc-animate="heading"><?php the_title(); ?></h1>
      <p><?php echo esc_html($team_text); ?></p>
      <div class="team-pro-hero-actions" data-damc-animate="panel">
        <a class="btn btn-primary" href="#integrantes">Ver integrantes</a>
        <a class="btn btn-secondary" href="<?php echo esc_url(damc_web_page_url('contacto')); ?>">Contactar</a>
      </div>
    </div>
    <div class="team-pro-visual" aria-hidden="true">
      <div class="team-pro-orbit team-pro-orbit-a"></div>
      <div class="team-pro-orbit team-pro-orbit-b"></div>
      <div class="team-pro-cluster team-pro-cluster-with-ai">
        <span class="team-pro-person team-pro-person-main">D</span>
        <span class="team-pro-person team-pro-person-small one team-pro-person-chatgpt">GPT</span>
        <span class="team-pro-person team-pro-person-small two">+</span>
        <span class="team-pro-visual-label">D.A.M.C + ChatGPT</span>
      </div>
    </div>
  </div>
</section>

<section class="content-shell team-pro-shell" id="integrantes">
  <div class="container">
    <header class="team-pro-section-head" data-damc-animate="panel">
      <div>
        <span class="eyebrow">Personas y roles</span>
        <h2 data-damc-animate="heading">Conoce al equipo</h2>
        <p>Dirección, colaboración y áreas que participan en D.A.M.C Web.</p>
      </div>
      <span class="team-pro-count">2 integrantes + 1 espacio</span>
    </header>

    <div class="team-pro-grid">
      <article class="team-pro-card team-pro-card-featured" data-damc-animate="panel">
        <div class="team-pro-card-top" data-damc-animate="panel">
          <div class="team-pro-avatar team-pro-avatar-main">D</div>
          <span class="team-pro-role">Dirección</span>
        </div>
        <div class="team-pro-card-body" data-damc-animate="panel">
          <h3>D.A.M.C</h3>
          <p>Dirección general del proyecto, contenido y desarrollo del sitio.</p>
          <div class="team-pro-tags"><span>Proyecto</span><span>Contenido</span><span>Web</span></div>
        </div>
        <div class="team-pro-card-foot" data-damc-animate="panel"><span class="team-pro-status"><i></i>Activo</span></div>
      </article>

      <article class="team-pro-card team-pro-card-ai" data-damc-animate="panel">
        <div class="team-pro-card-top" data-damc-animate="panel">
          <div class="team-pro-avatar team-pro-avatar-ai">AI</div>
          <span class="team-pro-role">Asistente IA</span>
        </div>
        <div class="team-pro-card-body" data-damc-animate="panel">
          <h3>ChatGPT</h3>
          <p>Asistente de inteligencia artificial que apoya con ideas, redacción, organización y desarrollo del sitio D.A.M.C Web.</p>
          <div class="team-pro-tags"><span>IA</span><span>Ideas</span><span>Contenido</span><span>Web</span></div>
        </div>
        <div class="team-pro-card-foot" data-damc-animate="panel"><span class="team-pro-status"><i></i>Activo</span></div>
      </article>

      <article class="team-pro-card" data-damc-animate="panel">
        <div class="team-pro-card-top" data-damc-animate="panel">
          <div class="team-pro-avatar">+</div>
          <span class="team-pro-role">Colaboración</span>
        </div>
        <div class="team-pro-card-body" data-damc-animate="panel">
          <h3>Integrante</h3>
          <p>Puedes usar el editor de esta página para ampliar la información del equipo.</p>
          <div class="team-pro-tags"><span>Editable</span><span>Equipo</span></div>
        </div>
        <div class="team-pro-card-foot" data-damc-animate="panel"><span class="team-pro-status team-pro-status-muted"><i></i>Por definir</span></div>
      </article>
    </div>

    <section class="team-pro-values">
      <div class="team-pro-values-copy" data-damc-animate="panel">
        <span class="eyebrow">Forma de trabajo</span>
        <h2 data-damc-animate="heading">Cómo trabajamos</h2>
        <p>Una estructura simple para mantener el sitio, el contenido y el soporte organizados.</p>
      </div>
      <div class="team-pro-values-grid">
        <article><span>01</span><h3>Organización</h3><p>Cada área tiene un propósito claro dentro del proyecto.</p></article>
        <article><span>02</span><h3>Colaboración</h3><p>Los cambios se coordinan para mantener una experiencia consistente.</p></article>
        <article><span>03</span><h3>Mejora continua</h3><p>El sitio puede evolucionar con nuevas funciones, contenido y soporte.</p></article>
      </div>
    </section>

    <?php while(have_posts()): the_post(); if(trim(get_the_content())): ?>
      <article class="prose spaced team-pro-editor-content"><?php the_content(); ?></article>
    <?php endif; endwhile; ?>

    <section class="team-pro-cta">
      <div>
        <span class="eyebrow">Contacto</span>
        <h2 data-damc-animate="heading">¿Quieres comunicarte con el equipo?</h2>
        <p>Usa la página de contacto para enviar un mensaje relacionado con D.A.M.C Web.</p>
      </div>
      <a class="btn btn-primary" href="<?php echo esc_url(damc_web_page_url('contacto')); ?>">Ir a Contacto</a>
    </section>
  </div>
</section>

<?php get_footer(); ?>
