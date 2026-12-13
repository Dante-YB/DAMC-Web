<?php
if (!defined('ABSPATH')) exit;
$hz_title_mod = trim((string)get_theme_mod('damc_hero_title', ''));
$hz_is_default = ($hz_title_mod === '' || $hz_title_mod === 'D.A.M.C Web' || $hz_title_mod === 'D.A.M.C');
$hz_description = trim((string)get_theme_mod('damc_hero_text', ''));
if (!$hz_description) $hz_description = 'Explora nuestras novedades, proyectos y una comunidad que siempre tiene algo que contar.';
$hz_custom_image = function_exists('damc_246_hero_image_url') ? damc_246_hero_image_url() : '';
?>
<div class="hz-home">
<section class="hz-hero" id="inicio" aria-labelledby="hz-hero-title">
  <div class="hz-hero-halo" aria-hidden="true"></div>
  <div class="container hz-wrap">
    <div class="hz-topline"><span><span class="hz-signal" aria-hidden="true"></span> D.A.M.C WEB <span class="hz-separator">/</span> PORTAL DIGITAL</span><span class="hz-topline-year"><?php echo esc_html(wp_date('Y')); ?> <span aria-hidden="true">✦</span> CHILE</span></div>
    <div class="hz-hero-grid">
      <div class="hz-copy">
        <span class="hz-kicker"><span class="hz-kicker-line" aria-hidden="true"></span> BIENVENIDO A NUESTRO ESPACIO DIGITAL</span>
        <h1 id="hz-hero-title"><?php if ($hz_is_default): ?>Donde nacen<br><em>nuevas ideas.</em><?php else: echo esc_html($hz_title_mod); endif; ?></h1>
        <p><?php echo esc_html($hz_description); ?></p>
        <div class="hz-hero-actions">
          <a href="<?php echo esc_url(home_url('/gabinete-presidencial-2046/')); ?>" class="hz-btn hz-btn-main"><span>Explorar Gabinete 2046</span><span class="hz-btn-arrow" aria-hidden="true">↗</span></a>
          <a href="<?php echo esc_url(damc_web_page_url('perfil')); ?>" class="hz-btn hz-btn-sub"><span>Conoce D.A.M.C</span><span aria-hidden="true">→</span></a>
        </div>
        <div class="hz-small-proof"><span class="hz-stars" aria-hidden="true">✳</span><span>Noticias, comunidad y creatividad<br><strong>todo en un mismo lugar.</strong></span></div>
      </div>
      <div class="hz-feature-wrap">
        <a href="<?php echo esc_url(home_url('/gabinete-presidencial-2046/')); ?>" class="hz-feature" aria-label="Explorar Gabinete 2046">
          <?php if ($hz_custom_image): ?><span class="hz-feature-photo" style="background-image:url('<?php echo esc_url($hz_custom_image); ?>')" aria-hidden="true"></span><?php endif; ?>
          <span class="hz-feature-grid" aria-hidden="true"></span>
          <span class="hz-feature-top"><span class="hz-feature-pill"><span aria-hidden="true">●</span> PORTAL DIGITAL</span><span class="hz-feature-corner" aria-hidden="true">↗</span></span>
          <span class="hz-feature-center" aria-hidden="true"><span class="hz-rim hz-rim-outer"></span><span class="hz-rim hz-rim-inner"></span><span class="hz-letter">D</span><span class="hz-play">▶</span></span>
          <span class="hz-feature-bottom"><span><small>PROYECTO PRESIDENCIAL</small><strong>GABINETE <span>2046</span></strong><span>Conoce el proyecto de futuro.</span></span><span class="hz-feature-index">01 / 04</span></span>
        </a>
        <div class="hz-feature-minis">
          <a href="<?php echo esc_url(damc_web_page_url('comunidad')); ?>"><span class="hz-mini-icon" aria-hidden="true">✳</span><span><small>PERSONAS</small><strong>Comunidad</strong></span><b aria-hidden="true">↗</b></a>
          <a href="<?php echo esc_url(damc_web_page_url('encuestas')); ?>"><span class="hz-mini-icon" aria-hidden="true">◉</span><span><small>PARTICIPA</small><strong>Encuestas</strong></span><b aria-hidden="true">↗</b></a>
        </div>
      </div>
    </div>
    <div class="hz-hero-tail"><span>EL FUTURO SE CONSTRUYE COMPARTIENDO</span><span class="hz-tail-rule" aria-hidden="true"></span><a href="#hz-actualidad">Desliza para explorar <span aria-hidden="true">↓</span></a></div>
  </div>
</section>
<nav class="hz-shortcuts" aria-label="Accesos de inicio"><div class="container hz-shortcuts-inner">
<a href="#hz-actualidad"><span aria-hidden="true">01</span> Actualidad</a>
<a href="#hz-explorar"><span aria-hidden="true">02</span> Descubre</a>
<a href="<?php echo esc_url(damc_web_page_url('chat-comunidad')); ?>"><span aria-hidden="true">03</span> Chat</a>
<a href="<?php echo esc_url(damc_web_page_url('contacto')); ?>"><span aria-hidden="true">04</span> Contacto</a>
<a class="hz-shortcuts-all" href="<?php echo esc_url(damc_web_page_url('mapa-del-sitio')); ?>">Todas las secciones <span aria-hidden="true">↗</span></a>
</div></nav>
</div>
