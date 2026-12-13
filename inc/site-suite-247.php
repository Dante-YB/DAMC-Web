<?php
/** D.A.M.C Web 2.42.7 — Herramientas operativas del sitio. */
if (!defined('ABSPATH')) exit;

function damc_247_menu_links(){
  return array(
    'home'=>array('Inicio','Home'), 'live'=>array('En Vivo','Live'),
    'news'=>array('Novedades','News'), 'press'=>array('Sala de prensa','Press room'),
    'contact'=>array('Contacto','Contact'), 'support'=>array('Soporte','Support'),
    'status'=>array('Estado del sitio','Site status'), 'account'=>array('Mi cuenta','Account'),
    'search'=>array('Buscar','Search')
  );
}
function damc_247_menu_url($key,$en=false){
  switch($key){
    case 'home': return $en?damc_web_en_url():home_url('/');
    case 'live': return $en?damc_web_en_url('live'):damc_web_page_url('en-vivo');
    case 'news': return damc_web_discovery_url('news',$en);
    case 'press': return damc_web_press_url($en);
    case 'contact': return $en?damc_web_en_url('contact'):damc_web_page_url('contacto');
    case 'support': return $en?damc_web_en_url('support'):damc_web_page_url('reportar-error');
    case 'status': return $en?damc_web_en_url('status'):damc_web_page_url('estado-del-sitio');
    case 'account': return $en?damc_web_en_url('account'):damc_web_page_url('centro-de-cuenta');
    case 'search': return damc_web_discovery_url('search',$en);
  }
  return home_url('/');
}
function damc_247_icon_choices(){
  return array('arrow'=>'↗','home'=>'⌂','live'=>'●','news'=>'▤','mail'=>'✉','tv'=>'▶','search'=>'⌕','status'=>'◉','star'=>'★','help'=>'?');
}
function damc_247_menu_config(){
  $saved=get_option('damc_247_smart_menu',array());
  $allowed=array_keys(damc_247_menu_links());
  $order=is_array($saved)&&isset($saved['items'])&&is_array($saved['items'])?$saved['items']:array('home','live','news','press','status','contact');
  $order=array_values(array_unique(array_intersect($order,$allowed)));
  return array('enabled'=>!is_array($saved)||!array_key_exists('enabled',$saved)?true:!empty($saved['enabled']), 'items'=>$order, 'icons'=>isset($saved['icons'])&&is_array($saved['icons'])?$saved['icons']:array());
}
function damc_247_render_smart_menu($en=false,$mobile=false){
  $cfg=damc_247_menu_config();if(!$cfg['enabled']||!$cfg['items'])return;
  $labels=damc_247_menu_links();
  echo '<div class="damc-247-smart-menu'.($mobile?' is-mobile':' is-desktop').'" role="group" aria-label="'.esc_attr($en?'Quick links':'Accesos rápidos').'">';
  echo '<span class="damc-247-smart-title">'.esc_html($en?'QUICK ACCESS':'ACCESOS RÁPIDOS').'</span><div class="damc-247-smart-links">';
  foreach($cfg['items'] as $key){
    if(!isset($labels[$key]))continue;
    $icons=damc_247_icon_choices();$choice=(string)($cfg['icons'][$key]??'arrow');$glyph=$icons[$choice]??'↗';
    echo '<a href="'.esc_url(damc_247_menu_url($key,$en)).'"><span class="damc-247-smart-icon" aria-hidden="true">'.esc_html($glyph).'</span><span>'.esc_html($labels[$key][$en?1:0]).'</span><span aria-hidden="true">↗</span></a>';
  }
  echo '</div></div>';
}

