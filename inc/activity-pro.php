<?php
/** D.A.M.C Web 2.42.4 — Registro administrativo de actividad (sin IP ni contraseñas). */
if (!defined('ABSPATH')) exit;

function damc_pro_activity_add($kind,$description,$object_id=0,$user_id=null){
  $uid=$user_id===null?get_current_user_id():(int)$user_id;
  $row=array(
    'time'=>current_time('mysql'),
    'kind'=>sanitize_key($kind),
    'text'=>sanitize_text_field(wp_strip_all_tags((string)$description)),
    'object'=>absint($object_id),
    'user'=>absint($uid),
  );
  $rows=get_option('damc_pro_activity_244',array());
  if(!is_array($rows))$rows=array();
  $rows[]=$row;
  update_option('damc_pro_activity_244',array_slice($rows,-250),false);
}

function damc_pro_activity_post_saved($post_id,$post,$update){
  if(!$update || wp_is_post_revision($post_id) || wp_is_post_autosave($post_id))return;
  if(!is_user_logged_in() || !current_user_can('edit_post',$post_id))return;
  if(!in_array($post->post_type,array('post','page'),true))return;
  $type=$post->post_type==='page'?'Página':'Entrada';
  damc_pro_activity_add('contenido',$type.' actualizada: '.wp_trim_words($post->post_title,12,'…'),$post_id);
}
add_action('save_post','damc_pro_activity_post_saved',20,3);

function damc_pro_activity_deleted($post_id){
  $post=get_post($post_id);
  if(!$post || !in_array($post->post_type,array('post','page'),true))return;
  damc_pro_activity_add('contenido','Enviado a la papelera: '.wp_trim_words($post->post_title,12,'…'),$post_id);
}
add_action('trashed_post','damc_pro_activity_deleted');

function damc_pro_activity_status_changed($old,$new){
  if($old===$new)return;
  damc_pro_activity_add('configuracion','Estado del sitio cambiado',0);
}
add_action('update_option_damc_site_status','damc_pro_activity_status_changed',40,2);

function damc_pro_activity_customize(){
  if(current_user_can('edit_theme_options'))damc_pro_activity_add('apariencia','Cambios guardados en el Personalizador');
}
add_action('customize_save_after','damc_pro_activity_customize');

function damc_pro_activity_login($login,$user){
  if($user instanceof WP_User)damc_pro_activity_add('acceso','Inicio de sesión correcto',0,$user->ID);
}
add_action('wp_login','damc_pro_activity_login',40,2);

function damc_pro_activity_failed($username,$error=null){
  // Agrupar intentos para evitar llenar la opción si hay ataques automatizados.
  $group='damc_activity_failed_'.hash_hmac('sha256',strtolower((string)$username),wp_salt('auth'));
  if(get_transient($group))return;
  set_transient($group,1,MINUTE_IN_SECONDS);
  damc_pro_activity_add('seguridad','Intento de acceso fallido (identidad omitida)',0,0);
}
add_action('wp_login_failed','damc_pro_activity_failed',25,2);

function damc_pro_activity_clear(){
  if(!current_user_can('manage_options'))wp_die('Permiso denegado.',403);
  check_admin_referer('damc_pro_activity_clear');
  delete_option('damc_pro_activity_244');
  wp_safe_redirect(add_query_arg('damc_done','activity',admin_url('admin.php?page=damc-activity-pro')));
  exit;
}
add_action('admin_post_damc_pro_activity_clear','damc_pro_activity_clear');

function damc_pro_activity_page(){
  if(!current_user_can('manage_options'))wp_die('Permiso denegado.',403);
  $rows=get_option('damc_pro_activity_244',array());
  if(!is_array($rows))$rows=array();
  $filter=isset($_GET['tipo'])?sanitize_key(wp_unslash($_GET['tipo'])):'';
  $allowed=array('','acceso','seguridad','contenido','configuracion','apariencia','respaldo');
  if(!in_array($filter,$allowed,true))$filter='';
  $rows=array_reverse($rows);
  if($filter!=='')$rows=array_values(array_filter($rows,function($r)use($filter){return isset($r['kind']) && $r['kind']===$filter;}));
  ?>
  <div class="wrap damc-suite"><div class="damc-suite-hero"><span>REGISTRO · D.A.M.C WEB</span><h1>Registro de actividad</h1><p>Últimos 250 eventos administrativos y de acceso, sin guardar direcciones IP, contraseñas ni contenido de formularios.</p></div>
  <?php if(isset($_GET['damc_done']) && $_GET['damc_done']==='activity'): ?><div class="notice notice-success"><p>Historial eliminado.</p></div><?php endif; ?>
  <div class="damc-suite-toolbar"><form method="get" action="<?php echo esc_url(admin_url('admin.php')); ?>"><input type="hidden" name="page" value="damc-activity-pro"><label>Tipo de evento <select name="tipo"><option value="">Todos</option><?php foreach(array('acceso'=>'Accesos','seguridad'=>'Seguridad','contenido'=>'Contenido','configuracion'=>'Configuración','apariencia'=>'Apariencia','respaldo'=>'Respaldo') as $value=>$label): ?><option value="<?php echo esc_attr($value); ?>" <?php selected($filter,$value); ?>><?php echo esc_html($label); ?></option><?php endforeach; ?></select></label><button class="button">Filtrar</button></form>
  <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" onsubmit="return confirm('¿Borrar todo el registro de actividad?');"><input type="hidden" name="action" value="damc_pro_activity_clear"><?php wp_nonce_field('damc_pro_activity_clear'); ?><button class="button">Borrar registro</button></form></div>
  <div class="damc-suite-panel"><table class="widefat striped"><thead><tr><th>Fecha</th><th>Evento</th><th>Detalle</th><th>Usuario</th></tr></thead><tbody>
  <?php if(!$rows): ?><tr><td colspan="4">No hay eventos de este tipo.</td></tr><?php endif; ?>
  <?php foreach($rows as $event): $user=!empty($event['user'])?get_userdata((int)$event['user']):false; ?><tr>
  <td><?php echo esc_html($event['time']??''); ?></td><td><span class="damc-suite-tag"><?php echo esc_html(ucfirst((string)($event['kind']??'evento'))); ?></span></td><td><?php echo esc_html($event['text']??''); ?></td><td><?php echo esc_html($user ? $user->display_name : 'Sistema'); ?></td>
  </tr><?php endforeach; ?></tbody></table></div></div>
  <?php
}
