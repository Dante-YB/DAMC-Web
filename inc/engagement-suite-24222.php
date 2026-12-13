<?php
/**
 * D.A.M.C Web 2.42.23 — Encuestas y Comunidad (sin selector Temas Premium).
 * Sólo funciones públicas: no altera rutas ni plantillas de login / wp-admin.
 */
if (!defined('ABSPATH')) exit;

function damc_24222_poll_defaults() {
  return array(array('id'=>'contenido-2026','question'=>'¿Qué contenido quieres ver próximamente en D.A.M.C?',
    'options'=>array('Videos y novedades','Transmisiones en vivo','Proyectos y tecnología','Contenido de la comunidad'),
    'active'=>true));
}
function damc_24222_polls() {
  $polls=get_option('damc_24222_polls',null);
  return is_array($polls) ? $polls : damc_24222_poll_defaults();
}
/** Crea páginas nuevas una sola vez; nunca sobreescribe contenido existente. */
function damc_24222_bootstrap() {
  if (get_option('damc_24222_installed')==='1') return;
  foreach (array(
    'encuestas'=>array('Encuestas D.A.M.C','page-encuestas.php','closed'),
    'comunidad'=>array('Comunidad D.A.M.C','page-comunidad.php','open')
  ) as $slug=>$spec) {
    $page=get_page_by_path($slug,OBJECT,'page');
    if ($page instanceof WP_Post) continue;
    $id=wp_insert_post(array('post_title'=>$spec[0], 'post_name'=>$slug,
      'post_type'=>'page','post_status'=>'publish','post_content'=>'', 'comment_status'=>$spec[2]),true);
    if (!is_wp_error($id) && $id) update_post_meta($id,'_wp_page_template',$spec[1]);
  }
  if (get_option('damc_24222_polls',null)===null) add_option('damc_24222_polls',damc_24222_poll_defaults(),'','no');
  update_option('damc_24222_installed','1',false);
}
add_action('init','damc_24222_bootstrap',30);

function damc_24222_enqueue() {
  if (is_admin() || is_page(array('login','validacion-facial')) || is_page_template('page-login.php')) return;
  $rel='/assets/css/engagement-suite-24222.css'; $file=get_template_directory().$rel;
  wp_enqueue_style('damc-engagement-24222',get_template_directory_uri().$rel,array('damc-web-style'),filemtime($file));
  $reljs='/assets/js/engagement-suite-24222.js'; $filejs=get_template_directory().$reljs;
  wp_enqueue_script('damc-engagement-24222',get_template_directory_uri().$reljs,array(),filemtime($filejs),true);
  wp_localize_script('damc-engagement-24222','damcEngage24222',array(
    'ajax'=>admin_url('admin-ajax.php'),'nonce'=>wp_create_nonce('damc_24222_public'),
    'voted'=>'Ya participaste en esta encuesta.','error'=>'No se pudo completar. Inténtalo de nuevo.',
    'liked'=>'Gracias por reaccionar.'));
}
add_action('wp_enqueue_scripts','damc_24222_enqueue',98);