/** Monitor: WP-Cron, depende del tráfico o de cron del hosting. */
function damc_247_monitor_interval($schedules){
  $schedules['damc_247_quarter']=array('interval'=>900,'display'=>'Cada 15 minutos (D.A.M.C)');
  return $schedules;
}
add_filter('cron_schedules','damc_247_monitor_interval');
function damc_247_monitor_schedule(){
  if(!wp_next_scheduled('damc_247_monitor_tick'))wp_schedule_event(time()+300,'damc_247_quarter','damc_247_monitor_tick');
}
add_action('init','damc_247_monitor_schedule',25);
add_action('rest_api_init',function(){
  register_rest_route('damc/v1','/monitor-ping',array('methods'=>'GET','permission_callback'=>'__return_true','callback'=>function(){
    return rest_ensure_response(array('site'=>'damc-web','ok'=>true,'timestamp'=>time()));
  }));
});
function damc_247_monitor_check(){
  if(get_transient('damc_247_monitor_lock'))return;
  set_transient('damc_247_monitor_lock',1,80);
  $started=microtime(true);
  $response=wp_remote_get(rest_url('damc/v1/monitor-ping'),array('timeout'=>9,'redirection'=>2,'headers'=>array('Accept'=>'application/json'),'user-agent'=>'DAMC-Web-Monitor/2.42.7'));
  $ms=(int)round((microtime(true)-$started)*1000);
  $code=is_wp_error($response)?0:(int)wp_remote_retrieve_response_code($response);
  $body=is_wp_error($response)?null:json_decode((string)wp_remote_retrieve_body($response),true);
  $ok=$code===200&&is_array($body)&&!empty($body['ok'])&&($body['site']??'')==='damc-web';
  $reason=is_wp_error($response)?$response->get_error_message():($ok?'Comprobación correcta':'Respuesta no válida (HTTP '.$code.')');
  $entry=array('time'=>time(),'ok'=>$ok,'code'=>$code,'ms'=>$ms,'message'=>sanitize_text_field($reason));
  $log=get_option('damc_247_monitor_log',array());if(!is_array($log))$log=array();
  array_unshift($log,$entry);update_option('damc_247_monitor_log',array_slice($log,0,96),false);
  delete_transient('damc_247_monitor_lock');
}
add_action('damc_247_monitor_tick','damc_247_monitor_check');

/** Mantenimiento programado en la zona horaria configurada en WordPress. */
function damc_247_maint_config(){
  $c=get_option('damc_247_maintenance',array());
  return is_array($c)?wp_parse_args($c,array('enabled'=>false,'start'=>'','end'=>'')):array('enabled'=>false,'start'=>'','end'=>'');
}
function damc_247_maint_timestamp($value){
  if(!is_string($value)||!preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/',$value))return false;
  $d=DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$value,wp_timezone());
  $e=DateTimeImmutable::getLastErrors();
  if(!$d||($e!==false&&($e['error_count']||$e['warning_count'])))return false;
  return $d->format('Y-m-d\TH:i')===$value?$d->getTimestamp():false;
}
function damc_247_maint_apply(){
  $c=damc_247_maint_config();$now=time();
  $start=damc_247_maint_timestamp($c['start']);$end=damc_247_maint_timestamp($c['end']);
  $valid=!empty($c['enabled'])&&$start!==false&&$end!==false&&$end>$start;
  $owned=get_option('damc_247_maint_owned',false);
  $in_window=$valid&&$now>=$start&&$now<$end;
  if($in_window&&!$owned){
    $prev=(string)get_option('damc_site_status','operational');
    if($prev==='maintenance')return; // Respeta el mantenimiento manual.
    update_option('damc_247_maint_previous',$prev,false);
    update_option('damc_247_maint_owned','1',false);
    update_option('damc_site_status','maintenance',false);
  } elseif(!$in_window&&$owned){
    if(get_option('damc_site_status','operational')==='maintenance'){
      $prev=(string)get_option('damc_247_maint_previous','operational');
      if($prev==='maintenance'||!in_array($prev,array('operational','minor','degraded','partial','down'),true))$prev='operational';
      update_option('damc_site_status',$prev,false);
    }
    delete_option('damc_247_maint_owned');delete_option('damc_247_maint_previous');
  }
}
add_action('init','damc_247_maint_apply',0);
add_action('damc_247_maint_boundary','damc_247_maint_apply');
function damc_247_maint_reschedule(){
  wp_clear_scheduled_hook('damc_247_maint_boundary');
  $c=damc_247_maint_config();if(empty($c['enabled']))return;
  foreach(array('start','end') as $k){
    $time=damc_247_maint_timestamp($c[$k]);
    if($time!==false&&$time>time())wp_schedule_single_event($time,'damc_247_maint_boundary');
  }
}

/** Historial real de versiones observadas en este WordPress (no inventa instalaciones previas). */
function damc_247_record_version(){
  $version=function_exists('damc_web_theme_version')?damc_web_theme_version():(string)wp_get_theme()->get('Version');
  $last=(string)get_option('damc_247_last_version','');
  if($last===$version)return;
  $history=get_option('damc_247_version_history',array());if(!is_array($history))$history=array();
  array_unshift($history,array('version'=>$version,'previous'=>$last,'time'=>time()));
  update_option('damc_247_version_history',array_slice($history,0,40),false);
  update_option('damc_247_last_version',$version,false);
}
add_action('admin_init','damc_247_record_version',40);

