<?php
/** Gabinete 2046 · mejoras públicas v2.43.11. Sin alteraciones del administrador. */
if (!defined('ABSPATH')) exit;

function damc_cab2046_ultra_links(){
  return array(
    array('slug'=>'directorio','label'=>'Directorio de autoridades','tag'=>'EQUIPO','desc'=>'Perfiles, responsabilidades, fotografías autorizadas y biografías.'),
    array('slug'=>'programa-2046','label'=>'Programa 2046–2050','tag'=>'PROPUESTAS','desc'=>'Áreas de trabajo y líneas programáticas interactivas.'),
    array('slug'=>'agenda-2046','label'=>'Agenda presidencial','tag'=>'PLANIFICACIÓN','desc'=>'Calendario de hitos y actividades propuestas.'),
    array('slug'=>'galeria','label'=>'Galería presidencial','tag'=>'MULTIMEDIA','desc'=>'Fotografías reales compartidas por el proyecto.'),
    array('slug'=>'comunicados','label'=>'Comunicados','tag'=>'INFORMACIÓN','desc'=>'Publicaciones, anuncios y novedades del proyecto.'),
    array('slug'=>'investidura','label'=>'Ceremonia de investidura','tag'=>'2046','desc'=>'Presentación de la ceremonia futura como escenario previsto.'),
  );
}
function damc_cab2046_ultra_people(){
  return array(
    array('name'=>'Dante','role'=>'Presidente propuesto para el período 2046–2050','area'=>'Dirección y coordinación estratégica de la propuesta de gobierno','ministries'=>array(),'bio'=>'Presentación del proyecto presidencial 2046–2050, coordinación general del equipo y definición de las líneas programáticas. Los antecedentes biográficos personales podrán añadirse mediante una publicación de perfil.'),
    array('name'=>'Juan','role'=>'Vicepresidente propuesto y titular proyectado de Interior','area'=>'Coordinación institucional e Interior','ministries'=>array('Interior'),'bio'=>'Responsable proyectado del área de Interior y de la coordinación política del equipo. La Vicepresidencia descrita es parte de este proyecto futuro, no un cargo actualmente ejercido.'),
    array('name'=>'Feña','role'=>'Integrante propuesto del gabinete','area'=>'Relación institucional, comunicaciones e infraestructura','ministries'=>array('Secretaría General de la Presidencia','Secretaría General de Gobierno','Obras Públicas'),'bio'=>'Propuesta de coordinación legislativa, comunicaciones y obras públicas, con foco en el trabajo entre ministerios.'),
    array('name'=>'Luis','role'=>'Integrante propuesto del gabinete','area'=>'Economía, desarrollo social y trabajo','ministries'=>array('Economía, Fomento y Turismo','Desarrollo Social y Familia','Trabajo y Previsión Social'),'bio'=>'Áreas propuestas: productividad, empleo, desarrollo social y políticas de bienestar.'),
    array('name'=>'Milla','role'=>'Integrante propuesto del gabinete','area'=>'Agricultura, minería y energía','ministries'=>array('Agricultura','Minería','Energía'),'bio'=>'Áreas propuestas: sectores productivos, desarrollo rural, minería y transición energética.'),
    array('name'=>'Rodolfo','role'=>'Integrante propuesto del gabinete','area'=>'Hacienda y medio ambiente','ministries'=>array('Hacienda','Medio Ambiente'),'bio'=>'Áreas propuestas: orden fiscal, presupuestos, sostenibilidad y protección ambiental.'),
    array('name'=>'Benjamín','role'=>'Integrante propuesto del gabinete','area'=>'Seguridad y justicia','ministries'=>array('Seguridad Pública','Justicia y Derechos Humanos'),'bio'=>'Áreas propuestas: políticas de seguridad pública, justicia, garantías y coordinación institucional.'),
  );
}
function damc_cab2046_ultra_profile_post($name){
  $name=sanitize_title($name);
  $post=get_page_by_path($name,OBJECT,'post');
  if($post instanceof WP_Post && $post->post_status==='publish' && has_category('gabinete-2046-perfiles',$post)) return $post;
  return null;
}
function damc_cab2046_ultra_portrait($name){
  $post=damc_cab2046_ultra_profile_post($name);
  if($post && has_post_thumbnail($post->ID)) return (string)get_the_post_thumbnail_url($post->ID,'medium_large');
  return '';
}
function damc_cab2046_ultra_posts($slug,$limit=12){
  $cat=get_category_by_slug('gabinete-2046-'.$slug);
  if(!$cat) return array();
  return get_posts(array('category'=>$cat->term_id,'post_status'=>'publish','posts_per_page'=>$limit,'orderby'=>'date','order'=>'DESC','suppress_filters'=>false));
}
function damc_cab2046_ultra_profile_card($person){
  $name=$person['name']; $photo=damc_cab2046_ultra_portrait($name);
  $url=add_query_arg('autoridad',sanitize_title($name),damc_web_gabinete_2046_url('directorio'));
  ?>
  <article class="cab-ultra-person" data-cab-ultra-person="<?php echo esc_attr(remove_accents(strtolower($name.' '.$person['area']))); ?>">
    <a class="cab-ultra-person-media" href="<?php echo esc_url($url); ?>" aria-label="Ver perfil de <?php echo esc_attr($name); ?>">
      <?php if($photo): ?><img src="<?php echo esc_url($photo); ?>" alt="Fotografía de <?php echo esc_attr($name); ?>" loading="lazy">
      <?php else: ?><span class="cab-ultra-fallback" aria-label="Retrato aún no publicado"><?php echo esc_html(substr($name,0,1)); ?></span><?php endif; ?>
    </a>
    <div class="cab-ultra-person-body"><small>PERFIL PROPUESTO · 2046</small><h3><?php echo esc_html($name); ?></h3><p><?php echo esc_html($person['role']); ?></p><div class="cab-ultra-chips"><?php foreach($person['ministries'] as $min): ?><span><?php echo esc_html($min); ?></span><?php endforeach; ?></div><a href="<?php echo esc_url($url); ?>">Biografía y funciones <span aria-hidden="true">→</span></a></div>
  </article><?php
}
function damc_cab2046_ultra_program(){
  return array(
    array('id'=>'gestion','title'=>'Modernización del Estado','lead'=>'Propuestas para servicios públicos, transparencia y coordinación institucional.','items'=>array('Simplificar trámites y mejorar la atención ciudadana.','Evaluar herramientas digitales para servicios y gestión.','Fortalecer mecanismos de rendición de cuentas.')),
    array('id'=>'seguridad','title'=>'Seguridad y justicia','lead'=>'Enfoques preliminares sobre prevención, convivencia y acceso a la justicia.','items'=>array('Coordinación territorial para la prevención.','Evaluación de programas con enfoque de derechos.','Mejoras de gestión y acceso a los servicios de justicia.')),
    array('id'=>'economia','title'=>'Economía y trabajo','lead'=>'Ideas iniciales sobre empleo, emprendimiento y responsabilidad fiscal.','items'=>array('Estudiar medidas de apoyo a emprendedores.','Evaluar formación para el empleo y el trabajo.','Planificación presupuestaria con criterios de transparencia.')),
    array('id'=>'social','title'=>'Desarrollo social y bienestar','lead'=>'Propuestas para fortalecer la coordinación de políticas sociales.','items'=>array('Revisar acceso y calidad de servicios sociales.','Impulsar coordinación entre programas de apoyo a familias.','Diseñar metas e indicadores verificables.')),
    array('id'=>'infraestructura','title'=>'Infraestructura y territorio','lead'=>'Conectividad, obras públicas y desarrollo local como ejes de análisis.','items'=>array('Priorizar evaluación técnica de infraestructura pública.','Revisar conectividad regional y necesidades rurales.','Publicar seguimiento público de avances cuando corresponda.')),
    array('id'=>'ambiente','title'=>'Energía y medio ambiente','lead'=>'Propuestas de sostenibilidad y planificación energética a largo plazo.','items'=>array('Evaluar transición energética y seguridad de suministro.','Fomentar criterios ambientales en proyectos futuros.','Impulsar coordinación con comunidades y territorios.')),
  );
}
function damc_cab2046_ultra_calendar(){
  // Eventos publicados con categoría gabinete-2046-agenda y campo personalizado fecha_actividad (AAAA-MM-DD).
  $entries=array();
  foreach(damc_cab2046_ultra_posts('agenda',40) as $post){
    $date=(string)get_post_meta($post->ID,'fecha_actividad',true);
    if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date)) continue;
    $parsed=DateTimeImmutable::createFromFormat('!Y-m-d',$date,new DateTimeZone('America/Santiago'));
    if(!$parsed || $parsed->format('Y-m-d')!==$date) continue;
    $entries[]=array('date'=>$date,'title'=>$post->post_title,'url'=>get_permalink($post->ID),'label'=>'ACTIVIDAD PUBLICADA');
  }
  $entries[]=array('date'=>'2046-03-11','title'=>'Fecha de referencia para posible investidura','url'=>damc_web_gabinete_2046_url('investidura'),'label'=>'HITO PROYECTADO');
  usort($entries,function($a,$b){return strcmp($a['date'],$b['date']);});
  $json=wp_json_encode($entries,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT);
  ?>
  <section class="cab-ultra-cal-wrap" aria-labelledby="cab-ultra-cal-head" data-cab-calendar data-events="<?php echo esc_attr($json); ?>">
    <div class="cab-ultra-cal-head"><div><span class="cab-ultra-overline">CALENDARIO INTERACTIVO</span><h2 id="cab-ultra-cal-head">Agenda de planificación</h2><p>Explora meses y fechas del proyecto. Las actividades publicadas deben contener la fecha en el campo personalizado <code>fecha_actividad</code>.</p></div><div class="cab-ultra-cal-actions"><button type="button" data-cab-month-prev aria-label="Mes anterior">←</button><strong data-cab-month-label>Marzo 2046</strong><button type="button" data-cab-month-next aria-label="Mes siguiente">→</button></div></div>
    <div class="cab-ultra-calendar" role="group" aria-label="Calendario del proyecto 2046"><div class="cab-ultra-calendar-weekdays"><span>Lun</span><span>Mar</span><span>Mié</span><span>Jue</span><span>Vie</span><span>Sáb</span><span>Dom</span></div><div class="cab-ultra-calendar-days" data-cab-calendar-days></div></div>
    <div class="cab-ultra-event-list" data-cab-calendar-events aria-live="polite"></div>
  </section><?php
}
function damc_cab2046_ultra_ministry_panels($data){
  $proposals=array(
    'Interior'=>array('Coordinación entre áreas institucionales.','Evaluación de gestión territorial.','Planificación de mecanismos de atención ciudadana.'),
    'Agricultura'=>array('Estudio de apoyo al desarrollo rural.','Evaluación de acceso a mercados agroalimentarios.','Promoción de prácticas agrícolas sostenibles.'),
    'Hacienda'=>array('Planificación presupuestaria transparente.','Evaluación de sostenibilidad fiscal.','Proyección y seguimiento de prioridades de gasto.'),
    'Seguridad Pública'=>array('Prevención basada en evidencias.','Coordinación de respuestas territoriales.','Evaluación de programas comunitarios.'),
  );
  $fallback=array('Diagnóstico de desafíos del área.','Propuesta de líneas de trabajo y coordinación.','Diseño de indicadores para evaluar resultados.');
  $items=$proposals[$data['short']]??$fallback;
  ?>
  <section class="cab-ultra-ministry-extra" aria-labelledby="cab-min-extra-title"><header class="cab-ultra-section-head"><span>FICHA DE CARTERA · PROYECTO 2046</span><h2 id="cab-min-extra-title">Funciones y proyectos propuestos</h2><p>Ideas preliminares sujetas a evaluación y desarrollo; no corresponden a decisiones de gobierno vigentes.</p></header>
    <div class="cab-ultra-ministry-cards"><article><small>RESPONSABLE PROPUESTO</small><h3><?php echo esc_html($data['owner']); ?></h3><p><?php echo esc_html($data['owner_role']??$data['area']); ?></p><a href="<?php echo esc_url(add_query_arg('autoridad',sanitize_title($data['owner']),damc_web_gabinete_2046_url('directorio'))); ?>">Ver perfil →</a></article><article><small>FUNCIONES DEL ÁREA</small><h3><?php echo esc_html($data['short']); ?></h3><p><?php echo esc_html($data['area']); ?></p></article><article class="cab-ultra-ministry-projects"><small>AGENDA PRELIMINAR</small><h3>Proyectos en estudio</h3><ol><?php foreach($items as $item): ?><li><?php echo esc_html($item); ?></li><?php endforeach; ?></ol></article></div>
    <div class="cab-ultra-ministry-links"><a href="<?php echo esc_url(damc_web_gabinete_2046_url('programa-2046')); ?>">Programa completo ↗</a><a href="<?php echo esc_url(damc_web_gabinete_2046_url('agenda-2046')); ?>">Agenda ↗</a></div>
  </section><?php
}
function damc_cab2046_ultra_assets(){
  $path=damc_web_gabinete_2046_request_path();
  if($path!=='gabinete-presidencial-2046' && strpos($path,'gabinete-presidencial-2046/')!==0) return;
  $css='/assets/css/gabinete-ultra-24311.css'; $js='/assets/js/gabinete-ultra-24311.js';
  $root=get_template_directory(); $url=get_template_directory_uri();
  wp_enqueue_style('damc-cab2046-ultra', $url.$css,array('damc-web-style'),filemtime($root.$css));
  wp_enqueue_script('damc-cab2046-ultra',$url.$js,array(),filemtime($root.$js),true);
}
add_action('wp_enqueue_scripts','damc_cab2046_ultra_assets',99);
