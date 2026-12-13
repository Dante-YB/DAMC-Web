<?php
/* Template Name: D.A.M.C · ¿Qué es D.A.M.C? / What is D.A.M.C? */
/**
 * D.A.M.C Web v2.45.0 — Página institucional «¿Qué es D.A.M.C?».
 * Bilingüe (ES/EN según la sección /english/), con textos base editables
 * desde Apariencia → Personalizar → «¿Qué es D.A.M.C? · Textos».
 * Los datos presentados corresponden únicamente a funciones reales del sitio.
 */
if (!defined('ABSPATH')) exit;

$english = damc_web_is_english_section();
$text = function($es, $en) use ($english) { return $english ? $en : $es; };

get_header();
if (post_password_required()) {
  echo '<section class="content-shell"><div class="container prose">'.get_the_password_form().'</div></section>';
  get_footer(); return;
}

$about_url_es = damc_web_page_url('que-es-damc');
$about_url_en = damc_web_en_url('about');
$gabinete_url = damc_web_page_url('gabinete-presidencial-2046');
$press_url    = damc_web_press_url($english);
?>

<section class="page-hero damc-about-hero" data-damc-animate="panel">
  <div class="container">
    <span class="eyebrow damc-about-kicker"><?php echo esc_html(damc_2450_txt('kicker', $english)); ?></span>
    <h1 data-damc-animate="heading"><?php the_title(); ?></h1>
    <p class="damc-about-intro"><?php echo esc_html(damc_2450_txt('intro', $english)); ?></p>
    <div class="damc-about-hero-actions">
      <a class="btn btn-primary" href="<?php echo esc_url($english ? damc_web_en_url() : home_url('/')); ?>"><?php echo $text('Explorar el sitio', 'Explore the site'); ?></a>
      <a class="btn btn-secondary" href="<?php echo esc_url($press_url); ?>"><?php echo $text('Sala de prensa', 'Press room'); ?></a>
    </div>
  </div>
</section>

