<?php
/* Template Name: Gabinete 2046 · Sección */
if(!defined('ABSPATH')) exit;
$section='';
if(is_page()){
  $obj=get_queried_object();
  if($obj instanceof WP_Post) $section=$obj->post_name;
}
if($section==='') $section=damc_web_gabinete_2046_section_request_slug();
$sections=damc_web_gabinete_2046_sections();
if(!isset($sections[$section])){status_header(404);include get_404_template();exit;}
$base=damc_web_gabinete_2046_url();
$urls=array(
  'portada'=>$base,
  'presidente'=>damc_web_gabinete_2046_url('presidente'),
  'vicepresidente'=>damc_web_gabinete_2046_url('vicepresidente'),
  'gabinete'=>damc_web_gabinete_2046_url('gabinete'),
  'ministerios'=>damc_web_gabinete_2046_url('ministerios'),
  'prioridades'=>damc_web_gabinete_2046_url('prioridades'),
  'agenda-2046'=>damc_web_gabinete_2046_url('agenda-2046'),
);
$cabinet=array(
  array('name'=>'Juan','initial'=>'J','role'=>'Vicepresidente de la República y Ministro del Interior','ministries'=>array('Interior'),'tone'=>'blue'),
  array('name'=>'Feña','initial'=>'F','role'=>'Coordinación política y obras públicas','ministries'=>array('Secretaría General de la Presidencia','Secretaría General de Gobierno','Obras Públicas'),'tone'=>'cyan'),
  array('name'=>'Luis','initial'=>'L','role'=>'Área económica y social','ministries'=>array('Economía, Fomento y Turismo','Desarrollo Social y Familia','Trabajo y Previsión Social'),'tone'=>'violet'),
  array('name'=>'Milla','initial'=>'M','role'=>'Sectores productivos y energía','ministries'=>array('Agricultura','Minería','Energía'),'tone'=>'gold'),
  array('name'=>'Rodolfo','initial'=>'R','role'=>'Hacienda y sostenibilidad','ministries'=>array('Hacienda','Medio Ambiente'),'tone'=>'green'),
  array('name'=>'Benjamín','initial'=>'B','role'=>'Seguridad y justicia','ministries'=>array('Seguridad Pública','Justicia y Derechos Humanos'),'tone'=>'red'),
);
$all_ministries=array(); $owners=array(); $owner_roles=array();
foreach($cabinet as $member){
  foreach($member['ministries'] as $ministry){
    $all_ministries[]=$ministry; $owners[$ministry]=$member['name']; $owner_roles[$ministry]=$member['role'];
  }
}
$unique_ministries=array_values(array_unique($all_ministries)); sort($unique_ministries,SORT_NATURAL|SORT_FLAG_CASE);
$titles=array('presidente'=>'Dante · Presidente de la República','vicepresidente'=>'Vicepresidente de la República','gabinete'=>'Gabinete Presidencial','ministerios'=>'Ministerios','prioridades'=>'Prioridades','agenda-2046'=>'Agenda 2046–2050');
$descs=array(
  'presidente'=>'Dante figura como Presidente propuesto para el proyecto de gobierno 2046–2050, con la dirección del Ejecutivo y la coordinación general del gabinete.',
  'vicepresidente'=>'Juan figura como Vicepresidente propuesto y Ministro del Interior proyectado dentro del proyecto presidencial 2046–2050.',
  'gabinete'=>'Equipo presidencial, responsabilidades y distribución de las carteras consideradas para el período 2046–2050.',
  'ministerios'=>'Directorio de carteras, responsables y áreas de coordinación del Gabinete Presidencial 2046.',
  'prioridades'=>'Ejes estratégicos para organizar la gestión, la coordinación ministerial y el seguimiento del período 2046–2050.',
  'agenda-2046'=>'Hitos, actividades, reuniones y espacios preparados para la agenda presidencial del período 2046–2050.',
);
$section_no=array('presidente'=>'01','vicepresidente'=>'02','gabinete'=>'03','ministerios'=>'04','prioridades'=>'05','agenda-2046'=>'06');
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="theme-color" content="#061426">
<?php wp_head(); ?>
</head>
<body <?php body_class('cab2046-page cab2046-section-page cab2046-section-'.$section); ?>>
<?php wp_body_open(); ?>
<?php damc_web_render_gabinete_2046_header_banner(); damc_web_render_gabinete_2046_header($section); damc_web_render_gabinete_2046_desktop_menu($section); ?>
<div class="cab2046-contextbar">
  <div class="cab2046-container">
    <span><i aria-hidden="true"></i> Proyecto futuro 2046</span>
    <span>Chile</span><span>Período 2046–2050</span><a href="<?php echo esc_url($base); ?>">Portal presidencial</a>
  </div>
