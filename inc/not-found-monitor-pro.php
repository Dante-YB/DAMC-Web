<?php
/** D.A.M.C Web 2.42.5 · Monitor 404 local sin IP, cookies ni consultas privadas. */
if(!defined('ABSPATH'))exit;
function damc_245_404_normalize($raw){
  $path=wp_parse_url((string)$raw,PHP_URL_PATH);
  if(!is_string($path) || $path==='' || strlen($path)>180)return '';
  if($path[0]!=='/' || strpos($path,'//')===0 || preg_match('/[\x00-\x1f\x7f\\\\]/',$path) || preg_match('~(?:^|/)\.\.?(/|$)~',$path))return '';
  // Normaliza rutas sin conservar parámetros de búsqueda ni fragmentos.
  $path='/'.ltrim($path,'/');
  return $path==='/'?'/':untrailingslashit($path).'/';
}
function damc_245_404_skip($path){
  if($path===''||$path==='/')return true;
  if(preg_match('~^/(?:wp-admin|wp-content|wp-includes|wp-json|\.well-known)/~i',$path))return true;
  if(preg_match('~/(?:wp-login\.php|xmlrpc\.php|wp-config\.php|\.env|favicon\.ico|robots\.txt)/?$~i',$path))return true;
  if(preg_match('~\.(?:css|js|png|jpg|jpeg|webp|gif|svg|ico|woff2?|ttf|map|pdf|xml|json)/?$~i',$path))return true;
  $agent=substr((string)($_SERVER['HTTP_USER_AGENT']??''),0,240);
  if(preg_match('/(?:bot|spider|crawler|sqlmap|nikto|curl|wget|masscan)/i',$agent))return true;
  return false;
}
function damc_245_404_capture(){
  if(!is_404() || is_admin() || (isset($_SERVER['REQUEST_METHOD'])&&$_SERVER['REQUEST_METHOD']!=='GET'))return;
  $path=damc_245_404_normalize(wp_unslash($_SERVER['REQUEST_URI']??''));
  if(damc_245_404_skip($path))return;
  $redirects=get_option('damc_245_404_redirects',array());
  if(is_array($redirects) && isset($redirects[$path])){
    $target=damc_245_404_normalize($redirects[$path]);
    if($target!=='' && $target!==$path){
      wp_safe_redirect(home_url($target),301,'D.A.M.C Web');exit;
    }
  }
  $throttle='damc_245_nf_'.md5($path);
  if(get_transient($throttle))return;
  set_transient($throttle,1,10*MINUTE_IN_SECONDS);
  $log=get_option('damc_245_404_log',array());
  if(!is_array($log))$log=array();
  $row=$log[$path]??array('first'=>current_time('mysql'),'hits'=>0);
  $row['last']=current_time('mysql');
  $row['hits']=min(99999,(int)($row['hits']??0)+1);
  $log[$path]=$row;
  uasort($log,function($a,$b){return strcmp((string)($b['last']??''),(string)($a['last']??''));});
  $log=array_slice($log,0,200,true);
  update_option('damc_245_404_log',$log,false);
}
add_action('template_redirect','damc_245_404_capture',2);

function damc_245_404_admin_action(){
  if(!current_user_can('manage_options'))wp_die('Sin autorización.',403);
  check_admin_referer('damc_245_404_manage');
  $mode=sanitize_key(wp_unslash($_POST['manage_mode']??''));
  if($mode==='clear'){
    delete_option('damc_245_404_log');
  }elseif($mode==='save'){
    $old=damc_245_404_normalize(wp_unslash($_POST['old_path']??''));
    $new=damc_245_404_normalize(wp_unslash($_POST['new_path']??''));
    if($old==='' || $new==='' || $old===$new || $old==='/')wp_die('Usa dos rutas internas distintas que empiecen por /.',400);
    if(damc_245_404_skip($old) || preg_match('~^/(?:wp-admin|wp-json|wp-login\.php)/~i',$new))wp_die('Ruta no permitida.',400);
    $redirects=get_option('damc_245_404_redirects',array());
    if(!is_array($redirects))$redirects=array();
    // Evita bucles entre redirecciones administradas.
    $next=$new;
    for($i=0;$i<30;$i++){
      if($next===$old)wp_die('La redirección causaría un bucle.',400);
      if(!isset($redirects[$next]))break;
      $next=damc_245_404_normalize($redirects[$next]);
      if($next==='')break;
    }
    if(count($redirects)>=100 && !isset($redirects[$old]))wp_die('Se alcanzó el límite de 100 redirecciones.',400);
    $redirects[$old]=$new;
    update_option('damc_245_404_redirects',$redirects,false);
  }elseif($mode==='delete'){
    $old=damc_245_404_normalize(wp_unslash($_POST['old_path']??''));
    $redirects=get_option('damc_245_404_redirects',array());
    if(is_array($redirects) && isset($redirects[$old])){
      unset($redirects[$old]);update_option('damc_245_404_redirects',$redirects,false);
    }
  }else wp_die('Acción no permitida.',400);
  if(function_exists('damc_pro_activity_add'))damc_pro_activity_add('sitio','Monitor 404: configuración actualizada');
  wp_safe_redirect(add_query_arg(array('page'=>'damc-404-monitor','saved'=>'1'),admin_url('admin.php')));exit;
}
add_action('admin_post_damc_245_404_admin','damc_245_404_admin_action');

