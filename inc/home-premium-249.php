<?php
/**
 * D.A.M.C Web 2.42.9 — portada editorial premium, exclusivamente pública.
 * No registra menús admin, rutas REST, ni toca el login o el área de cuenta.
 */
if (!defined('ABSPATH')) exit;

function damc_249_is_home() {
    return is_front_page() || is_page('english');
}
function damc_249_home_body_class($classes) {
    if (damc_249_is_home()) { $classes[] = 'damc-home-249'; $classes[] = 'damc-home-2410'; }
    return $classes;
}
add_filter('body_class', 'damc_249_home_body_class', 24);
function damc_249_public_styles() {
    if (!damc_249_is_home()) return;
    $rel = '/assets/css/home-premium-249.css';
    $path = get_template_directory() . $rel;
    wp_enqueue_style('damc-home-premium-249', get_template_directory_uri() . $rel,
      array('damc-site-246'), is_file($path) ? filemtime($path) : damc_web_theme_version());
}
add_action('wp_enqueue_scripts', 'damc_249_public_styles', 85);

/** 2.42.10: estilo de la nueva portada, nunca se carga en wp-admin o login. */
function damc_2410_public_home_styles() {
    if (!damc_249_is_home()) return;
    $rel = '/assets/css/home-premium-2410.css';
    $path = get_template_directory() . $rel;
    wp_enqueue_style('damc-home-premium-2410', get_template_directory_uri() . $rel,
      array('damc-home-premium-249'), is_file($path) ? filemtime($path) : damc_web_theme_version());
}
add_action('wp_enqueue_scripts', 'damc_2410_public_home_styles', 86);
