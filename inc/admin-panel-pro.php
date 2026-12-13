<?php
/** D.A.M.C Web 2.42.2 — herramientas de administración sin plugins ni servicios externos. */
if(!defined('ABSPATH'))exit;
function damc_web_pro_admin_menu(){
  if(!current_user_can('manage_options'))return;
  add_submenu_page('damc-web-settings','Panel D.A.M.C Pro','Panel Pro','manage_options','damc-admin-pro','damc_web_pro_admin_page');
}
add_action('admin_menu','damc_web_pro_admin_menu',60);

function damc_web_pro_admin_counts(){
  $summary=function_exists('damc_web_admin_dashboard_summary')?damc_web_admin_dashboard_summary():array();
  return wp_parse_args(is_array($summary)?$summary:array(),array('pages'=>0,'messages'=>0,'reports'=>0,'unread_messages'=>0,'open_reports'=>0));
}

function damc_web_pro_admin_tiles($minimal=false){
  $data=damc_web_pro_admin_counts();
  $tiles=array(
    array('Páginas',(int)$data['pages'],admin_url('edit.php?post_type=page'),'dashicons-admin-page'),
    array('Mensajes nuevos',(int)$data['unread_messages'],admin_url('edit.php?post_type=damc_message'),'dashicons-email-alt'),
    array('Reportes abiertos',(int)$data['open_reports'],admin_url('edit.php?post_type=damc_report'),'dashicons-warning'),
    array('Sesiones actuales',damc_web_pro_admin_session_total(),admin_url('admin.php?page=damc-session-manager'),'dashicons-shield'),
  );
  echo '<div class="damc-pro-tiles'.($minimal?' is-compact':'').'">';
  foreach($tiles as $tile){
    echo '<a class="damc-pro-tile" href="'.esc_url($tile[2]).'"><span class="dashicons '.esc_attr($tile[3]).'"></span><small>'.esc_html($tile[0]).'</small><strong>'.esc_html($tile[1]).'</strong><em>Ver detalles →</em></a>';
  }
  echo '</div>';
}
function damc_web_pro_admin_session_total(){
  if(!class_exists('WP_Session_Tokens'))return 0;
  $manager=WP_Session_Tokens::get_instance(get_current_user_id());
  $all=$manager->get_all();
  return is_array($all)?count($all):0;
}

function damc_web_pro_admin_page(){
  if(!current_user_can('manage_options'))wp_die('No tienes acceso.',403);
  ?>
  <div class="wrap damc-pro-admin">
    <header class="damc-pro-admin-header"><div><span class="damc-pro-kicker">D.A.M.C WEB · ADMINISTRACIÓN</span><h1>Panel D.A.M.C Pro</h1><p>Resumen rápido, seguridad y mantenimiento del sitio.</p></div><span class="damc-pro-version">v<?php echo esc_html(damc_web_theme_version()); ?></span></header>
    <?php damc_web_pro_admin_tiles(); ?>
    <div class="damc-pro-admin-columns">
      <section class="damc-pro-admin-card"><h2>Estado técnico</h2>
        <dl><div><dt>Servicio</dt><dd><?php echo esc_html(damc_web_status_label()); ?></dd></div>
        <div><dt>WordPress</dt><dd><?php echo esc_html(get_bloginfo('version')); ?></dd></div>
        <div><dt>PHP</dt><dd><?php echo esc_html(PHP_VERSION); ?></dd></div>
        <div><dt>HTTPS</dt><dd><?php echo is_ssl()?'Activo':'Sin HTTPS detectado'; ?></dd></div>
        <div><dt>Versión del tema</dt><dd><?php echo esc_html(damc_web_theme_version()); ?></dd></div></dl>
        <p class="description">Los datos se obtienen de WordPress; este panel no realiza pruebas externas de velocidad.</p>
      </section>
      <section class="damc-pro-admin-card"><h2>Accesos rápidos</h2><div class="damc-pro-admin-links">
        <a href="<?php echo esc_url(admin_url('admin.php?page=damc-web-settings')); ?>">Estado y mantenimiento <span>↗</span></a>
        <a href="<?php echo esc_url(admin_url('site-health.php')); ?>">Salud del sitio <span>↗</span></a>
        <a href="<?php echo esc_url(admin_url('customize.php')); ?>">Personalizador de WordPress <span>↗</span></a>
        <a href="<?php echo esc_url(damc_web_page_url('centro-de-cuenta').'#seguridad'); ?>">Centro de seguridad <span>↗</span></a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=damc-activity-pro')); ?>">Registro de actividad <span>↗</span></a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=damc-security-pro')); ?>">Seguridad avanzada <span>↗</span></a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=damc-performance-pro')); ?>">Rendimiento PHP <span>↗</span></a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=damc-backups-pro')); ?>">Copias de configuración <span>↗</span></a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=damc-appearance-pro')); ?>">Apariencia Pro <span>↗</span></a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=damc-session-manager')); ?>">Administrador de sesiones <span>↗</span></a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=damc-seo-audit')); ?>">Diagnóstico SEO <span>↗</span></a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=damc-404-monitor')); ?>">Detector de errores 404 <span>↗</span></a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=damc-image-pro')); ?>">Optimización de imágenes <span>↗</span></a>

        <a href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener noreferrer">Abrir sitio público <span>↗</span></a>
      </div></section>
    </div>
  </div>
  <?php
}
function damc_web_pro_dashboard_widget(){
  if(!current_user_can('manage_options'))return;
  damc_web_pro_admin_tiles(true);
  echo '<p><a class="button button-primary" href="'.esc_url(admin_url('admin.php?page=damc-admin-pro')).'">Abrir Panel Pro</a></p>';
}
function damc_web_pro_add_dashboard_widget(){
  if(!current_user_can('manage_options'))return;
  wp_add_dashboard_widget('damc_pro_quick_view','D.A.M.C Pro · Vista rápida','damc_web_pro_dashboard_widget');
}
add_action('wp_dashboard_setup','damc_web_pro_add_dashboard_widget',200);

function damc_web_pro_admin_styles($hook){
  if($hook!=='index.php' && strpos((string)$hook,'damc-admin-pro')===false)return;
  $file=get_template_directory().'/assets/css/admin-pro.css';
  wp_enqueue_style('damc-web-admin-pro',get_template_directory_uri().'/assets/css/admin-pro.css',array('damc-web-admin'),file_exists($file)?filemtime($file):damc_web_theme_version());
}
add_action('admin_enqueue_scripts','damc_web_pro_admin_styles',30);
