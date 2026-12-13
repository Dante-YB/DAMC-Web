<?php
/** D.A.M.C Web 2.42.5 · Sesiones autenticadas; nunca expone cookies ni tokens. */
if (!defined('ABSPATH')) exit;

function damc_245_session_rows($uid){
  $stored=get_user_meta((int)$uid,'session_tokens',true);
  if(!is_array($stored))return array();
  $rows=array();
  $now=time();
  $current=(int)$uid===get_current_user_id() ? hash('sha256',(string)wp_get_session_token()):'';
  foreach($stored as $verifier=>$session){
    if(!is_string($verifier)||!is_array($session))continue;
    $expires=(int)($session['expiration']??0);
    if($expires<=$now)continue;
    $ua=(string)($session['ua']??'');
    $client=function_exists('damc_web_detect_client')?damc_web_detect_client($ua):array();
    $rows[]=array(
      'selector'=>hash_hmac('sha256',$verifier,wp_salt('auth')),
      'device'=>sanitize_text_field((string)($client['device']??'Dispositivo')),
      'browser'=>sanitize_text_field((string)($client['browser']??'Navegador')),
      'login'=>(int)($session['login']??0),
      'expires'=>$expires,
      'current'=>$verifier===$current,
    );
  }
  usort($rows,function($a,$b){return $b['login']<=>$a['login'];});
  return $rows;
}

function damc_245_session_action(){
  if(!current_user_can('manage_options'))wp_die('Sin autorización.',403);
  check_admin_referer('damc_245_manage_sessions');
  $uid=absint($_POST['user_id']??0);
  if(!$uid || !get_userdata($uid))wp_die('Usuario no válido.',400);
  $mode=sanitize_key(wp_unslash($_POST['session_mode']??''));
  $manager=WP_Session_Tokens::get_instance($uid);
  $self=$uid===get_current_user_id();
  if($mode==='others' && $self){
    $manager->destroy_others(wp_get_session_token());
  }elseif($mode==='all' && !$self){
    $manager->destroy_all();
  }elseif($mode==='single'){
    $selector=sanitize_text_field(wp_unslash($_POST['session_selector']??''));
    if(!preg_match('/^[a-f0-9]{64}$/D',$selector))wp_die('Selección no válida.',400);
    // WordPress almacena verificadores irreversibles; nunca se exponen al navegador.
    // Para sesiones estándar se elimina solamente la entrada seleccionada.
    if(!class_exists('WP_User_Meta_Session_Tokens') || !($manager instanceof WP_User_Meta_Session_Tokens)){
      wp_die('Este gestor de sesiones no admite revocación individual.',400);
    }
    $stored=get_user_meta($uid,'session_tokens',true);
    if(!is_array($stored))$stored=array();
    $current=$self?hash('sha256',(string)wp_get_session_token()):'';
    $removed=false;
    foreach($stored as $verifier=>$session){
      if(hash_equals(hash_hmac('sha256',(string)$verifier,wp_salt('auth')),$selector)){
        if($self && hash_equals((string)$verifier,$current))wp_die('Esta es tu sesión actual; usa Salir si deseas cerrarla.',400);
        unset($stored[$verifier]);$removed=true;break;
      }
    }
    if(!$removed)wp_die('La sesión ya no está disponible.',404);
    update_user_meta($uid,'session_tokens',$stored);
  }else{
    wp_die('Acción no permitida.',400);
  }
  if(function_exists('damc_pro_activity_add'))damc_pro_activity_add('seguridad','Cambio de sesiones realizado desde el Administrador de sesiones');
  wp_safe_redirect(add_query_arg(array('page'=>'damc-session-manager','user_id'=>$uid,'saved'=>'1'),admin_url('admin.php')));exit;
}
add_action('admin_post_damc_245_session_action','damc_245_session_action');