/** Acciones administrativas protegidas por capacidad, nonce y validación. */
function damc_247_save_redirect($page,$notice='saved'){
  wp_safe_redirect(add_query_arg('damc_notice',$notice,admin_url('admin.php?page='.$page)));exit;
}
function damc_247_menu_save(){
  if(!current_user_can('manage_options'))wp_die('Permisos insuficientes.',403);
  check_admin_referer('damc_247_menu_save');
  $keys=array_keys(damc_247_menu_links());
  $items=isset($_POST['items'])&&is_array($_POST['items'])?array_map('sanitize_key',wp_unslash($_POST['items'])):array();
  $items=array_slice(array_values(array_unique(array_intersect($items,$keys))),0,8);
  $raw_icons=isset($_POST['icons'])&&is_array($_POST['icons'])?wp_unslash($_POST['icons']):array();
  $icons=array();$choices=damc_247_icon_choices();
  foreach($keys as $key){
    $icon=isset($raw_icons[$key])?sanitize_key($raw_icons[$key]):'arrow';
    $icons[$key]=isset($choices[$icon])?$icon:'arrow';
  }
  $order_raw=isset($_POST['order'])&&is_array($_POST['order'])?wp_unslash($_POST['order']):array();
  $pos=array();foreach($keys as $key)$pos[$key]=isset($order_raw[$key])?max(1,min(10,absint($order_raw[$key]))):10;
  usort($items,function($a,$b)use($pos,$keys){return ($pos[$a]<=>$pos[$b])?: (array_search($a,$keys,true)<=>array_search($b,$keys,true));});
  update_option('damc_247_smart_menu',array('enabled'=>isset($_POST['enabled']),'items'=>$items,'icons'=>$icons),false);
  damc_247_save_redirect('damc-247-menu');
}
add_action('admin_post_damc_247_menu_save','damc_247_menu_save');
function damc_247_maint_save(){
  if(!current_user_can('manage_options'))wp_die('Permisos insuficientes.',403);
  check_admin_referer('damc_247_maint_save');
  $start=isset($_POST['start'])?sanitize_text_field(wp_unslash($_POST['start'])):'';
  $end=isset($_POST['end'])?sanitize_text_field(wp_unslash($_POST['end'])):'';
  $enabled=isset($_POST['enabled']);
  if($enabled&&($s=damc_247_maint_timestamp($start))!==false&&($e=damc_247_maint_timestamp($end))!==false&&$e>$s){
    update_option('damc_247_maintenance',array('enabled'=>true,'start'=>$start,'end'=>$end),false);
  }elseif($enabled){damc_247_save_redirect('damc-247-maintenance','invalid');}
  else{update_option('damc_247_maintenance',array('enabled'=>false,'start'=>$start,'end'=>$end),false);}
  damc_247_maint_reschedule();damc_247_maint_apply();
  damc_247_save_redirect('damc-247-maintenance');
}
add_action('admin_post_damc_247_maint_save','damc_247_maint_save');
function damc_247_monitor_manual(){
  if(!current_user_can('manage_options'))wp_die('Permisos insuficientes.',403);
  check_admin_referer('damc_247_monitor_manual');
  damc_247_monitor_check();damc_247_save_redirect('damc-247-monitor');
}
add_action('admin_post_damc_247_monitor_manual','damc_247_monitor_manual');