/** El token anónimo se valida con la firma de WordPress y no contiene IP. */
function damc_24222_visitor() {
  if (is_user_logged_in()) return 'u:'.get_current_user_id();
  $raw=isset($_COOKIE['damc_24222_visitor'])?sanitize_text_field(wp_unslash($_COOKIE['damc_24222_visitor'])):'';
  if (preg_match('/^([a-f0-9]{32})\.([a-f0-9]{64})$/',$raw,$parts)
      && hash_equals(hash_hmac('sha256',$parts[1],wp_salt('auth')),$parts[2])) return 'a:'.$parts[1];
  // Sin cookies, se usa una huella temporal no reversible para limitar votos repetidos.
  return 'fallback:'.hash_hmac('sha256',($_SERVER['REMOTE_ADDR']??'').'|'.($_SERVER['HTTP_USER_AGENT']??''),wp_salt('nonce'));
}
function damc_24222_prepare_visitor() {
  if (is_admin() || !is_page(array('encuestas','comunidad')) || is_user_logged_in() || headers_sent()) return;
  $existing=isset($_COOKIE['damc_24222_visitor'])?sanitize_text_field(wp_unslash($_COOKIE['damc_24222_visitor'])):'';
  if (preg_match('/^([a-f0-9]{32})\.([a-f0-9]{64})$/',$existing,$m)
      && hash_equals(hash_hmac('sha256',$m[1],wp_salt('auth')),$m[2])) return;
  $token=bin2hex(random_bytes(16));$cookie=$token.'.'.hash_hmac('sha256',$token,wp_salt('auth'));
  setcookie('damc_24222_visitor',$cookie,array('expires'=>time()+31536000,'path'=>'/','secure'=>is_ssl(),'httponly'=>true,'samesite'=>'Lax'));
  $_COOKIE['damc_24222_visitor']=$cookie;
}
add_action('template_redirect','damc_24222_prepare_visitor',20);
function damc_24222_dedupe_key($type,$id) {
  return 'd24222_'.substr(hash_hmac('sha256',$type.'|'.$id.'|'.damc_24222_visitor(),wp_salt('secure_auth')),0,35);
}
function damc_24222_count($poll,$choice) {
  return max(0,(int)get_option('damc_24222_count_'.sanitize_key($poll).'_'.$choice,0));
}
function damc_24222_increment_option($name) {
  global $wpdb;
  add_option($name,0,'','no');
  $wpdb->query($wpdb->prepare("UPDATE {$wpdb->options} SET option_value=CAST(option_value AS UNSIGNED)+1 WHERE option_name=%s",$name));
  wp_cache_delete($name,'options');
  wp_cache_delete('alloptions','options');
  return (int)get_option($name,0);
}
function damc_24222_public_vote() {
  if (!check_ajax_referer('damc_24222_public','nonce',false)) wp_send_json_error(array('message'=>'Actualiza la página e inténtalo de nuevo.'),403);
  $id=isset($_POST['poll'])?sanitize_key(wp_unslash($_POST['poll'])):'';
  $choice=isset($_POST['choice'])?absint($_POST['choice']):-1;
  $poll=null;
  foreach (damc_24222_polls() as $item) if ($item['id']===$id) { $poll=$item;break; }
  if (!$poll || empty($poll['active']) || !array_key_exists($choice,$poll['options'])) wp_send_json_error(array('message'=>'Encuesta no disponible.'),404);
  $key=damc_24222_dedupe_key('poll',$id);
  if (get_transient($key)) wp_send_json_error(array('message'=>'Ya participaste en esta encuesta.'),409);
  // Control de abuso general; no guardamos direcciones IP en claro.
  $rate='d24222_r'.substr(hash_hmac('sha256',($_SERVER['REMOTE_ADDR']??'').'|'.gmdate('YmdH'),wp_salt('nonce')),0,30);
  if ((int)get_transient($rate)>=20) wp_send_json_error(array('message'=>'Demasiados intentos. Prueba más tarde.'),429);
  set_transient($rate,(int)get_transient($rate)+1,HOUR_IN_SECONDS);
  damc_24222_increment_option('damc_24222_count_'.$id.'_'.$choice);
  set_transient($key,'1',100*DAY_IN_SECONDS);
  $counts=array(); foreach ($poll['options'] as $i=>$label) $counts[]=damc_24222_count($id,$i);
  wp_send_json_success(array('counts'=>$counts,'total'=>array_sum($counts),'message'=>'¡Voto registrado!'));
}
add_action('wp_ajax_damc24222_vote','damc_24222_public_vote');
add_action('wp_ajax_nopriv_damc24222_vote','damc_24222_public_vote');

