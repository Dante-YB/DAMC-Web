<?php
/** D.A.M.C Web 2.39.0 — bilingual page recovery. */
if (!defined('ABSPATH')) exit;
status_header(404);
nocache_headers();
$damc_404_en=damc_web_is_english_section();
$damc_404_text=function($es,$en) use ($damc_404_en){return $damc_404_en?$en:$es;};
$damc_404_url=function($es,$en) use ($damc_404_en){return $damc_404_en?damc_web_en_url($en):damc_web_page_url($es);};
$damc_404_path=wp_parse_url(wp_unslash($_SERVER['REQUEST_URI']??''),PHP_URL_PATH);
if(!is_string($damc_404_path) || $damc_404_path==='') $damc_404_path='/';
// Página 404 especial solo para rutas del proyecto presidencial 2046.
// La página 404 general y las rutas fuera de esta sección se mantienen sin cambios.
$damc_404_site_prefix = (string) wp_parse_url(home_url('/'), PHP_URL_PATH);
$damc_404_relative = trim($damc_404_path, '/');
$damc_404_site_prefix = trim($damc_404_site_prefix, '/');
if ($damc_404_site_prefix !== '' && ($damc_404_relative === $damc_404_site_prefix || strpos($damc_404_relative, $damc_404_site_prefix . '/') === 0)) {
  $damc_404_relative = ltrim(substr($damc_404_relative, strlen($damc_404_site_prefix)), '/');
}
$damc_404_presidencial = preg_match('~^gabinete-presidencial-2046(?:/|$)~i', $damc_404_relative) === 1;
if ($damc_404_presidencial) {
  wp_enqueue_style('damc-2046-404', get_template_directory_uri().'/assets/css/gabinete-404-24312.css', array(), '2.43.13');
  $damc_2046_root = damc_web_gabinete_2046_url();
  $damc_2046_links = array(
    array('name'=>'Volver al Gabinete 2046', 'url'=>$damc_2046_root, 'class'=>'cab2046-404-main-action'),
    array('name'=>'Ver ministerios', 'url'=>damc_web_gabinete_2046_url('ministerios'), 'class'=>''),
    array('name'=>'Programa 2046–2050', 'url'=>damc_web_gabinete_2046_url('programa-2046'), 'class'=>''),
  );
  get_header();
  ?>
  <main class="cab2046-404" id="damc-main-content" aria-labelledby="cab2046-404-title">
    <div class="cab2046-404-stripe" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="container cab2046-404-wrap">
      <nav class="cab2046-404-crumbs" aria-label="Ruta de navegación">
        <a href="<?php echo esc_url(home_url('/')); ?>">D.A.M.C Web</a><span aria-hidden="true">/</span>
        <a href="<?php echo esc_url($damc_2046_root); ?>">Gabinete Presidencial 2046</a><span aria-hidden="true">/</span>
        <span aria-current="page">Error 404</span>
      </nav>
      <div class="cab2046-404-layout">
        <div class="cab2046-404-copy">
          <span class="cab2046-404-eyebrow"><span aria-hidden="true"></span> PROYECTO PRESIDENCIAL 2046–2050</span>
          <span class="cab2046-404-code" aria-label="Error 404">404<span class="cab2046-404-code-dot">.</span></span>
          <h1 id="cab2046-404-title">No encontramos esta página</h1>
          <p>La dirección que buscas no existe o cambió. Puedes continuar explorando el proyecto de Gabinete Presidencial 2046 desde sus secciones oficiales del sitio D.A.M.C.</p>
          <div class="cab2046-404-actions">
            <?php foreach ($damc_2046_links as $index => $item): ?>
              <a href="<?php echo esc_url($item['url']); ?>" class="cab2046-404-btn <?php echo esc_attr($item['class']); ?>"><?php echo esc_html($item['name']); ?><span aria-hidden="true"><?php echo $index === 0 ? '↗' : '→'; ?></span></a>
            <?php endforeach; ?>
          </div>
          <div class="cab2046-404-path"><strong>Ruta solicitada</strong><code><?php echo esc_html($damc_404_path); ?></code></div>
        </div>
        <div class="cab2046-404-visual" aria-label="Ilustración del Palacio de La Moneda, emblema de la sección Gabinete Presidencial 2046">
          <div class="cab2046-404-visual-top"><span>GABINETE PRESIDENCIAL</span><span>2046</span></div>
          <div class="cab2046-404-logo">
            <img src="<?php echo esc_url(get_template_directory_uri().'/assets/images/gabinete-palacio-moneda-2046.png'); ?>" width="1067" height="322" alt="Ilustración blanca del Palacio de La Moneda" decoding="async">
          </div>
          <div class="cab2046-404-visual-bottom"><span>CHILE · PROYECTO FUTURO</span><span>PÁGINA NO ENCONTRADA</span></div>
        </div>
      </div>
    </div>
  </main>
  <?php
  get_footer();
  return;
}
$damc_404_home=$damc_404_en?damc_web_en_url():home_url('/');
$damc_404_support=$damc_404_url('reportar-error','support');
$damc_404_sections=array(
  array('es'=>'en-vivo','en'=>'live','title'=>$damc_404_text('En Vivo','Live'),'text'=>$damc_404_text('Transmisiones y próximos directos.','Broadcasts and upcoming streams.'),'icon'=>'M9 7l8 5-8 5V7Z M4 4h16v16H4V4Z'),
  array('es'=>'preguntas-frecuentes','en'=>'faq','title'=>$damc_404_text('Ayuda','Help'),'text'=>$damc_404_text('Respuestas a las preguntas frecuentes.','Answers to frequently asked questions.'),'icon'=>'M9.5 8a2.5 2.5 0 0 1 5 .5c0 1.5-2.5 2-2.5 3.5 M12 16h.01 M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20Z'),
  array('es'=>'contacto','en'=>'contact','title'=>$damc_404_text('Contacto','Contact'),'text'=>$damc_404_text('Escribe al equipo de D.A.M.C Web.','Write to the D.A.M.C Web team.'),'icon'=>'M3 5h18v14H3V5Z M3 6l9 7 9-7'),
  array('es'=>'mapa-del-sitio','en'=>'site-map','title'=>$damc_404_text('Mapa del sitio','Site map'),'text'=>$damc_404_text('Encuentra las secciones del sitio.','Find your way around the website.'),'icon'=>'M3 5l6-2 6 2 6-2v16l-6 2-6-2-6 2V5Z M9 3v16 M15 5v16'),
);
get_header();
?>
<section class="damc-not-found" aria-labelledby="damc-404-title" lang="<?php echo $damc_404_en?'en':'es'; ?>">
  <div class="container damc-404-shell">
    <div class="damc-404-hero">
      <div class="damc-404-copy">
        <span class="damc-404-kicker" data-damc-animate="heading"><i aria-hidden="true"></i><?php echo esc_html($damc_404_text('Página no encontrada','Page not found')); ?></span>
        <h1 id="damc-404-title" data-damc-animate="heading"><?php echo esc_html($damc_404_text('La página que buscas no está aquí.','The page you are looking for is not here.')); ?></h1>
        <p class="damc-404-lead"><?php echo esc_html($damc_404_text('Puede que el enlace haya cambiado o que la dirección esté incompleta. Te ayudamos a encontrar lo que necesitas.','The link may have changed or the address may be incomplete. Let us help you find what you need.')); ?></p>
        <form class="damc-404-search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
          <?php if($damc_404_en): ?><input type="hidden" name="damc_lang" value="en"><?php endif; ?>
          <label for="damc-404-search"><?php echo esc_html($damc_404_text('Buscar en D.A.M.C Web','Search D.A.M.C Web')); ?></label>
          <div class="damc-404-search-row">
            <div class="damc-404-search-field">
              <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg>
              <input id="damc-404-search" type="search" name="s" placeholder="<?php echo esc_attr($damc_404_text('Una página, un tema, una idea…','A page, a topic, an idea…')); ?>" required maxlength="160" autocomplete="off" enterkeyhint="search">
            </div>
            <button class="damc-404-btn damc-404-primary" type="submit"><?php echo esc_html($damc_404_text('Buscar','Search')); ?><span aria-hidden="true">→</span></button>
          </div>
        </form>
        <div class="damc-404-actions">
          <a class="damc-404-btn damc-404-home" href="<?php echo esc_url($damc_404_home); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m3 10 9-7 9 7 M5 9v12h14V9 M9 21v-7h6v7"/></svg><?php echo esc_html($damc_404_text('Volver al inicio','Back to home')); ?></a>
          <button class="damc-404-btn damc-404-back" type="button" data-damc-404-back hidden><span aria-hidden="true">←</span><?php echo esc_html($damc_404_text('Página anterior','Previous page')); ?></button>
        </div>
        <div class="damc-404-request"><span><?php echo esc_html($damc_404_text('Dirección solicitada','Requested address')); ?></span><code title="<?php echo esc_attr($damc_404_path); ?>"><?php echo esc_html($damc_404_path); ?></code></div>
      </div>
      <aside class="damc-404-visual" data-damc-animate="panel" aria-labelledby="damc-404-visual-title">
        <div class="damc-404-visual-top"><span>D.A.M.C WEB</span><span><?php echo $damc_404_en?'EN':'ES'; ?></span></div>
        <div class="damc-404-art" aria-hidden="true">
          <div class="damc-404-display">404</div>
          <svg class="damc-404-route" viewBox="0 0 420 220" focusable="false">
            <path class="damc-404-route-grid" d="M0 55h420 M0 110h420 M0 165h420 M70 0v220 M140 0v220 M210 0v220 M280 0v220 M350 0v220"/>
            <circle class="damc-404-route-orbit" cx="210" cy="110" r="84"/>
            <path class="damc-404-route-line" pathLength="1" d="M42 176h54q24 0 24-24v-14q0-24 24-24h106q24 0 24-24V65q0-24 24-24h65"/>
            <circle class="damc-404-route-start" cx="42" cy="176" r="5"/>
            <circle class="damc-404-route-end" cx="363" cy="41" r="7"/>
            <circle class="damc-404-route-halo" cx="363" cy="41" r="18"/>
          </svg>
        </div>
        <div class="damc-404-visual-copy"><span><?php echo esc_html($damc_404_text('SIGAMOS EXPLORANDO','KEEP EXPLORING')); ?></span><h2 id="damc-404-visual-title" data-damc-animate="heading"><?php echo esc_html($damc_404_text('Tu próxima parada está a un clic.','Your next stop is one click away.')); ?></h2><p><?php echo esc_html($damc_404_text('Busca arriba o descubre una de las secciones de abajo.','Search above or discover one of the sections below.')); ?></p></div>
      </aside>
    </div>
    <section class="damc-404-explore" aria-labelledby="damc-404-explore-title" data-damc-animate="panel">
      <div class="damc-404-section-head"><h2 id="damc-404-explore-title"><?php echo esc_html($damc_404_text('Explora otras secciones','Explore other sections')); ?></h2><span><?php echo esc_html($damc_404_text('ELIGE TU CAMINO','CHOOSE YOUR WAY')); ?></span></div>
      <nav class="damc-404-links" aria-label="<?php echo esc_attr($damc_404_text('Secciones de D.A.M.C Web','D.A.M.C Web sections')); ?>">
        <?php foreach($damc_404_sections as $item): ?>
        <a class="damc-404-link" href="<?php echo esc_url($damc_404_url($item['es'],$item['en'])); ?>"><span class="damc-404-link-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="<?php echo esc_attr($item['icon']); ?>"/></svg></span><span class="damc-404-link-copy"><strong><?php echo esc_html($item['title']); ?></strong><span><?php echo esc_html($item['text']); ?></span></span><span class="damc-404-link-arrow" aria-hidden="true">↗</span></a>
        <?php endforeach; ?>
      </nav>
    </section>
    <div class="damc-404-help"><p><?php echo esc_html($damc_404_text('¿Llegaste desde un enlace del sitio?','Did a link on this website bring you here?')); ?> <a href="<?php echo esc_url($damc_404_support); ?>"><?php echo esc_html($damc_404_text('Avísanos y lo revisamos','Report it for review')); ?> <span aria-hidden="true">→</span></a></p><a class="damc-404-language" href="<?php echo esc_url($damc_404_en?home_url('/'):damc_web_en_url()); ?>" lang="<?php echo $damc_404_en?'es':'en'; ?>" hreflang="<?php echo $damc_404_en?'es':'en'; ?>"><?php echo $damc_404_en?'Inicio en español':'English home'; ?> <span aria-hidden="true">↗</span></a></div>
  </div>
</section>
<?php get_footer(); ?>
