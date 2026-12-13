<?php
/** D.A.M.C Web 2.42.4 — menú de módulos Pro del administrador. */
if(!defined('ABSPATH'))exit;
function damc_pro_suite_menu(){
  if(!current_user_can('manage_options'))return;
  $parent='damc-web-settings';
  $items=array(
    array('Registro de actividad','Actividad','damc-activity-pro','damc_pro_activity_page'),
    array('Seguridad avanzada','Seguridad avanzada','damc-security-pro','damc_pro_security_page'),
    array('Panel de rendimiento','Rendimiento','damc-performance-pro','damc_pro_perf_page'),
    array('Gestor de copias','Copias de seguridad','damc-backups-pro','damc_pro_backup_page'),
    array('Panel de apariencia Pro','Apariencia Pro','damc-appearance-pro','damc_pro_appearance_page'),
  );
  foreach($items as $item)add_submenu_page($parent,$item[0],$item[1],'manage_options',$item[2],$item[3]);
}
add_action('admin_menu','damc_pro_suite_menu',80);

function damc_pro_suite_assets($hook){
  $slug=isset($_GET['page'])?sanitize_key(wp_unslash($_GET['page'])):'';
  if(!in_array($slug,array('damc-activity-pro','damc-security-pro','damc-performance-pro','damc-backups-pro','damc-appearance-pro','damc-admin-pro'),true))return;
  $file=get_template_directory().'/assets/css/admin-suite-pro.css';
  wp_enqueue_style('damc-admin-suite',get_template_directory_uri().'/assets/css/admin-suite-pro.css',array('damc-web-admin'),filemtime($file));
}
add_action('admin_enqueue_scripts','damc_pro_suite_assets',35);
