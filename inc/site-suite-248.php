<?php
/**
 * D.A.M.C Web 2.42.8 — Protección, Live Studio, actualizador y Cuenta Pro.
 * Preserva los flujos existentes de acceso y recuperación facial.
 */
if (!defined('ABSPATH')) exit;

function damc_248_admin_redirect($page,$notice='saved'){
  wp_safe_redirect(add_query_arg('damc_248_notice',sanitize_key($notice),admin_url('admin.php?page='.$page)));
  exit;
}
function damc_248_admin_notice(){
  $n=isset($_GET['damc_248_notice'])?sanitize_key(wp_unslash($_GET['damc_248_notice'])):'';
  $messages=array('saved'=>'Configuración guardada correctamente.','invalid'=>'Los datos enviados no son válidos. No se guardaron los cambios.','checked'=>'Comprobación realizada.','failed'=>'No se pudo consultar el catálogo remoto. Revisa la dirección HTTPS y el formato JSON.','cleared'=>'Historial de intentos eliminado.');
  if(isset($messages[$n]))echo '<div class="notice '.(in_array($n,array('invalid','failed'),true)?'notice-error':'notice-success').' is-dismissible"><p>'.esc_html($messages[$n]).'</p></div>';
}
function damc_248_event($category,$message){
  if(function_exists('damc_pro_activity_add'))damc_pro_activity_add($category,$message);
}

