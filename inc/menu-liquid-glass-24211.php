<?php
/**
 * D.A.M.C Web 2.42.11 — Estilo Liquid Glass exclusivo del menú público.
 * No afecta a wp-admin ni al formulario de inicio de sesión.
 */
if (!defined('ABSPATH')) exit;

function damc_24211_enqueue_liquid_glass_menu(){
    if (is_admin() || is_page('login') || is_page('vhod') || is_page_template('page-login.php')) {
        return;
    }
    $relative = '/assets/css/menu-liquid-glass-24211.css';
    $file = get_template_directory() . $relative;
    if (!is_file($file)) return;
    wp_enqueue_style(
        'damc-menu-liquid-glass-24211',
        get_template_directory_uri() . $relative,
        array('damc-web-presentation', 'damc-247-smart-menu'),
        (string) filemtime($file)
    );
}
add_action('wp_enqueue_scripts', 'damc_24211_enqueue_liquid_glass_menu', 120);

/** 2.42.12: mejora exclusiva del Liquid Glass para menús en PC (>=1025px).
 * Solo se carga en la parte pública: jamás afecta a /login/ ni al admin.
 * El CSS móvil anterior se conserva sin cambios.
 */
function damc_24212_enqueue_desktop_liquid_glass(){
    if (is_admin() || is_page('login') || is_page('vhod') || is_page_template('page-login.php')) {
        return;
    }
    $relative = '/assets/css/menu-liquid-glass-pc-24212.css';
    $file = get_template_directory() . $relative;
    if (!is_file($file)) return;
    wp_enqueue_style(
        'damc-menu-liquid-glass-pc-24212',
        get_template_directory_uri() . $relative,
        array('damc-menu-liquid-glass-24211'),
        (string) filemtime($file)
    );
}
add_action('wp_enqueue_scripts', 'damc_24212_enqueue_desktop_liquid_glass', 130);

/** 2.42.19: simplifica solo la navegación pública; la cuenta, Face ID y wp-admin quedan excluidos. */
function damc_24219_enqueue_compact_public_menu(){
    if (is_admin() || is_page('login') || is_page('vhod') || is_page_template('page-login.php') || is_page('avanza-contigo')) return;
    $relative = '/assets/css/menu-compact-24219.css';
    $file = get_template_directory() . $relative;
    if (is_file($file)) wp_enqueue_style('damc-compact-menu-24219', get_template_directory_uri() . $relative, array('damc-menu-liquid-glass-pc-24212'), (string)filemtime($file));
}
add_action('wp_enqueue_scripts','damc_24219_enqueue_compact_public_menu',140);

/** 2.42.21: menú público mejorado; excluye administración y login. */
function damc_24221_enqueue_signature_menu(){
  if (is_admin() || is_page('login') || is_page('vhod') || is_page_template('page-login.php') || is_page('avanza-contigo')) return;
  $css = '/assets/css/menu-signature-24221.css';
  $js = '/assets/js/menu-signature-24221.js';
  if (is_file(get_template_directory().$css)) wp_enqueue_style('damc-menu-signature-24221',get_template_directory_uri().$css,array('damc-compact-menu-24219'),filemtime(get_template_directory().$css));
  if (is_file(get_template_directory().$js)) wp_enqueue_script('damc-menu-signature-24221',get_template_directory_uri().$js,array('damc-web-theme'),filemtime(get_template_directory().$js),true);
}
add_action('wp_enqueue_scripts','damc_24221_enqueue_signature_menu',151);
