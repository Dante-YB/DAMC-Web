<?php
/**
 * D.A.M.C Web v2.42.24 — Chat público moderado y perfiles voluntarios.
 * Sólo páginas públicas. No altera /login/, /wp-admin/ ni permisos del core.
 */
if (!defined('ABSPATH')) exit;

function damc24224_url($slug) {
  $page = get_page_by_path($slug, OBJECT, 'page');
  return $page ? get_permalink($page) : home_url('/' . $slug . '/');
}
function damc24224_install_pages() {
  if (get_option('damc24224_pages_created') === '1') return;
  $pages = array(
    'chat-comunidad' => array('Chat de la comunidad', 'page-chat-comunidad.php'),
    'miembros' => array('Miembros de la comunidad', 'page-miembros.php'),
    'mi-perfil' => array('Mi perfil de comunidad', 'page-mi-perfil.php'),
  );
  foreach ($pages as $slug => $entry) {
    if (get_page_by_path($slug, OBJECT, 'page')) continue;
    $id = wp_insert_post(array(
      'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $entry[0],
      'post_name' => $slug, 'post_content' => '', 'comment_status' => 'closed',
    ), true);
    if (!is_wp_error($id) && $id) update_post_meta($id, '_wp_page_template', $entry[1]);
  }
  update_option('damc24224_pages_created', '1', false);
}
add_action('init', 'damc24224_install_pages', 33);

function damc24224_public_profile($user_id) {
  return $user_id > 0 && get_user_meta($user_id, '_damc24224_profile_public', true) === '1';
}
function damc24224_trim_text($value, $max) {
  $value = trim((string)$value);
  return function_exists('mb_substr') ? mb_substr($value, 0, $max) : substr($value, 0, $max);
}
function damc24224_alias($user_id) {
  if (!damc24224_public_profile($user_id)) return 'Miembro';
  $alias = (string)get_user_meta($user_id, '_damc24224_alias', true);
  return $alias !== '' ? $alias : 'Miembro de D.A.M.C';
}
function damc24224_avatar($user_id) {
  if (!damc24224_public_profile($user_id)) return '💬';
  $avatar = (string)get_user_meta($user_id, '_damc24224_avatar', true);
  return in_array($avatar, array('✨','😎','🎮','💙','🚀','🎧','🐱','🌟'), true) ? $avatar : '✨';
}
function damc24224_profile_url($user_id) {
  if (!damc24224_public_profile($user_id)) return '';
  $user = get_userdata($user_id);
  return $user ? add_query_arg('perfil', $user->user_nicename, damc24224_url('miembros')) : '';
}