/** Protección: suma agregados horarios, SIN IP, usuario, agente, clave ni tokens. */
function damc_248_failed_login_event($username,$error=null){
  if($error instanceof WP_Error && in_array('damc_locked',$error->get_error_codes(),true))return;
  $hour=(int)floor(time()/HOUR_IN_SECONDS)*HOUR_IN_SECONDS;
  $rows=get_option('damc_248_failed_hourly',array());if(!is_array($rows))$rows=array();
  foreach($rows as $key=>$count){if((int)$key<$hour-47*HOUR_IN_SECONDS)unset($rows[$key]);}
  $rows[$hour]=min(99999,(int)($rows[$hour]??0)+1);
  update_option('damc_248_failed_hourly',$rows,false);
  $prefs=get_option('damc_248_protection_settings',array());
  if(!is_array($prefs)||empty($prefs['mail']))return;
  if((int)$rows[$hour]<10||get_transient('damc_248_protection_alert_sent'))return;
  set_transient('damc_248_protection_alert_sent',1,12*HOUR_IN_SECONDS);
  wp_mail(get_option('admin_email'),'D.A.M.C Web · alerta de intentos de acceso',
    'Se registraron al menos 10 intentos fallidos de inicio de sesión durante una hora. Entra a D.A.M.C Web > Centro de protección para revisar el resumen. No se incluyen identificadores ni contraseñas.');
}
add_action('wp_login_failed','damc_248_failed_login_event',35,2);
function damc_248_fail_stats(){
  $rows=get_option('damc_248_failed_hourly',array());if(!is_array($rows))$rows=array();
  $now=time();$day=0;$week=0;$history=array();
  foreach($rows as $ts=>$cnt){
    $ts=(int)$ts;$cnt=max(0,(int)$cnt);
    if($ts>=$now-DAY_IN_SECONDS)$day+=$cnt;
    if($ts>=$now-48*HOUR_IN_SECONDS)$history[$ts]=$cnt;
    $week+=$cnt;
  }
  krsort($history,SORT_NUMERIC);
  return array('day'=>$day,'recorded'=>$week,'recent'=>array_slice($history,0,16,true));
}
function damc_248_protect_save(){
  if(!current_user_can('manage_options'))wp_die('Acceso restringido.',403);
  check_admin_referer('damc_248_protect_save');
  update_option('damc_248_protection_settings',array('mail'=>!empty($_POST['mail'])?1:0),false);
  damc_248_event('seguridad','Preferencias del Centro de protección actualizadas');
  damc_248_admin_redirect('damc-248-protection');
}
add_action('admin_post_damc_248_protect_save','damc_248_protect_save');
function damc_248_protect_clear(){
  if(!current_user_can('manage_options'))wp_die('Acceso restringido.',403);
  check_admin_referer('damc_248_protect_clear');
  delete_option('damc_248_failed_hourly');
  damc_248_event('seguridad','Resumen agregado de intentos fallidos eliminado');
  damc_248_admin_redirect('damc-248-protection','cleared');
}
add_action('admin_post_damc_248_protect_clear','damc_248_protect_clear');
function damc_248_protection_page(){
  if(!current_user_can('manage_options'))wp_die('Acceso restringido.',403);
  $stats=damc_248_fail_stats();$opts=get_option('damc_248_protection_settings',array());
  $ssl=is_ssl();$wp_updates=get_site_transient('update_core');
  $core_pending=is_object($wp_updates)&&!empty($wp_updates->updates)&&is_array($wp_updates->updates)&&isset($wp_updates->updates[0])&&($wp_updates->updates[0]->response??'')==='upgrade';
  ?>
  <div class="wrap damc-248-admin"><header class="damc-248-hero"><span>SEGURIDAD · D.A.M.C WEB</span><h1>Centro de protección</h1><p>Resumen de accesos fallidos, comprobaciones de WordPress y herramientas existentes. No recopila direcciones IP ni credenciales.</p></header>
  <?php damc_248_admin_notice(); ?>
  <div class="damc-248-metrics"><div><small>Últimas 24 horas</small><strong><?php echo esc_html($stats['day']); ?></strong><span>Intentos fallidos registrados</span></div><div><small>Últimas 48 horas</small><strong><?php echo esc_html($stats['recorded']); ?></strong><span>Conteo agregado</span></div><div><small>HTTPS actual</small><strong><?php echo $ssl?'Activo':'Revisar'; ?></strong><span>Conexión administrativa</span></div><div><small>WordPress</small><strong><?php echo esc_html(get_bloginfo('version')); ?></strong><span><?php echo $core_pending?'Hay una actualización disponible':'Consultar actualizaciones'; ?></span></div></div>
  <div class="damc-248-layout"><section class="damc-248-panel"><h2>Protección existente</h2><ul class="damc-248-checks"><li><strong>Bloqueo de intentos</strong><span>5 errores / 15 minutos por usuario y origen</span></li><li><strong>Recuperación facial</strong><span>Se conserva cámara + segundo factor por código</span></li><li><strong>Sesiones</strong><span>WordPress permite cerrar dispositivos remotos</span></li><li><strong>Pingbacks XML-RPC</strong><span>Bloqueados por la suite existente</span></li></ul>
  <p><a class="button button-primary" href="<?php echo esc_url(admin_url('admin.php?page=damc-session-manager')); ?>">Administrar sesiones</a> <a class="button" href="<?php echo esc_url(admin_url('admin.php?page=damc-security-pro')); ?>">Seguridad avanzada</a> <a class="button" href="<?php echo esc_url(admin_url('site-health.php')); ?>">Salud del sitio</a></p>
  </section><section class="damc-248-panel"><h2>Alertas agregadas</h2><p>Activa un aviso al correo administrador al superar 10 errores dentro de una hora. Máximo un aviso cada 12 horas.</p><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="damc_248_protect_save"><?php wp_nonce_field('damc_248_protect_save'); ?><label class="damc-248-choice"><input type="checkbox" name="mail" value="1" <?php checked(!empty($opts['mail'])); ?>> Avisos al correo del administrador</label><p><button class="button button-primary">Guardar preferencias</button></p></form><p class="description">Desactivado por defecto. La entrega depende del correo configurado en WordPress.</p></section></div>
  <section class="damc-248-panel"><div class="damc-248-heading"><div><h2>Historial reciente de intentos</h2><p>Cifras totales por hora, sin usuarios, IP ni datos personales. Se conservan hasta 48 horas.</p></div><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" onsubmit="return confirm('¿Borrar este resumen agregado?')"><input type="hidden" name="action" value="damc_248_protect_clear"><?php wp_nonce_field('damc_248_protect_clear'); ?><button class="button">Borrar historial</button></form></div>
  <table class="widefat striped"><thead><tr><th>Hora del sitio</th><th>Intentos fallidos</th></tr></thead><tbody><?php if(!$stats['recent']): ?><tr><td colspan="2">Todavía no hay intentos registrados con esta versión.</td></tr><?php endif; ?><?php foreach($stats['recent'] as $ts=>$cnt): ?><tr><td><?php echo esc_html(wp_date('d/m/Y H:00',(int)$ts)); ?></td><td><strong><?php echo esc_html($cnt); ?></strong></td></tr><?php endforeach; ?></tbody></table></section></div>
  <?php
}

