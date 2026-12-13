<?php
/** D.A.M.C Web 2.42.28 · Portada Cinematic Pro pública ES/EN. */
if (!defined('ABSPATH')) exit;
$damc_2410_en = isset($damc_249_lang) && $damc_249_lang === 'en';
$damc_2410_lang = $damc_2410_en ? 'en' : 'es';
$damc_2410_t = static function ($es, $en) use ($damc_2410_en) { return $damc_2410_en ? $en : $es; };
$damc_2410_link = static function ($es, $en) use ($damc_2410_en) { return $damc_2410_en ? damc_web_en_url($en) : damc_web_page_url($es); };
$damc_2410_title = get_theme_mod($damc_2410_en ? 'damc_en_hero_title' : 'damc_hero_title', 'D.A.M.C Web');
$damc_2410_description = get_theme_mod($damc_2410_en ? 'damc_en_hero_text' : 'damc_hero_text', $damc_2410_t('Un espacio digital para contenido, proyectos, novedades y contacto.', 'A space for content, projects, news and connection.'));
$damc_2410_photo = damc_246_hero_image_url();
$damc_2410_sections = damc_246_home_config();
$damc_2410_jumps = array(
 'updates' => array('novedades', $damc_2410_t('Novedades', 'Latest')),
 'explore' => array('explorar', $damc_2410_t('Explorar', 'Explore')),
 'tools'   => array('herramientas', $damc_2410_t('Herramientas', 'Resources')),
 'contact' => array('contacto', $damc_2410_t('Contacto', 'Contact')),
);
?>
<section class="hero damc-246-hero damc-249-hero damc-2410-hero damc-24228-cinematic" aria-label="<?php echo esc_attr($damc_2410_t('Portada de D.A.M.C Web','D.A.M.C Web homepage')); ?>">
  <div class="damc-2410-glow" aria-hidden="true"></div>
  <div class="damc-24228-atmosphere" aria-hidden="true">
    <span class="damc-24228-beam damc-24228-beam--one"></span>
    <span class="damc-24228-beam damc-24228-beam--two"></span>
    <span class="damc-24228-aurora damc-24228-aurora--blue"></span>
    <span class="damc-24228-aurora damc-24228-aurora--gold"></span>
    <span class="damc-24228-star damc-24228-star--one"></span>
    <span class="damc-24228-star damc-24228-star--two"></span>
    <span class="damc-24228-star damc-24228-star--three"></span>
    <span class="damc-24228-star damc-24228-star--four"></span>
  </div>
  <?php if ($damc_2410_photo) : ?><div class="damc-2410-hero-photo" style="background-image:url('<?php echo esc_url($damc_2410_photo); ?>')" aria-hidden="true"></div><?php endif; ?>
  <div class="container damc-2410-container">
    <div class="damc-2410-masthead">
      <div class="damc-2410-brand"><span class="damc-2410-brand-mark" aria-hidden="true">D<span>.</span></span><span><strong>D.A.M.C WEB</strong><small><?php echo esc_html($damc_2410_t('PORTAL DIGITAL INDEPENDIENTE','INDEPENDENT DIGITAL PLATFORM')); ?></small></span></div>
      <div class="damc-2410-masthead-meta"><span><?php echo esc_html($damc_2410_t('EDICIÓN DIGITAL','DIGITAL EDITION')); ?> <b><?php echo esc_html(wp_date('Y')); ?></b></span><span class="damc-2410-masthead-separator" aria-hidden="true"></span><span>ES <span aria-hidden="true">/</span> EN</span></div>
    </div>
    <div class="damc-2410-main">
      <div class="damc-2410-content">
        <div class="damc-2410-kicker"><span class="damc-2410-kicker-line" aria-hidden="true"></span><?php echo esc_html(damc_246_text('kicker', $damc_2410_lang, $damc_2410_t('CONTENIDO · PROYECTOS · COMUNIDAD', 'CONTENT · PROJECTS · COMMUNITY'))); ?></div>
        <div class="damc-24228-premiere" aria-hidden="true"><span class="damc-24228-premiere-dot"></span><span><?php echo esc_html($damc_2410_t('NUEVA EXPERIENCIA DIGITAL', 'NEW DIGITAL EXPERIENCE')); ?></span><span class="damc-24228-premiere-arrow">✦</span></div>
        <p class="damc-2410-edition"><?php echo esc_html($damc_2410_t('Una experiencia digital diferente', 'A different digital experience')); ?><span aria-hidden="true"> / 01</span></p>
        <h1 data-damc-animate="heading"><?php echo esc_html($damc_2410_title); ?></h1>
        <p class="damc-2410-intro"><?php echo esc_html($damc_2410_description); ?></p>
        <div class="damc-2410-cta-group">
          <a class="damc-2410-button damc-2410-button-main" href="<?php echo esc_url($damc_2410_link('perfil','profile')); ?>"><?php echo esc_html(damc_246_text('hero_cta', $damc_2410_lang, $damc_2410_t('Conoce a D.A.M.C', 'Meet D.A.M.C'))); ?><span aria-hidden="true">↗</span></a>
          <a class="damc-2410-button damc-2410-button-alt" href="<?php echo esc_url($damc_2410_link('en-vivo','live')); ?>"><?php echo esc_html($damc_2410_t('Ver En Vivo','Watch Live')); ?><span aria-hidden="true">→</span></a>
        </div>
        <div class="damc-2410-values" aria-label="<?php echo esc_attr($damc_2410_t('Áreas del sitio','Website areas')); ?>"><span><i aria-hidden="true">01.</i><?php echo esc_html($damc_2410_t('CREATIVIDAD','CREATIVITY')); ?></span><span><i aria-hidden="true">02.</i><?php echo esc_html($damc_2410_t('INFORMACIÓN','INFORMATION')); ?></span><span><i aria-hidden="true">03.</i><?php echo esc_html($damc_2410_t('CONEXIÓN','CONNECTION')); ?></span></div>
      </div>
      <div class="damc-2410-visual">
        <a class="damc-2410-cover" href="<?php echo esc_url($damc_2410_link('gabinete-presidencial-2046','gabinete-presidencial-2046')); ?>" aria-label="<?php echo esc_attr($damc_2410_t('Ver Gabinete 2046','View 2046 project')); ?>">
          <span class="damc-2410-cover-top"><span class="damc-2410-cover-tag"><i aria-hidden="true"></i><?php echo esc_html($damc_2410_t('EN EL FOCO','IN FOCUS')); ?></span><span><?php echo esc_html($damc_2410_t('CANAL DIGITAL','DIGITAL CHANNEL')); ?> <span aria-hidden="true">↗</span></span></span>
          <span class="damc-2410-cover-stage" aria-hidden="true"><span class="damc-2410-cover-orbit damc-2410-cover-orbit-one"></span><span class="damc-2410-cover-orbit damc-2410-cover-orbit-two"></span><span class="damc-24228-cover-glints" aria-hidden="true"><i></i><i></i><i></i></span><span class="damc-2410-cover-type">D<span>.</span></span><span class="damc-24228-cinema-label" aria-hidden="true">D.A.M.C / MOTION STUDIO</span><span class="damc-2410-cover-vertical">DIGITAL CREATIVE STUDIO</span></span>
          <span class="damc-2410-cover-caption"><span><span class="damc-24228-live-indicator" aria-hidden="true"><i></i><?php echo esc_html($damc_2410_t('EXPERIENCIA AUDIOVISUAL', 'AUDIOVISUAL EXPERIENCE')); ?></span><small><?php echo esc_html($damc_2410_t('HISTORIAS · VIDEO · PROYECTOS','STORIES · VIDEO · PROJECTS')); ?></small><strong>GABINETE <em>2046</em></strong><span class="damc-2410-cover-subtitle"><?php echo esc_html($damc_2410_t('Explora el proyecto presidencial 2046–2050', 'Explore the 2046–2050 presidential project')); ?></span></span><span class="damc-2410-play" aria-hidden="true">▶</span></span>
        </a>
        <div class="damc-2410-side-tiles">
          <a href="<?php echo esc_url($damc_2410_link('en-vivo','live')); ?>"><span class="damc-2410-tile-symbol" aria-hidden="true">◉</span><span><small><?php echo esc_html($damc_2410_t('TRANSMISIONES','BROADCASTS')); ?></small><strong><?php echo esc_html($damc_2410_t('En Vivo','Live')); ?></strong></span><span aria-hidden="true">↗</span></a>
          <a href="<?php echo esc_url(damc_web_discovery_url('news',$damc_2410_en)); ?>"><span class="damc-2410-tile-symbol" aria-hidden="true">✦</span><span><small><?php echo esc_html($damc_2410_t('PUBLICACIONES','PUBLISHING')); ?></small><strong><?php echo esc_html($damc_2410_t('Actualidad','Latest news')); ?></strong></span><span aria-hidden="true">↗</span></a>
        </div>
      </div>
    </div>
    <div class="damc-2410-hero-footer"><span><?php echo esc_html($damc_2410_t('DESCUBRE LO QUE HACEMOS','DISCOVER WHAT WE DO')); ?> <span aria-hidden="true">↓</span></span><span class="damc-2410-footer-stroke" aria-hidden="true"></span><span>D.A.M.C <b>—</b> WEB</span></div>
  </div>
</section>
<nav class="damc-2410-jump-nav" aria-label="<?php echo esc_attr($damc_2410_t('Secciones de la portada','Homepage sections')); ?>"><div class="container damc-2410-jump-inner"><span class="damc-2410-jump-label"><?php echo esc_html($damc_2410_t('IR A','JUMP TO')); ?></span>
<?php foreach($damc_2410_jumps as $damc_2410_key => $damc_2410_jump) : if (empty($damc_2410_sections['enabled'][$damc_2410_key])) continue; ?><a href="#<?php echo esc_attr($damc_2410_jump[0]); ?>"><?php echo esc_html($damc_2410_jump[1]); ?><span aria-hidden="true">↗</span></a><?php endforeach; ?>
<a class="damc-2410-jump-more" href="<?php echo esc_url($damc_2410_link('mapa-del-sitio','site-map')); ?>"><?php echo esc_html($damc_2410_t('Mapa del sitio','Site map')); ?> <span aria-hidden="true">→</span></a></div></nav>
<?php require get_template_directory().'/template-parts/home-2410-briefing.php'; ?>
