<?php
/**
 * D.A.M.C Web Horizon – Inicio renovado.
 * Los módulos heredados (chat, D.A.M.C TV, encuestas, perfiles, ajustes,
 * cuentas, rebranding y accesibilidad) siguen registrados en functions.php.
 */
if (!defined('ABSPATH')) exit;
get_header();
$hz_settings = function_exists('damc_246_home_config') ? damc_246_home_config() : array('enabled'=>array());
$hz_on = isset($hz_settings['enabled']) ? $hz_settings['enabled'] : array();
$hz_enabled = static function ($key) use ($hz_on) {return !isset($hz_on[$key]) || (bool)$hz_on[$key];};
if ($hz_enabled('hero')) get_template_part('template-parts/home-horizon-hero');
if ($hz_enabled('updates')) get_template_part('template-parts/home-horizon-news');
if ($hz_enabled('explore')) get_template_part('template-parts/home-horizon-explore');
if ($hz_enabled('status') || $hz_enabled('tools')) get_template_part('template-parts/home-horizon-utilities');
if ($hz_enabled('contact')) get_template_part('template-parts/home-horizon-contact');
get_footer();