</div>
<div class="cab2046-execbar" role="region" aria-label="Estado del portal presidencial"><div class="cab2046-container">
  <span class="cab2046-exec-status"><i aria-hidden="true"></i><b><?php echo esc_html($titles[$section]); ?></b><small>Sección del proyecto</small></span>
  <span><b>Portal</b><small>Gabinete 2046</small></span>
  <span><b>Hora de Chile</b><small data-cab2046-chile-time>--:--:--</small></span>
  <span class="cab2046-exec-version"><b>D.A.M.C</b><small>Presidential Interface · <?php echo esc_html(damc_web_theme_version()); ?></small></span>
</div></div>
<main class="cab2046-main" id="cab2046-content">
  <section class="cab2046-subhero cab2046-subhero-pro">
    <div class="cab2046-container cab2046-subhero-grid">
      <div>
        <nav class="cab2046-breadcrumb" aria-label="Ruta"><a href="<?php echo esc_url($base); ?>">Gabinete Presidencial 2046</a><span>›</span><strong><?php echo esc_html($titles[$section]); ?></strong></nav>
        <span class="cab2046-eyebrow"><i aria-hidden="true"></i> PRESIDENCIA · 2046</span>
        <h1 data-damc-animate="heading"><?php echo esc_html($titles[$section]); ?></h1>
        <p><?php echo esc_html($descs[$section]); ?></p>
      </div>
      <aside class="cab2046-subhero-mark" aria-hidden="true"><small>SECCIÓN</small><strong><?php echo esc_html($section_no[$section]); ?></strong><span>2046</span></aside>
    </div>
  </section>

<?php if($section==='presidente'): ?>
  <section class="cab2046-president-section cab2046-content-pro">
    <div class="cab2046-container">
      <div class="cab2046-president-layout">
        <article class="cab2046-president-card cab2046-president-card-pro" data-damc-animate="panel">
          <div class="cab2046-president-seal" aria-hidden="true"><span>P</span><small>2046</small></div>
          <div class="cab2046-president-copy" data-damc-animate="panel">
            <span class="cab2046-kicker">Presidencia de la República</span>
            <h2 data-damc-animate="heading">Dante</h2>
            <p><strong>Presidente de la República.</strong> Dante encabezaría el Ejecutivo en este escenario de organización presidencial 2046 y coordina la Presidencia con la Vicepresidencia, el Gabinete y las distintas carteras ministeriales.</p>
            <div class="cab2046-president-meta">
              <span><small>Presidente</small><strong>Dante</strong></span>
              <span><small>Período</small><strong>2046–2050</strong></span>
              <span><small>Gabinete</small><strong><?php echo esc_html(count($cabinet)); ?> integrantes</strong></span>
              <span><small>Carteras</small><strong><?php echo esc_html(count($unique_ministries)); ?> ministerios</strong></span>
            </div>
          </div>
        </article>
        <aside class="cab2046-president-side cab2046-side-pro">
          <span class="cab2046-president-side-label">PRESIDENCIA · 2046</span><strong>Dante</strong>
          <p>Presidente de la República · Centro de dirección, coordinación y seguimiento del proyecto presidencial.</p>
          <div class="cab2046-side-links"><a href="<?php echo esc_url($urls['vicepresidente']); ?>">Vicepresidente <span>→</span></a><a href="<?php echo esc_url($urls['gabinete']); ?>">Gabinete <span>→</span></a><a href="<?php echo esc_url($urls['agenda-2046']); ?>">Agenda 2046–2050 <span>→</span></a></div>
        </aside>
      </div>
      <header class="cab2046-block-head"><div><span class="cab2046-kicker">Funciones institucionales</span><h2 data-damc-animate="heading">Áreas de conducción</h2></div><p>Una vista organizada de las principales funciones asociadas a la Presidencia dentro del proyecto 2046.</p></header>
      <div class="cab2046-president-info-grid">
        <article><span>01</span><h3>Dirección del Ejecutivo</h3><p>Conducción política general y coordinación del funcionamiento del Gobierno.</p></article>
        <article><span>02</span><h3>Gabinete presidencial</h3><p>Coordinación de ministros, carteras y prioridades estratégicas del período.</p></article>
        <article><span>03</span><h3>Agenda presidencial</h3><p>Organización de actividades, reuniones, anuncios y seguimiento de compromisos.</p></article>
        <article><span>04</span><h3>Coordinación institucional</h3><p>Relación entre Presidencia, Vicepresidencia y ministerios del proyecto 2046.</p></article>
      </div>
    </div>
  </section>
