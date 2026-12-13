<?php
/* Template Name: Gabinete Presidencial 2046 */
if (!defined('ABSPATH')) exit;
$cabinet = array(
  array('name'=>'Juan','initial'=>'J','role'=>'Vicepresidente de la República y Ministro del Interior','ministries'=>array('Interior'),'tone'=>'blue'),
  array('name'=>'Feña','initial'=>'F','role'=>'Coordinación política y obras públicas','ministries'=>array('Secretaría General de la Presidencia','Secretaría General de Gobierno','Obras Públicas'),'tone'=>'cyan'),
  array('name'=>'Luis','initial'=>'L','role'=>'Área económica y social','ministries'=>array('Economía, Fomento y Turismo','Desarrollo Social y Familia','Trabajo y Previsión Social'),'tone'=>'violet'),
  array('name'=>'Milla','initial'=>'M','role'=>'Sectores productivos y energía','ministries'=>array('Agricultura','Minería','Energía'),'tone'=>'gold'),
  array('name'=>'Rodolfo','initial'=>'R','role'=>'Hacienda y sostenibilidad','ministries'=>array('Hacienda','Medio Ambiente'),'tone'=>'green'),
  array('name'=>'Benjamín','initial'=>'B','role'=>'Seguridad y justicia','ministries'=>array('Seguridad Pública','Justicia y Derechos Humanos'),'tone'=>'red'),
);
$total_ministries = 0;
$all_ministries = array();
foreach($cabinet as $member){
  $total_ministries += count($member['ministries']);
  foreach($member['ministries'] as $ministry){ $all_ministries[] = $ministry; }
}
$unique_ministries = array_values(array_unique($all_ministries));
sort($unique_ministries, SORT_NATURAL | SORT_FLAG_CASE);
$base_url = damc_web_gabinete_2046_url();
$presidente_url = damc_web_gabinete_2046_url('presidente');
$vicepresidente_url = damc_web_gabinete_2046_url('vicepresidente');
$gabinete_url = damc_web_gabinete_2046_url('gabinete');
$ministerios_url = damc_web_gabinete_2046_url('ministerios');
$prioridades_url = damc_web_gabinete_2046_url('prioridades');
$agenda_url = damc_web_gabinete_2046_url('agenda-2046');
try {
  $cab2046_target = new DateTimeImmutable('2046-03-11 12:00:00', new DateTimeZone('America/Santiago'));
  $cab2046_target_iso = $cab2046_target->format(DateTimeInterface::ATOM);
} catch (Exception $e) {
  $cab2046_target_iso = '2046-03-11T12:00:00-03:00';
}
$ministry_owners = array();
foreach($cabinet as $member){ foreach($member['ministries'] as $ministry){ $ministry_owners[$ministry] = $member['name']; } }
$cab2046_exact_page = function_exists('damc_web_gabinete_2046_request_path')
  && damc_web_gabinete_2046_request_path() === 'gabinete-presidencial-2046';