/** Live Studio usa los mismos theme_mods de /en-vivo/ y /english/live/. */
function damc_248_live_save(){
  if(!current_user_can('manage_options'))wp_die('Acceso restringido.',403);
  check_admin_referer('damc_248_live_save');
  $status=isset($_POST['status'])?sanitize_key(wp_unslash($_POST['status'])):'soon';
  if(!in_array($status,array('soon','live','ended','offline'),true))damc_248_admin_redirect('damc-248-live','invalid');
  $title=isset($_POST['title'])?sanitize_text_field(wp_unslash($_POST['title'])):'';
  $platform=isset($_POST['platform'])?sanitize_text_field(wp_unslash($_POST['platform'])):'';
  $url=isset($_POST['url'])?trim((string)wp_unslash($_POST['url'])):'';
  $date=isset($_POST['date'])?sanitize_text_field(wp_unslash($_POST['date'])):'';
  $schedule=isset($_POST['schedule'])?sanitize_text_field(wp_unslash($_POST['schedule'])):'';
  if(strlen($title)>130||strlen($platform)>90||strlen($schedule)>120)damc_248_admin_redirect('damc-248-live','invalid');
  if($url!==''){
    $url=esc_url_raw($url,array('https'));
    if(!$url||strtolower((string)wp_parse_url($url,PHP_URL_SCHEME))!=='https')damc_248_admin_redirect('damc-248-live','invalid');
  }
  if($date!==''){
    $dt=DateTimeImmutable::createFromFormat('!Y-m-d',$date,wp_timezone());
    $err=DateTimeImmutable::getLastErrors();
    if(!$dt||$dt->format('Y-m-d')!==$date||($err!==false&&($err['error_count']||$err['warning_count'])))damc_248_admin_redirect('damc-248-live','invalid');
  }
  if($schedule!=='' && !preg_match('/^\s*([01]?\d|2[0-3]):[0-5]\d(?:\s.*)?$/u',$schedule))damc_248_admin_redirect('damc-248-live','invalid');
  set_theme_mod('damc_live_status',$status);
  set_theme_mod('damc_live_title',$title?:'D.A.M.C En Vivo');
  set_theme_mod('damc_live_platform',$platform?:'Plataforma externa');
  set_theme_mod('damc_live_url',$url);
  set_theme_mod('damc_live_date',$date);
  set_theme_mod('damc_live_schedule',$schedule);
  // Evitar que los campos de fecha antiguos reemplacen la fecha editada desde Studio.
  foreach(array('damc_live_day','damc_live_month','damc_live_year') as $key)remove_theme_mod($key);
  damc_248_event('ajustes','Live Studio: configuración de emisión actualizada');
  damc_248_admin_redirect('damc-248-live');
}
add_action('admin_post_damc_248_live_save','damc_248_live_save');
function damc_248_live_page(){
  if(!current_user_can('manage_options'))wp_die('Acceso restringido.',403);
  $state=get_theme_mod('damc_live_status','soon');$title=get_theme_mod('damc_live_title','D.A.M.C En Vivo');
  $url=get_theme_mod('damc_live_url','');$platform=get_theme_mod('damc_live_platform','YouTube');
  $date=get_theme_mod('damc_live_date','');$schedule=get_theme_mod('damc_live_schedule','');
  if($date===''){
    $dd=absint(get_theme_mod('damc_live_day',''));$mm=absint(get_theme_mod('damc_live_month',''));$yy=absint(get_theme_mod('damc_live_year',''));
    if($dd&&$mm&&$yy&&checkdate($mm,$dd,$yy))$date=sprintf('%04d-%02d-%02d',$yy,$mm,$dd);
  }
  ?>
  <div class="wrap damc-248-admin"><header class="damc-248-hero"><span>EMISIONES · D.A.M.C WEB</span><h1>D.A.M.C Live Studio</h1><p>Gestiona una sola configuración compartida por En Vivo (ES) y Live (EN), sin duplicar transmisiones.</p></header><?php damc_248_admin_notice(); ?>
  <div class="damc-248-layout"><section class="damc-248-panel"><h2>Configuración de la señal</h2>
  <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="damc-248-form"><input type="hidden" name="action" value="damc_248_live_save"><?php wp_nonce_field('damc_248_live_save'); ?>
  <label>Estado<select name="status"><?php foreach(array('soon'=>'Próximamente / STANDBY','live'=>'En vivo / ON AIR','ended'=>'Finalizada / ENDED','offline'=>'Sin emisión / OFFLINE') as $value=>$label): ?><option value="<?php echo esc_attr($value); ?>" <?php selected($state,$value); ?>><?php echo esc_html($label); ?></option><?php endforeach; ?></select></label>
  <label>Título<input name="title" type="text" maxlength="130" value="<?php echo esc_attr($title); ?>" required></label>
  <label>URL HTTPS de transmisión<input name="url" type="url" placeholder="https://..." value="<?php echo esc_attr($url); ?>"><small>El reproductor mostrará la URL configurada; asegúrate de usar una plataforma que permita incrustar videos.</small></label>
  <label>Plataforma<input name="platform" type="text" maxlength="90" value="<?php echo esc_attr($platform); ?>"></label>
  <div class="damc-248-form-grid"><label>Fecha<input name="date" type="date" value="<?php echo esc_attr($date); ?>"></label><label>Hora (Chile)<input name="schedule" type="text" maxlength="120" placeholder="20:00" value="<?php echo esc_attr($schedule); ?>"><small>Ejemplo: 20:00 · Hora de Chile</small></label></div>
  <p><button class="button button-primary button-hero">Guardar emisión</button></p></form></section>
  <aside class="damc-248-panel"><h2>Vista de programación</h2><div class="damc-248-signal"><span class="damc-248-dot <?php echo esc_attr($state==='live'?'is-live':''); ?>"></span><?php echo esc_html(strtoupper($state)); ?></div><h3><?php echo esc_html($title); ?></h3><p><?php echo esc_html($date?:'Sin fecha anunciada'); ?> · <?php echo esc_html($schedule?:'Hora por anunciar'); ?></p><p><?php echo esc_html($platform); ?></p>
  <p><a class="button button-primary" href="<?php echo esc_url(damc_web_page_url('en-vivo')); ?>" target="_blank" rel="noopener noreferrer">Ver En Vivo (ES)</a> <a class="button" href="<?php echo esc_url(damc_web_en_url('live')); ?>" target="_blank" rel="noopener noreferrer">View Live (EN)</a></p><p class="description">Cambiar a «En vivo» no inicia una señal por sí solo: debes proporcionar una transmisión activa en la plataforma.</p></aside></div></div>
  <?php
}