<?php elseif($section==='vicepresidente'): ?>
  <section class="cab2046-president-section cab2046-vicepresident-section cab2046-content-pro">
    <div class="cab2046-container">
      <div class="cab2046-president-layout">
        <article class="cab2046-president-card cab2046-vicepresident-card cab2046-president-card-pro" data-damc-animate="panel">
          <div class="cab2046-president-seal cab2046-vicepresident-seal" aria-hidden="true"><span>V</span><small>2046</small></div>
          <div class="cab2046-president-copy" data-damc-animate="panel">
            <span class="cab2046-kicker">Vicepresidencia de la República</span>
            <h2 data-damc-animate="heading">Juan</h2>
            <p><strong>Vicepresidente de la República y Ministro del Interior.</strong> Juan desempeñaría funciones de coordinación estratégica previstas en la propuesta, junto con la responsabilidad proyectada de Interior.</p>
            <div class="cab2046-president-meta">
              <span><small>Vicepresidente</small><strong>Juan</strong></span>
              <span><small>Cartera</small><strong>Interior</strong></span>
              <span><small>Período</small><strong>2046–2050</strong></span>
            </div>
          </div>
        </article>
        <aside class="cab2046-president-side cab2046-vicepresident-side cab2046-side-pro">
          <span class="cab2046-president-side-label">VICEPRESIDENCIA · 2046</span><strong>Juan</strong>
          <p>Coordinación directa con la Presidencia y conducción de la cartera de Interior.</p>
          <div class="cab2046-side-links"><a href="<?php echo esc_url($urls['presidente']); ?>">Presidente <span>→</span></a><a href="<?php echo esc_url(damc_web_gabinete_2046_ministry_url('Interior')); ?>">Ministerio del Interior <span>→</span></a><a href="<?php echo esc_url($urls['gabinete']); ?>">Gabinete <span>→</span></a></div>
        </aside>
      </div>
      <header class="cab2046-block-head"><div><span class="cab2046-kicker">Doble responsabilidad</span><h2 data-damc-animate="heading">Vicepresidencia e Interior</h2></div><p>La ficha integra ambas responsabilidades de Juan dentro de la estructura presidencial 2046.</p></header>
      <div class="cab2046-president-info-grid">
        <article><span>01</span><h3>Apoyo a la Presidencia</h3><p>Coordinación permanente con la Presidencia en prioridades y conducción general.</p></article>
        <article><span>02</span><h3>Ministerio del Interior</h3><p>Titularidad simultánea de la cartera de Interior dentro del Gabinete Presidencial.</p></article>
        <article><span>03</span><h3>Coordinación estratégica</h3><p>Enlace entre la Presidencia y las áreas ministeriales prioritarias.</p></article>
        <article><span>04</span><h3>Continuidad ejecutiva</h3><p>Espacio preparado para las funciones de apoyo y continuidad definidas para 2046.</p></article>
      </div>
    </div>
  </section>
