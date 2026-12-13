<?php
/** Home Nova 2.43.2. Public presentation only. */
if (!defined('ABSPATH')) exit;
$nova_title = trim((string) get_theme_mod('damc_hero_title', 'D.A.M.C Web'));
$nova_intro = trim((string) get_theme_mod('damc_hero_text', 'Un espacio para descubrir noticias, contenidos, proyectos y comunidad.'));
if ($nova_title === '') $nova_title = 'D.A.M.C Web';
if ($nova_intro === '') $nova_intro = 'Noticias, proyectos y comunidad en un solo lugar.';
$nova_image = function_exists('damc_246_hero_image_url') ? damc_246_hero_image_url() : '';
$nova_news = get_posts(array('post_type'=>'post','post_status'=>'publish','numberposts'=>3,'orderby'=>'date','order'=>'DESC','suppress_filters'=>false));
?>
<div class="damc-nova" id="damc-nova-top">
<section class="nova-hero" aria-labelledby="nova-title">
  <div class="nova-hero-glow nova-hero-glow-one" aria-hidden="true"></div>
  <div class="nova-hero-glow nova-hero-glow-two" aria-hidden="true"></div>
  <div class="container nova-hero-container">
    <div class="nova-overline"><span class="nova-overline-rule"></span><span>PORTAL DIGITAL / D.A.M.C</span><span class="nova-overline-date"><?php echo esc_html(wp_date('Y')); ?> · CHILE</span></div>
    <div class="nova-hero-grid">
      <div class="nova-hero-copy">
        <span class="nova-eyebrow"><span class="nova-status-glint" aria-hidden="true"></span> CONTENIDO · PROYECTOS · COMUNIDAD</span>
        <h1 id="nova-title"><?php echo esc_html($nova_title); ?><span class="nova-title-dot">.</span></h1>
        <p class="nova-hero-description"><?php echo esc_html($nova_intro); ?></p>
        <div class="nova-actions">
          <a class="nova-button nova-button-primary" href="<?php echo esc_url(damc_web_page_url('perfil')); ?>">Conoce el proyecto <span aria-hidden="true">↗</span></a>
          <a class="nova-button nova-button-ghost" href="<?php echo esc_url(damc_web_page_url('gabinete-presidencial-2046')); ?>">Gabinete 2046 <span aria-hidden="true">▶</span></a>
        </div>
        <div class="nova-hero-footer"><span><b>01</b> / EXPERIENCIAS</span><span><b>02</b> / NOVEDADES</span><span><b>03</b> / CONEXIÓN</span></div>
      </div>
      <div class="nova-visual-grid">
        <a class="nova-tv-card" href="<?php echo esc_url(damc_web_page_url('gabinete-presidencial-2046')); ?>" aria-label="Explorar Gabinete 2046">
          <?php if ($nova_image): ?><span class="nova-custom-cover" style="background-image:url('<?php echo esc_url($nova_image); ?>')" aria-hidden="true"></span><?php endif; ?>
          <span class="nova-tv-top"><span>DESTACADO / 01</span><span class="nova-tv-top-corner" aria-hidden="true">↗</span></span>
          <span class="nova-tv-art" aria-hidden="true"><span class="nova-tv-orbit nova-tv-orbit-one"></span><span class="nova-tv-orbit nova-tv-orbit-two"></span><span class="nova-tv-monogram">D</span><span class="nova-tv-play">▶</span></span>
          <span class="nova-tv-bottom"><span><small>PROYECTO 2046</small><strong>GABINETE <em>2046</em></strong><span>Propuestas, autoridades y futuro.</span></span><span aria-hidden="true">↗</span></span>
        </a>
        <div class="nova-mini-tiles">
          <a href="<?php echo esc_url(damc_web_page_url('comunidad')); ?>"><span>CONVERSA</span><strong>Comunidad</strong><span class="nova-tile-arrow" aria-hidden="true">↗</span></a>
          <a href="<?php echo esc_url(damc_web_page_url('encuestas')); ?>"><span>PARTICIPA</span><strong>Encuestas</strong><span class="nova-tile-arrow" aria-hidden="true">↗</span></a>
        </div>
      </div>
    </div>
    <div class="nova-hero-ground"><span>DESCUBRE D.A.M.C</span><span class="nova-line" aria-hidden="true"></span><a href="#nova-actualidad">VER ACTUALIDAD <span aria-hidden="true">↓</span></a></div>
  </div>