function damc_245_sessions_page(){
  if(!current_user_can('manage_options'))wp_die('Sin autorización.',403);
  $uid=absint($_GET['user_id']??get_current_user_id());
  $user=$uid?get_userdata($uid):false;
  if(!$user){$uid=get_current_user_id();$user=wp_get_current_user();}
  $rows=damc_245_session_rows($uid);
  $self=$uid===get_current_user_id();
  $users=get_users(array('number'=>60,'orderby'=>'registered','order'=>'DESC','fields'=>array('ID','display_name','user_login')));
  ?>
  <div class="wrap damc-suite"><div class="damc-suite-hero"><span>SEGURIDAD · SESIONES</span><h1>Administrador de sesiones</h1><p>Revisa sesiones activas, identifica dispositivos de forma aproximada y cierra sesiones remotamente. No se muestran cookies, direcciones IP ni tokens de acceso.</p></div>
  <?php if(isset($_GET['saved'])): ?><div class="notice notice-success"><p>Sesiones actualizadas.</p></div><?php endif; ?>
  <section class="damc-suite-panel">
    <form method="get" action="<?php echo esc_url(admin_url('admin.php')); ?>" class="damc-245-filter"><input type="hidden" name="page" value="damc-session-manager"><label for="damc-245-user"><strong>Usuario</strong></label><select id="damc-245-user" name="user_id"><?php foreach($users as $item): ?><option value="<?php echo esc_attr($item->ID); ?>" <?php selected($uid,(int)$item->ID); ?>><?php echo esc_html($item->display_name.' ('.$item->user_login.')'); ?></option><?php endforeach; ?><?php if(!in_array($uid,array_map('intval',wp_list_pluck($users,'ID')),true)): ?><option selected value="<?php echo esc_attr($uid); ?>"><?php echo esc_html($user->display_name); ?></option><?php endif; ?></select><button class="button">Ver sesiones</button></form>
    <p><strong><?php echo esc_html(count($rows)); ?></strong> sesiones activas de <?php echo esc_html($user->display_name); ?>. Las fechas se muestran en la zona horaria de WordPress.</p>
  </section>
  <section class="damc-suite-panel"><h2>Dispositivos conectados</h2><div class="damc-245-table-wrap"><table class="widefat striped"><thead><tr><th>Dispositivo</th><th>Último inicio</th><th>Vencimiento</th><th>Acción</th></tr></thead><tbody>
  <?php if(!$rows): ?><tr><td colspan="4">No hay sesiones activas en el almacén estándar de WordPress.</td></tr><?php endif; ?>
  <?php foreach($rows as $row): ?><tr><td><strong><?php echo esc_html($row['device']); ?></strong> · <?php echo esc_html($row['browser']); ?><?php if($row['current']): ?> <span class="damc-suite-tag">Sesión actual</span><?php endif; ?></td><td><?php echo $row['login']?esc_html(wp_date('d/m/Y H:i',$row['login'])):'—'; ?></td><td><?php echo esc_html(wp_date('d/m/Y H:i',$row['expires'])); ?></td><td><?php if(!$row['current']): ?><form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post"><input type="hidden" name="action" value="damc_245_session_action"><input type="hidden" name="session_mode" value="single"><input type="hidden" name="user_id" value="<?php echo esc_attr($uid); ?>"><input type="hidden" name="session_selector" value="<?php echo esc_attr($row['selector']); ?>"><?php wp_nonce_field('damc_245_manage_sessions'); ?><button type="submit" class="button">Cerrar sesión</button></form><?php else: ?>Desde este dispositivo<?php endif; ?></td></tr><?php endforeach; ?>
  </tbody></table></div>
  <div class="damc-245-session-actions"><form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post"><input type="hidden" name="action" value="damc_245_session_action"><input type="hidden" name="user_id" value="<?php echo esc_attr($uid); ?>"><input type="hidden" name="session_mode" value="<?php echo $self?'others':'all'; ?>"><?php wp_nonce_field('damc_245_manage_sessions'); ?><button class="button button-secondary" type="submit" <?php disabled(!$rows || ($self && count($rows)<2)); ?>><?php echo $self?'Cerrar otras sesiones':'Cerrar todas las sesiones de este usuario'; ?></button></form><a class="button" href="<?php echo esc_url(damc_web_page_url('centro-de-cuenta').'#sesiones'); ?>">Centro de cuenta</a></div>
  <p class="description">La identificación del dispositivo es aproximada. Las sesiones de plugins con un gestor personalizado podrían no aparecer en esta lista.</p></section></div>
  <?php
}