<?php elseif($section==='gabinete'): ?>
  <section class="cab2046-section cab2046-content-pro">
    <div class="cab2046-container">
      <div class="cab2046-summary-strip"><div><small>Integrantes</small><strong><?php echo esc_html(count($cabinet)); ?></strong></div><div><small>Carteras</small><strong><?php echo esc_html(count($unique_ministries)); ?></strong></div><div><small>Vicepresidencia</small><strong>Juan</strong></div><div><small>Período</small><strong>2046</strong></div></div>
      <header class="cab2046-block-head"><div><span class="cab2046-kicker">Equipo de gobierno</span><h2 data-damc-animate="heading">Integrantes del gabinete</h2></div><p>Cada ficha muestra el área principal de responsabilidad y los ministerios vinculados.</p></header>
      <div class="cab2046-cabinet-grid cab2046-cabinet-grid-pro">
      <?php foreach($cabinet as $idx=>$member): ?><article class="cab2046-member cab2046-tone-<?php echo esc_attr($member['tone']); ?>">
        <div class="cab2046-member-head"><?php $photo=damc_cab2046_ultra_portrait($member['name']); if($photo): ?><span class="cab2046-avatar cab2046-avatar-photo"><img src="<?php echo esc_url($photo); ?>" alt="Retrato de <?php echo esc_attr($member['name']); ?>" loading="lazy"></span><?php else: ?><span class="cab2046-avatar" aria-label="Sin fotografía disponible"><?php echo esc_html($member['initial']); ?></span><?php endif; ?><span class="cab2046-member-index"><?php echo esc_html(str_pad((string)($idx+1),2,'0',STR_PAD_LEFT)); ?></span></div>
        <span class="cab2046-member-label">GABINETE PRESIDENCIAL</span><h3><?php echo esc_html($member['name']); ?></h3><p><?php echo esc_html($member['role']); ?></p>
        <p class="cab-ultra-profile-link"><a href="<?php echo esc_url(add_query_arg('autoridad',sanitize_title($member['name']),damc_web_gabinete_2046_url('directorio'))); ?>">Biografía y perfil →</a></p><div class="cab2046-member-divider"></div>
        <ul class="cab2046-ministry-tags"><?php foreach($member['ministries'] as $ministry): ?><li><a href="<?php echo esc_url(damc_web_gabinete_2046_ministry_url($ministry)); ?>"><?php echo esc_html($ministry); ?> <span>→</span></a></li><?php endforeach; ?></ul>
      </article><?php endforeach; ?>
      </div>
    </div>
  </section>
<?php elseif($section==='ministerios'): ?>
  <section class="cab2046-institutional cab2046-content-pro"><div class="cab2046-container">
    <div class="cab2046-ins-grid cab2046-ins-grid-pro"><article><span class="cab2046-ins-index">DIRECTORIO</span><h3>Ministerios 2046</h3><p>Consulta cada cartera y abre su página individual.</p></article><article><strong><?php echo count($unique_ministries); ?></strong><h3>Ministerios</h3><p>Carteras incorporadas al gabinete presidencial.</p></article><article><strong><?php echo count($cabinet); ?></strong><h3>Integrantes</h3><p>Responsables asignados dentro del equipo presidencial.</p></article><article><strong>2046</strong><h3>Período</h3><p>Estructura preparada para el proyecto presidencial.</p></article></div>
    <div class="cab2046-directory-toolbar"><div><span class="cab2046-kicker">Directorio ministerial</span><h2 data-damc-animate="heading">Encuentra una cartera</h2></div><div class="cab2046-ins-search"><label class="screen-reader-text" for="cab2046-ministry-search">Encuentra un ministerio</label><div class="cab2046-ins-searchbox"><input id="cab2046-ministry-search" type="search" placeholder="Buscar, por ejemplo: Hacienda" autocomplete="off"><button type="button" tabindex="-1" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6.5" fill="none" stroke="currentColor" stroke-width="2"></circle><path d="m16 16 5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path></svg></button></div><small data-ministry-count role="status" aria-live="polite" aria-atomic="true"><?php echo esc_html(count($unique_ministries)); ?> resultados</small></div></div>
    <div class="cab2046-ministry-directory" id="cab2046-ministry-list">
      <?php foreach($unique_ministries as $idx=>$ministry): ?><a href="<?php echo esc_url(damc_web_gabinete_2046_ministry_url($ministry)); ?>" class="cab2046-ministry-directory-card" data-ministry-name="<?php echo esc_attr(strtolower($ministry)); ?>">
        <span class="cab2046-ministry-card-no"><?php echo esc_html(str_pad((string)($idx+1),2,'0',STR_PAD_LEFT)); ?></span><div><small>MINISTERIO</small><strong><?php echo esc_html($ministry); ?></strong><p><?php echo esc_html($owners[$ministry]??'Gabinete 2046'); ?> · <?php echo esc_html($owner_roles[$ministry]??'Responsable asignado'); ?></p></div><span class="cab2046-ministry-card-arrow">→</span>
      </a><?php endforeach; ?>
    </div>
    <div class="cab2046-no-results" hidden>No se encontraron ministerios con esa búsqueda.</div>
  </div></section>
