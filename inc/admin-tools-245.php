<?php
/** D.A.M.C Web 2.42.5 · Menús de las cinco mejoras. */
if(!defined('ABSPATH'))exit;
function damc_245_admin_tools_menu(){
  if(!current_user_can('manage_options'))return;
  $parent='damc-web-settings';
  add_submenu_page($parent,'Administrador de sesiones','Sesiones','manage_options','damc-session-manager','damc_245_sessions_page');
  add_submenu_page($parent,'SEO Pro · Diagnóstico','SEO Pro · Diagnóstico','manage_options','damc-seo-audit','damc_245_seo_audit_page');
  add_submenu_page($parent,'Detector de errores 404','Errores 404','manage_options','damc-404-monitor','damc_245_404_page');
  add_submenu_page($parent,'Optimización de imágenes','Imágenes','manage_options','damc-image-pro','damc_245_media_page');
}
add_action('admin_menu','damc_245_admin_tools_menu',90);
function damc_245_admin_tools_styles($hook){
  $slug=isset($_GET['page'])?sanitize_key(wp_unslash($_GET['page'])):'';
  if(!in_array($slug,array('damc-session-manager','damc-seo-audit','damc-404-monitor','damc-image-pro'),true))return;
  $file=get_template_directory().'/assets/css/admin-suite-pro.css';
  wp_enqueue_style('damc-admin-suite',get_template_directory_uri().'/assets/css/admin-suite-pro.css',array('damc-web-admin'),filemtime($file));
}
add_action('admin_enqueue_scripts','damc_245_admin_tools_styles',40);
