<?php
/** D.A.M.C Web 2.42.4 — métricas reales del PHP de /wp-admin/, no tests de red. */
if(!defined('ABSPATH'))exit;

function damc_pro_perf_is_requested(){
  if(!is_admin() || !current_user_can('manage_options'))return false;
  if(!isset($_GET['page']))return false;
  return in_array(sanitize_key(wp_unslash($_GET['page'])),array('damc-admin-pro','damc-performance-pro'),true);
}
function damc_pro_perf_capture(){
  if(!damc_pro_perf_is_requested())return;
  global $wpdb;
  $started=isset($_SERVER['REQUEST_TIME_FLOAT'])?(float)$_SERVER['REQUEST_TIME_FLOAT']:microtime(true);
  $sample=array(
    'time'=>current_time('mysql'),
    'seconds'=>round(max(0,microtime(true)-$started),3),
    'memory'=>round(memory_get_peak_usage(true)/1048576,1),
    'queries'=>(int)$wpdb->num_queries,
  );
  $history=get_option('damc_pro_perf_history',array());
  if(!is_array($history))$history=array();
  $history[]=$sample;
  update_option('damc_pro_perf_history',array_slice($history,-20),false);
}
add_action('shutdown','damc_pro_perf_capture',20);

function damc_pro_perf_clear(){
  if(!current_user_can('manage_options'))wp_die('Permiso denegado.',403);
  check_admin_referer('damc_pro_perf_clear');
  delete_option('damc_pro_perf_history');
  wp_safe_redirect(add_query_arg('cleared','1',admin_url('admin.php?page=damc-performance-pro')));exit;
}
add_action('admin_post_damc_pro_perf_clear','damc_pro_perf_clear');

function damc_pro_perf_page(){
  if(!current_user_can('manage_options'))wp_die('Permiso denegado.',403);
  global $wpdb;
  $started=isset($_SERVER['REQUEST_TIME_FLOAT'])?(float)$_SERVER['REQUEST_TIME_FLOAT']:microtime(true);
  $elapsed=round(max(0,microtime(true)-$started)*1000);
  $memory=round(memory_get_peak_usage(true)/1048576,1);
  $history=get_option('damc_pro_perf_history',array());
  if(!is_array($history))$history=array();
  $history=array_reverse($history);
  ?>
  <div class="wrap damc-suite"><div class="damc-suite-hero"><span>RENDIMIENTO · D.A.M.C WEB</span><h1>Panel de rendimiento</h1><p>Datos del procesamiento PHP de este panel administrativo; no mide la velocidad del navegador ni el tiempo de carga completo del sitio.</p></div>
  <div class="damc-suite-metrics"><div><span>PHP transcurrido al dibujar panel</span><strong><?php echo esc_html($elapsed); ?> ms</strong></div><div><span>Memoria PHP máxima</span><strong><?php echo esc_html($memory); ?> MB</strong></div><div><span>Consultas SQL actuales</span><strong><?php echo esc_html((int)$wpdb->num_queries); ?></strong></div><div><span>Límite PHP</span><strong><?php echo esc_html(ini_get('memory_limit')); ?></strong></div></div>
  <div class="damc-suite-panel"><div class="damc-suite-toolbar"><h2>Últimas mediciones del panel</h2><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="damc_pro_perf_clear"><?php wp_nonce_field('damc_pro_perf_clear'); ?><button class="button">Borrar mediciones</button></form></div>
  <table class="widefat striped"><thead><tr><th>Fecha</th><th>Procesamiento PHP</th><th>Memoria máxima</th><th>Consultas</th></tr></thead><tbody><?php if(!$history): ?><tr><td colspan="4">Abre este panel una vez para registrar la primera medición.</td></tr><?php endif; ?><?php foreach($history as $item): ?><tr><td><?php echo esc_html($item['time']??''); ?></td><td><?php echo esc_html($item['seconds']??0); ?> s</td><td><?php echo esc_html($item['memory']??0); ?> MB</td><td><?php echo esc_html($item['queries']??0); ?></td></tr><?php endforeach; ?></tbody></table>
  <p class="description">Máximo 20 mediciones. Se registran solamente las solicitudes a Panel Pro y Rendimiento, no cada visita pública. Para medir Web Vitals se necesitan herramientas del navegador.</p>
  </div></div>
  <?php
}
