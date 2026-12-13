<?php
/** D.A.M.C Web 2.42.4 — seguridad adicional no invasiva. */
if(!defined('ABSPATH'))exit;

// Desactivar únicamente pingbacks XML-RPC. No se bloquean inicios de sesión ni recuperación facial.
function damc_pro_security_block_pingback($methods){
  if(!empty($methods['pingback.ping']))unset($methods['pingback.ping']);
  if(!empty($methods['pingback.extensions.getPingbacks']))unset($methods['pingback.extensions.getPingbacks']);
  return $methods;
}
add_filter('xmlrpc_methods','damc_pro_security_block_pingback');

function damc_pro_security_notice_new_browser($login,$user){
  if(!$user instanceof WP_User || !get_option('damc_pro_new_device_alert',false))return;
  if(!function_exists('damc_web_pro_security_entries'))return;
  $items=damc_web_pro_security_entries($user->ID);
  $recent=end($items);
  if(!is_array($recent) || empty($recent['new']))return;
  $uid=(int)$user->ID;
  $limit='damc_pro_notice_'.$uid;
  if(get_transient($limit))return;
  set_transient($limit,1,12*HOUR_IN_SECONDS);
  $message="Se registró un inicio de sesión desde un navegador no reconocido previamente por D.A.M.C Web.\n";
  $message.="Hora: ".current_time('mysql')." (hora del sitio)\n";
  $message.="Si no reconoces este acceso, cambia tu contraseña y revisa tus sesiones en el Centro de cuenta.\n";
  $message.="No respondas a este mensaje con contraseñas ni códigos.\n";
  wp_mail($user->user_email,'D.A.M.C Web · Nuevo navegador reconocido',$message);
}
// security-center-pro registra el historial en prioridad 15.
add_action('wp_login','damc_pro_security_notice_new_browser',30,2);

function damc_pro_security_settings_save(){
  if(!current_user_can('manage_options'))wp_die('Permiso denegado.',403);
  check_admin_referer('damc_pro_security_settings');
  update_option('damc_pro_new_device_alert',!empty($_POST['new_device_alert'])?1:0,false);
  if(function_exists('damc_pro_activity_add'))damc_pro_activity_add('seguridad','Preferencias de alertas de seguridad actualizadas');
  wp_safe_redirect(add_query_arg('saved','1',admin_url('admin.php?page=damc-security-pro')));exit;
}
add_action('admin_post_damc_pro_security_settings','damc_pro_security_settings_save');

function damc_pro_security_page(){
  if(!current_user_can('manage_options'))wp_die('Permiso denegado.',403);
  $ssl=is_ssl();
  $debug_visible=defined('WP_DEBUG_DISPLAY') && WP_DEBUG_DISPLAY;
  $version=get_bloginfo('version');
  $updates=get_site_transient('update_plugins');
  $pending=is_object($updates) && isset($updates->response) && is_array($updates->response)?count($updates->response):0;
  ?>
  <div class="wrap damc-suite"><div class="damc-suite-hero"><span>SEGURIDAD · D.A.M.C WEB</span><h1>Seguridad avanzada</h1><p>Diagnóstico preventivo, alertas opcionales y acceso al Centro de seguridad existente.</p></div>
  <?php if(!empty($_GET['saved'])): ?><div class="notice notice-success"><p>Configuración de seguridad guardada.</p></div><?php endif; ?>
  <div class="damc-suite-grid">
   <section class="damc-suite-panel"><h2>Comprobaciones</h2>
   <dl class="damc-suite-stats"><div><dt>HTTPS</dt><dd><?php echo $ssl?'Activo':'No detectado'; ?></dd></div><div><dt>Inicio de sesión</dt><dd>5 intentos / 15 minutos (existente)</dd></div><div><dt>Pingbacks XML-RPC</dt><dd>Desactivados</dd></div><div><dt>Mostrar errores PHP</dt><dd><?php echo $debug_visible?'Revisar configuración':'No activado explícitamente'; ?></dd></div><div><dt>Actualizaciones de plugins pendientes</dt><dd><?php echo esc_html($pending); ?></dd></div><div><dt>WordPress</dt><dd><?php echo esc_html($version); ?></dd></div></dl>
   <p class="description">Estas comprobaciones son orientativas y no equivalen a una auditoría de seguridad.</p></section>
   <section class="damc-suite-panel"><h2>Notificaciones de nuevos navegadores</h2><p>Si el sistema reconoce un navegador nuevo después de un acceso correcto, puede enviar un aviso al correo de esa cuenta. La detección es aproximada y no guarda IP ni ubicación.</p>
   <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post"><input type="hidden" name="action" value="damc_pro_security_settings"><?php wp_nonce_field('damc_pro_security_settings'); ?><label class="damc-suite-choice"><input type="checkbox" name="new_device_alert" value="1" <?php checked((bool)get_option('damc_pro_new_device_alert',false)); ?>> Enviar avisos por correo (apagado por defecto)</label><p><button class="button button-primary">Guardar seguridad</button></p></form>
   <p><a class="button" href="<?php echo esc_url(damc_web_page_url('centro-de-cuenta').'#seguridad'); ?>">Ir al Centro de seguridad</a> <a class="button" href="<?php echo esc_url(admin_url('admin.php?page=damc-activity-pro&tipo=seguridad')); ?>">Ver eventos</a></p>
   <p class="description">No modifica el acceso facial ni elimina el segundo paso de verificación.</p>
   </section></div></div>
  <?php
}