<section class="content-shell damc-about-shell" id="identidad">
  <div class="container">

    <div class="damc-about-identity">
      <div class="damc-about-identity-copy" data-damc-animate="panel">
        <span class="eyebrow"><?php echo $text('Identidad', 'Identity'); ?></span>
        <h2 data-damc-animate="heading"><?php echo $text('Un proyecto con identidad propia', 'A project with its own identity'); ?></h2>
        <p><?php echo esc_html(damc_2450_txt('identidad', $english)); ?></p>
      </div>
      <div class="damc-about-monogram" data-damc-animate="panel">
        <span class="damc-about-monogram-mark">D.A.M.C</span>
        <span class="damc-about-monogram-sub">damcweb.page.gd</span>
        <span class="damc-about-monogram-chip"><i></i><?php echo $text('Sitio oficial del proyecto', 'Official project website'); ?></span>
      </div>
    </div>

    <section class="damc-about-block" id="proposito" aria-labelledby="damc-about-purpose-heading">
      <header class="damc-about-section-head" data-damc-animate="panel">
        <span class="eyebrow"><?php echo $text('Propósito', 'Purpose'); ?></span>
        <h2 id="damc-about-purpose-heading" data-damc-animate="heading"><?php echo $text('Para qué existe D.A.M.C', 'What D.A.M.C exists for'); ?></h2>
        <p><?php echo esc_html(damc_2450_txt('mission', $english)); ?></p>
      </header>
      <div class="damc-about-grid">
        <article class="damc-about-card" data-damc-animate="panel">
          <span class="damc-about-card-icon" aria-hidden="true">✓</span>
          <h3><?php echo $text('Sitio oficial', 'Official site'); ?></h3>
          <p><?php echo $text('El aviso de sitio oficial, visible en cada página, confirma que estás en el espacio real de D.A.M.C.', 'The official-site notice, visible on every page, confirms you are on the real D.A.M.C space.'); ?></p>
        </article>
        <article class="damc-about-card" data-damc-animate="panel">
          <span class="damc-about-card-icon" aria-hidden="true">◐</span>
          <h3><?php echo $text('Transparencia', 'Transparency'); ?></h3>
          <p><?php echo $text('El estado del sitio y los reportes públicos mantienen a la comunidad informada sobre el funcionamiento de la plataforma.', 'Site status and public reports keep the community informed about how the platform is running.'); ?></p>
        </article>
        <article class="damc-about-card" data-damc-animate="panel">
          <span class="damc-about-card-icon" aria-hidden="true">Aa</span>
          <h3><?php echo $text('Accesibilidad', 'Accessibility'); ?></h3>
          <p><?php echo $text('Temas claro y oscuro, preferencias de lectura y respeto al movimiento reducido en todo el sitio.', 'Light and dark themes, reading preferences and reduced-motion support across the site.'); ?></p>
        </article>
        <article class="damc-about-card" data-damc-animate="panel">
          <span class="damc-about-card-icon" aria-hidden="true">ES·EN</span>
          <h3><?php echo $text('Bilingüe', 'Bilingual'); ?></h3>
          <p><?php echo $text('Las páginas principales existen en español e inglés, con conmutador de idioma siempre disponible.', 'Main pages exist in Spanish and English, with a language switcher always available.'); ?></p>
        </article>
      </div>
    </section>

    <section class="damc-about-gabinete" data-damc-animate="panel" aria-labelledby="damc-about-gabinete-heading">
      <div class="damc-about-gabinete-copy">
        <span class="damc-about-gabinete-kicker"><?php echo $text('PROYECTO DESTACADO', 'FEATURED PROJECT'); ?></span>
        <h2 id="damc-about-gabinete-heading" data-damc-animate="heading"><?php echo $text('Gabinete Presidencial 2046', 'Presidential Cabinet 2046'); ?></h2>
        <p><?php echo esc_html(damc_2450_txt('gabinete', $english)); ?></p>
        <div class="damc-about-chips">
          <span class="damc-about-chip">Rumbo a 2046</span>
          <span class="damc-about-chip">11 · 03 · 2046 · 12:00</span>
          <span class="damc-about-chip">America/Santiago</span>
        </div>
        <div class="damc-about-hero-actions">
          <a class="btn btn-primary" href="<?php echo esc_url($gabinete_url); ?>"><?php echo $text('Ir al Gabinete', 'Go to the Cabinet'); ?> <span aria-hidden="true">→</span></a>
        </div>
        <p class="damc-about-note"><?php echo esc_html(damc_2450_txt('note', $english)); ?></p>
      </div>
      <div class="damc-about-gabinete-visual" aria-hidden="true">
        <span class="damc-about-gabinete-year">2046</span>
      </div>
    </section>

    <section class="damc-about-block" id="secciones" aria-labelledby="damc-about-features-heading">
      <header class="damc-about-section-head" data-damc-animate="panel">
        <span class="eyebrow"><?php echo $text('Explora', 'Explore'); ?></span>
        <h2 id="damc-about-features-heading" data-damc-animate="heading"><?php echo $text('Todo lo que puedes hacer aquí', 'Everything you can do here'); ?></h2>
        <p><?php echo $text('Secciones y funciones disponibles hoy en el sitio.', 'Sections and features available on the site today.'); ?></p>
      </header>
      <div class="damc-about-features">
        <a class="damc-about-feature" href="<?php echo esc_url(damc_web_page_url('comunidad')); ?>" data-damc-animate="panel">
          <span class="damc-about-feature-icon" aria-hidden="true">C</span>
          <h3><?php echo $text('Comunidad', 'Community'); ?></h3>
          <p><?php echo $text('Miembros, perfiles y chat para conversar con el proyecto.', 'Members, profiles and chat to talk with the project.'); ?></p>
        </a>
        <a class="damc-about-feature" href="<?php echo esc_url(home_url('/encuestas/')); ?>" data-damc-animate="panel">
          <span class="damc-about-feature-icon" aria-hidden="true">E</span>
          <h3><?php echo $text('Encuestas', 'Polls'); ?></h3>
          <p><?php echo $text('Vota en las encuestas abiertas y mira los resultados.', 'Vote in open polls and see the results.'); ?></p>
        </a>
        <a class="damc-about-feature" href="<?php echo esc_url($press_url); ?>" data-damc-animate="panel">
          <span class="damc-about-feature-icon" aria-hidden="true">P</span>
          <h3><?php echo $text('Sala de prensa', 'Press room'); ?></h3>
          <p><?php echo $text('Comunicados y material oficial para medios.', 'Official releases and media assets.'); ?></p>
        </a>
        <a class="damc-about-feature" href="<?php echo esc_url($english ? damc_web_en_url('write-us') : damc_web_page_url('escribenos')); ?>" data-damc-animate="panel">
          <span class="damc-about-feature-icon" aria-hidden="true">✉</span>
          <h3><?php echo $text('Escríbenos', 'Write to us'); ?></h3>
          <p><?php echo $text('Mensajes, cartas y seguimiento de tu envío.', 'Messages, letters and follow-up of your submission.'); ?></p>
        </a>
        <a class="damc-about-feature" href="<?php echo esc_url($english ? damc_web_en_url('earthquakes') : damc_web_page_url('sismos')); ?>" data-damc-animate="panel">
          <span class="damc-about-feature-icon" aria-hidden="true">~</span>
          <h3><?php echo $text('Sismos', 'Earthquakes'); ?></h3>
          <p><?php echo $text('Información sísmica de Chile en una página dedicada.', 'Chile seismic information on a dedicated page.'); ?></p>
        </a>
        <a class="damc-about-feature" href="<?php echo esc_url($english ? damc_web_en_url('status') : damc_web_page_url('estado-del-sitio')); ?>" data-damc-animate="panel">
          <span class="damc-about-feature-icon" aria-hidden="true">●</span>
          <h3><?php echo $text('Estado del sitio', 'Site status'); ?></h3>
          <p><?php echo $text('El estado operativo de la plataforma en tiempo real.', 'The platform operational status in real time.'); ?></p>
        </a>
        <a class="damc-about-feature" href="<?php echo esc_url($english ? damc_web_en_url('faq') : damc_web_page_url('preguntas-frecuentes')); ?>" data-damc-animate="panel">
          <span class="damc-about-feature-icon" aria-hidden="true">?</span>
          <h3><?php echo $text('Preguntas frecuentes', 'FAQ'); ?></h3>
          <p><?php echo $text('Respuestas rápidas a las dudas más comunes.', 'Quick answers to the most common questions.'); ?></p>
        </a>
        <a class="damc-about-feature" href="<?php echo esc_url($english ? home_url('/') : damc_web_en_url()); ?>" data-damc-animate="panel">
          <span class="damc-about-feature-icon" aria-hidden="true">EN</span>
          <h3><?php echo $text('English version', 'Spanish version'); ?></h3>
          <p><?php echo $text('Todo el contenido principal también existe en inglés.', 'All the main content also exists in English.'); ?></p>
        </a>
      </div>
    </section>

    <section class="damc-about-block" id="evolucion" aria-labelledby="damc-about-evolution-heading">
      <header class="damc-about-section-head" data-damc-animate="panel">
        <span class="eyebrow"><?php echo $text('Evolución', 'Evolution'); ?></span>
        <h2 id="damc-about-evolution-heading" data-damc-animate="heading"><?php echo $text('Un sitio en mejora continua', 'A site that keeps improving'); ?></h2>
        <p><?php echo $text('Cada versión del tema deja registro propio: este es el camino reciente del proyecto.', 'Every theme version leaves its own record: this is the project\'s recent path.'); ?></p>
      </header>
      <ol class="damc-about-timeline">
        <li data-damc-animate="panel"><span class="damc-about-timeline-version">v2.42</span><div><h3><?php echo $text('Portada editorial y Liquid Glass', 'Editorial cover and Liquid Glass'); ?></h3><p><?php echo $text('Nueva portada ES/EN, menú de vidrio, comunidad, encuestas y sala de prensa.', 'New ES/EN cover, glass menu, community, polls and press room.'); ?></p></div></li>
        <li data-damc-animate="panel"><span class="damc-about-timeline-version">v2.43</span><div><h3><?php echo $text('Identidad y Gabinete 2046', 'Identity and Cabinet 2046'); ?></h3><p><?php echo $text('Aviso de sitio oficial, ilustración de La Moneda y la cuenta regresiva al 11 de marzo de 2046.', 'Official-site notice, La Moneda illustration and the countdown to March 11, 2046.'); ?></p></div></li>
        <li data-damc-animate="panel"><span class="damc-about-timeline-version">v2.44</span><div><h3><?php echo $text('Consolidación estable', 'Stable consolidation'); ?></h3><p><?php echo $text('Primera versión estable sin D.A.M.C TV, con el tema completo verificado.', 'First stable version without D.A.M.C TV, with the full theme verified.'); ?></p></div></li>
        <li data-damc-animate="panel"><span class="damc-about-timeline-version">v2.45</span><div><h3><?php echo $text('¿Qué es D.A.M.C?', 'What is D.A.M.C?'); ?></h3><p><?php echo $text('Esta página institucional, con textos editables desde el Personalizador.', 'This institutional page, with texts editable from the Customizer.'); ?></p></div></li>
      </ol>
      <p class="damc-about-note"><?php echo $text('El historial completo de versiones está en el archivo README.txt del tema.', 'The full version history is in the theme\'s README.txt file.'); ?></p>
    </section>

    <?php while (have_posts()): the_post(); if (trim(get_the_content())): ?>
      <article class="prose spaced damc-about-editor"><?php the_content(); ?></article>
    <?php endif; endwhile; ?>

    <section class="damc-about-cta" data-damc-animate="panel">
      <div>
        <span class="eyebrow"><?php echo $text('Contacto', 'Contact'); ?></span>
        <h2 data-damc-animate="heading"><?php echo esc_html(damc_2450_txt('cta', $english)); ?></h2>
        <p><?php echo $text('Escríbenos directamente o revisa las preguntas frecuentes antes de contactar.', 'Write to us directly or check the FAQ before reaching out.'); ?></p>
      </div>
      <div class="damc-about-hero-actions">
        <a class="btn btn-primary" href="<?php echo esc_url($english ? damc_web_en_url('contact') : damc_web_page_url('contacto')); ?>"><?php echo $text('Ir a Contacto', 'Go to Contact'); ?></a>
        <a class="btn btn-secondary" href="<?php echo esc_url($english ? damc_web_en_url('write-us') : damc_web_page_url('escribenos')); ?>"><?php echo $text('Escríbenos', 'Write to us'); ?></a>
      </div>
    </section>

  </div>
</section>

<?php get_footer(); ?>