function damc_247_menu_admin(){
  $pages=array(
    array('Monitor del sitio','Monitor 24/7','damc-247-monitor','damc_247_monitor_page'),
    array('Menú inteligente Pro','Menú inteligente','damc-247-menu','damc_247_menu_page'),
    array('Mantenimiento programado','Mantenimiento programado','damc-247-maintenance','damc_247_maint_page'),
    array('Historial de versiones','Versiones','damc-247-versions','damc_247_versions_page'),
    array('Centro de soporte Pro','Soporte Pro','damc-247-support','damc_247_support_page'),
    array('Constructor de páginas Pro','Constructor de páginas','damc-247-builder','damc_247_builder_page')
  );
  foreach($pages as $p)add_submenu_page('damc-web-settings',$p[0],$p[1],'manage_options',$p[2],$p[3]);
}
add_action('admin_menu','damc_247_menu_admin',55);
function damc_247_admin_assets(){
  $page=isset($_GET['page'])?sanitize_key(wp_unslash($_GET['page'])):'';
  if(strpos($page,'damc-247-')!==0)return;
  wp_enqueue_style('damc-247-admin',get_template_directory_uri().'/assets/css/site-247-admin.css',array(),damc_web_theme_version());
}
add_action('admin_enqueue_scripts','damc_247_admin_assets',50);
function damc_247_admin_header($title,$desc){
  echo '<div class="wrap damc-247-panel"><div class="damc-247-intro"><p class="damc-247-overline">D.A.M.C WEB · 2.42.7</p><h1>'.esc_html($title).'</h1><p>'.esc_html($desc).'</p></div>';
  if(isset($_GET['damc_notice'])){
    $value=sanitize_key(wp_unslash($_GET['damc_notice']));
    echo '<div class="notice '.($value==='invalid'?'notice-error':'notice-success').' is-dismissible"><p>'.esc_html($value==='invalid'?'Revisa las fechas: el término debe ser posterior al inicio.':'Cambios guardados.').'</p></div>';
  }
}
function damc_247_admin_end(){echo '</div>';}
function damc_247_monitor_page(){
  damc_247_admin_header('Monitor del sitio 24/7','Comprobación HTTP de la API del propio sitio cada 15 minutos mediante WP-Cron. Si no hay visitas o el cron está deshabilitado, la ejecución puede retrasarse.');
  $log=get_option('damc_247_monitor_log',array());if(!is_array($log))$log=array();
  $last=$log[0]??null;
  echo '<div class="damc-247-grid"><div class="damc-247-card"><small>Última comprobación</small><strong>'.esc_html($last?(wp_date('d/m/Y H:i:s',$last['time'])):'Aún sin datos').'</strong></div><div class="damc-247-card"><small>Estado HTTP</small><strong>'.esc_html($last?($last['ok']?'En línea':'Sin respuesta'):'Pendiente').'</strong></div><div class="damc-247-card"><small>Respuesta</small><strong>'.esc_html($last?(int)$last['ms'].' ms':'—').'</strong></div></div>';
  echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="damc_247_monitor_manual">';wp_nonce_field('damc_247_monitor_manual');submit_button('Comprobar ahora','','',false);echo '</form>';
  echo '<h2>Últimas comprobaciones</h2><table class="widefat striped"><thead><tr><th>Fecha (zona WordPress)</th><th>Resultado</th><th>HTTP</th><th>Tiempo</th><th>Detalle</th></tr></thead><tbody>';
  foreach(array_slice($log,0,60) as $r){echo '<tr><td>'.esc_html(wp_date('d/m/Y H:i:s',$r['time'])).'</td><td>'.esc_html($r['ok']?'Correcto':'Error').'</td><td>'.esc_html($r['code']).'</td><td>'.esc_html($r['ms'].' ms').'</td><td>'.esc_html($r['message']).'</td></tr>';}
  if(!$log)echo '<tr><td colspan="5">Todavía no hay comprobaciones.</td></tr>';
  echo '</tbody></table><p class="description">Para comprobaciones verdaderamente continuas, configura el cron del hosting o utiliza un monitor externo. No se envían alertas fuera del sitio.</p>';
  damc_247_admin_end();
}
function damc_247_menu_page(){
  damc_247_admin_header('Menú inteligente Pro','Selecciona hasta 8 accesos rápidos para el botón Menú / Secciones. Compatible con español e inglés; conserva los menús existentes.');
  $cfg=damc_247_menu_config();$labels=damc_247_menu_links();
  echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'" class="damc-247-card"><input type="hidden" name="action" value="damc_247_menu_save">';wp_nonce_field('damc_247_menu_save');
  echo '<p><label><input type="checkbox" name="enabled" value="1" '.checked($cfg['enabled'],true,false).'> Mostrar accesos rápidos en Menú / Secciones</label></p><div class="damc-247-options">';
  $icons=damc_247_icon_choices();
  foreach($labels as $key=>$label){
    echo '<div class="damc-247-option"><label><input type="checkbox" name="items[]" value="'.esc_attr($key).'" '.checked(in_array($key,$cfg['items'],true),true,false).'> '.esc_html($label[0].' / '.$label[1]).'</label>';
    $order=array_search($key,$cfg['items'],true);$order=$order===false?10:$order+1;
    echo '<div><label>Orden <input type="number" name="order['.esc_attr($key).']" value="'.esc_attr($order).'" min="1" max="10" style="width:64px"></label><label> Icono <select name="icons['.esc_attr($key).']">';
    $active=$cfg['icons'][$key]??'arrow';
    foreach($icons as $id=>$glyph)echo '<option value="'.esc_attr($id).'" '.selected($id,$active,false).'>'.esc_html($glyph.' — '.$id).'</option>';
    echo '</select></label></div></div>';
  }
  echo '</div><p class="description">Elige hasta ocho accesos, su orden y un icono para cada uno. No modifica los menús de WordPress ni crea enlaces externos.</p>';submit_button('Guardar accesos');echo '</form>';
  damc_247_admin_end();
}
function damc_247_maint_page(){
  damc_247_admin_header('Mantenimiento programado','Programa el inicio y término en la zona horaria configurada en Ajustes → Generales. No desactiva el acceso de administradores ni modifica el mantenimiento por sección.');
  $c=damc_247_maint_config();$owned=get_option('damc_247_maint_owned',false);
  echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'" class="damc-247-card"><input type="hidden" name="action" value="damc_247_maint_save">';wp_nonce_field('damc_247_maint_save');
  echo '<p><label><input type="checkbox" name="enabled" value="1" '.checked(!empty($c['enabled']),true,false).'> Activar programación</label></p>';
  echo '<div class="damc-247-grid"><label>Inicio<br><input type="datetime-local" name="start" value="'.esc_attr($c['start']).'"></label><label>Término<br><input type="datetime-local" name="end" value="'.esc_attr($c['end']).'"></label></div>';
  echo '<p><strong>Estado:</strong> '.esc_html($owned?'Mantenimiento programado activo':(!empty($c['enabled'])?'Programación guardada':'Programación desactivada')).'</p>';
  echo '<p class="description">Si ya existe mantenimiento manual, el programador no lo reemplaza. Al finalizar, solo restaura un estado que él mismo haya activado. El cron del servidor mejora la puntualidad.</p>';
  submit_button('Guardar programación');echo '</form>';
  damc_247_admin_end();
}
function damc_247_versions_page(){
  damc_247_admin_header('Historial de versiones','Registro de las versiones detectadas en esta instalación desde la activación de esta función. No inventa versiones instaladas anteriormente.');
  $history=get_option('damc_247_version_history',array());if(!is_array($history))$history=array();
  echo '<div class="damc-247-card"><h2>Versión actual: '.esc_html(damc_web_theme_version()).'</h2><p>Las novedades de las versiones empaquetadas están en el archivo README.txt del tema.</p></div>';
  echo '<table class="widefat striped"><thead><tr><th>Versión</th><th>Versión anterior observada</th><th>Detectada el</th></tr></thead><tbody>';
  foreach($history as $item){echo '<tr><td><strong>'.esc_html($item['version']).'</strong></td><td>'.esc_html($item['previous']?:'Primera versión detectada').'</td><td>'.esc_html(wp_date('d/m/Y H:i:s',$item['time'])).'</td></tr>';}
  if(!$history)echo '<tr><td colspan="3">No hay registros todavía.</td></tr>';echo '</tbody></table>';
  $readme=get_template_directory().'/README.txt';
  if(is_readable($readme)){
    $notes=file_get_contents($readme);
    if(is_string($notes)&&preg_match_all('/^.*\b2\.42\.(?:7|6|5|4|3)\b[^\r\n]*$/m',$notes,$lines)){
      echo '<div class="damc-247-card"><h2>Novedades incluidas en el paquete</h2><p>Notas publicadas en README.txt. No indican que estas versiones se hayan instalado aquí.</p><ul>';
      $unique=array();
      foreach(array_reverse($lines[0]) as $line){
        $label=trim(wp_strip_all_tags($line));
        if($label===''||in_array($label,$unique,true))continue;
        $unique[]=$label;
        echo '<li>'.esc_html($label).'</li>';
        if(count($unique)>=8)break;
      }
      echo '</ul></div>';
    }
  }
  damc_247_admin_end();
}