function damc_245_404_page(){
  if(!current_user_can('manage_options'))wp_die('Sin autorización.',403);
  $log=get_option('damc_245_404_log',array());$redirects=get_option('damc_245_404_redirects',array());
  if(!is_array($log))$log=array();if(!is_array($redirects))$redirects=array();
  ?>
  <div class="wrap damc-suite"><div class="damc-suite-hero"><span>SOPORTE WEB · D.A.M.C</span><h1>Detector de errores 404</h1><p>Registra rutas de páginas faltantes y gestiona redirecciones internas 301. No registra IP, cookies, consultas de URL ni identidad de visitantes.</p></div>
  <?php if(isset($_GET['saved'])): ?><div class="notice notice-success"><p>Cambios guardados.</p></div><?php endif; ?>
  <div class="damc-suite-metrics"><div><span>Rutas detectadas</span><strong><?php echo esc_html(count($log)); ?></strong></div><div><span>Redirecciones activas</span><strong><?php echo esc_html(count($redirects)); ?></strong></div><div><span>Intervalo del registro</span><strong>10 min</strong></div><div><span>Límite de rutas</span><strong>200</strong></div></div>
  <div class="damc-suite-grid"><section class="damc-suite-panel"><h2>Crear redirección 301</h2><p>Solo se permiten rutas internas. El destino debe existir; prueba el enlace después de guardar.</p><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="damc_245_404_admin"><input type="hidden" name="manage_mode" value="save"><?php wp_nonce_field('damc_245_404_manage'); ?><p><label>Ruta anterior<br><input class="regular-text" required name="old_path" placeholder="/pagina-antigua/"></label></p><p><label>Nueva ruta<br><input class="regular-text" required name="new_path" placeholder="/pagina-nueva/"></label></p><button class="button button-primary">Guardar redirección</button></form></section>
  <section class="damc-suite-panel"><h2>Registro de páginas faltantes</h2><p>Los contadores son aproximados porque una misma ruta se registra como máximo una vez cada diez minutos.</p><form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post"><input type="hidden" name="action" value="damc_245_404_admin"><input type="hidden" name="manage_mode" value="clear"><?php wp_nonce_field('damc_245_404_manage'); ?><button class="button" type="submit">Limpiar historial 404</button></form></section></div>
  <section class="damc-suite-panel"><h2>Rutas no encontradas</h2><div class="damc-245-table-wrap"><table class="widefat striped"><thead><tr><th>Ruta</th><th>Detecciones</th><th>Última detección</th></tr></thead><tbody><?php if(!$log): ?><tr><td colspan="3">Aún no hay errores 404 registrados.</td></tr><?php endif; ?><?php foreach(array_slice($log,0,70,true) as $path=>$row): ?><tr><td><code><?php echo esc_html($path); ?></code></td><td><?php echo esc_html((int)($row['hits']??0)); ?></td><td><?php echo esc_html($row['last']??''); ?></td></tr><?php endforeach; ?></tbody></table></div></section>
  <section class="damc-suite-panel"><h2>Redirecciones activas</h2><div class="damc-245-table-wrap"><table class="widefat striped"><thead><tr><th>Anterior</th><th>Destino</th><th>Acción</th></tr></thead><tbody><?php if(!$redirects): ?><tr><td colspan="3">No hay redirecciones añadidas.</td></tr><?php endif; ?><?php foreach($redirects as $old=>$target): ?><tr><td><code><?php echo esc_html($old); ?></code></td><td><code><?php echo esc_html($target); ?></code></td><td><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="damc_245_404_admin"><input type="hidden" name="manage_mode" value="delete"><input type="hidden" name="old_path" value="<?php echo esc_attr($old); ?>"><?php wp_nonce_field('damc_245_404_manage'); ?><button class="button">Eliminar</button></form></td></tr><?php endforeach; ?></tbody></table></div></section>
  </div>
  <?php
}
