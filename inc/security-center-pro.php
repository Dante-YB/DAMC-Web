<?php
/** D.A.M.C Web 2.42.2 — seguridad de la cuenta. Sin IP ni ubicación almacenada. */
if(!defined('ABSPATH'))exit;

function damc_web_pro_security_entries($user_id){
  $items=get_user_meta((int)$user_id,'_damc_pro_login_history',true);
  return is_array($items)?array_slice($items,-12):array();
}

/** Anota los accesos exitosos; el identificador no permite reconstruir el agente de usuario. */
function damc_web_pro_login_record($user_login,$user){
  if(!$user instanceof WP_User)return;
  $uid=(int)$user->ID;
  $ua=isset($_SERVER['HTTP_USER_AGENT'])?substr((string)wp_unslash($_SERVER['HTTP_USER_AGENT']),0,512):'';
  $key=hash_hmac('sha256',$ua,wp_salt('auth'));
  $known=get_user_meta($uid,'_damc_pro_known_clients',true);
  if(!is_array($known))$known=array();
  $is_new=!in_array($key,$known,true);
  if($is_new){
    $known[]=$key;
    update_user_meta($uid,'_damc_pro_known_clients',array_slice(array_values(array_unique($known)),-20));
  }
  $client=function_exists('damc_web_detect_client')?damc_web_detect_client($ua):array();
  $items=damc_web_pro_security_entries($uid);
  $items[]=array(
    'time'=>current_time('mysql'),
    'device'=>sanitize_text_field($client['device']??'Dispositivo'),
    'browser'=>sanitize_text_field($client['browser']??'Navegador'),
    'new'=>$is_new?1:0,
  );
  update_user_meta($uid,'_damc_pro_login_history',array_slice($items,-12));
}
add_action('wp_login','damc_web_pro_login_record',15,2);

function damc_web_pro_clear_security_history(){
  if(!is_user_logged_in()) wp_die('Debes iniciar sesión.',403);
  $uid=get_current_user_id();
  check_admin_referer('damc_pro_clear_history_'.$uid,'damc_pro_nonce');
  delete_user_meta($uid,'_damc_pro_login_history');
  delete_user_meta($uid,'_damc_pro_known_clients');
  $url=add_query_arg('damc_security','cleared',damc_web_page_url('centro-de-cuenta'));
  wp_safe_redirect($url.'#seguridad');
  exit;
}
add_action('admin_post_damc_pro_clear_security_history','damc_web_pro_clear_security_history');

function damc_web_pro_render_security_history($uid){
  if(!is_user_logged_in() || (int)$uid!==get_current_user_id()) return;
  $items=array_reverse(damc_web_pro_security_entries($uid));
  ?>
  <div class="damc-security-pro" aria-label="Historial de accesos a tu cuenta">
    <header><div><span class="damc-security-pro-kicker">PROTECCIÓN DE ACCESO</span><h3>Historial de inicios de sesión</h3><p>Últimos 12 accesos correctos registrados por este sitio. Los dispositivos se reconocen de forma aproximada por el navegador; no se guarda tu IP ni tu ubicación.</p></div><span class="damc-security-pro-count"><?php echo esc_html(count($items)); ?> accesos</span></header>
    <?php if(!empty($_GET['damc_security']) && sanitize_key(wp_unslash($_GET['damc_security']))==='cleared'): ?><div class="notice success">Historial de accesos eliminado. El próximo dispositivo volverá a figurar como nuevo.</div><?php endif; ?>
    <div class="damc-security-pro-list">
      <?php if(!$items): ?><p>Aún no hay accesos registrados desde esta actualización.</p><?php endif; ?>
      <?php foreach($items as $item): ?>
      <div class="damc-security-pro-event">
        <span class="damc-security-pro-dot" aria-hidden="true"></span>
        <div><strong><?php echo esc_html(($item['device']??'Dispositivo').' · '.($item['browser']??'Navegador')); ?></strong><small><?php echo esc_html($item['time']?mysql2date('d/m/Y H:i',(string)$item['time']):''); ?></small></div>
        <span class="damc-security-pro-tag"><?php echo !empty($item['new'])?'Nuevo navegador':'Acceso correcto'; ?></span>
      </div>
      <?php endforeach; ?>
    </div>
    <footer>
      <a class="btn btn-secondary" href="#sesiones">Administrar sesiones</a>
      <?php if($items): ?><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="damc_pro_clear_security_history"><?php wp_nonce_field('damc_pro_clear_history_'.$uid,'damc_pro_nonce'); ?><button class="btn btn-secondary" type="submit">Borrar historial</button></form><?php endif; ?>
    </footer>
  </div>
  <?php
}