/** Centro de soporte: reutiliza mensajes y reportes reales. */
function damc_247_support_page(){
  damc_247_admin_header('Centro de soporte Pro','Gestiona reportes y mensajes en un mismo lugar. Las respuestas por correo utilizan la bandeja existente.');
  $report_counts=wp_count_posts('damc_report');$message_counts=wp_count_posts('damc_message');
  $reports=isset($report_counts->publish)?(int)$report_counts->publish:0;
  $messages=isset($message_counts->publish)?(int)$message_counts->publish:0;
  echo '<div class="damc-247-grid"><div class="damc-247-card"><small>Reportes</small><strong>'.esc_html($reports).'</strong><a href="'.esc_url(admin_url('edit.php?post_type=damc_report')).'">Ver todos →</a></div><div class="damc-247-card"><small>Mensajes</small><strong>'.esc_html($messages).'</strong><a href="'.esc_url(admin_url('edit.php?post_type=damc_message')).'">Abrir bandeja →</a></div></div>';
  echo '<div class="damc-247-cols"><section class="damc-247-card"><h2>Crear ticket interno</h2><form action="'.esc_url(admin_url('admin-post.php')).'" method="post"><input type="hidden" name="action" value="damc_247_ticket_create">';wp_nonce_field('damc_247_ticket_create');
  echo '<p><label>Asunto<br><input type="text" name="title" class="widefat" maxlength="130" required></label></p><p><label>Descripción<br><textarea name="description" rows="5" class="widefat" maxlength="5000" required></textarea></label></p><p class="description">Ticket privado para organización interna. No envía correos automáticamente.</p>';submit_button('Crear ticket');echo '</form></section><section class="damc-247-card"><h2>Canales de atención</h2><p><a class="button" href="'.esc_url(admin_url('edit.php?post_type=damc_report')).'">Administrar reportes</a></p><p><a class="button" href="'.esc_url(admin_url('edit.php?post_type=damc_message')).'">Mensajes recibidos</a></p><p><a class="button" href="'.esc_url(damc_web_page_url('estado-reporte')).'" target="_blank" rel="noopener">Seguimiento público ↗</a></p></section></div>';
  echo '<h2>Tickets recientes</h2><div class="damc-247-table-wrap"><table class="widefat striped"><thead><tr><th>ID / Asunto</th><th>Estado</th><th>Creado</th><th>Gestión</th></tr></thead><tbody>';
  $entries=get_posts(array('post_type'=>'damc_report','post_status'=>array('publish','private'),'posts_per_page'=>15,'orderby'=>'date','order'=>'DESC','no_found_rows'=>true));
  foreach($entries as $p){
    $rid=(string)get_post_meta($p->ID,'_damc_report_id',true);
    $status=(string)get_post_meta($p->ID,'_damc_status',true);
    $label=damc_web_report_statuses()[$status]??'Nuevo';
    echo '<tr><td><strong>'.esc_html($rid?:$p->post_title).'</strong></td><td>'.esc_html($label).'</td><td>'.esc_html(get_the_date('d/m/Y H:i',$p)).'</td><td>';
    echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'" class="damc-247-inline"><input type="hidden" name="action" value="damc_247_ticket_status"><input type="hidden" name="report_id" value="'.esc_attr($p->ID).'">';wp_nonce_field('damc_247_ticket_status_'.$p->ID);
    echo '<select name="status" aria-label="Estado del ticket '.esc_attr($rid).'">';
    foreach(damc_web_report_statuses() as $k=>$v)echo '<option value="'.esc_attr($k).'" '.selected($k,$status,false).'>'.esc_html($v).'</option>';
    echo '</select><button class="button button-small" type="submit">Guardar</button></form></td></tr>';
  }
  if(!$entries)echo '<tr><td colspan="4">Todavía no hay tickets.</td></tr>';
  echo '</tbody></table></div><h2>Últimos mensajes</h2><div class="damc-247-table-wrap"><table class="widefat striped"><thead><tr><th>De</th><th>Asunto</th><th>Fecha</th><th>Acción</th></tr></thead><tbody>';
  $messages_list=get_posts(array('post_type'=>'damc_message','post_status'=>'publish','posts_per_page'=>8,'orderby'=>'date','order'=>'DESC','no_found_rows'=>true));
  foreach($messages_list as $p){
    $name=(string)get_post_meta($p->ID,'_damc_name',true);
    $topic=(string)get_post_meta($p->ID,'_damc_topic',true);
    $reply=add_query_arg(array('page'=>'damc-message-reply','message_id'=>$p->ID),admin_url('admin.php'));
    echo '<tr><td>'.esc_html($name?:'Sin nombre').'</td><td>'.esc_html($topic?:$p->post_title).'</td><td>'.esc_html(get_the_date('d/m/Y H:i',$p)).'</td><td><a class="button button-small" href="'.esc_url($reply).'">Ver / Responder</a></td></tr>';
  }
  if(!$messages_list)echo '<tr><td colspan="4">No hay mensajes.</td></tr>';
  echo '</tbody></table></div>';
  damc_247_admin_end();
}
function damc_247_ticket_create(){
  if(!current_user_can('manage_options'))wp_die('Permisos insuficientes.',403);
  check_admin_referer('damc_247_ticket_create');
  $title=isset($_POST['title'])?sanitize_text_field(wp_unslash($_POST['title'])):'';
  $desc=isset($_POST['description'])?sanitize_textarea_field(wp_unslash($_POST['description'])):'';
  $title=substr($title,0,130);$desc=substr($desc,0,5000);
  if($title===''||$desc==='')wp_die('Debes completar el asunto y descripción.',400);
  $rid=damc_web_report_id();
  $id=wp_insert_post(array('post_type'=>'damc_report','post_status'=>'publish','post_title'=>$title,'post_content'=>$desc),true);
  if(is_wp_error($id))wp_die(esc_html($id->get_error_message()),500);
  update_post_meta($id,'_damc_report_id',$rid);
  update_post_meta($id,'_damc_status','nuevo');
  update_post_meta($id,'_damc_origin','ticket-interno');
  update_post_meta($id,'_damc_name',wp_get_current_user()->display_name);
  if(function_exists('damc_web_add_report_history'))damc_web_add_report_history($id,'nuevo','Ticket interno creado desde Centro de soporte Pro');
  damc_247_save_redirect('damc-247-support');
}
add_action('admin_post_damc_247_ticket_create','damc_247_ticket_create');
function damc_247_ticket_status(){
  if(!current_user_can('manage_options'))wp_die('Permisos insuficientes.',403);
  $id=isset($_POST['report_id'])?absint($_POST['report_id']):0;
  check_admin_referer('damc_247_ticket_status_'.$id);
  if(!$id||get_post_type($id)!=='damc_report')wp_die('Ticket no válido.',400);
  $status=isset($_POST['status'])?sanitize_key(wp_unslash($_POST['status'])):'';
  if(!array_key_exists($status,damc_web_report_statuses()))wp_die('Estado no válido.',400);
  update_post_meta($id,'_damc_status',$status);
  if(function_exists('damc_web_add_report_history'))damc_web_add_report_history($id,$status,'Estado actualizado desde Centro de soporte Pro');
  damc_247_save_redirect('damc-247-support');
}
add_action('admin_post_damc_247_ticket_status','damc_247_ticket_status');