if ($cab2046_exact_page) {
  wp_enqueue_style('damc-gabinete-2046-signature', get_template_directory_uri().'/assets/css/gabinete-2046-signature-2437.css', array(), '2.43.7');
  wp_enqueue_style('damc-gabinete-2046-contraste', get_template_directory_uri().'/assets/css/gabinete-2046-contraste-2438.css', array('damc-gabinete-2046-signature'), '2.43.8');
  wp_enqueue_style('damc-gabinete-2046-rework', get_template_directory_uri().'/assets/css/gabinete-portal-24314.css', array('damc-gabinete-2046-contraste'), '2.43.14');
  wp_enqueue_style('damc-gabinete-2046-atelier', get_template_directory_uri().'/assets/css/gabinete-footer-24315.css', array('damc-gabinete-2046-rework'), '2.43.15');
  wp_enqueue_style('damc-gabinete-logo-negro-24318', get_template_directory_uri().'/assets/css/gabinete-logo-negro-24318.css', array('damc-gabinete-2046-atelier'), '2.43.19');
  wp_enqueue_script('damc-gabinete-2046-rework', get_template_directory_uri().'/assets/js/gabinete-portal-24314.js', array(), '2.43.14', true);
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="theme-color" content="#071426">
<?php wp_head(); ?>
</head>
<body <?php body_class('cab2046-page cab2046-home-pro'); ?>>
<?php wp_body_open(); ?>
<?php damc_web_render_gabinete_2046_header('portada'); damc_web_render_gabinete_2046_desktop_menu('portada'); ?>
<a class="cab2046-skip" href="<?php echo esc_url($gabinete_url); ?>">Ir al gabinete</a>
<div class="cab2046-contextbar"><div class="cab2046-container"><span><i aria-hidden="true"></i> Proyecto 2046</span><span>Chile</span><span>Planificación 2046–2050</span><a href="<?php echo esc_url(home_url('/')); ?>">Volver a D.A.M.C Web ↗</a></div></div>
<main class="cab2046-main cab2046-signature-main" id="contenido-principal">
  <section class="cab2046-signature-hero" aria-labelledby="cab2046-signature-title">
    <div class="cab2046-signature-glow" aria-hidden="true"></div>
    <div class="cab2046-container cab2046-signature-container">
      <div class="cab2046-signature-topline"><span><i aria-hidden="true"></i> D.A.M.C · PROYECTO 2046</span><span>CHILE · 2046—2050</span></div>
      <?php if ($cab2046_exact_page): ?>
      <figure class="cab2046-signature-emblem">
        <img src="<?php echo esc_url(get_template_directory_uri().'/assets/images/gabinete-palacio-moneda-negro-ajustado-2046.png'); ?>" width="1800" height="485" alt="Ilustración negra del Palacio de La Moneda" fetchpriority="high" decoding="async">
        <figcaption>Una visión de país hacia 2046</figcaption>
      </figure>
      <?php endif; ?>
      <div class="cab2046-signature-headline">
        <span class="cab2046-signature-kicker"><span></span> ORGANIZACIÓN Y EQUIPO</span>
        <h1 id="cab2046-signature-title">Gabinete <em>Presidencial</em> <span>2046</span></h1>
        <p>Conoce la propuesta de gabinete para el período 2046–2050: integrantes, ministerios, prioridades y hoja de ruta. Todo en un solo lugar.</p>
      </div>
      <div class="cab2046-signature-actionrow">
        <a class="cab2046-signature-primary" href="<?php echo esc_url($gabinete_url); ?>">Conocer el gabinete <span aria-hidden="true">↗</span></a>
        <a class="cab2046-signature-secondary" href="<?php echo esc_url($ministerios_url); ?>">Explorar ministerios <span aria-hidden="true">→</span></a>
        <a class="cab2046-signature-textlink" href="<?php echo esc_url($presidente_url); ?>">Presidencia <span aria-hidden="true">↗</span></a>
      </div>
      <div class="cab2046-signature-bottom">
        <div class="cab2046-signature-facts" aria-label="Cifras del proyecto 2046">
          <div><strong><?php echo esc_html(count($cabinet)); ?></strong><span>Integrantes</span></div>
          <div><strong><?php echo esc_html(count($unique_ministries)); ?></strong><span>Carteras</span></div>
          <div><strong>2046—50</strong><span>Período proyectado</span></div>
        </div>
        <div class="cab2046-signature-date"><span>FECHA DE REFERENCIA</span><strong>11 MAR 2046</strong><small>Hora de Chile <b data-cab2046-chile-time>--:--:--</b></small></div>
      </div>
    </div>
  </section>

  <nav class="cab2046-signature-shortcuts" aria-label="Explorar gabinete presidencial">
    <div class="cab2046-container">
      <span>EXPLORA</span>
      <a href="#cab-explorer">Secciones <b>↓</b></a>
      <a href="<?php echo esc_url($presidente_url); ?>">Presidente <b>↗</b></a>
      <a href="<?php echo esc_url($vicepresidente_url); ?>">Vicepresidente <b>↗</b></a>
      <a href="#gabinete">Equipo <b>↓</b></a>
      <a href="#ministerios">Ministerios <b>↓</b></a>
      <a href="#prioridades">Prioridades <b>↓</b></a>
      <a href="#agenda">Agenda <b>↓</b></a>
    </div>
  </nav>

  <section class="cab2046-executive-briefing" aria-label="Resumen ejecutivo 2046">
    <div class="cab2046-container">
      <div class="cab2046-briefing-head">
        <div><span class="cab2046-kicker">Executive briefing</span><h2 data-damc-animate="heading">Centro de Gobierno 2046</h2></div>
        <p>Una vista rápida de la estructura ejecutiva, diseñada para acceder a las áreas clave del portal presidencial.</p>
      </div>
      <div class="cab2046-briefing-grid">
        <a href="<?php echo esc_url($presidente_url); ?>"><small>01 · PRESIDENCIA</small><strong>Dante</strong><span>Presidente de la República</span><i>→</i></a>
        <a href="<?php echo esc_url($vicepresidente_url); ?>"><small>02 · VICEPRESIDENCIA</small><strong>Juan</strong><span>Vicepresidente + Interior</span><i>→</i></a>
        <a href="<?php echo esc_url($gabinete_url); ?>"><small>03 · GABINETE</small><strong><?php echo esc_html(count($cabinet)); ?> integrantes</strong><span>Equipo propuesto</span><i>→</i></a>
        <a href="<?php echo esc_url($ministerios_url); ?>"><small>04 · MINISTERIOS</small><strong><?php echo esc_html(count($unique_ministries)); ?> carteras</strong><span>Directorio ministerial</span><i>→</i></a>
      </div>
    </div>
  </section>

  <section class="cab2046-home-leadership" aria-labelledby="cab2046-leadership-title">
    <div class="cab2046-container">
      <header class="cab2046-home-sectionhead" data-damc-animate="panel">
        <div><span class="cab2046-kicker">Conducción propuesta del Ejecutivo</span><h2 id="cab2046-leadership-title" data-damc-animate="heading">Presidencia y Vicepresidencia</h2></div>
        <p>Acceso directo a las dos autoridades centrales del proyecto presidencial 2046–2050 y a sus principales funciones de coordinación.</p>
      </header>
      <div class="cab2046-home-leadership-grid">
        <a class="cab2046-home-leader cab2046-home-leader-president" href="<?php echo esc_url($presidente_url); ?>">
          <span class="cab2046-home-leader-no">01</span><div><small>PRESIDENCIA DE LA REPÚBLICA</small><strong>Dante</strong><p>Propuesta de Presidencia · Dirección estratégica y coordinación del equipo.</p></div><b>→</b>
        </a>
        <a class="cab2046-home-leader cab2046-home-leader-vice" href="<?php echo esc_url($vicepresidente_url); ?>">
          <span class="cab2046-home-leader-no">02</span><div><small>VICEPRESIDENCIA DE LA REPÚBLICA</small><strong>Juan</strong><p>Propuesta de Vicepresidencia y cartera del Interior.</p></div><b>→</b>
        </a>
        <aside class="cab2046-home-govstats" aria-label="Gobierno 2046 en cifras">
          <span><small>INTEGRANTES</small><strong><?php echo esc_html(count($cabinet)); ?></strong></span>
          <span><small>MINISTERIOS</small><strong><?php echo esc_html(count($unique_ministries)); ?></strong></span>
          <span><small>PRIORIDADES</small><strong>4</strong></span>
          <span><small>PERÍODO</small><strong>2046–2050</strong></span>
        </aside>
      </div>
    </div>
  </section>

  <section class="cab-fusion-explore" id="cab-explorer" aria-labelledby="cab-fusion-explore-title">
    <div class="cab2046-container">
      <div class="cab-fusion-intro">
        <div>
          <span class="cab-fusion-eyebrow"><span aria-hidden="true"></span> PORTAL PRESIDENCIAL · 2046</span>
          <h2 id="cab-fusion-explore-title">Un proyecto. <em>Todas las áreas.</em></h2>
          <p>Accede al equipo propuesto, los ministerios, la agenda y los documentos del proyecto 2046–2050 desde un mismo lugar.</p>
        </div>
        <a class="cab-fusion-guide-link" href="<?php echo esc_url($gabinete_url); ?>">Conocer al equipo <span aria-hidden="true">↗</span></a>
      </div>
      <div class="cab-fusion-toolbar">
        <label class="cab-fusion-search-label" for="cab-fusion-search"><span class="cab-fusion-search-icon" aria-hidden="true">⌕</span><span class="screen-reader-text">Buscar una sección del portal</span>
          <input id="cab-fusion-search" type="search" placeholder="Buscar: ministerios, programa, agenda…" autocomplete="off" aria-controls="cab-fusion-items" aria-describedby="cab-fusion-results">
        </label>
        <button type="button" class="cab-fusion-clear" data-cab-fusion-clear hidden>Limpiar búsqueda</button>
        <span class="cab-fusion-results" id="cab-fusion-results" role="status" aria-live="polite">11 secciones disponibles</span>
      </div>
      <div class="cab-fusion-grid" id="cab-fusion-items">
        <a class="cab-fusion-feature" data-cab-fusion-item data-search="programa gobierno propuesta prioridades medidas 2046 2050" href="<?php echo esc_url(damc_web_gabinete_2046_url('programa-2046')); ?>">
          <div class="cab-fusion-feature-top"><span>DOCUMENTO PRINCIPAL</span><span>2046—2050</span></div>
          <div class="cab-fusion-feature-main"><span class="cab-fusion-feature-number" aria-hidden="true">01</span><h3>Programa de<br><em>Gobierno</em></h3><p>Seis áreas de propuestas, líneas de trabajo y prioridades para el período proyectado.</p></div>
          <span class="cab-fusion-feature-footer">Explorar el programa <b aria-hidden="true">↗</b></span>
        </a>
        <div class="cab-fusion-cards">
          <?php
          $cab_fusion_cards = array(
            array('slug'=>'directorio','number'=>'02','label'=>'Directorio de autoridades','desc'=>'Perfiles, biografías y responsabilidades propuestas.','category'=>'EQUIPO','search'=>'directorio autoridades personas ministro equipo gabinete biografias'),
            array('slug'=>'ministerios','number'=>'03','label'=>'Ministerios','desc'=>'Carteras, titulares y fichas de cada área.','category'=>'ESTRUCTURA','search'=>'ministerios carteras agricultura interior hacienda seguridad'),
            array('slug'=>'agenda-2046','number'=>'04','label'=>'Agenda presidencial','desc'=>'Fechas, encuentros e hitos del proyecto.','category'=>'CALENDARIO','search'=>'agenda calendario fechas eventos reuniones actividades'),
            array('slug'=>'comunicados','number'=>'05','label'=>'Comunicados','desc'=>'Novedades y publicaciones del proyecto.','category'=>'ACTUALIDAD','search'=>'comunicados noticias publicaciones novedades'),
            array('slug'=>'galeria','number'=>'06','label'=>'Galería','desc'=>'Imágenes y registros compartidos.','category'=>'MULTIMEDIA','search'=>'galeria imagenes fotografias fotos multimedia'),
            array('slug'=>'investidura','number'=>'07','label'=>'Investidura 2046','desc'=>'Escenario previsto para la ceremonia.','category'=>'PROYECCIÓN','search'=>'investidura ceremonia juramento 2046'),
          );
          foreach ($cab_fusion_cards as $card): ?>
            <a class="cab-fusion-card" data-cab-fusion-item data-search="<?php echo esc_attr($card['search'].' '.$card['label'].' '.$card['desc']); ?>" href="<?php echo esc_url(damc_web_gabinete_2046_url($card['slug'])); ?>">
              <span class="cab-fusion-card-meta"><small><?php echo esc_html($card['category']); ?></small><i><?php echo esc_html($card['number']); ?></i></span>
              <strong><?php echo esc_html($card['label']); ?></strong>
              <span class="cab-fusion-card-desc"><?php echo esc_html($card['desc']); ?></span>
              <span class="cab-fusion-card-arrow" aria-hidden="true">↗</span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
      <nav class="cab-fusion-secondary" aria-label="Otras secciones del proyecto">
        <span>OTROS ACCESOS</span>
        <a data-cab-fusion-item data-search="presidente presidencia dante" href="<?php echo esc_url($presidente_url); ?>">Presidencia ↗</a>
        <a data-cab-fusion-item data-search="vicepresidente juan interior" href="<?php echo esc_url($vicepresidente_url); ?>">Vicepresidencia ↗</a>
        <a data-cab-fusion-item data-search="gabinete equipo integrantes ministros" href="<?php echo esc_url($gabinete_url); ?>">Gabinete ↗</a>
        <a data-cab-fusion-item data-search="prioridades gestión proyectos areas" href="<?php echo esc_url($prioridades_url); ?>">Prioridades ↗</a>
      </nav>
      <p class="cab-fusion-empty" data-cab-fusion-empty hidden>No hay secciones con ese nombre. Prueba con «Gabinete», «Agenda» o «Programa».</p>
    </div>
  </section>

  <?php $cab_recent_posts = function_exists('damc_cab2046_ultra_posts') ? damc_cab2046_ultra_posts('comunicados',3) : array(); ?>
  <?php if (!empty($cab_recent_posts)): ?>
  <section class="cab-fusion-news" aria-labelledby="cab-fusion-news-heading">
    <div class="cab2046-container">
      <header class="cab-fusion-news-head"><div><span class="cab-fusion-eyebrow">ACTUALIDAD · 2046</span><h2 id="cab-fusion-news-heading">Últimas publicaciones</h2></div><a href="<?php echo esc_url(damc_web_gabinete_2046_url('comunicados')); ?>">Ver comunicados <span aria-hidden="true">↗</span></a></header>
      <div class="cab-fusion-news-grid">
        <?php foreach ($cab_recent_posts as $cab_post): ?>
          <article class="cab-fusion-news-card">
            <time datetime="<?php echo esc_attr(get_the_date('c',$cab_post)); ?>"><?php echo esc_html(get_the_date('j M Y',$cab_post)); ?></time>
            <h3><a href="<?php echo esc_url(get_permalink($cab_post)); ?>"><?php echo esc_html(get_the_title($cab_post)); ?></a></h3>
            <p><?php echo esc_html(wp_trim_words(wp_strip_all_tags($cab_post->post_excerpt ?: $cab_post->post_content),20,'…')); ?></p>
            <a class="cab-fusion-news-more" href="<?php echo esc_url(get_permalink($cab_post)); ?>">Leer publicación <span aria-hidden="true">→</span></a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <section class="cab2046-home-featured" aria-labelledby="cab2046-featured-title">
    <div class="cab2046-container">
      <header class="cab2046-home-sectionhead cab2046-home-sectionhead-light" data-damc-animate="panel">
        <div><span class="cab2046-kicker">Directorio ejecutivo</span><h2 id="cab2046-featured-title" data-damc-animate="heading">Ministerios destacados</h2></div>
        <p>Accesos rápidos a carteras estratégicas del Gabinete Presidencial 2046.</p>
      </header>
      <div class="cab2046-home-featured-grid">
        <a href="<?php echo esc_url(damc_web_gabinete_2046_ministry_url('Interior')); ?>"><small>01 · GOBIERNO</small><strong>Interior</strong><span>Juan · Vicepresidente y Ministro del Interior</span><b>→</b></a>
        <a href="<?php echo esc_url(damc_web_gabinete_2046_ministry_url('Hacienda')); ?>"><small>02 · ECONOMÍA</small><strong>Hacienda</strong><span>Rodolfo · Política fiscal y presupuesto</span><b>→</b></a>
        <a href="<?php echo esc_url(damc_web_gabinete_2046_ministry_url('Seguridad Pública')); ?>"><small>03 · SEGURIDAD</small><strong>Seguridad Pública</strong><span>Benjamín · Coordinación de seguridad</span><b>→</b></a>
        <a href="<?php echo esc_url(damc_web_gabinete_2046_ministry_url('Obras Públicas')); ?>"><small>04 · INFRAESTRUCTURA</small><strong>Obras Públicas</strong><span>Feña · Infraestructura y conectividad</span><b>→</b></a>
      </div>
      <div class="cab2046-home-featured-action"><a href="<?php echo esc_url($ministerios_url); ?>">Ver directorio completo de ministerios <span>→</span></a></div>
    </div>
  </section>

  <section class="cab2046-countdown-section" aria-labelledby="cab2046-countdown-title">
    <div class="cab2046-container">
      <div class="cab2046-countdown-shell" data-cab2046-countdown data-target="<?php echo esc_attr($cab2046_target_iso); ?>" data-timezone="America/Santiago">
        <div class="cab2046-countdown-copy">
          <span class="cab2046-kicker">Cuenta regresiva presidencial</span>
          <h2 id="cab2046-countdown-title" data-damc-animate="heading">Rumbo a 2046</h2>
          <p>Tiempo restante hasta el <strong><time datetime="<?php echo esc_attr($cab2046_target_iso); ?>">11 de marzo de 2046 · 12:00 (mediodía)</time></strong>, hora de Chile continental.</p>
        </div>
        <div class="cab2046-countdown-grid" aria-live="polite">
          <div><strong data-cab2046-days>0000</strong><span>Días</span></div>
          <div><strong data-cab2046-hours>00</strong><span>Horas</span></div>
          <div><strong data-cab2046-minutes>00</strong><span>Minutos</span></div>
          <div><strong data-cab2046-seconds>00</strong><span>Segundos</span></div>
        </div>
        <div class="cab2046-countdown-progress" aria-hidden="true"><span data-cab2046-progress></span></div>
        <div class="cab2046-countdown-foot"><span><i></i> Chile · 2046</span><small data-cab2046-countdown-note>Actualización en tiempo real</small></div>
      </div>
    </div>
  </section>

  <section class="cab2046-section" id="gabinete">
    <div class="cab2046-container">
      <header class="cab2046-section-head" data-damc-animate="panel">
        <div><span class="cab2046-kicker">Equipo propuesto</span><h2 data-damc-animate="heading">Gabinete Presidencial</h2></div>
        <p>Integrantes y responsabilidades principales del gabinete proyectado para 2046.</p>
      </header>
      <div class="cab2046-cabinet-grid">
        <?php foreach($cabinet as $member): ?>
          <article class="cab2046-member cab2046-tone-<?php echo esc_attr($member['tone']); ?>">
            <div class="cab2046-member-head">
              <?php $photo=damc_cab2046_ultra_portrait($member['name']); if($photo): ?><span class="cab2046-avatar cab2046-avatar-photo"><img src="<?php echo esc_url($photo); ?>" alt="Retrato de <?php echo esc_attr($member['name']); ?>" loading="lazy"></span><?php else: ?><span class="cab2046-avatar" aria-label="Sin fotografía disponible"><?php echo esc_html($member['initial']); ?></span><?php endif; ?>
              <span class="cab2046-member-index"><?php echo esc_html(str_pad((string)(array_search($member,$cabinet,true)+1),2,'0',STR_PAD_LEFT)); ?></span>
            </div>
            <span class="cab2046-member-label">GABINETE 2046</span>
            <h3><?php echo esc_html($member['name']); ?></h3>
            <p><?php echo esc_html($member['role']); ?></p>
            <p class="cab-ultra-profile-link"><a href="<?php echo esc_url(add_query_arg('autoridad',sanitize_title($member['name']),damc_web_gabinete_2046_url('directorio'))); ?>">Ver biografía y responsabilidades →</a></p>
            <ul class="cab2046-ministry-tags">
              <?php foreach($member['ministries'] as $ministry): ?><li><a href="<?php echo esc_url(damc_web_gabinete_2046_ministry_url($ministry)); ?>"><?php echo esc_html($ministry); ?></a></li><?php endforeach; ?>
            </ul>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="cab2046-institutional" id="ministerios">
    <div class="cab2046-container">
      <header class="cab2046-ins-intro">
        <p>Conoce los principales organismos y componentes del <strong>Gabinete Presidencial 2046</strong>, sus integrantes, carteras y prioridades.</p>
      </header>
      <div class="cab2046-ins-grid" aria-label="Resumen institucional del gabinete 2046">
        <article>
          <h3>Gabinete Presidencial 2046</h3>
          <p>Conoce la estructura del gabinete, sus integrantes y la coordinación general del proyecto presidencial 2046–2050.</p>
        </article>
        <article>
          <strong><?php echo esc_html(count($unique_ministries)); ?></strong>
          <h3>Ministerios</h3>
          <p>Encuentra información de las carteras consideradas dentro de la estructura del gabinete.</p>
        </article>
        <article>
          <strong><?php echo esc_html(count($cabinet)); ?></strong>
          <h3>Integrantes del gabinete</h3>
          <p>Revisa las personas, áreas y responsabilidades asignadas dentro del equipo presidencial.</p>
        </article>
        <article>
          <strong>4</strong>
          <h3>Prioridades de gestión</h3>
          <p>Infórmate sobre las áreas estratégicas de coordinación y trabajo definidas para 2046.</p>
        </article>
      </div>
      <div class="cab2046-ins-search">
        <label for="cab2046-ministry-search">Encuentra un ministerio</label>
        <div class="cab2046-ins-searchbox">
          <input id="cab2046-ministry-search" type="search" placeholder="Ej: Hacienda" autocomplete="off" aria-describedby="cab2046-ministry-help">
          <button type="button" tabindex="-1" aria-hidden="true">
            <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6.5" fill="none" stroke="currentColor" stroke-width="2"></circle><path d="m16 16 5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path></svg>
          </button>
        </div>
        <p id="cab2046-ministry-help">Escribe un nombre para filtrar las carteras automáticamente.</p>
        <p class="cab2046-search-count" id="cab2046-search-count" role="status" aria-live="polite"></p>
      </div>
      <div class="cab2046-ins-list-head">
        <h2 data-damc-animate="heading">Ministerios</h2>
      </div>
      <div class="cab2046-ins-list" id="cab2046-ministry-list">
        <?php foreach($unique_ministries as $ministry): ?>
          <a href="<?php echo esc_url(damc_web_gabinete_2046_ministry_url($ministry)); ?>" class="cab2046-ins-link" data-ministry-name="<?php echo esc_attr(strtolower($ministry)); ?>"><span><?php echo esc_html('Ministerio de ' . $ministry); ?></span><small><?php echo esc_html($ministry_owners[$ministry] ?? 'Gabinete 2046'); ?> →</small></a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="cab2046-section cab2046-ministries-board" id="gabinete-distribucion">
    <div class="cab2046-container">
      <header class="cab2046-section-head" data-damc-animate="panel">
        <div><span class="cab2046-kicker">Distribución</span><h2 data-damc-animate="heading">Ministerios y carteras</h2></div>
        <p>Vista rápida de las responsabilidades asignadas a cada integrante del gabinete presidencial 2046.</p>
      </header>
      <div class="cab2046-ministry-board">
        <?php foreach($cabinet as $member): ?>
          <div class="cab2046-ministry-row">
            <div class="cab2046-ministry-person"><span><?php echo esc_html($member['initial']); ?></span><strong><?php echo esc_html($member['name']); ?></strong></div>
            <div class="cab2046-ministry-list">
              <?php foreach($member['ministries'] as $ministry): ?><a href="<?php echo esc_url(damc_web_gabinete_2046_ministry_url($ministry)); ?>"><?php echo esc_html('Ministerio de ' . $ministry); ?></a><?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="cab2046-section" id="prioridades">
    <div class="cab2046-container">
      <header class="cab2046-section-head" data-damc-animate="panel">
        <div><span class="cab2046-kicker">Líneas de trabajo</span><h2 data-damc-animate="heading">Prioridades</h2></div>
        <p>Áreas que organizan la presentación del gabinete y la coordinación de sus ministerios.</p>
      </header>
      <div class="cab2046-priority-grid">
        <article><span>01</span><h3>Gestión pública</h3><p>Coordinación entre Presidencia, ministerios y servicios del Estado.</p></article>
        <article><span>02</span><h3>Seguridad y justicia</h3><p>Trabajo conjunto en seguridad pública, justicia y funcionamiento institucional.</p></article>
        <article><span>03</span><h3>Economía y desarrollo</h3><p>Hacienda, empleo, desarrollo social y crecimiento productivo.</p></article>
        <article><span>04</span><h3>Infraestructura y energía</h3><p>Obras públicas, agricultura, minería, energía y medio ambiente.</p></article>
      </div>
    </div>
  </section>

  <section class="cab2046-home-roadmap" aria-labelledby="cab2046-roadmap-title">
    <div class="cab2046-container">
      <header class="cab2046-home-sectionhead" data-damc-animate="panel">
        <div><span class="cab2046-kicker">Ruta presidencial</span><h2 id="cab2046-roadmap-title" data-damc-animate="heading">Período proyectado 2046–2050</h2></div>
        <p>Una línea de tiempo visual desde la preparación del gabinete hasta el término del período presidencial el 11 de marzo de 2050.</p>
      </header>
      <ol class="cab2046-home-roadmap-list">
        <li><span>01</span><small>PLANIFICACIÓN</small><strong>Programa y estructura</strong><p>Definición de prioridades, equipos y arquitectura del futuro gobierno.</p></li>
        <li><span>02</span><small>CONFORMACIÓN</small><strong>Gabinete presidencial</strong><p>Designación y organización de autoridades y carteras ministeriales.</p></li>
        <li><span>03</span><small>TRANSICIÓN</small><strong>Coordinación ejecutiva</strong><p>Preparación de agenda, traspasos y funcionamiento de los equipos.</p></li>
        <li class="is-main"><span>04</span><small>INICIO DEL PERÍODO</small><strong>11 de marzo de 2046</strong><p>Inicio del período presidencial 2046–2050.</p></li>
        <li class="is-end"><span>05</span><small>TÉRMINO DEL PERÍODO</small><strong>11 de marzo de 2050</strong><p>Fecha de cierre del período presidencial 2046–2050.</p></li>
      </ol>
    </div>
  </section>

  <section class="cab2046-section cab2046-agenda" id="agenda">
    <div class="cab2046-container cab2046-agenda-shell">
      <div>
        <span class="cab2046-kicker">Agenda presidencial</span>
        <h2 data-damc-animate="heading">2046–2050</h2>
        <p>Espacio preparado para publicar actividades, anuncios, reuniones del gabinete y novedades del período entre el 11 de marzo de 2046 y el 11 de marzo de 2050.</p>
      </div>
      <div class="cab2046-agenda-cards">
        <article><small>PRÓXIMAMENTE</small><strong>Agenda del gabinete</strong><span>Actividades y reuniones</span></article>
        <article><small>PRÓXIMAMENTE</small><strong>Comunicados</strong><span>Anuncios y documentos</span></article>
        <article><small>PRÓXIMAMENTE</small><strong>Prioridades 2046</strong><span>Seguimiento de áreas</span></article>
      </div>
    </div>
  </section>
</main>

<footer class="cab2046-atelier-footer" aria-label="Pie de página del proyecto presidencial 2046">
  <div class="cab2046-container cab2046-atelier-inner">
    <div class="cab2046-atelier-head">
      <div class="cab2046-atelier-intro">
        <span class="cab2046-atelier-overline"><span class="cab2046-atelier-overline-mark" aria-hidden="true"></span> D.A.M.C · PROYECTO PRESIDENCIAL 2046</span>
        <h2>Una visión para <em>Chile.</em></h2>
        <p>Explora el equipo, las propuestas y las áreas de trabajo del proyecto 2046–2050.</p>
      </div>
      <div class="cab2046-atelier-era"><span>HORIZONTE</span><strong>2046 <i>—</i> 2050</strong><small>Proyecto en preparación</small></div>
    </div>

    <div class="cab2046-atelier-main">
      <div class="cab2046-atelier-feature">
        <div class="cab2046-atelier-building">
          <img src="<?php echo esc_url(get_template_directory_uri().'/assets/images/gabinete-palacio-moneda-negro-2046.png'); ?>" alt="Ilustración del Palacio de La Moneda" width="1800" height="602" loading="lazy" decoding="async">
        </div>
        <div class="cab2046-atelier-feature-bottom">
          <div><small>PORTAL 2046</small><strong>Gabinete Presidencial</strong></div>
          <a href="<?php echo esc_url(damc_web_gabinete_2046_url('programa-2046')); ?>" class="cab2046-atelier-main-link">Explorar el programa <span aria-hidden="true">↗</span></a>
        </div>
      </div>
      <div class="cab2046-atelier-directory" aria-label="Directorio del portal presidencial">
        <nav aria-label="Autoridades del proyecto">
          <h3>Autoridades</h3>
          <a href="<?php echo esc_url($presidente_url); ?>">Presidencia <span aria-hidden="true">↗</span></a>
          <a href="<?php echo esc_url($vicepresidente_url); ?>">Vicepresidencia <span aria-hidden="true">↗</span></a>
          <a href="<?php echo esc_url($gabinete_url); ?>">Gabinete <span aria-hidden="true">↗</span></a>
          <a href="<?php echo esc_url(damc_web_gabinete_2046_url('directorio')); ?>">Directorio <span aria-hidden="true">↗</span></a>
        </nav>
        <nav aria-label="Planificación 2046–2050">
          <h3>Planificación</h3>
          <a href="<?php echo esc_url($ministerios_url); ?>">Ministerios <span aria-hidden="true">↗</span></a>
          <a href="<?php echo esc_url($prioridades_url); ?>">Prioridades <span aria-hidden="true">↗</span></a>
          <a href="<?php echo esc_url(damc_web_gabinete_2046_url('programa-2046')); ?>">Programa 2046–2050 <span aria-hidden="true">↗</span></a>
          <a href="<?php echo esc_url($agenda_url); ?>">Agenda <span aria-hidden="true">↗</span></a>
        </nav>
        <nav aria-label="Información y recursos">
          <h3>Información</h3>
          <a href="<?php echo esc_url(damc_web_gabinete_2046_url('comunicados')); ?>">Comunicados <span aria-hidden="true">↗</span></a>
          <a href="<?php echo esc_url(damc_web_gabinete_2046_url('galeria')); ?>">Galería <span aria-hidden="true">↗</span></a>
          <a href="<?php echo esc_url(damc_web_gabinete_2046_url('investidura')); ?>">Investidura <span aria-hidden="true">↗</span></a>
          <a href="<?php echo esc_url(home_url('/')); ?>">D.A.M.C Web <span aria-hidden="true">↗</span></a>
        </nav>
      </div>
    </div>
    <div class="cab2046-atelier-bottom">
      <span><span class="cab2046-atelier-tiny-d" aria-hidden="true">D</span> D.A.M.C · Gabinete Presidencial 2046</span>
      <span>Proyecto 2046–2050 · Chile</span>
      <a href="<?php echo esc_url($base_url); ?>">Volver al inicio <span aria-hidden="true">↑</span></a>
    </div>
  </div>
</footer>
<script>
document.addEventListener('DOMContentLoaded', function(){
  var input = document.getElementById('cab2046-ministry-search');
  var items = Array.prototype.slice.call(document.querySelectorAll('#cab2046-ministry-list .cab2046-ins-link'));
  var status = document.getElementById('cab2046-search-count');
  if(!input || !items.length) return;
  var filterList = function(){
    var value = input.value.toLowerCase().trim();
    var visible = 0;
    items.forEach(function(item){
      var name = item.getAttribute('data-ministry-name') || '';
      var matches = !value || name.indexOf(value) !== -1;
      item.hidden = !matches;
      item.style.display = matches ? '' : 'none';
      if(matches) visible++;
    });
    if(status) status.textContent = visible ? (visible + (visible === 1 ? ' ministerio disponible' : ' ministerios disponibles')) : 'No encontramos ministerios con ese nombre.';
  };
  input.addEventListener('input', filterList);
  filterList();
});
</script>

<script>
(function(){
  var box=document.querySelector('[data-cab2046-countdown]');
  if(!box)return;
  var targetRaw=box.getAttribute('data-target');
  var target=new Date(targetRaw).getTime();
  if(!Number.isFinite(target))return;
  var start=new Date('2026-01-01T00:00:00-03:00').getTime();
  var daysEl=box.querySelector('[data-cab2046-days]');
  var hoursEl=box.querySelector('[data-cab2046-hours]');
  var minutesEl=box.querySelector('[data-cab2046-minutes]');
  var secondsEl=box.querySelector('[data-cab2046-seconds]');
  var progressEl=box.querySelector('[data-cab2046-progress]');
  var noteEl=box.querySelector('[data-cab2046-countdown-note]');
  function pad(n,len){return String(Math.max(0,n)).padStart(len||2,'0');}
  function update(){
    var now=Date.now();
    var diff=Math.max(0,target-now);
    var totalSeconds=Math.floor(diff/1000);
    var days=Math.floor(totalSeconds/86400);
    var hours=Math.floor((totalSeconds%86400)/3600);
    var minutes=Math.floor((totalSeconds%3600)/60);
    var seconds=totalSeconds%60;
    if(daysEl)daysEl.textContent=pad(days,4);
    if(hoursEl)hoursEl.textContent=pad(hours,2);
    if(minutesEl)minutesEl.textContent=pad(minutes,2);
    if(secondsEl)secondsEl.textContent=pad(seconds,2);
    if(progressEl){
      var span=Math.max(1,target-start);
      var pct=Math.min(100,Math.max(0,((now-start)/span)*100));
      progressEl.style.width=pct.toFixed(3)+'%';
    }
    if(diff<=0){
      box.classList.add('is-complete');
      if(noteEl)noteEl.textContent='Se alcanzó la fecha de referencia del proyecto: 11 de marzo de 2046 · 12:00';
    }
  }
  update();
  window.setInterval(update,1000);
})();
</script>
<script>
(function(){
  var root=document.documentElement, header=document.querySelector('.cab2046-header');
  function tick(){
    try{var now=new Date(),fmt=new Intl.DateTimeFormat('es-CL',{timeZone:'America/Santiago',hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:false});document.querySelectorAll('[data-cab2046-chile-time]').forEach(function(el){el.textContent=fmt.format(now);});}catch(e){}
  }
  function scrollState(){var max=Math.max(1,document.documentElement.scrollHeight-window.innerHeight),p=Math.min(1,Math.max(0,window.scrollY/max));root.style.setProperty('--cab2046-scroll',p);if(header)header.classList.toggle('is-scrolled',window.scrollY>16);}
  var reveal=[].slice.call(document.querySelectorAll('.cab2046-main > section, .cab2046-executive-briefing'));
  if('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches){reveal.forEach(function(el){el.classList.add('cab2046-reveal')});var io=new IntersectionObserver(function(entries){entries.forEach(function(e){if(e.isIntersecting){e.target.classList.add('is-visible');io.unobserve(e.target);}})},{threshold:.06});reveal.forEach(function(el){io.observe(el)});}else{reveal.forEach(function(el){el.classList.add('is-visible')});}
  tick();setInterval(tick,1000);scrollState();window.addEventListener('scroll',scrollState,{passive:true});window.addEventListener('resize',scrollState);
})();
</script>
<script>
(function(){
  var menu=document.getElementById('cab2046-megamenu');
  var openBtn=document.querySelector('[data-cab2046-menu-open]');
  if(!menu||!openBtn)return;
  var closeBtn=menu.querySelector('[data-cab2046-menu-close]');
  var lastFocus=null;
  function openMenu(){
    lastFocus=document.activeElement;
    menu.hidden=false;
    menu.setAttribute('aria-hidden','false');
    document.body.classList.add('cab2046-megamenu-open');
    openBtn.setAttribute('aria-expanded','true');
    requestAnimationFrame(function(){menu.classList.add('is-open');});
    setTimeout(function(){if(closeBtn)closeBtn.focus();},80);
  }
  function closeMenu(){
    menu.classList.remove('is-open');
    document.body.classList.remove('cab2046-megamenu-open');
    openBtn.setAttribute('aria-expanded','false');
    setTimeout(function(){menu.hidden=true;menu.setAttribute('aria-hidden','true');if(lastFocus)lastFocus.focus();},220);
  }
  openBtn.addEventListener('click',openMenu);
  if(closeBtn)closeBtn.addEventListener('click',closeMenu);
  menu.addEventListener('click',function(e){if(e.target===menu)closeMenu();});
  document.addEventListener('keydown',function(e){if(e.key==='Escape'&&!menu.hidden)closeMenu();});
})();
</script>
<?php wp_footer(); ?>
</body>
</html>