/** Catálogo opcional de actualizaciones vía manifest JSON HTTPS. Sin instalación automática. */
function damc_248_update_manifest_url(){return (string)get_option('damc_248_update_manifest','');}
function damc_248_https_url($url){
  $url=esc_url_raw(trim((string)$url),array('https'));
  return $url!==''&&strtolower((string)wp_parse_url($url,PHP_URL_SCHEME))==='https'?$url:'';
}
function damc_248_updater_save(){
  if(!current_user_can('manage_options'))wp_die('Acceso restringido.',403);
  check_admin_referer('damc_248_updater_save');
  $url=isset($_POST['manifest'])?trim((string)wp_unslash($_POST['manifest'])):'';
  if($url!=='' && !damc_248_https_url($url))damc_248_admin_redirect('damc-248-updater','invalid');
  update_option('damc_248_update_manifest',$url?damc_248_https_url($url):'',false);
  delete_transient('damc_248_update_last_result');
  damc_248_event('ajustes','Actualizador: catálogo de versiones configurado');
  damc_248_admin_redirect('damc-248-updater');
}
add_action('admin_post_damc_248_updater_save','damc_248_updater_save');
function damc_248_updater_check(){
  if(!current_user_can('manage_options'))wp_die('Acceso restringido.',403);
  check_admin_referer('damc_248_updater_check');
  $manifest=damc_248_https_url(damc_248_update_manifest_url());
  if(!$manifest)damc_248_admin_redirect('damc-248-updater','invalid');
  $result=wp_safe_remote_get($manifest,array('timeout'=>9,'redirection'=>2,'limit_response_size'=>12000,'headers'=>array('Accept'=>'application/json')));
  if(is_wp_error($result)||wp_remote_retrieve_response_code($result)!==200)damc_248_admin_redirect('damc-248-updater','failed');
  $data=json_decode((string)wp_remote_retrieve_body($result),true);
  if(!is_array($data))damc_248_admin_redirect('damc-248-updater','failed');
  $version=isset($data['version'])?trim((string)$data['version']):'';
  $download=isset($data['download_url'])?damc_248_https_url($data['download_url']):'';
  $sha=isset($data['sha256'])?strtolower(trim((string)$data['sha256'])):'';
  if(!preg_match('/^\d+\.\d+\.\d+(?:[-.][A-Za-z0-9]+)*$/',$version)||!$download||!preg_match('/^[a-f0-9]{64}$/',$sha))damc_248_admin_redirect('damc-248-updater','failed');
  set_transient('damc_248_update_last_result',array('version'=>$version,'download_url'=>$download,'sha256'=>$sha,'checked'=>time()),30*MINUTE_IN_SECONDS);
  damc_248_admin_redirect('damc-248-updater','checked');
}
add_action('admin_post_damc_248_updater_check','damc_248_updater_check');
function damc_248_updater_page(){
  if(!current_user_can('manage_options'))wp_die('Acceso restringido.',403);
  $current=damc_web_theme_version();$saved=damc_248_update_manifest_url();$found=get_transient('damc_248_update_last_result');
  ?>
  <div class="wrap damc-248-admin"><header class="damc-248-hero"><span>VERSIONES · D.A.M.C WEB</span><h1>Actualizador del tema</h1><p>Consulta un catálogo de versiones HTTPS y comprueba el número de versión y el SHA-256 publicado. La instalación sigue realizándose manualmente desde WordPress.</p></header><?php damc_248_admin_notice(); ?>
  <div class="damc-248-layout"><section class="damc-248-panel"><h2>Versión instalada</h2><div class="damc-248-version"><?php echo esc_html($current); ?></div><p><a class="button" href="<?php echo esc_url(admin_url('themes.php')); ?>">Administrar temas</a> <a class="button" href="<?php echo esc_url(admin_url('update-core.php')); ?>">Actualizaciones de WordPress</a> <a class="button" href="<?php echo esc_url(admin_url('admin.php?page=damc-247-versions')); ?>">Historial D.A.M.C</a></p>
  <h3>Catálogo de versiones propio</h3><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="damc-248-form"><input type="hidden" name="action" value="damc_248_updater_save"><?php wp_nonce_field('damc_248_updater_save'); ?><label>URL HTTPS del JSON<input type="url" name="manifest" placeholder="https://tudominio.cl/damc-updates.json" value="<?php echo esc_attr($saved); ?>"><small>Opcional. Sin una URL configurada no se consulta ninguna fuente externa.</small></label><button class="button button-primary">Guardar catálogo</button></form>
  <?php if($saved): ?><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="damc_248_updater_check"><?php wp_nonce_field('damc_248_updater_check'); ?><p><button class="button">Comprobar versión ahora</button></p></form><?php endif; ?>
  </section><section class="damc-248-panel"><h2>Resultado</h2><?php if(is_array($found)):
  $newer=version_compare($found['version'],$current,'>'); ?><p><?php echo $newer?'Hay una versión más reciente publicada en tu catálogo.':'No se encontró una versión más nueva que la instalada.'; ?></p><div class="damc-248-version"><?php echo esc_html($found['version']); ?></div><p><strong>SHA-256 anunciado:</strong><br><code class="damc-248-hash"><?php echo esc_html($found['sha256']); ?></code></p><p><a class="button button-primary" href="<?php echo esc_url($found['download_url']); ?>" target="_blank" rel="noopener noreferrer">Abrir descarga del ZIP</a></p><small>Comprobado: <?php echo esc_html(wp_date('d/m/Y H:i',$found['checked'])); ?></small>
  <?php else: ?><p>No se ha consultado ningún catálogo. Puedes continuar actualizando el tema con ZIP desde Apariencia → Temas.</p><?php endif; ?>
  <p class="description">El SHA-256 es el valor <strong>anunciado</strong> por el catálogo, no una firma criptográfica verificada del ZIP descargado. Comprueba la procedencia y el hash antes de instalar. Este módulo no instala código remoto automáticamente.</p></section></div>
  <section class="damc-248-panel"><h2>Ejemplo de archivo damc-updates.json</h2><pre class="damc-248-pre">{
  "version": "2.42.9",
  "download_url": "https://tu-dominio.cl/temas/damc-web.zip",
  "sha256": "[64 caracteres hexadecimales del ZIP real]"
}</pre><p class="description">Usa un SHA-256 real calculado sobre el ZIP publicado. Guarda el archivo JSON en un servidor HTTPS bajo tu control.</p></section></div>
  <?php
}