/** Constructor Gutenberg: 4 diseños originales, crea borradores nunca publica sin revisión. */
function damc_247_builder_templates(){
  return array(
    'presentacion'=>array(
      'name'=>'Página de presentación','desc'=>'Portada de contenido con introducción, servicios y contacto.',
      'content'=>'<!-- wp:group {"layout":{"type":"constrained"}} --><div class="wp-block-group"><!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Bienvenido a nuestra página</h1><!-- /wp:heading --><!-- wp:paragraph --><p>Escribe aquí una introducción clara de tu proyecto.</p><!-- /wp:paragraph --><!-- wp:separator --><hr class="wp-block-separator has-alpha-channel-opacity"/><!-- /wp:separator --><!-- wp:heading --><h2 class="wp-block-heading">Sobre nosotros</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Explica quién eres y qué ofreces.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class="wp-block-heading">Contacto</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Añade aquí los medios de contacto que deseas publicar.</p><!-- /wp:paragraph --></div><!-- /wp:group -->'
    ),
    'comunicado'=>array(
      'name'=>'Comunicado oficial','desc'=>'Comunicado con fecha, contenido y cierre editorial.',
      'content'=>'<!-- wp:group {"layout":{"type":"constrained"}} --><div class="wp-block-group"><!-- wp:paragraph {"className":"damc-247-kicker"} --><p class="damc-247-kicker">COMUNICADO</p><!-- /wp:paragraph --><!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Título del comunicado</h1><!-- /wp:heading --><!-- wp:paragraph --><p>Fecha: completa la fecha de publicación.</p><!-- /wp:paragraph --><!-- wp:separator --><hr class="wp-block-separator has-alpha-channel-opacity"/><!-- /wp:separator --><!-- wp:paragraph --><p>Redacta aquí el mensaje principal del comunicado.</p><!-- /wp:paragraph --><!-- wp:quote --><blockquote class="wp-block-quote"><p>Incluye aquí una declaración relevante, si corresponde.</p></blockquote><!-- /wp:quote --></div><!-- /wp:group -->'
    ),
    'servicios'=>array(
      'name'=>'Servicios y recursos','desc'=>'Presentación con tres recursos y un llamado a la acción.',
      'content'=>'<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Nuestros servicios</h1><!-- /wp:heading --><!-- wp:paragraph --><p>Descubre las herramientas y recursos disponibles.</p><!-- /wp:paragraph --><!-- wp:columns --><div class="wp-block-columns"><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Servicio 1</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Describe este servicio.</p><!-- /wp:paragraph --></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Servicio 2</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Describe este servicio.</p><!-- /wp:paragraph --></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Servicio 3</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Describe este servicio.</p><!-- /wp:paragraph --></div><!-- /wp:column --></div><!-- /wp:columns -->'
    ),
    'preguntas'=>array(
      'name'=>'Preguntas frecuentes','desc'=>'Una página de preguntas y respuestas editable.',
      'content'=>'<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Preguntas frecuentes</h1><!-- /wp:heading --><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">¿Cómo funciona?</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Escribe la respuesta aquí.</p><!-- /wp:paragraph --><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">¿Cómo puedo contactar?</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Escribe la respuesta aquí.</p><!-- /wp:paragraph -->'
    )
  );
}
function damc_247_register_patterns(){
  if(!function_exists('register_block_pattern'))return;
  if(function_exists('register_block_pattern_category'))register_block_pattern_category('damc-web',array('label'=>'D.A.M.C Web'));
  foreach(damc_247_builder_templates() as $slug=>$data){
    register_block_pattern('damc-web/'.$slug,array('title'=>$data['name'],'description'=>$data['desc'],'categories'=>array('damc-web'),'content'=>$data['content']));
  }
}
add_action('init','damc_247_register_patterns',30);
function damc_247_builder_page(){
  damc_247_admin_header('Constructor de páginas Pro','Crea un borrador de WordPress a partir de un diseño editable. Podrás personalizarlo en el editor de bloques Gutenberg antes de publicarlo.');
  echo '<form action="'.esc_url(admin_url('admin-post.php')).'" method="post" class="damc-247-card"><input type="hidden" name="action" value="damc_247_builder_create">';wp_nonce_field('damc_247_builder_create');
  echo '<p><label>Título de la página<br><input type="text" name="title" class="widefat" maxlength="120" required placeholder="Nueva página"></label></p><p><label>Diseño inicial<br><select name="template" class="widefat">';
  foreach(damc_247_builder_templates() as $key=>$data)echo '<option value="'.esc_attr($key).'">'.esc_html($data['name'].' — '.$data['desc']).'</option>';
  echo '</select></label></p><p class="description">Las páginas nuevas se guardan como borradores privados hasta que las publiques. Los diseños también aparecen como patrones D.A.M.C Web en el editor de bloques.</p>';submit_button('Crear borrador editable');echo '</form>';
  echo '<div class="damc-247-grid">';foreach(damc_247_builder_templates() as $data)echo '<div class="damc-247-card"><h3>'.esc_html($data['name']).'</h3><p>'.esc_html($data['desc']).'</p></div>';echo '</div>';
  damc_247_admin_end();
}
function damc_247_builder_create(){
  if(!current_user_can('edit_pages'))wp_die('Permisos insuficientes.',403);
  check_admin_referer('damc_247_builder_create');
  $key=isset($_POST['template'])?sanitize_key(wp_unslash($_POST['template'])):'';
  $title=isset($_POST['title'])?sanitize_text_field(wp_unslash($_POST['title'])):'';
  $templates=damc_247_builder_templates();
  if(!isset($templates[$key])||$title==='')wp_die('Elige un diseño y escribe el título.',400);
  $post_id=wp_insert_post(array('post_type'=>'page','post_status'=>'draft','post_title'=>substr($title,0,120),'post_content'=>$templates[$key]['content'],'post_author'=>get_current_user_id()),true);
  if(is_wp_error($post_id))wp_die(esc_html($post_id->get_error_message()),500);
  update_post_meta($post_id,'_damc_247_builder_template',$key);
  wp_safe_redirect(get_edit_post_link($post_id,'raw'));exit;
}
add_action('admin_post_damc_247_builder_create','damc_247_builder_create');