</section>
<nav class="nova-navigation" aria-label="Accesos destacados de la portada">
  <div class="container nova-navigation-inner">
    <a href="#nova-actualidad"><span>01</span> Actualidad</a>
    <a href="#explorar"><span>02</span> Explorar</a>
    <a href="<?php echo esc_url(damc_web_page_url('chat-comunidad')); ?>"><span>03</span> Chat</a>
    <a href="<?php echo esc_url(damc_web_page_url('contacto')); ?>"><span>04</span> Contacto</a>
    <a href="<?php echo esc_url(damc_web_page_url('mapa-del-sitio')); ?>" class="nova-navigation-more">Todas las secciones <span aria-hidden="true">↗</span></a>
  </div>
</nav>
<section id="nova-actualidad" class="nova-news-section" aria-labelledby="nova-news-title">
  <div class="container">
    <div class="nova-section-heading"><div><span class="nova-section-kicker">AL DÍA / D.A.M.C</span><h2 id="nova-news-title">Lo que está pasando<span>.</span></h2><p>Novedades y espacios para descubrir más de D.A.M.C.</p></div><span class="nova-section-index">01 — 03</span></div>
    <div class="nova-news-grid">
    <?php if ($nova_news): foreach ($nova_news as $nova_index => $nova_post):
      $nova_post_link = get_permalink($nova_post);
      $nova_thumb = get_the_post_thumbnail_url($nova_post,'medium_large');
      $nova_excerpt = wp_trim_words(wp_strip_all_tags(has_excerpt($nova_post) ? $nova_post->post_excerpt : $nova_post->post_content), 17, '…');
    ?>
      <a class="nova-news-card" href="<?php echo esc_url($nova_post_link); ?>">
        <span class="nova-news-art<?php echo $nova_thumb?' nova-news-photo':''; ?>" <?php if ($nova_thumb): ?>style="background-image:url('<?php echo esc_url($nova_thumb); ?>')"<?php endif; ?>><span class="nova-news-art-mark" aria-hidden="true">D.</span></span>
        <span class="nova-news-content"><small><?php echo esc_html(get_the_date('d M Y',$nova_post)); ?> / NOTICIAS</small><strong><?php echo esc_html(get_the_title($nova_post)); ?></strong><span><?php echo esc_html($nova_excerpt); ?></span><b>Leer publicación <span aria-hidden="true">↗</span></b></span>
      </a>
    <?php endforeach; else: ?>
      <a class="nova-news-card" href="<?php echo esc_url(damc_web_page_url('gabinete-presidencial-2046')); ?>"><span class="nova-news-art nova-art-one"><span class="nova-news-art-mark">▶</span></span><span class="nova-news-content"><small>CONTENIDO / VIDEO</small><strong>Explora Gabinete 2046</strong><span>Conoce el proyecto presidencial 2046–2050.</span><b>Explorar proyecto <span aria-hidden="true">↗</span></b></span></a>
      <a class="nova-news-card" href="<?php echo esc_url(damc_web_page_url('comunidad')); ?>"><span class="nova-news-art nova-art-two"><span class="nova-news-art-mark">✳</span></span><span class="nova-news-content"><small>PARTICIPACIÓN / COMUNIDAD</small><strong>Conecta con la comunidad</strong><span>Mensajes, ideas y conversaciones en D.A.M.C.</span><b>Entrar a comunidad <span aria-hidden="true">↗</span></b></span></a>
      <a class="nova-news-card" href="<?php echo esc_url(damc_web_page_url('encuestas')); ?>"><span class="nova-news-art nova-art-three"><span class="nova-news-art-mark">◈</span></span><span class="nova-news-content"><small>PARTICIPA / ENCUESTAS</small><strong>Tu opinión cuenta</strong><span>Participa en encuestas y conoce sus resultados.</span><b>Participar <span aria-hidden="true">↗</span></b></span></a>
    <?php endif; ?>
    </div>
    <div class="nova-news-end"><span><?php echo $nova_news ? 'Publicaciones recientes del sitio' : 'Las noticias aparecerán aquí al publicar entradas en WordPress'; ?></span><a href="<?php echo esc_url(damc_web_discovery_url('news', false)); ?>">Todas las novedades <span aria-hidden="true">↗</span></a></div>
  </div>
</section>
</div>