/** Panel de cuenta: mejoras visuales sin alterar credenciales ni lógica de sesión. */
function damc_248_render_account_dashboard($uid,$recovery_count=0){
  if(!is_user_logged_in() || get_current_user_id()!==(int)$uid)return;
  $history=function_exists('damc_web_pro_security_entries')?damc_web_pro_security_entries($uid):array();
  $has_face=(bool)get_user_meta($uid,'_damc_face_template',true);
  $sessions=class_exists('WP_Session_Tokens')?WP_Session_Tokens::get_instance($uid)->get_all():array();
  $session_total=is_array($sessions)?count($sessions):0;
  $last=$history?end($history):null;
  ?>
  <section class="damc-248-account-dashboard" aria-labelledby="damc-248-account-title">
    <div class="damc-248-account-head"><div><span>MI ESPACIO · D.A.M.C WEB</span><h2 id="damc-248-account-title">Panel de cuenta Pro</h2><p>Tus accesos frecuentes, estado de seguridad y actividad reciente en un solo lugar.</p></div><a href="#seguridad" class="damc-248-account-shield">Protección de cuenta ↗</a></div>
    <div class="damc-248-account-stats"><a href="#sesiones"><small>Sesiones activas</small><strong><?php echo esc_html($session_total); ?></strong><span>Ver dispositivos →</span></a><a href="#codigos-recuperacion"><small>Códigos de recuperación</small><strong><?php echo esc_html($recovery_count); ?></strong><span>Administrar códigos →</span></a><a href="#seguridad"><small>Registro facial</small><strong><?php echo $has_face?'Activo':'Pendiente'; ?></strong><span>Revisar seguridad →</span></a></div>
    <nav class="damc-248-account-quick" aria-label="Acciones rápidas de cuenta"><a href="#personalizacion">Personalizar perfil</a><a href="#apariencia-pro">Apariencia</a><a href="#sesiones">Mis sesiones</a><a href="#contrasena">Contraseña</a><a href="#privacidad">Privacidad</a><a href="#actividad">Actividad</a></nav>
    <p class="damc-248-account-last"><span class="damc-248-dot"></span><?php if($last&&is_array($last)): ?>Último acceso registrado: <?php echo esc_html((string)($last['time']??'')); ?> · <?php echo esc_html((string)($last['browser']??'Navegador')); ?><?php else: ?>Todavía no hay accesos registrados en el historial local de esta cuenta.<?php endif; ?></p>
  </section>
  <?php
}