/** Alta y baja de encuestas desde su página pública por un administrador autenticado. */
function damc_24222_manage_polls() {
  if (!current_user_can('manage_options')) wp_die('No autorizado.',403);
  check_admin_referer('damc_24222_manage');
  $action=isset($_POST['poll_action'])?sanitize_key(wp_unslash($_POST['poll_action'])):'';
  $polls=damc_24222_polls();
  if ($action==='create' && count($polls)<12) {
    $question=isset($_POST['question'])?sanitize_text_field(wp_unslash($_POST['question'])):'';
    $raw=isset($_POST['options'])?sanitize_textarea_field(wp_unslash($_POST['options'])):'';
    $options=array_values(array_unique(array_filter(array_map('trim',preg_split('/\r?\n/',$raw)))));
    $options=array_slice(array_map('sanitize_text_field',$options),0,6);
    if (strlen($question)>=8 && count($options)>=2) {
      $polls[]=array('id'=>sanitize_key('poll-'.substr(str_replace('-','',wp_generate_uuid4()),0,16)),
        'question'=>(function_exists('mb_substr')?mb_substr($question,0,170):substr($question,0,170)),'options'=>array_map(function($s){return (function_exists('mb_substr')?mb_substr($s,0,90):substr($s,0,90));},$options),'active'=>true);
    }
  } elseif ($action==='delete') {
    $id=isset($_POST['poll'])?sanitize_key(wp_unslash($_POST['poll'])):'';
    $polls=array_values(array_filter($polls,function($p)use($id){return $p['id']!==$id;}));
  }
  update_option('damc_24222_polls',$polls,false);
  wp_safe_redirect(add_query_arg('guardado','1',home_url('/encuestas/')));
  exit;
}
add_action('admin_post_damc24222_manage','damc_24222_manage_polls');

/** Los mensajes de la comunidad siempre esperan aprobación de WordPress. */
function damc_24222_moderate($approved,$commentdata) {
  if ($approved==='spam' || $approved==='trash' || is_wp_error($approved)) return $approved;
  $community=get_page_by_path('comunidad',OBJECT,'page');
  if ($community && (int)$commentdata['comment_post_ID']===(int)$community->ID) return 0;
  return $approved;
}
add_filter('pre_comment_approved','damc_24222_moderate',10,2);
function damc_24222_reaction() {
  if (!check_ajax_referer('damc_24222_public','nonce',false)) wp_send_json_error(array('message'=>'Actualiza la página.'),403);
  $id=isset($_POST['comment'])?absint($_POST['comment']):0;
  $type=isset($_POST['reaction'])?sanitize_key(wp_unslash($_POST['reaction'])):'';
  if (!in_array($type,array('like','heart'),true)) wp_send_json_error(array('message'=>'Reacción inválida.'),400);
  $comment=get_comment($id);$community=get_page_by_path('comunidad',OBJECT,'page');
  if (!$comment || !$community || (int)$comment->comment_post_ID!==(int)$community->ID || $comment->comment_approved!=='1')
    wp_send_json_error(array('message'=>'Publicación no disponible.'),404);
  $key=damc_24222_dedupe_key('react',$id);
  if (get_transient($key)) wp_send_json_error(array('message'=>'Ya reaccionaste a esta publicación.'),409);
  global $wpdb;
  $meta='_damc_24222_'.$type;
  add_comment_meta($id,$meta,0,true);
  $wpdb->query($wpdb->prepare("UPDATE {$wpdb->commentmeta} SET meta_value=CAST(meta_value AS UNSIGNED)+1 WHERE comment_id=%d AND meta_key=%s",$id,$meta));
  wp_cache_delete($id,'comment_meta');
  set_transient($key,'1',100*DAY_IN_SECONDS);
  wp_send_json_success(array('count'=>(int)get_comment_meta($id,$meta,true),'message'=>'¡Gracias por participar!'));
}
add_action('wp_ajax_damc24222_react','damc_24222_reaction');
add_action('wp_ajax_nopriv_damc24222_react','damc_24222_reaction');