/** Edición solo por su propietario y únicamente desde la página pública. */
function damc24224_save_profile() {
  if (!is_page('mi-perfil') || ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') return;
  if (!is_user_logged_in()) wp_die('Inicia sesión para editar tu perfil.', '', array('response' => 403));
  $nonce = isset($_POST['damc24224_nonce']) ? sanitize_text_field(wp_unslash($_POST['damc24224_nonce'])) : '';
  if (!wp_verify_nonce($nonce, 'damc24224_profile_' . get_current_user_id()))
    wp_die('Sesión caducada. Recarga la página.', '', array('response' => 403));
  $user_id = get_current_user_id();
  $alias = isset($_POST['alias']) ? damc24224_trim_text(sanitize_text_field(wp_unslash($_POST['alias'])), 32) : '';
  $bio = isset($_POST['bio']) ? damc24224_trim_text(sanitize_textarea_field(wp_unslash($_POST['bio'])), 240) : '';
  $avatar = isset($_POST['avatar']) ? sanitize_text_field(wp_unslash($_POST['avatar'])) : '✨';
  $allowed = array('✨','😎','🎮','💙','🚀','🎧','🐱','🌟');
  if (!in_array($avatar, $allowed, true)) $avatar = '✨';
  $public = isset($_POST['public']) && $_POST['public'] === '1' ? '1' : '0';
  // Nunca se solicita ni se publica el correo, teléfono ni información privada.
  update_user_meta($user_id, '_damc24224_alias', $alias);
  update_user_meta($user_id, '_damc24224_bio', $bio);
  update_user_meta($user_id, '_damc24224_avatar', $avatar);
  update_user_meta($user_id, '_damc24224_profile_public', $public);
  wp_safe_redirect(add_query_arg('guardado', '1', damc24224_url('mi-perfil')));
  exit;
}
add_action('template_redirect', 'damc24224_save_profile', 15);

/** Reutiliza los comentarios nativos para la moderación, no altera el panel admin. */
function damc24224_chat_post_id() {
  $page = get_page_by_path('chat-comunidad', OBJECT, 'page');
  return $page ? (int)$page->ID : 0;
}
function damc24224_chat_message($comment) {
  $uid = (int)$comment->user_id;
  $alias = damc24224_alias($uid);
  return array(
    'id' => (int)$comment->comment_ID,
    'name' => $alias,
    'avatar' => damc24224_avatar($uid),
    'url' => damc24224_profile_url($uid),
    'message' => (string)$comment->comment_content,
    'time' => get_comment_date('j M · H:i', $comment),
    'datetime' => get_comment_date('c', $comment),
  );
}
function damc24224_chat_recent($after = 0) {
  $post_id = damc24224_chat_post_id();
  if (!$post_id) return array();
  $comments = get_comments(array(
    'post_id' => $post_id, 'status' => 'approve', 'type' => 'comment',
    'number' => 40, 'orderby' => 'comment_ID', 'order' => 'DESC',
  ));
  $result = array();
  foreach (array_reverse($comments) as $comment) {
    if ((int)$comment->comment_ID <= $after) continue;
    $result[] = damc24224_chat_message($comment);
  }
  return $result;
}
function damc24224_chat_fetch() {
  // Lectura pública: solo devuelve mensajes aprobados, sin correos o direcciones IP.
  $after = isset($_GET['after']) ? absint($_GET['after']) : 0;
  wp_send_json_success(array('messages' => damc24224_chat_recent($after)));
}
add_action('wp_ajax_damc24224_fetch_chat', 'damc24224_chat_fetch');
add_action('wp_ajax_nopriv_damc24224_fetch_chat', 'damc24224_chat_fetch');

function damc24224_chat_send() {
  if (!is_user_logged_in()) wp_send_json_error(array('message' => 'Inicia sesión para escribir.'), 401);
  if (!check_ajax_referer('damc24224_chat', 'nonce', false))
    wp_send_json_error(array('message' => 'Actualiza la página e inténtalo otra vez.'), 403);
  if (get_user_meta(get_current_user_id(), '_damc24224_chat_blocked', true) === '1')
    wp_send_json_error(array('message' => 'Tu cuenta no tiene permiso para participar.'), 403);
  $post_id = damc24224_chat_post_id();
  if (!$post_id) wp_send_json_error(array('message' => 'El chat no está disponible.'), 503);
  $raw = isset($_POST['message']) && is_string($_POST['message']) ? wp_unslash($_POST['message']) : '';
  $message = trim(sanitize_textarea_field($raw));
  $length = function_exists('mb_strlen') ? mb_strlen($message) : strlen($message);
  if ($length < 2 || $length > 500) wp_send_json_error(array('message' => 'Escribe entre 2 y 500 caracteres.'), 400);
  if (preg_match('~(?:https?://|www\.|mailto:)~i', $message))
    wp_send_json_error(array('message' => 'Por seguridad, el chat no acepta enlaces.'), 400);

  $uid = get_current_user_id();
  $cooldown = 'damc24224_chat_cool_' . $uid;
  $hour = 'damc24224_chat_hour_' . $uid;
  if (!current_user_can('moderate_comments') && get_transient($cooldown))
    wp_send_json_error(array('message' => 'Espera unos segundos antes de enviar otro mensaje.'), 429);
  if (!current_user_can('moderate_comments') && (int)get_transient($hour) >= 25)
    wp_send_json_error(array('message' => 'Alcanzaste el límite de mensajes por hora.'), 429);
  $pending = (int)get_comments(array('post_id' => $post_id, 'user_id' => $uid,
    'status' => 'hold', 'type' => 'comment', 'count' => true));
  if ($pending && !current_user_can('moderate_comments'))
    wp_send_json_error(array('message' => 'Tu primer mensaje está esperando aprobación.'), 409);

  $approved = (int)get_comments(array('post_id' => $post_id, 'user_id' => $uid,
    'status' => 'approve', 'type' => 'comment', 'count' => true));
  $is_approved = current_user_can('moderate_comments') || $approved > 0;
  $user = wp_get_current_user();
  $cid = wp_insert_comment(array(
    'comment_post_ID' => $post_id, 'user_id' => $uid,
    'comment_author' => $user->display_name, 'comment_author_email' => $user->user_email,
    'comment_content' => $message, 'comment_type' => 'comment',
    'comment_author_IP' => '', 'comment_agent' => 'DAMC community chat',
    'comment_approved' => $is_approved ? 1 : 0,
    'comment_date' => current_time('mysql'), 'comment_date_gmt' => current_time('mysql', true),
  ));
  if (!$cid) wp_send_json_error(array('message' => 'No se pudo guardar el mensaje.'), 500);
  set_transient($cooldown, 1, 7);
  set_transient($hour, (int)get_transient($hour) + 1, HOUR_IN_SECONDS);
  wp_send_json_success(array(
    'pending' => !$is_approved,
    'message' => $is_approved ? 'Mensaje publicado.' : 'Enviado para revisión. Un moderador aprobará tu primer mensaje.',
    'item' => $is_approved ? damc24224_chat_message(get_comment($cid)) : null,
  ));
}
add_action('wp_ajax_damc24224_send_chat', 'damc24224_chat_send');

function damc24224_assets() {
  if (is_admin() || !is_page(array('chat-comunidad', 'miembros', 'mi-perfil', 'comunidad'))) return;
  $css = '/assets/css/community-pro-24224.css';
  wp_enqueue_style('damc-community-pro-24224', get_template_directory_uri() . $css,
    array('damc-engagement-24222'), filemtime(get_template_directory() . $css));
  if (is_page('chat-comunidad')) {
    $js = '/assets/js/community-chat-24224.js';
    wp_enqueue_script('damc-community-chat-24224', get_template_directory_uri() . $js,
      array(), filemtime(get_template_directory() . $js), true);
    wp_localize_script('damc-community-chat-24224', 'damcChat24224', array(
      'ajax' => admin_url('admin-ajax.php'), 'nonce' => wp_create_nonce('damc24224_chat'),
    ));
  }
}
add_action('wp_enqueue_scripts', 'damc24224_assets', 105);