function damc_248_admin_menu(){
  if(!current_user_can('manage_options'))return;
  foreach(array(
    array('Centro de protección','Centro de protección','damc-248-protection','damc_248_protection_page'),
    array('D.A.M.C Live Studio','Live Studio','damc-248-live','damc_248_live_page'),
    array('Actualizador del tema','Actualizador del tema','damc-248-updater','damc_248_updater_page'),
  ) as $row)add_submenu_page('damc-web-settings',$row[0],$row[1],'manage_options',$row[2],$row[3]);
}
add_action('admin_menu','damc_248_admin_menu',58);
function damc_248_assets($hook){
  $is_suite=isset($_GET['page'])&&strpos(sanitize_key(wp_unslash($_GET['page'])),'damc-248-')===0;
  if(!$is_suite)return;
  $file=get_template_directory().'/assets/css/site-248-admin.css';
  wp_enqueue_style('damc-site-248-admin',get_template_directory_uri().'/assets/css/site-248-admin.css',array(),is_file($file)?filemtime($file):damc_web_theme_version());
}
add_action('admin_enqueue_scripts','damc_248_assets');
function damc_248_account_assets(){
  if(!is_page('centro-de-cuenta'))return;
  $file=get_template_directory().'/assets/css/site-248-account.css';
  wp_enqueue_style('damc-site-248-account',get_template_directory_uri().'/assets/css/site-248-account.css',array('damc-web-style'),is_file($file)?filemtime($file):damc_web_theme_version());
}
add_action('wp_enqueue_scripts','damc_248_account_assets',45);