<?php elseif($section==='prioridades'): ?>
  <section class="cab2046-section cab2046-content-pro"><div class="cab2046-container">
    <div class="cab2046-summary-strip"><div><small>Ejes</small><strong>04</strong></div><div><small>Enfoque</small><strong>Gobierno</strong></div><div><small>Seguimiento</small><strong>2046</strong></div><div><small>Coordinación</small><strong>Gabinete</strong></div></div>
    <header class="cab2046-block-head"><div><span class="cab2046-kicker">Líneas estratégicas</span><h2 data-damc-animate="heading">Prioridades de gestión</h2></div><p>Cuatro ejes para ordenar la coordinación del gabinete y las áreas ministeriales durante el período 2046–2050.</p></header>
    <div class="cab2046-priority-grid cab2046-priority-grid-pro">
      <article><span>01</span><small>COORDINACIÓN</small><h3>Gestión pública</h3><p>Articulación entre Presidencia, Vicepresidencia, ministerios y servicios del Estado.</p><div class="cab2046-priority-line"><i style="width:92%"></i></div></article>
      <article><span>02</span><small>INSTITUCIONES</small><h3>Seguridad y justicia</h3><p>Trabajo conjunto en seguridad pública, justicia y funcionamiento institucional.</p><div class="cab2046-priority-line"><i style="width:86%"></i></div></article>
      <article><span>03</span><small>DESARROLLO</small><h3>Economía y bienestar</h3><p>Hacienda, empleo, desarrollo social, productividad y crecimiento económico.</p><div class="cab2046-priority-line"><i style="width:80%"></i></div></article>
      <article><span>04</span><small>FUTURO</small><h3>Infraestructura y energía</h3><p>Obras públicas, agricultura, minería, energía y sostenibilidad ambiental.</p><div class="cab2046-priority-line"><i style="width:74%"></i></div></article>
    </div>
    <div class="cab2046-roadmap"><div><span class="cab2046-kicker">Ruta 2046</span><h2 data-damc-animate="heading">De la planificación a la gestión</h2><p>Este bloque queda preparado para incorporar metas, avances y documentos de seguimiento por cada prioridad.</p></div><ol><li><span>01</span><strong>Definir</strong><small>Prioridades y responsables</small></li><li><span>02</span><strong>Coordinar</strong><small>Ministerios y gabinete</small></li><li><span>03</span><strong>Ejecutar</strong><small>Agenda y acciones</small></li><li><span>04</span><strong>Evaluar</strong><small>Avances y resultados</small></li></ol></div>
  </div></section>
<?php else: ?>
  <section class="cab2046-section cab2046-agenda cab2046-agenda-pro cab2046-content-pro"><div class="cab2046-container">
    <div class="cab2046-agenda-intro"><div><span class="cab2046-kicker">Agenda presidencial</span><h2 data-damc-animate="heading">Agenda 2046–2050</h2><p>Un espacio preparado para organizar actividades, reuniones, anuncios y documentos desde el 11 de marzo de 2046 hasta el 11 de marzo de 2050.</p></div><aside><small>PERÍODO PRESIDENCIAL</small><strong>11 MAR</strong><span>2046 → 2050 · Chile</span></aside></div>
    <?php damc_cab2046_ultra_calendar(); ?>
    <p class="cab-ultra-note">Agenda de planificación: las fechas y actividades futuras son propuestas, no actos oficiales confirmados.</p>
    <div class="cab2046-agenda-timeline">
      <article><span class="cab2046-timeline-dot"></span><div><small>PREPARACIÓN</small><h3>Etapa previa</h3><p>Planificación del gabinete, distribución de carteras y definición de prioridades.</p></div><b>Antes de 2046</b></article>
      <article class="is-featured"><span class="cab2046-timeline-dot"></span><div><small>HITO PRINCIPAL</small><h3>11 de marzo de 2046</h3><p>Fecha de referencia configurada para el inicio del período presidencial dentro del proyecto.</p></div><b>2046</b></article>
      <article><span class="cab2046-timeline-dot"></span><div><small>AGENDA</small><h3>Actividades y reuniones</h3><p>Espacio preparado para incorporar eventos, reuniones de gabinete y anuncios.</p></div><b>Próximamente</b></article>
      <article><span class="cab2046-timeline-dot"></span><div><small>SEGUIMIENTO</small><h3>Comunicados y avances</h3><p>Publicación futura de documentos, novedades y seguimiento de las prioridades.</p></div><b>2046–2050</b></article>
      <article class="is-end"><span class="cab2046-timeline-dot"></span><div><small>TÉRMINO DEL PERÍODO</small><h3>11 de marzo de 2050</h3><p>Fecha definida para el cierre del período presidencial 2046–2050.</p></div><b>2050</b></article>
    </div>
    <div class="cab2046-agenda-actions"><a class="cab2046-btn cab2046-btn-primary" href="<?php echo esc_url($urls['prioridades']); ?>">Ver prioridades →</a><a class="cab2046-btn cab2046-btn-ghost" href="<?php echo esc_url($urls['gabinete']); ?>">Ver gabinete</a></div>
  </div></section>
<?php endif; ?>
</main>
<footer class="cab2046-footer cab2046-footer-pro"><div class="cab2046-container"><div class="cab2046-footer-brand"><span>46</span><div><strong>Gabinete Presidencial 2046</strong><small><?php echo esc_html($titles[$section]); ?> · D.A.M.C</small></div></div><nav aria-label="Navegación del pie"><a href="<?php echo esc_url($base); ?>">Portada</a><a href="<?php echo esc_url($urls['ministerios']); ?>">Ministerios</a><a href="<?php echo esc_url($urls['agenda-2046']); ?>">Agenda</a><a href="<?php echo esc_url(home_url('/')); ?>">D.A.M.C Web</a></nav></div></footer>
<?php if($section==='ministerios'): ?>
<script>
document.addEventListener('DOMContentLoaded',function(){
  var input=document.getElementById('cab2046-ministry-search');
  var cards=Array.prototype.slice.call(document.querySelectorAll('#cab2046-ministry-list .cab2046-ministry-directory-card'));
  var counter=document.querySelector('[data-ministry-count]');
  var empty=document.querySelector('.cab2046-no-results');
  if(!input)return;
  function normalize(value){
    var text=String(value||'').toLocaleLowerCase('es').trim();
    return typeof text.normalize==='function'?text.normalize('NFD').replace(/[\u0300-\u036f]/g,''):text;
  }
  function filterMinistries(){
    var query=normalize(input.value),visible=0;
    cards.forEach(function(card){
      var name=normalize(card.getAttribute('data-ministry-name')||card.textContent);
      var match=!query||name.indexOf(query)!==-1;
      card.hidden=!match;
      // Fijar display:none además de [hidden]: el CSS del tema usa display:grid.
      card.style.display=match?'':'none';
      if(match)visible++;
    });
    if(counter)counter.textContent=visible+' '+(visible===1?'resultado':'resultados');
    if(empty){empty.hidden=visible!==0;empty.style.display=visible?'none':'';}
  }
  input.addEventListener('input',filterMinistries);
  input.addEventListener('search',filterMinistries);
  filterMinistries();
});
</script><?php endif; ?>
<script>(function(){var r=document.documentElement,h=document.querySelector('.cab2046-header');function t(){try{var f=new Intl.DateTimeFormat('es-CL',{timeZone:'America/Santiago',hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:false});document.querySelectorAll('[data-cab2046-chile-time]').forEach(function(e){e.textContent=f.format(new Date())})}catch(e){}}function s(){var m=Math.max(1,document.documentElement.scrollHeight-innerHeight),p=Math.min(1,Math.max(0,scrollY/m));r.style.setProperty('--cab2046-scroll',p);if(h)h.classList.toggle('is-scrolled',scrollY>16)}var a=[].slice.call(document.querySelectorAll('.cab2046-main > section'));if('IntersectionObserver'in window&&!matchMedia('(prefers-reduced-motion: reduce)').matches){a.forEach(function(e){e.classList.add('cab2046-reveal')});var o=new IntersectionObserver(function(x){x.forEach(function(e){if(e.isIntersecting){e.target.classList.add('is-visible');o.unobserve(e.target)}})},{threshold:.06});a.forEach(function(e){o.observe(e)})}else{a.forEach(function(e){e.classList.add('is-visible')})}t();setInterval(t,1000);s();addEventListener('scroll',s,{passive:true});addEventListener('resize',s)})();</script>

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
</body></html>
