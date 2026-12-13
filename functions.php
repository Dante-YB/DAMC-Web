<?php
if (!defined('ABSPATH')) exit;

/** D.A.M.C Web 2.42.8 · Protección, Live Studio, actualizador y Cuenta Pro. */



/** 2.42.3: personaliza únicamente el texto inferior de /wp-admin/. */
function damc_web_admin_footer_brand($original_text){
  return 'D.A.M.C';
}
add_filter('admin_footer_text','damc_web_admin_footer_brand',9999);


/**
 * Devuelve la versión real del tema D.A.M.C leyendo directamente style.css.
 * Evita mostrar una versión obsoleta cuando WordPress/child-theme mantiene metadata antigua.
 */
function damc_web_theme_version(){
  static $version = null;
  if ($version !== null) return $version;

  $stylesheet = trailingslashit(get_stylesheet_directory()).'style.css';
  $template   = trailingslashit(get_template_directory()).'style.css';
  $candidate  = file_exists($stylesheet) ? $stylesheet : $template;

  if (file_exists($candidate)) {
    $data = get_file_data($candidate, array('Version' => 'Version'), 'theme');
    if (!empty($data['Version'])) {
      $version = sanitize_text_field($data['Version']);
      return $version;
    }
  }

  $theme = wp_get_theme(get_stylesheet());
  $version = (string) $theme->get('Version');
  if ($version === '') $version = '2.28.0';
  return $version;
}


/**
 * D.A.M.C Web Complete
 * Base limpia: sin loaders, sin interceptores globales de enlaces y sin redirecciones JS.
 */

function damc_web_setup(){
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
  register_nav_menus(array(
    'primary' => __('Menú principal','damc-web'),
    'english' => __('English Menu','damc-web'),
    'avanza'  => __('Menú Avanza contigo','damc-web'),
  ));
}
add_action('after_setup_theme','damc_web_setup');

function damc_web_assets(){
  $min_style = get_template_directory().'/assets/css/site.min.css';
  $style_ver = file_exists($min_style) ? filemtime($min_style) : damc_web_theme_version();
  wp_enqueue_style('damc-web-style', get_template_directory_uri().'/assets/css/site.min.css', array(), $style_ver);

  $presentation = get_template_directory().'/assets/css/presentation.css';
  wp_enqueue_style('damc-web-presentation', get_template_directory_uri().'/assets/css/presentation.css', array('damc-web-style'), file_exists($presentation) ? filemtime($presentation) : damc_web_theme_version());

  $script = get_template_directory().'/assets/js/theme.js';
  wp_enqueue_script('damc-web-theme', get_template_directory_uri().'/assets/js/theme.js', array(), file_exists($script) ? filemtime($script) : damc_web_theme_version(), true);
  if(function_exists('wp_script_add_data')) wp_script_add_data('damc-web-theme','strategy','defer');

  $motion_js = get_template_directory().'/assets/js/motion.js';
  wp_enqueue_script('damc-web-motion', get_template_directory_uri().'/assets/js/motion.js', array('damc-web-theme'), filemtime($motion_js), true);

  if(is_page('sismos') || (function_exists('damc_web_is_sismos_request') && damc_web_is_sismos_request())){
    wp_enqueue_style('leaflet','https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',array(),'1.9.4');
    wp_enqueue_script('leaflet','https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',array(),'1.9.4',true);
    if(function_exists('wp_script_add_data')) wp_script_add_data('leaflet','strategy','defer');
  }

  if(function_exists('damc_web_recaptcha_is_enabled') && damc_web_recaptcha_is_enabled() && damc_web_page_uses_captcha()){
    wp_enqueue_script('google-recaptcha','https://www.google.com/recaptcha/api.js?hl='.(damc_web_is_english_section()?'en':'es'),array(),null,true);
    if(function_exists('wp_script_add_data')) wp_script_add_data('google-recaptcha','strategy','defer');
  }
}
add_action('wp_enqueue_scripts','damc_web_assets');

/** D.A.M.C Web v2.46.0 — refinamiento visual público; excluye acceso y administración. */
function damc_2460_public_refinement_assets(){
  if(is_admin() || is_page('login') || is_page('vhod') || is_page_template('page-login.php')) return;
  $relative='/assets/css/release-2460.css';
  $file=get_template_directory().$relative;
  if(is_file($file)){
    wp_enqueue_style('damc-release-2460',get_template_directory_uri().$relative,array('damc-web-presentation'),filemtime($file));
  }
}
add_action('wp_enqueue_scripts','damc_2460_public_refinement_assets',125);

/** D.A.M.C Web v2.46.7 — Executive Edition; solo presentación pública. */
function damc_2467_executive_edition_assets(){
  if(is_admin() || is_page('login') || is_page('vhod') || is_page_template('page-login.php')) return;
  $relative='/assets/css/executive-edition-2467.css';
  $file=get_template_directory().$relative;
  if(is_file($file)){
    wp_enqueue_style('damc-executive-edition-2467',get_template_directory_uri().$relative,array('damc-release-2460'),filemtime($file));
  }
}
add_action('wp_enqueue_scripts','damc_2467_executive_edition_assets',126);


/**
 * D.A.M.C Web 1.7.1 · Speed Pro
 * Optimización conservadora: reduce trabajo temprano sin interferir con plugins.
 */
function damc_web_speed_cleanup(){
  // WordPress ya funciona sin el paquete de emojis en navegadores modernos.
  remove_action('wp_head','print_emoji_detection_script',7);
  remove_action('wp_print_styles','print_emoji_styles');
  remove_action('admin_print_scripts','print_emoji_detection_script');
  remove_action('admin_print_styles','print_emoji_styles');
  remove_filter('the_content_feed','wp_staticize_emoji');
  remove_filter('comment_text_rss','wp_staticize_emoji');
  remove_filter('wp_mail','wp_staticize_emoji_for_email');
}
add_action('init','damc_web_speed_cleanup');
add_filter('emoji_svg_url','__return_false');

function damc_web_speed_script_loader_tag($tag,$handle,$src){
  if(in_array($handle,array('damc-web-theme','leaflet'),true) && strpos($tag,' defer')===false){
    return str_replace(' src=', ' defer src=', $tag);
  }
  if($handle==='google-recaptcha'){
    if(strpos($tag,' async')===false) $tag=str_replace(' src=', ' async src=', $tag);
    if(strpos($tag,' defer')===false) $tag=str_replace(' src=', ' defer src=', $tag);
  }
  return $tag;
}
add_filter('script_loader_tag','damc_web_speed_script_loader_tag',10,3);

function damc_web_speed_resource_hints($urls,$relation_type){
  if($relation_type==='preconnect'){
    if(function_exists('damc_web_recaptcha_is_enabled') && damc_web_recaptcha_is_enabled() && damc_web_page_uses_captcha()){
      $urls[]='https://www.google.com';
      $urls[]='https://www.gstatic.com';
    }
    if(is_page('sismos') || (function_exists('damc_web_is_sismos_request') && damc_web_is_sismos_request())){
      $urls[]='https://unpkg.com';
    }
  }
  return array_values(array_unique($urls,SORT_REGULAR));
}
add_filter('wp_resource_hints','damc_web_speed_resource_hints',10,2);

/**
 * 2.32.16 · Speed+: elimina recursos de WordPress que estas plantillas no usan.
 * No se aplica a entradas/blog para conservar compatibilidad con bloques.
 */
function damc_web_speed_is_custom_view(){
  if(is_front_page()) return true;
  if(function_exists('damc_web_is_english_section') && damc_web_is_english_section()) return true;
  if(function_exists('damc_web_is_gabinete_2046_request') && damc_web_is_gabinete_2046_request()) return true;
  if(!is_page()) return false;
  $slugs=array(
    'perfil','juan','equipo','en-vivo','contacto','escribenos','sismos',
    'preguntas-frecuentes','estado-del-sitio','status','reportar-error','estado-reporte',
    'errores-del-sitio','mensajes-contacto','centro-de-cuenta','mapa-del-sitio',
    'politica-de-privacidad','terminos-y-condiciones','avanza-contigo',
    'gabinete-presidencial-2046','login','instagram-hackeada'
  );
  global $post;
  return $post instanceof WP_Post && in_array($post->post_name,$slugs,true);
}
function damc_web_speed_dequeue_unused_core_assets(){
  if(!damc_web_speed_is_custom_view()) return;

  wp_dequeue_script('wp-embed');

  if(!is_user_logged_in()) wp_dequeue_style('dashicons');

  foreach(array('wp-block-library','wp-block-library-theme','classic-theme-styles','global-styles') as $handle){
    wp_dequeue_style($handle);
  }
}
add_action('wp_enqueue_scripts','damc_web_speed_dequeue_unused_core_assets',100);

function damc_web_speed_head_cleanup(){
  remove_action('wp_head','rsd_link');
  remove_action('wp_head','wlwmanifest_link');
  remove_action('wp_head','wp_shortlink_wp_head',10);
  remove_action('wp_head','wp_oembed_add_discovery_links');
  remove_action('wp_head','wp_oembed_add_host_js');
}
add_action('init','damc_web_speed_head_cleanup',20);



function damc_web_customize($wp_customize){
  $wp_customize->add_section('damc_web_home', array('title'=>'D.A.M.C Web · Sitio','priority'=>30));
  $fields = array(
    'damc_hero_title'=>array('Título principal','D.A.M.C Web'),
    'damc_hero_text'=>array('Texto principal','Un espacio digital para contenido, proyectos, novedades y contacto.'),
    'damc_profile_text'=>array('Descripción de Perfil','Conoce más sobre D.A.M.C, el proyecto y su identidad digital.'),
    'damc_team_text'=>array('Texto de Equipo','Personas y roles que colaboran con el proyecto.'),
  );
  foreach($fields as $id=>$data){
    $wp_customize->add_setting($id,array('default'=>$data[1],'sanitize_callback'=>'sanitize_text_field'));
    $wp_customize->add_control($id,array('label'=>$data[0],'section'=>'damc_web_home','type'=>'text'));
  }
  $wp_customize->add_setting('damc_contact_email',array('default'=>get_option('admin_email'),'sanitize_callback'=>'sanitize_email'));
  $wp_customize->add_control('damc_contact_email',array('label'=>'Correo de contacto','section'=>'damc_web_home','type'=>'email'));
  $wp_customize->add_setting('damc_live_url',array('default'=>'','sanitize_callback'=>'esc_url_raw'));
  $wp_customize->add_control('damc_live_url',array('label'=>'URL de video/directo','section'=>'damc_web_home','type'=>'url'));

  $wp_customize->add_setting('damc_live_status',array('default'=>'soon','sanitize_callback'=>function($value){
    return in_array($value,array('soon','live','ended','offline'),true) ? $value : 'soon';
  }));
  $wp_customize->add_control('damc_live_status',array(
    'label'=>'Estado de En Vivo','section'=>'damc_web_home','type'=>'select',
    'choices'=>array('soon'=>'Próximamente','live'=>'En Vivo','ended'=>'Finalizado','offline'=>'Sin emisión')
  ));
  $wp_customize->add_setting('damc_live_title',array('default'=>'D.A.M.C En Vivo','sanitize_callback'=>'sanitize_text_field'));
  $wp_customize->add_control('damc_live_title',array('label'=>'Título de la transmisión','section'=>'damc_web_home','type'=>'text'));
  // Fecha del directo: mantenemos el campo completo por compatibilidad y añadimos Día/Mes/Año separados.
  $wp_customize->add_setting('damc_live_date',array('default'=>'','sanitize_callback'=>'sanitize_text_field'));
  $wp_customize->add_control('damc_live_date',array('label'=>'Fecha completa del directo (opcional)','description'=>'Puedes usar este selector o completar Día, Mes y Año por separado.','section'=>'damc_web_home','type'=>'date'));

  $wp_customize->add_setting('damc_live_day',array('default'=>'','sanitize_callback'=>function($value){
    $value = absint($value); return ($value >= 1 && $value <= 31) ? (string)$value : '';
  }));
  $wp_customize->add_control('damc_live_day',array('label'=>'Día del directo','section'=>'damc_web_home','type'=>'number','input_attrs'=>array('min'=>1,'max'=>31,'step'=>1)));

  $wp_customize->add_setting('damc_live_month',array('default'=>'','sanitize_callback'=>function($value){
    $value = absint($value); return ($value >= 1 && $value <= 12) ? (string)$value : '';
  }));
  $wp_customize->add_control('damc_live_month',array(
    'label'=>'Mes del directo','section'=>'damc_web_home','type'=>'select',
    'choices'=>array(''=>'Seleccionar mes','1'=>'Enero','2'=>'Febrero','3'=>'Marzo','4'=>'Abril','5'=>'Mayo','6'=>'Junio','7'=>'Julio','8'=>'Agosto','9'=>'Septiembre','10'=>'Octubre','11'=>'Noviembre','12'=>'Diciembre')
  ));

  $wp_customize->add_setting('damc_live_year',array('default'=>'','sanitize_callback'=>function($value){
    $value = absint($value); return ($value >= 2000 && $value <= 2100) ? (string)$value : '';
  }));
  $wp_customize->add_control('damc_live_year',array('label'=>'Año del directo','section'=>'damc_web_home','type'=>'number','input_attrs'=>array('min'=>2000,'max'=>2100,'step'=>1)));
  $wp_customize->add_setting('damc_live_schedule',array('default'=>'','sanitize_callback'=>'sanitize_text_field'));
  $wp_customize->add_control('damc_live_schedule',array('label'=>'Hora / horario del directo','description'=>'Ej.: 20:00','section'=>'damc_web_home','type'=>'text'));
  $wp_customize->add_setting('damc_live_platform',array('default'=>'YouTube','sanitize_callback'=>'sanitize_text_field'));
  $wp_customize->add_control('damc_live_platform',array('label'=>'Plataforma del directo','section'=>'damc_web_home','type'=>'text'));

  $wp_customize->add_section('damc_web_social', array('title'=>'D.A.M.C Web · Redes sociales','priority'=>31));
  foreach(array('instagram'=>'Instagram','youtube'=>'YouTube','tiktok'=>'TikTok','x'=>'X / Twitter','linktree'=>'Linktree','website'=>'Sitio externo') as $id=>$label){
    $wp_customize->add_setting('damc_social_'.$id,array('default'=>'','sanitize_callback'=>'esc_url_raw'));
    $wp_customize->add_control('damc_social_'.$id,array('label'=>$label,'section'=>'damc_web_social','type'=>'url'));
  }
  $wp_customize->add_setting('damc_social_secondary_note',array('sanitize_callback'=>'sanitize_text_field','default'=>''));
  $wp_customize->add_control(new WP_Customize_Control($wp_customize,'damc_social_secondary_note',array(
    'section'=>'damc_web_social',
    'type'=>'hidden',
    'description'=>'Cuentas secundarias: usa estos campos si tienes otro perfil en X, Instagram, YouTube o TikTok.'
  )));
  foreach(array('instagram'=>'Instagram · Cuenta 2','youtube'=>'YouTube · Cuenta 2','tiktok'=>'TikTok · Cuenta 2','x'=>'X / Twitter · Cuenta 2') as $id=>$label){
    $wp_customize->add_setting('damc_social_alt_'.$id,array('default'=>'','sanitize_callback'=>'esc_url_raw'));
    $wp_customize->add_control('damc_social_alt_'.$id,array('label'=>$label,'section'=>'damc_web_social','type'=>'url'));
  }
}
add_action('customize_register','damc_web_customize');

function damc_web_page_url($slug){
  $page = get_page_by_path($slug, OBJECT, 'page');
  return $page ? get_permalink($page) : home_url('/'.trim($slug,'/').'/');
}

function damc_web_internal_slugs(){
  return array('centro-de-cuenta','errores-del-sitio','mensajes-contacto','estado-reporte','login');
}

function damc_web_get_ip(){
  return isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '';
}

function damc_web_detect_client($ua=''){
  if (!$ua) $ua = isset($_SERVER['HTTP_USER_AGENT']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_USER_AGENT'])) : '';
  $os = 'Desconocido';
  if (stripos($ua,'Android')!==false) $os='Android';
  elseif (preg_match('/iPhone|iPad|iPod/i',$ua)) $os='iOS / iPadOS';
  elseif (stripos($ua,'Windows')!==false) $os='Windows';
  elseif (stripos($ua,'Mac OS X')!==false || stripos($ua,'Macintosh')!==false) $os='macOS';
  elseif (stripos($ua,'Linux')!==false) $os='Linux';

  $device = 'PC';
  if (preg_match('/iPad|Tablet/i',$ua) || (stripos($ua,'Android')!==false && stripos($ua,'Mobile')===false)) $device='Tablet';
  elseif (preg_match('/Mobile|iPhone|iPod/i',$ua) || (stripos($ua,'Android')!==false && stripos($ua,'Mobile')!==false)) $device='Celular';

  $device_name=$device;
  if(stripos($ua,'iPhone')!==false)$device_name='iPhone';
  elseif(stripos($ua,'iPad')!==false)$device_name='iPad';
  elseif(stripos($ua,'Android')!==false && preg_match('/Android[^;]*;\s*([^;\)]+?)(?:\s+Build\/|;|\))/i',$ua,$dm))$device_name=trim($dm[1]);

  $browser='Navegador';
  if (stripos($ua,'Edg/')!==false) $browser='Microsoft Edge';
  elseif (stripos($ua,'OPR/')!==false) $browser='Opera';
  elseif (stripos($ua,'Chrome/')!==false) $browser='Chrome';
  elseif (stripos($ua,'Firefox/')!==false) $browser='Firefox';
  elseif (stripos($ua,'Safari/')!==false) $browser='Safari';
  return array('os'=>$os,'device'=>$device,'device_name'=>$device_name,'browser'=>$browser,'ua'=>$ua);
}

function damc_web_statuses(){
  return array(
    'operational'=>array('Todo funcionando','success'),
    'minor'=>array('Incidencia leve','warning'),
    'degraded'=>array('Servicio degradado','warning'),
    'partial'=>array('Interrupción parcial','danger'),
    'down'=>array('Fuera de servicio','danger'),
    'maintenance'=>array('Mantenimiento','info'),
  );
}
function damc_web_status_key(){
  $v = (string)get_option('damc_site_status','operational');
  if($v==='operational' && function_exists('damc_web_section_effective_status') && damc_web_section_effective_status()) return 'partial';
  return array_key_exists($v,damc_web_statuses()) ? $v : 'operational';
}
function damc_web_status_label(){
  if(function_exists('damc_web_section_effective_status') && damc_web_section_effective_status()) return damc_web_is_english_section()?'Section maintenance':'Mantenimiento por sección';
  if (function_exists('damc_web_is_english_section') && damc_web_is_english_section()) {
    $en=array('operational'=>'All systems operational','minor'=>'Minor issue','degraded'=>'Degraded service','partial'=>'Partial outage','down'=>'Service unavailable','maintenance'=>'Maintenance');
    return $en[damc_web_status_key()] ?? 'Site status';
  }
  $s=damc_web_statuses(); return $s[damc_web_status_key()][0];
}
function damc_web_status_class(){
  if(function_exists('damc_web_section_effective_status') && damc_web_section_effective_status()) return 'info';
  $s=damc_web_statuses(); return $s[damc_web_status_key()][1];
}
function damc_web_normalize_status_text($text){
  $text=(string)$text;
  if(function_exists('remove_accents')) $text=remove_accents($text);
  $text=strtolower($text);
  $text=preg_replace('/[^a-z0-9]+/',' ',$text);
  return trim((string)$text);
}
function damc_web_status_detail_matches($detail,$needles){
  $detail=damc_web_normalize_status_text($detail);
  if($detail==='') return false;
  foreach((array)$needles as $needle){
    $needle=damc_web_normalize_status_text($needle);
    if($needle!=='' && strpos(' '.$detail.' ',' '.$needle.' ')!==false) return true;
    if($needle!=='' && strpos($detail,$needle)!==false) return true;
  }
  return false;
}
function damc_web_service_public_status($service,$current='',$detail=''){
  if(function_exists('damc_web_section_service_status') && ($section=damc_web_section_service_status($service))) return $section;
  $current=$current?:damc_web_status_key();
  $detail=(string)$detail;
  $services=array(
    'site'=>array('sitio','sitio web','web','pagina','pagina web','inicio','home'),
    'server'=>array('servidor','servidor web','hosting','infraestructura','api'),
    'contact'=>array('contacto','formulario','correo','email','mensajes'),
    'reports'=>array('reportes','reporte','errores','soporte','incidencias')
  );
  $matched=isset($services[$service]) ? damc_web_status_detail_matches($detail,$services[$service]) : false;
  $status_key='operational';
  if($current==='operational'){
    $status_key='operational';
  } elseif($service==='server'){
    $status_key=$matched ? $current : 'operational';
  } elseif($detail===''){
    $status_key=$current;
  } else {
    $status_key=$matched ? $current : 'operational';
  }
  $statuses=damc_web_statuses();
  $label=$statuses[$status_key][0]??'Todo funcionando';
  if($service==='server' && $status_key==='operational') $label='En línea';
  return array(
    'key'=>$status_key,
    'label'=>$label,
    'class'=>$statuses[$status_key][1]??'success',
    'matched'=>$matched,
  );
}




/**
 * D.A.M.C Web 2.32.3 · elimina definitivamente el antiguo mini-sitio /ruso/.
 * También borra sus páginas hijas y elementos de menú que apuntaban a ellas.
 */
function damc_web_remove_russian_pages_once(){
  if (get_option('damc_removed_ruso_version') === '2.32.3') return;

  $ids = array();
  $parent = get_page_by_path('ruso', OBJECT, 'page');

  if ($parent instanceof WP_Post) {
    $children = get_pages(array(
      'post_type'   => 'page',
      'post_status' => array('publish','draft','private','pending','trash'),
      'child_of'    => (int) $parent->ID,
      'sort_column' => 'menu_order,post_title',
    ));
    foreach ($children as $child) $ids[] = (int) $child->ID;
    $ids[] = (int) $parent->ID;
  }

  // Limpia también páginas antiguas que hubieran quedado con la plantilla rusa.
  $legacy = get_posts(array(
    'post_type'      => 'page',
    'post_status'    => 'any',
    'posts_per_page' => -1,
    'fields'         => 'ids',
    'meta_key'       => '_wp_page_template',
    'meta_value'     => 'page-ruso-section.php',
  ));
  foreach ($legacy as $legacy_id) $ids[] = (int) $legacy_id;

  $ids = array_values(array_unique(array_filter($ids)));

  // Borra primero accesos de menús que apuntaban a esas páginas.
  foreach ($ids as $page_id) {
    $menu_items = get_posts(array(
      'post_type'      => 'nav_menu_item',
      'post_status'    => 'any',
      'posts_per_page' => -1,
      'fields'         => 'ids',
      'meta_key'       => '_menu_item_object_id',
      'meta_value'     => (string) $page_id,
    ));
    foreach ($menu_items as $menu_item_id) {
      wp_delete_post((int) $menu_item_id, true);
    }
  }

  // Hijas antes que el padre.
  $ids = array_reverse($ids);
  foreach ($ids as $page_id) {
    if (get_post_type($page_id) === 'page') wp_delete_post($page_id, true);
  }

  update_option('damc_removed_ruso_version','2.32.3',false);
  flush_rewrite_rules(false);
}
add_action('after_switch_theme','damc_web_remove_russian_pages_once',1);
add_action('admin_init','damc_web_remove_russian_pages_once',1);



/** D.A.M.C Web 2.32.6 · versión inglesa completa. */
function damc_web_is_english_section(){
  if (is_404()) {
    $request_path=wp_parse_url(wp_unslash($_SERVER['REQUEST_URI'] ?? ''),PHP_URL_PATH);
    $english_path=wp_parse_url(home_url('/english/'),PHP_URL_PATH);
    if (is_string($request_path) && is_string($english_path) && strpos($request_path,trailingslashit($english_path))===0) return true;
  }
  if (is_search() && isset($_GET['damc_lang']) && sanitize_key(wp_unslash($_GET['damc_lang']))==='en') return true;
  if (is_singular('post')) {
    $article_ui=isset($_GET['damc_lang']) && is_string($_GET['damc_lang'])?sanitize_key(wp_unslash($_GET['damc_lang'])):'';
    if(in_array($article_ui,array('es','en'),true)) return $article_ui==='en';
    return damc_web_article_language(get_queried_object_id())==='en';
  }
  if (is_page('english')) return true;
  if (!is_page()) return false;
  global $post;
  if (!$post instanceof WP_Post) return false;
  if (get_post_meta($post->ID,'_wp_page_template',true)==='page-english-section.php') return true;
  foreach (get_post_ancestors($post) as $ancestor_id){
    $ancestor=get_post($ancestor_id);
    if ($ancestor && $ancestor->post_name==='english') return true;
  }
  return false;
}

function damc_web_en_url($slug=''){
  $slug=trim((string)$slug,'/');
  if ($slug===''){
    $page=get_page_by_path('english',OBJECT,'page');
    return $page?get_permalink($page):home_url('/english/');
  }
  $page=get_page_by_path('english/'.$slug,OBJECT,'page');
  return $page?get_permalink($page):home_url('/english/'.$slug.'/');
}

function damc_web_language_pair_map(){
  return array(
    'buscar'=>'search',
    'novedades'=>'news',
    'sala-de-prensa'=>'press',
    'perfil'=>'profile',
    'equipo'=>'team',
    'que-es-damc'=>'about',
    'en-vivo'=>'live',
    'contacto'=>'contact',
    'escribenos'=>'write-us',
    'sismos'=>'earthquakes',
    'preguntas-frecuentes'=>'faq',
    'estado-del-sitio'=>'status',
    'reportar-error'=>'support',
    'estado-reporte'=>'report-status',
    'centro-de-cuenta'=>'account',
    'mapa-del-sitio'=>'site-map',
    'politica-de-privacidad'=>'privacy',
    'terminos-y-condiciones'=>'terms',
    'login'=>'login',
  );
}

function damc_web_language_switch_url(){
  if(is_singular('post')){
    $url=damc_web_article_url(get_queried_object_id(),!damc_web_is_english_section());
    $article_page=(int)get_query_var('page');
    return $article_page>1?add_query_arg('page',$article_page,$url):$url;
  }
  if (is_search()) return add_query_arg(array('s'=>get_search_query(false),'damc_lang'=>damc_web_is_english_section()?'es':'en','damc_type'=>damc_web_discovery_type()),home_url('/'));
  $map=damc_web_language_pair_map();

  if (damc_web_is_english_section()){
    if (is_page('english')) return home_url('/');
    global $post;
    $slug=$post instanceof WP_Post ? $post->post_name : '';
    $spanish=array_search($slug,$map,true);
    return $spanish ? damc_web_language_context_url(damc_web_page_url($spanish)) : home_url('/');
  }

  if (is_front_page()) return damc_web_en_url();
  if (is_page()){
    global $post;
    $slug=$post instanceof WP_Post ? $post->post_name : '';
    if (isset($map[$slug])) return damc_web_language_context_url(damc_web_en_url($map[$slug]));
  }
  return damc_web_en_url();
}



/** 2.32.8 · Datos legales de D.A.M.C SpA y e-RUT en el footer. */
function damc_web_company_customize_register($wp_customize){
  $wp_customize->add_section('damc_company',array('title'=>__('D.A.M.C SpA / e-RUT','damc-web'),'priority'=>38,'description'=>__('Datos legales visibles en el pie del sitio. No se publica ningún RUT por defecto.','damc-web')));
  $wp_customize->add_setting('damc_company_legal_name',array('default'=>'D.A.M.C SpA','sanitize_callback'=>'sanitize_text_field'));
  $wp_customize->add_control('damc_company_legal_name',array('label'=>__('Razón social','damc-web'),'section'=>'damc_company','type'=>'text'));
  $wp_customize->add_setting('damc_company_rut',array('default'=>'','sanitize_callback'=>'sanitize_text_field'));
  $wp_customize->add_control('damc_company_rut',array('label'=>__('RUT / e-RUT','damc-web'),'description'=>__('Ingresa el RUT real de la empresa cuando corresponda.','damc-web'),'section'=>'damc_company','type'=>'text'));
  $wp_customize->add_setting('damc_company_activity',array('default'=>'Servicios digitales, contenido y proyectos tecnológicos.','sanitize_callback'=>'sanitize_text_field'));
  $wp_customize->add_control('damc_company_activity',array('label'=>__('Actividad / giro visible','damc-web'),'section'=>'damc_company','type'=>'text'));
  $wp_customize->add_setting('damc_company_erut_url',array('default'=>'','sanitize_callback'=>'esc_url_raw'));
  $wp_customize->add_control('damc_company_erut_url',array('label'=>__('Enlace público al e-RUT (opcional)','damc-web'),'description'=>__('Solo usa un enlace oficial o seguro que quieras publicar.','damc-web'),'section'=>'damc_company','type'=>'url'));

  $wp_customize->add_setting('damc_company_address',array(
    'default'=>'',
    'sanitize_callback'=>'sanitize_text_field',
  ));
  $wp_customize->add_control('damc_company_address',array(
    'label'=>__('Dirección Casa Matriz','damc-web'),
    'section'=>'damc_company',
    'type'=>'text',
  ));

  $wp_customize->add_setting('damc_company_legal_rep',array(
    'default'=>'',
    'sanitize_callback'=>'sanitize_text_field',
  ));
  $wp_customize->add_control('damc_company_legal_rep',array(
    'label'=>__('Representante Legal','damc-web'),
    'section'=>'damc_company',
    'type'=>'text',
  ));

  $wp_customize->add_setting('damc_company_phone',array(
    'default'=>'',
    'sanitize_callback'=>'sanitize_text_field',
  ));
  $wp_customize->add_control('damc_company_phone',array(
    'label'=>__('Teléfono de contacto','damc-web'),
    'section'=>'damc_company',
    'type'=>'text',
  ));

  $wp_customize->add_setting('damc_company_contact_email',array(
    'default'=>'',
    'sanitize_callback'=>'sanitize_email',
  ));
  $wp_customize->add_control('damc_company_contact_email',array(
    'label'=>__('Correo de contacto','damc-web'),
    'section'=>'damc_company',
    'type'=>'email',
  ));

}
add_action('customize_register','damc_web_company_customize_register');


/** 2.32.8 · elimina las páginas Empresa/Company creadas por 2.32.7. */
function damc_web_remove_company_pages_once(){
  if (get_option('damc_removed_company_pages_version') === '2.32.8') return;

  foreach(array('empresa','english/company') as $path){
    $page=get_page_by_path($path,OBJECT,'page');
    if(!$page) continue;

    $menu_items=get_posts(array(
      'post_type'=>'nav_menu_item',
      'post_status'=>'any',
      'posts_per_page'=>-1,
      'fields'=>'ids',
      'meta_key'=>'_menu_item_object_id',
      'meta_value'=>(string)$page->ID,
    ));
    foreach($menu_items as $menu_item_id){
      wp_delete_post((int)$menu_item_id,true);
    }
    wp_delete_post((int)$page->ID,true);
  }

  update_option('damc_removed_company_pages_version','2.32.8',false);
  flush_rewrite_rules(false);
}
add_action('after_switch_theme','damc_web_remove_company_pages_once',2);
add_action('admin_init','damc_web_remove_company_pages_once',2);


/** Páginas del sitio. Se reparan solo desde admin/activación, nunca en cada visita pública. */
function damc_web_ensure_pages(){
  // Migración 2.24.1: la página privada Recuerdo de Juan pasa a /juan/.
  // Conserva la página y su contenido; solo cambia el slug cuando /juan/ aún no existe.
  $legacy_love_page   = get_page_by_path('carta-de-amor', OBJECT, 'page');
  $legacy_friend_page = get_page_by_path('carta-de-amigo', OBJECT, 'page');
  $juan_page          = get_page_by_path('juan', OBJECT, 'page');

  // 2.24.1: actualiza también el título de una página /juan/ ya existente.
  if ($juan_page && $juan_page->post_title !== 'Recuerdo de Juan') {
    wp_update_post(array(
      'ID'         => $juan_page->ID,
      'post_title' => 'Recuerdo de Juan',
    ));
    $juan_page = get_post($juan_page->ID);
  }

  if (!$juan_page) {
    $friend_source = $legacy_friend_page ? $legacy_friend_page : $legacy_love_page;
    if ($friend_source) {
      wp_update_post(array(
        'ID'         => $friend_source->ID,
        'post_title' => 'Recuerdo de Juan',
        'post_name'  => 'juan',
      ));
    }
  }
  $pages = array(
    'buscar'=>'Buscador avanzado',
    'novedades'=>'Centro de novedades',
    'perfil'=>'Perfil',
    'english'=>'English',
    'juan'=>'Recuerdo de Juan',
    'equipo'=>'Equipo',
    'en-vivo'=>'En Vivo',
    'contacto'=>'Contacto',
    'escribenos'=>'Escríbenos',
    'sismos'=>'Sismos en tiempo real',
    'preguntas-frecuentes'=>'Preguntas frecuentes',
    'estado-del-sitio'=>'Estado del sitio',
    'status'=>'Status',
    'reportar-error'=>'Reportar error del sitio',
    'estado-reporte'=>'Estado del reporte',
    'errores-del-sitio'=>'Errores del sitio',
    'mensajes-contacto'=>'Mensajes de contacto',
    'centro-de-cuenta'=>'Centro de cuenta',
    'mapa-del-sitio'=>'Mapa del sitio',
    'politica-de-privacidad'=>'Política de Privacidad',
    'terminos-y-condiciones'=>'Términos y condiciones',
    'avanza-contigo'=>'Avanza contigo',
    'gabinete-presidencial-2046'=>'Gabinete Presidencial 2046',
    'login'=>'Iniciar sesión',
  );
  $created=false;
  foreach($pages as $slug=>$title){
    $page=get_page_by_path($slug,OBJECT,'page');
    if (!$page){
      $id=wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_title'=>$title,'post_name'=>$slug,'post_content'=>''),true);
      if (!is_wp_error($id) && $id) $created=true;
    } elseif ($page->post_status!=='publish') {
      wp_update_post(array('ID'=>$page->ID,'post_status'=>'publish'));
      $created=true;
    }
  }

  // 2.32.6: versión inglesa completa bajo /english/.
  $english_page=get_page_by_path('english',OBJECT,'page');
  if($english_page){
    if(get_post_meta($english_page->ID,'_wp_page_template',true)!=='page-english.php'){
      update_post_meta($english_page->ID,'_wp_page_template','page-english.php');
    }
    $en_pages=array(
      'search'=>'Advanced search',
      'news'=>'News center',
      'profile'=>'Profile',
      'team'=>'Team',
      'live'=>'Live',
        'contact'=>'Contact',
      'write-us'=>'Write to us',
      'earthquakes'=>'Earthquakes',
      'faq'=>'FAQ',
      'status'=>'Site status',
      'support'=>'Support',
      'report-status'=>'Report status',
      'account'=>'Account Center',
      'site-map'=>'Site map',
      'privacy'=>'Privacy Policy',
      'terms'=>'Terms and Conditions',
      'login'=>'Sign in',
    );
    foreach($en_pages as $en_slug=>$en_title){
      $en_page=get_page_by_path('english/'.$en_slug,OBJECT,'page');
      if(!$en_page){
        $en_id=wp_insert_post(array(
          'post_type'=>'page',
          'post_status'=>'publish',
          'post_title'=>$en_title,
          'post_name'=>$en_slug,
          'post_parent'=>$english_page->ID,
          'post_content'=>''
        ),true);
        if(!is_wp_error($en_id)&&$en_id){
          update_post_meta($en_id,'_wp_page_template','page-english-section.php');
          $created=true;
        }
      }else{
        $en_changed=false;
        $en_update=array('ID'=>$en_page->ID);
        if((int)$en_page->post_parent!==(int)$english_page->ID){$en_update['post_parent']=$english_page->ID;$en_changed=true;}
        if($en_page->post_status!=='publish'){$en_update['post_status']='publish';$en_changed=true;}
        if($en_changed){wp_update_post($en_update);$created=true;}
        if(get_post_meta($en_page->ID,'_wp_page_template',true)!=='page-english-section.php'){
          update_post_meta($en_page->ID,'_wp_page_template','page-english-section.php');
        }
      }
    }
  }

  $home = get_page_by_path('inicio',OBJECT,'page');
  if (!$home){
    $id=wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_title'=>'Inicio','post_name'=>'inicio','post_content'=>''),true);
    if (!is_wp_error($id) && $id){ $home=get_post($id); $created=true; }
  }
  if ($home && $home->post_status!=='publish'){ wp_update_post(array('ID'=>$home->ID,'post_status'=>'publish')); $home=get_post($home->ID); $created=true; }
  if ($home && get_option('page_on_front') != $home->ID){
    update_option('show_on_front','page'); update_option('page_on_front',$home->ID);
  }
  if ($created) flush_rewrite_rules(false);
}
add_action('after_switch_theme','damc_web_ensure_pages');

add_action('admin_init','damc_web_ensure_pages',5);



/** D.A.M.C Web 2.4.4 · páginas reales /gabinete-presidencial-2046/ministerio-.../ */
function damc_web_gabinete_2046_ministries(){
  return array(
    'ministerio-de-interior'=>array('title'=>'Ministerio de Interior','short'=>'Interior','owner'=>'Juan','owner_role'=>'Vicepresidente de la República y Ministro del Interior','area'=>'Coordinación política, gobierno interior y gestión institucional.'),
    'ministerio-de-secretaria-general-de-la-presidencia'=>array('title'=>'Ministerio de Secretaría General de la Presidencia','short'=>'Secretaría General de la Presidencia','owner'=>'Feña','area'=>'Coordinación legislativa y relación entre Presidencia y los ministerios.'),
    'ministerio-de-secretaria-general-de-gobierno'=>array('title'=>'Ministerio de Secretaría General de Gobierno','short'=>'Secretaría General de Gobierno','owner'=>'Feña','area'=>'Comunicación de gobierno y coordinación de información pública.'),
    'ministerio-de-obras-publicas'=>array('title'=>'Ministerio de Obras Públicas','short'=>'Obras Públicas','owner'=>'Feña','area'=>'Infraestructura pública y proyectos de conectividad.'),
    'ministerio-de-economia-fomento-y-turismo'=>array('title'=>'Ministerio de Economía, Fomento y Turismo','short'=>'Economía, Fomento y Turismo','owner'=>'Luis','area'=>'Economía, emprendimiento, productividad y turismo.'),
    'ministerio-de-desarrollo-social-y-familia'=>array('title'=>'Ministerio de Desarrollo Social y Familia','short'=>'Desarrollo Social y Familia','owner'=>'Luis','area'=>'Políticas sociales, familias y coordinación de programas de desarrollo.'),
    'ministerio-de-trabajo-y-prevision-social'=>array('title'=>'Ministerio de Trabajo y Previsión Social','short'=>'Trabajo y Previsión Social','owner'=>'Luis','area'=>'Empleo, relaciones laborales y previsión social.'),
    'ministerio-de-agricultura'=>array('title'=>'Ministerio de Agricultura','short'=>'Agricultura','owner'=>'Milla','area'=>'Agricultura, desarrollo rural y sector agroalimentario.'),
    'ministerio-de-mineria'=>array('title'=>'Ministerio de Minería','short'=>'Minería','owner'=>'Milla','area'=>'Política minera y desarrollo sostenible del sector.'),
    'ministerio-de-energia'=>array('title'=>'Ministerio de Energía','short'=>'Energía','owner'=>'Milla','area'=>'Política energética, seguridad de suministro y transición energética.'),
    'ministerio-de-hacienda'=>array('title'=>'Ministerio de Hacienda','short'=>'Hacienda','owner'=>'Rodolfo','area'=>'Política fiscal, presupuesto y administración financiera.'),
    'ministerio-de-medio-ambiente'=>array('title'=>'Ministerio de Medio Ambiente','short'=>'Medio Ambiente','owner'=>'Rodolfo','area'=>'Política ambiental, sostenibilidad y protección del entorno.'),
    'ministerio-de-seguridad-publica'=>array('title'=>'Ministerio de Seguridad Pública','short'=>'Seguridad Pública','owner'=>'Benjamín','area'=>'Coordinación de políticas de seguridad pública.'),
    'ministerio-de-justicia-y-derechos-humanos'=>array('title'=>'Ministerio de Justicia y Derechos Humanos','short'=>'Justicia y Derechos Humanos','owner'=>'Benjamín','area'=>'Justicia, acceso a derechos y coordinación institucional del sector.'),
  );
}
function damc_web_gabinete_2046_ministry_slug_from_short($short){
  return 'ministerio-de-'.sanitize_title((string)$short);
}
function damc_web_gabinete_2046_ministry_url($short){
  return home_url('/gabinete-presidencial-2046/'.damc_web_gabinete_2046_ministry_slug_from_short($short).'/');
}

function damc_web_gabinete_2046_sections(){
  return array(
    'presidente'=>array('title'=>'Presidente','label'=>'Presidente'),
    'vicepresidente'=>array('title'=>'Vicepresidente','label'=>'Vicepresidente'),
    'gabinete'=>array('title'=>'Gabinete','label'=>'Gabinete'),
    'ministerios'=>array('title'=>'Ministerios','label'=>'Ministerios'),
    'prioridades'=>array('title'=>'Prioridades','label'=>'Prioridades'),
    'agenda-2046'=>array('title'=>'Agenda 2046–2050','label'=>'Agenda 2046–2050'),
    'directorio'=>array('title'=>'Directorio de autoridades 2046','label'=>'Autoridades'),
    'galeria'=>array('title'=>'Galería del proyecto 2046','label'=>'Galería'),
    'comunicados'=>array('title'=>'Comunicados del proyecto 2046','label'=>'Comunicados'),
    'programa-2046'=>array('title'=>'Programa propuesto 2046–2050','label'=>'Programa'),
    'investidura'=>array('title'=>'Ceremonia de investidura propuesta 2046','label'=>'Investidura'),
  );
}
function damc_web_gabinete_2046_url($section=''){
  $base='/gabinete-presidencial-2046/';
  $section=trim((string)$section,'/');
  return home_url($base.($section!==''?$section.'/':''));
}
function damc_web_render_gabinete_2046_header($active='portada'){
  $active=sanitize_title((string)$active);
  $base=damc_web_gabinete_2046_url();
  $items=array(
    'portada'=>array('label'=>'Portada','url'=>$base),
    'presidente'=>array('label'=>'Presidente','url'=>damc_web_gabinete_2046_url('presidente')),
    'vicepresidente'=>array('label'=>'Vicepresidente','url'=>damc_web_gabinete_2046_url('vicepresidente')),
    'gabinete'=>array('label'=>'Gabinete','url'=>damc_web_gabinete_2046_url('gabinete')),
    'ministerios'=>array('label'=>'Ministerios','url'=>damc_web_gabinete_2046_url('ministerios')),
    'prioridades'=>array('label'=>'Prioridades','url'=>damc_web_gabinete_2046_url('prioridades')),
    'agenda-2046'=>array('label'=>'Agenda 2046–2050','url'=>damc_web_gabinete_2046_url('agenda-2046')),
  );
  ?>
  <header class="cab2046-header cab2046-header-pro" data-cab2046-shared-header>
    <div class="cab2046-topline" aria-hidden="true"><span></span><span></span><span></span></div>
    <div class="cab2046-nav-shell">
      <a class="cab2046-brand" href="<?php echo esc_url($base); ?>" aria-label="Gabinete Presidencial 2046">
        <span class="cab2046-brand-mark">46</span>
        <span class="cab2046-brand-copy"><small>PRESIDENCIA · 2046–2050</small><strong>Gabinete Presidencial</strong></span>
      </a>
      <div class="cab2046-menu-slot"><button type="button" class="cab2046-menu-trigger" data-cab2046-menu-open aria-haspopup="dialog" aria-controls="cab2046-megamenu" aria-expanded="false"><span>Menú</span><i aria-hidden="true"></i></button></div>
      <nav class="cab2046-nav" aria-label="Menú Gabinete Presidencial 2046">
        <?php foreach($items as $key=>$item): ?>
          <a<?php echo $active===$key?' class="is-active" aria-current="page"':''; ?> href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['label']); ?></a>
        <?php endforeach; ?>
      </nav>
      <a class="cab2046-back" href="<?php echo esc_url(home_url('/')); ?>">D.A.M.C Web <span aria-hidden="true">↗</span></a>
      <details class="cab2046-mobile-menu">
        <summary><span>Menú</span><i aria-hidden="true"></i></summary>
        <nav aria-label="Menú móvil Gabinete Presidencial 2046">
          <?php foreach($items as $key=>$item): ?>
            <a<?php echo $active===$key?' class="is-active" aria-current="page"':''; ?> href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['label']); ?></a>
          <?php endforeach; ?>
          <a href="<?php echo esc_url(home_url('/')); ?>">Volver a D.A.M.C Web</a>
        </nav>
      </details>
    </div>
  </header>
  <?php
}

function damc_web_gabinete_2046_active_key(){
  $path=damc_web_gabinete_2046_request_path();
  if($path==='gabinete-presidencial-2046') return 'portada';
  if(strpos($path,'gabinete-presidencial-2046/')!==0) return '';
  $slug=trim(substr($path,strlen('gabinete-presidencial-2046/')),'/');
  $sections=damc_web_gabinete_2046_sections();
  if(isset($sections[$slug])) return $slug;
  $ministries=damc_web_gabinete_2046_ministries();
  if(isset($ministries[$slug])) return 'ministerios';
  return 'portada';
}
function damc_web_gabinete_2046_body_classes($classes){
  $path=damc_web_gabinete_2046_request_path();
  if($path==='gabinete-presidencial-2046' || strpos($path,'gabinete-presidencial-2046/')===0){
    $classes[]='cab2046-route';
    $classes[]='cab2046-page';
    if($path==='gabinete-presidencial-2046') $classes[]='cab2046-home-pro';
    else {
      $slug=trim(substr($path,strlen('gabinete-presidencial-2046/')),'/');
      if(isset(damc_web_gabinete_2046_sections()[$slug])) $classes[]='cab2046-section-page';
      elseif(isset(damc_web_gabinete_2046_ministries()[$slug])) $classes[]='cab2046-ministry-page';
    }
  }
  return array_values(array_unique($classes));
}
add_filter('body_class','damc_web_gabinete_2046_body_classes',30);

function damc_web_gabinete_2046_render_global_chrome(){
  static $done=false;
  if($done) return;
  $path=damc_web_gabinete_2046_request_path();
  if($path!=='gabinete-presidencial-2046' && strpos($path,'gabinete-presidencial-2046/')!==0) return;
  $done=true;
  $active=damc_web_gabinete_2046_active_key();
  if($path==='gabinete-presidencial-2046' && function_exists('damc_web_render_gabinete_2046_header_banner')){
    damc_web_render_gabinete_2046_header_banner();
  }
  damc_web_render_gabinete_2046_header($active!==''?$active:'portada');
  damc_web_render_gabinete_2046_desktop_menu($active!==''?$active:'portada');
}

function damc_web_render_gabinete_2046_desktop_menu($active='portada'){
  $req=damc_web_gabinete_2046_request_path();
  if($req==='' || strpos($req,'gabinete-presidencial-2046')!==0) return;
  $base=damc_web_gabinete_2046_url();
  $u=array(
    'presidente'=>damc_web_gabinete_2046_url('presidente'),
    'vicepresidente'=>damc_web_gabinete_2046_url('vicepresidente'),
    'gabinete'=>damc_web_gabinete_2046_url('gabinete'),
    'ministerios'=>damc_web_gabinete_2046_url('ministerios'),
    'prioridades'=>damc_web_gabinete_2046_url('prioridades'),
    'agenda'=>damc_web_gabinete_2046_url('agenda-2046'),
  );
  ?>
  <div class="cab2046-megamenu" id="cab2046-megamenu" hidden aria-hidden="true">
    <div class="cab2046-megamenu-panel" role="dialog" aria-modal="true" aria-labelledby="cab2046-megamenu-title">
      <div class="cab2046-megamenu-top">
        <a class="cab2046-megamenu-seal" href="<?php echo esc_url($base); ?>" aria-label="Gabinete Presidencial 2046">
          <span>46</span><small>GABINETE 2046</small>
        </a>
        <button type="button" class="cab2046-megamenu-close" data-cab2046-menu-close aria-label="Cerrar menú"><b>CLOSE</b><i aria-hidden="true"></i></button>
      </div>
      <div class="cab2046-megamenu-body">
        <div class="cab2046-megamenu-column">
          <span class="cab2046-megamenu-kicker">Autoridades</span>
          <a href="<?php echo esc_url($u['presidente']); ?>"><strong>Presidente</strong><span>›</span></a>
          <a href="<?php echo esc_url($u['vicepresidente']); ?>"><strong>Vicepresidente</strong><span>›</span></a>
          <a href="<?php echo esc_url($u['gabinete']); ?>"><strong>Gabinete</strong></a>
        </div>
        <div class="cab2046-megamenu-column">
          <span class="cab2046-megamenu-kicker">Gobierno</span>
          <a href="<?php echo esc_url($u['ministerios']); ?>"><strong>Ministerios</strong><span>›</span></a>
          <a href="<?php echo esc_url(damc_web_gabinete_2046_ministry_url('Interior')); ?>"><strong>Interior</strong></a>
          <a href="<?php echo esc_url(damc_web_gabinete_2046_ministry_url('Hacienda')); ?>"><strong>Hacienda</strong></a>
        </div>
        <div class="cab2046-megamenu-column">
          <span class="cab2046-megamenu-kicker">Gestión</span>
          <a href="<?php echo esc_url($u['prioridades']); ?>"><strong>Prioridades</strong></a>
          <a href="<?php echo esc_url($u['agenda']); ?>"><strong>Agenda 2046</strong></a>
          <a class="cab2046-megamenu-accent" href="<?php echo esc_url($base); ?>"><strong>Portada</strong></a>
        </div>
        <aside class="cab2046-megamenu-side">
          <nav aria-label="Enlaces institucionales">
            <a href="<?php echo esc_url(home_url('/politica-de-privacidad/')); ?>">Política de privacidad</a>
            <a href="<?php echo esc_url(home_url('/terminos-y-condiciones/')); ?>">Términos y condiciones</a>
            <a href="<?php echo esc_url(home_url('/mapa-del-sitio/')); ?>">Mapa del sitio</a>
            <a href="<?php echo esc_url(home_url('/contacto/')); ?>">Contacto</a>
          </nav>
          <nav class="cab2046-ultra-megalinks" aria-label="Nuevas secciones 2046"><a href="<?php echo esc_url(damc_web_gabinete_2046_url('directorio')); ?>">Directorio</a><a href="<?php echo esc_url(damc_web_gabinete_2046_url('galeria')); ?>">Galería</a><a href="<?php echo esc_url(damc_web_gabinete_2046_url('comunicados')); ?>">Comunicados</a><a href="<?php echo esc_url(damc_web_gabinete_2046_url('programa-2046')); ?>">Programa</a><a href="<?php echo esc_url(damc_web_gabinete_2046_url('investidura')); ?>">Investidura</a></nav>
          <div class="cab2046-megamenu-social"><span><i aria-hidden="true"></i> Portal presidencial privado</span><small>Chile · Período 11 marzo 2046 → 11 marzo 2050</small></div>
          <div class="cab2046-megamenu-address"><strong id="cab2046-megamenu-title">Gabinete Presidencial 2046</strong><span>Proyecto D.A.M.C Web</span><span>Palacio de La Moneda · Santiago de Chile</span></div>
        </aside>
      </div>
      <div class="cab2046-megamenu-art" aria-hidden="true">
        <svg viewBox="0 0 1300 380" fill="none" xmlns="http://www.w3.org/2000/svg">
          <g stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M84 344H1220"/>
            <path d="M160 168H1142"/>
            <path d="M208 142H1092"/>
            <path d="M212 344V206H1094V344"/>
            <path d="M280 206V160H358V206"/>
            <path d="M464 206V160H542V206"/>
            <path d="M758 206V160H836V206"/>
            <path d="M942 206V160H1020V206"/>
            <path d="M276 344V250H354V344"/>
            <path d="M460 344V250H538V344"/>
            <path d="M644 344V250H722V344"/>
            <path d="M828 344V250H906V344"/>
            <path d="M1012 344V250H1090V344"/>
            <path d="M642 344V214H758V344"/>
            <path d="M670 344V288C670 260 691 238 716 238H684C709 238 730 260 730 288V344" opacity=".0"/>
            <path d="M674 344V302C674 269 701 242 733 242C765 242 792 269 792 302V344"/>
            <path d="M706 344V313H760V344"/>
            <path d="M160 142L352 70H952L1142 142"/>
            <path d="M512 70L652 16H792L932 70"/>
            <path d="M722 70V10"/>
          </g>
        </svg>
      </div>
    </div>
  </div>
  <?php
}

function damc_web_render_gabinete_2046_header_banner(){
  $path=damc_web_gabinete_2046_request_path();
  if($path!=='gabinete-presidencial-2046' && strpos($path,'gabinete-presidencial-2046/')!==0) return;
  $base=damc_web_gabinete_2046_url();
  $banner=get_template_directory_uri().'/assets/images/portal-presidencial-2046-banner-full.webp';
  ?>
  <div class="cab2046-header-banner" role="region" aria-label="Banner del portal presidencial 2046">
    <a class="cab2046-header-banner-visual" href="<?php echo esc_url($base); ?>" aria-label="Abrir Gabinete Presidencial 2046">
      <img src="<?php echo esc_url($banner); ?>" width="2172" height="724" fetchpriority="high" decoding="async" alt="Gabinete Presidencial 2046 · Portal presidencial · Período 2046–2050">
    </a>
  </div>
  <?php
}

function damc_web_ensure_gabinete_2046_section_pages(){
  if(!is_admin() && !did_action('after_switch_theme')) return;
  if(!get_page_by_path('gabinete-presidencial-2046',OBJECT,'page') && function_exists('damc_web_ensure_gabinete_2046_page')){
    damc_web_ensure_gabinete_2046_page();
  }
  $parent=get_page_by_path('gabinete-presidencial-2046',OBJECT,'page');
  if(!$parent) return;
  $changed=false;
  foreach(damc_web_gabinete_2046_sections() as $slug=>$data){
    $path='gabinete-presidencial-2046/'.$slug;
    $page=get_page_by_path($path,OBJECT,'page');
    if(!$page){
      $id=wp_insert_post(array(
        'post_type'=>'page','post_status'=>'publish','post_title'=>$data['title'],'post_name'=>$slug,
        'post_parent'=>$parent->ID,'post_content'=>''
      ),true);
      if(!is_wp_error($id)&&$id){
        update_post_meta($id,'_wp_page_template','page-gabinete-seccion-2046.php');
        $changed=true;
      }
      continue;
    }
    $update=array('ID'=>$page->ID); $needs=false;
    if((int)$page->post_parent!==(int)$parent->ID){$update['post_parent']=$parent->ID;$needs=true;}
    if($page->post_status!=='publish'){$update['post_status']='publish';$needs=true;}
    if($page->post_title!==$data['title']){$update['post_title']=$data['title'];$needs=true;}
    if($needs){wp_update_post($update);$changed=true;}
    if(get_post_meta($page->ID,'_wp_page_template',true)!=='page-gabinete-seccion-2046.php'){
      update_post_meta($page->ID,'_wp_page_template','page-gabinete-seccion-2046.php');
      $changed=true;
    }
  }
  $repair=(string)get_option('damc_gabinete_sections_version','');
  if($changed || $repair!=='2.7.3'){
    flush_rewrite_rules(false);
    update_option('damc_gabinete_sections_version','2.7.3',false);
  }
}
add_action('after_switch_theme','damc_web_ensure_gabinete_2046_section_pages',25);
add_action('admin_init','damc_web_ensure_gabinete_2046_section_pages',8);

function damc_web_gabinete_2046_section_request_slug(){
  $path=damc_web_gabinete_2046_request_path();
  if(!preg_match('~^gabinete-presidencial-2046/([^/]+)$~',$path,$m)) return '';
  $slug=sanitize_title($m[1]);
  $sections=damc_web_gabinete_2046_sections();
  return isset($sections[$slug])?$slug:'';
}
function damc_web_gabinete_2046_section_template_fallback($template){
  $slug=damc_web_gabinete_2046_section_request_slug();
  if($slug==='') return $template;
  $new_sections=array('directorio','galeria','comunicados','programa-2046','investidura');
  $custom=in_array($slug,$new_sections,true)?get_template_directory().'/page-gabinete-ultra-2046.php':get_template_directory().'/page-gabinete-seccion-2046.php';
  if(!file_exists($custom)) return $template;
  global $wp_query;
  if($wp_query instanceof WP_Query){$wp_query->is_404=false;$wp_query->is_page=true;}
  status_header(200);
  nocache_headers();
  return $custom;
}
add_filter('template_include','damc_web_gabinete_2046_section_template_fallback',97);
function damc_web_gabinete_2046_section_disable_canonical($redirect_url,$requested_url){
  if(damc_web_gabinete_2046_section_request_slug()!=='') return false;
  return $redirect_url;
}
add_filter('redirect_canonical','damc_web_gabinete_2046_section_disable_canonical',8,2);
function damc_web_ensure_gabinete_2046_ministry_pages(){
  if(!is_admin() && !did_action('after_switch_theme')) return;
  $parent=get_page_by_path('gabinete-presidencial-2046',OBJECT,'page');
  if(!$parent) return;
  $changed=false;
  foreach(damc_web_gabinete_2046_ministries() as $slug=>$data){
    $path='gabinete-presidencial-2046/'.$slug;
    $page=get_page_by_path($path,OBJECT,'page');
    if(!$page){
      $id=wp_insert_post(array(
        'post_type'=>'page','post_status'=>'publish','post_title'=>$data['title'],'post_name'=>$slug,
        'post_parent'=>$parent->ID,'post_content'=>''
      ),true);
      if(!is_wp_error($id)&&$id){
        update_post_meta($id,'_wp_page_template','page-gabinete-ministerio-2046.php');
        $changed=true;
      }
      continue;
    }
    $update=array('ID'=>$page->ID);
    $needs=false;
    if((int)$page->post_parent!==(int)$parent->ID){$update['post_parent']=$parent->ID;$needs=true;}
    if($page->post_status!=='publish'){$update['post_status']='publish';$needs=true;}
    if($page->post_title!==$data['title']){$update['post_title']=$data['title'];$needs=true;}
    if($needs){wp_update_post($update);$changed=true;}
    if(get_post_meta($page->ID,'_wp_page_template',true)!=='page-gabinete-ministerio-2046.php'){
      update_post_meta($page->ID,'_wp_page_template','page-gabinete-ministerio-2046.php');
      $changed=true;
    }
  }
  $repair=(string)get_option('damc_gabinete_ministries_version','');
  if($changed || $repair!=='2.7.3'){
    flush_rewrite_rules(false);
    update_option('damc_gabinete_ministries_version','2.7.3',false);
  }
}
add_action('after_switch_theme','damc_web_ensure_gabinete_2046_ministry_pages',20);
add_action('admin_init','damc_web_ensure_gabinete_2046_ministry_pages',7);

function damc_web_gabinete_2046_ministry_request_slug(){
  $path=damc_web_gabinete_2046_request_path();
  if(!preg_match('~^gabinete-presidencial-2046/([^/]+)$~',$path,$m)) return '';
  $slug=sanitize_title($m[1]);
  $data=damc_web_gabinete_2046_ministries();
  return isset($data[$slug])?$slug:'';
}
function damc_web_gabinete_2046_ministry_template_fallback($template){
  $slug=damc_web_gabinete_2046_ministry_request_slug();
  if($slug==='') return $template;
  $custom=get_template_directory().'/page-gabinete-ministerio-2046.php';
  if(!file_exists($custom)) return $template;
  global $wp_query;
  if($wp_query instanceof WP_Query){$wp_query->is_404=false;$wp_query->is_page=true;}
  status_header(200);
  nocache_headers();
  return $custom;
}
add_filter('template_include','damc_web_gabinete_2046_ministry_template_fallback',98);
function damc_web_gabinete_2046_ministry_disable_canonical($redirect_url,$requested_url){
  if(damc_web_gabinete_2046_ministry_request_slug()!=='') return false;
  return $redirect_url;
}
add_filter('redirect_canonical','damc_web_gabinete_2046_ministry_disable_canonical',9,2);

/** D.A.M.C Web 2.4.1 · reparación robusta de /gabinete-presidencial-2046/ */
function damc_web_ensure_gabinete_2046_page(){
  $slug='gabinete-presidencial-2046';
  $page=get_page_by_path($slug,OBJECT,'page');
  if($page && $page->post_status==='publish') return;

  if($page){
    wp_update_post(array(
      'ID'=>$page->ID,
      'post_status'=>'publish',
      'post_name'=>$slug,
      'post_title'=>'Gabinete Presidencial 2046',
    ));
    update_post_meta($page->ID,'_wp_page_template','page-gabinete-presidencial-2046.php');
    return;
  }

  $id=wp_insert_post(array(
    'post_type'=>'page',
    'post_status'=>'publish',
    'post_title'=>'Gabinete Presidencial 2046',
    'post_name'=>$slug,
    'post_content'=>'',
  ),true);
  if(!is_wp_error($id) && $id){
    update_post_meta($id,'_wp_page_template','page-gabinete-presidencial-2046.php');
    update_option('damc_gabinete_2046_page_id',(int)$id,false);
  }
}
add_action('init','damc_web_ensure_gabinete_2046_page',1);

function damc_web_gabinete_2046_request_path(){
  $uri=isset($_SERVER['REQUEST_URI'])?(string)wp_unslash($_SERVER['REQUEST_URI']):'';
  if($uri==='') return '';
  $path=(string)wp_parse_url($uri,PHP_URL_PATH);
  $home_path=(string)wp_parse_url(home_url('/'),PHP_URL_PATH);
  $path='/'.ltrim($path,'/');
  $home_path='/'.trim($home_path,'/');
  if($home_path!=='/' && strpos($path,$home_path.'/')===0){
    $path=substr($path,strlen($home_path));
  }
  return trim($path,'/');
}

function damc_web_gabinete_2046_template_fallback($template){
  if(damc_web_gabinete_2046_request_path()!=='gabinete-presidencial-2046') return $template;
  $custom=get_template_directory().'/page-gabinete-presidencial-2046.php';
  if(!file_exists($custom)) return $template;
  global $wp_query;
  if($wp_query instanceof WP_Query){
    $wp_query->is_404=false;
    $wp_query->is_page=true;
  }
  status_header(200);
  nocache_headers();
  return $custom;
}
add_filter('template_include','damc_web_gabinete_2046_template_fallback',99);

function damc_web_gabinete_2046_disable_canonical($redirect_url,$requested_url){
  if(damc_web_gabinete_2046_request_path()==='gabinete-presidencial-2046') return false;
  return $redirect_url;
}
add_filter('redirect_canonical','damc_web_gabinete_2046_disable_canonical',10,2);

/** 1.5.3: repara de forma explícita el panel privado de reportes y sus enlaces. */
function damc_web_repair_errors_page(){
  if (!current_user_can('manage_options')) return;

  $page = get_page_by_path('errores-del-sitio', OBJECT, 'page');

  if (!$page || $page->post_status !== 'publish') {
    if ($page) {
      wp_update_post(array(
        'ID' => $page->ID,
        'post_status' => 'publish',
        'post_name' => 'errores-del-sitio',
        'post_title' => 'Errores del sitio',
      ));
    } else {
      wp_insert_post(array(
        'post_type' => 'page',
        'post_status' => 'publish',
        'post_title' => 'Errores del sitio',
        'post_name' => 'errores-del-sitio',
        'post_content' => '',
      ));
    }
  }

  $repair_version = (string) get_option('damc_errors_page_repair_version', '');
  if ($repair_version !== '1.5.3') {
    flush_rewrite_rules(false);
    update_option('damc_errors_page_repair_version', '1.5.3', false);
  }
}
add_action('admin_init','damc_web_repair_errors_page',6);


/** Contenido privado almacenado por el tema. */
function damc_web_private_caps(){
  return array('edit_post'=>'manage_options','read_post'=>'manage_options','delete_post'=>'manage_options','edit_posts'=>'manage_options','edit_others_posts'=>'manage_options','publish_posts'=>'manage_options','read_private_posts'=>'manage_options','delete_posts'=>'manage_options','delete_private_posts'=>'manage_options','delete_published_posts'=>'manage_options','delete_others_posts'=>'manage_options','edit_private_posts'=>'manage_options','edit_published_posts'=>'manage_options','create_posts'=>'manage_options');
}
function damc_web_register_private_types(){
  $caps=damc_web_private_caps();
  $message_caps=$caps;
  $message_caps['create_posts']='do_not_allow';
  register_post_type('damc_message',array(
    'labels'=>array(
      'name'=>'Mensajes de contacto','singular_name'=>'Mensaje','menu_name'=>'Mensajes D.A.M.C',
      'all_items'=>'Mensajes D.A.M.C','edit_item'=>'Ver mensaje','view_item'=>'Ver mensaje',
      'search_items'=>'Buscar mensajes','not_found'=>'No hay mensajes','not_found_in_trash'=>'No hay mensajes en la papelera'
    ),
    'public'=>false,'show_ui'=>true,'show_in_menu'=>true,'supports'=>array('title','editor'),
    'capabilities'=>$message_caps,'map_meta_cap'=>false,'menu_icon'=>'dashicons-email-alt2'
  ));
  register_post_type('damc_report',array(
    'labels'=>array('name'=>'Errores del sitio','singular_name'=>'Reporte','menu_name'=>'Errores D.A.M.C'),
    'public'=>false,'show_ui'=>true,'show_in_menu'=>true,'supports'=>array('title','editor'),'capabilities'=>$caps,'map_meta_cap'=>false,
    'menu_icon'=>'dashicons-warning'
  ));
  register_post_type('damc_subscriber',array(
    'labels'=>array('name'=>'Suscriptores','singular_name'=>'Suscriptor','menu_name'=>'Suscriptores D.A.M.C'),
    'public'=>false,'show_ui'=>true,'show_in_menu'=>true,'supports'=>array('title'),'capabilities'=>$caps,'map_meta_cap'=>false,
    'menu_icon'=>'dashicons-megaphone'
  ));
}
add_action('init','damc_web_register_private_types');

/** D.A.M.C Web 2.24.1 · Panel Pro para Mensajes D.A.M.C en /wp-admin. */
function damc_web_message_admin_counts(){
  $posts=get_posts(array(
    'post_type'=>'damc_message','post_status'=>'publish','posts_per_page'=>-1,'fields'=>'ids',
    'orderby'=>'date','order'=>'DESC'
  ));
  $data=array('total'=>count($posts),'new'=>0,'read'=>0,'replied'=>0);
  foreach($posts as $id){
    $read=get_post_meta($id,'_damc_read',true)==='1';
    $status=(string)get_post_meta($id,'_damc_case_status',true);
    if(!$read) $data['new']++;
    else $data['read']++;
    if($status==='respondido') $data['replied']++;
  }
  return $data;
}

function damc_web_message_admin_columns($columns){
  return array(
    'cb'=>$columns['cb']??'<input type="checkbox" />',
    'damc_sender'=>'Remitente',
    'damc_message'=>'Mensaje',
    'damc_case'=>'Caso',
    'damc_status'=>'Estado',
    'date'=>'Fecha',
    'damc_actions'=>'Acciones',
  );
}
add_filter('manage_damc_message_posts_columns','damc_web_message_admin_columns',30);

function damc_web_message_admin_column($column,$post_id){
  $name=(string)get_post_meta($post_id,'_damc_name',true);
  $email=(string)get_post_meta($post_id,'_damc_email',true);
  $topic=(string)get_post_meta($post_id,'_damc_topic',true);
  $case=(string)get_post_meta($post_id,'_damc_case_id',true);
  $status=(string)get_post_meta($post_id,'_damc_case_status',true);
  $read=get_post_meta($post_id,'_damc_read',true)==='1';
  if($status==='') $status=$read?'leido':'recibido';

  if($column==='damc_sender'){
    $initial=$name!==''?strtoupper(substr($name,0,1)):'M';
    echo '<div class="damc-msg-sender">';
    echo '<span class="damc-msg-avatar">'.esc_html($initial).'</span>';
    echo '<div><strong>'.esc_html($name?:'Sin nombre').'</strong>';
    if($email!=='') echo '<a href="mailto:'.esc_attr($email).'">'.esc_html($email).'</a>';
    echo '</div></div>';
    return;
  }

  if($column==='damc_message'){
    $post=get_post($post_id);
    $content=$post?wp_strip_all_tags($post->post_content):'';
    $excerpt=wp_html_excerpt($content,92,'…');
    if($topic!=='') echo '<span class="damc-msg-topic">'.esc_html($topic).'</span>';
    echo '<div class="damc-msg-preview">'.esc_html($excerpt?:'Sin contenido').'</div>';
    return;
  }

  if($column==='damc_case'){
    if($case!=='') echo '<code class="damc-msg-case">'.esc_html($case).'</code>';
    else echo '<span class="damc-msg-muted">—</span>';
    return;
  }

  if($column==='damc_status'){
    $labels=array(
      'recibido'=>'Nuevo','leido'=>'Leído','revisando'=>'En revisión',
      'respondido'=>'Respondido','cerrado'=>'Cerrado'
    );
    $label=$labels[$status]??ucfirst($status);
    echo '<span class="damc-msg-status is-'.esc_attr($status).'">'.esc_html($label).'</span>';
    return;
  }

  if($column==='damc_actions'){
    $reply_url=add_query_arg(array('page'=>'damc-message-reply','message_id'=>$post_id),admin_url('admin.php'));
    $read_url=wp_nonce_url(add_query_arg(array('action'=>'damc_message_mark_read','message_id'=>$post_id),admin_url('admin-post.php')),'damc_message_mark_read_'.$post_id);
    $delete_url=wp_nonce_url(add_query_arg(array('action'=>'damc_message_delete','message_id'=>$post_id),admin_url('admin-post.php')),'damc_message_delete_'.$post_id);
    echo '<div class="damc-msg-actions">';
    echo '<a class="button damc-msg-btn is-reply" href="'.esc_url($reply_url).'"><span class="dashicons dashicons-undo"></span>Responder</a>';
    if(!$read) echo '<a class="button damc-msg-btn is-read" href="'.esc_url($read_url).'"><span class="dashicons dashicons-yes"></span>Leído</a>';
    echo '<a class="button damc-msg-btn is-delete" data-damc-delete-message href="'.esc_url($delete_url).'"><span class="dashicons dashicons-trash"></span>Borrar</a>';
    echo '</div>';
    return;
  }
}
add_action('manage_damc_message_posts_custom_column','damc_web_message_admin_column',10,2);

function damc_web_message_remove_row_actions($actions,$post){
  if(!$post || $post->post_type!=='damc_message') return $actions;
  unset($actions['inline hide-if-no-js'],$actions['view'],$actions['edit']);
  $reply_url=add_query_arg(array('page'=>'damc-message-reply','message_id'=>$post->ID),admin_url('admin.php'));
  $actions['damc_reply']='<a href="'.esc_url($reply_url).'">Responder</a>';
  return $actions;
}
add_filter('post_row_actions','damc_web_message_remove_row_actions',20,2);

function damc_web_message_admin_topbar($which){
  if($which!=='top') return;
  $screen=get_current_screen();
  if(!$screen || $screen->post_type!=='damc_message') return;
  $c=damc_web_message_admin_counts();
  ?>
  <div class="damc-msg-admin-overview">
    <div class="damc-msg-admin-intro">
      <span class="damc-msg-admin-kicker"><i></i>BANDEJA PRIVADA</span>
      <strong>Mensajes D.A.M.C</strong>
      <small>Responde, revisa y elimina mensajes sin salir del panel.</small>
    </div>
    <div class="damc-msg-admin-metrics">
      <div><span>Total</span><strong><?php echo esc_html($c['total']); ?></strong></div>
      <div class="is-new"><span>Nuevos</span><strong><?php echo esc_html($c['new']); ?></strong></div>
      <div><span>Leídos</span><strong><?php echo esc_html($c['read']); ?></strong></div>
      <div class="is-replied"><span>Respondidos</span><strong><?php echo esc_html($c['replied']); ?></strong></div>
    </div>
  </div>
  <?php
}
add_action('manage_posts_extra_tablenav','damc_web_message_admin_topbar',5);

function damc_web_message_admin_menu(){
  add_submenu_page(
    null,'Responder mensaje','Responder mensaje','manage_options',
    'damc-message-reply','damc_web_message_reply_page'
  );
}
add_action('admin_menu','damc_web_message_admin_menu',30);

function damc_web_message_reply_page(){
  if(!current_user_can('manage_options')) wp_die('Acceso restringido.',403);
  $id=absint($_GET['message_id']??0);
  $post=$id?get_post($id):null;
  if(!$post || $post->post_type!=='damc_message') wp_die('Mensaje no encontrado.',404);

  update_post_meta($id,'_damc_read','1');
  if((string)get_post_meta($id,'_damc_case_status',true)==='') update_post_meta($id,'_damc_case_status','revisando');

  $name=(string)get_post_meta($id,'_damc_name',true);
  $email=(string)get_post_meta($id,'_damc_email',true);
  $topic=(string)get_post_meta($id,'_damc_topic',true);
  $case=(string)get_post_meta($id,'_damc_case_id',true);
  $history=get_post_meta($id,'_damc_reply_history',true);
  if(!is_array($history)) $history=array();
  ?>
  <div class="wrap damc-msg-reply-page">
    <a class="damc-msg-reply-back" href="<?php echo esc_url(admin_url('edit.php?post_type=damc_message')); ?>">← Volver a Mensajes D.A.M.C</a>
    <div class="damc-msg-reply-hero">
      <div><span>RESPONDER MENSAJE</span><h1><?php echo esc_html($name?:'Mensaje D.A.M.C'); ?></h1><p><?php echo esc_html($email); ?><?php echo $topic?' · '.esc_html($topic):''; ?></p></div>
      <?php if($case): ?><code><?php echo esc_html($case); ?></code><?php endif; ?>
    </div>

    <?php if(isset($_GET['sent'])): ?><div class="notice notice-success is-dismissible"><p>Respuesta enviada correctamente.</p></div><?php endif; ?>
    <?php if(isset($_GET['mail_error'])): ?><div class="notice notice-error"><p>No se pudo enviar el correo. Revisa SMTP.</p></div><?php endif; ?>

    <div class="damc-msg-reply-layout">
      <section class="damc-msg-reply-original">
        <span class="damc-msg-reply-label">MENSAJE ORIGINAL</span>
        <div class="damc-msg-reply-content"><?php echo nl2br(esc_html($post->post_content)); ?></div>
        <div class="damc-msg-reply-meta">
          <div><small>Nombre</small><strong><?php echo esc_html($name?:'—'); ?></strong></div>
          <div><small>Correo</small><strong><?php echo esc_html($email?:'—'); ?></strong></div>
          <div><small>Tipo</small><strong><?php echo esc_html($topic?:'Mensaje'); ?></strong></div>
          <div><small>Fecha</small><strong><?php echo esc_html(get_the_date('d/m/Y H:i',$id)); ?></strong></div>
        </div>
      </section>

      <section class="damc-msg-reply-compose">
        <span class="damc-msg-reply-label">TU RESPUESTA</span>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
          <input type="hidden" name="action" value="damc_message_reply">
          <input type="hidden" name="message_id" value="<?php echo esc_attr($id); ?>">
          <?php wp_nonce_field('damc_message_reply_'.$id); ?>
          <label>Asunto</label>
          <input class="widefat" type="text" name="reply_subject" maxlength="180" value="<?php echo esc_attr('Respuesta D.A.M.C Web'.($case?' · '.$case:'')); ?>" required>
          <label>Respuesta</label>
          <textarea class="widefat" name="reply_message" rows="12" maxlength="5000" required placeholder="Escribe tu respuesta..."></textarea>
          <p class="description">Se enviará a <?php echo esc_html($email); ?>.</p>
          <button class="button button-primary button-hero" type="submit"><span class="dashicons dashicons-email-alt"></span> Enviar respuesta</button>
        </form>
      </section>
    </div>

    <?php if($history): ?>
      <section class="damc-msg-history">
        <h2>Historial de respuestas</h2>
        <?php foreach(array_reverse($history) as $entry): ?>
          <article><small><?php echo esc_html($entry['time']??''); ?></small><p><?php echo nl2br(esc_html($entry['reply']??'')); ?></p></article>
        <?php endforeach; ?>
      </section>
    <?php endif; ?>
  </div>
  <?php
}

function damc_web_admin_post_message_reply(){
  if(!current_user_can('manage_options')) wp_die('Acceso restringido.',403);
  $id=absint($_POST['message_id']??0);
  check_admin_referer('damc_message_reply_'.$id);
  if(!$id || get_post_type($id)!=='damc_message') wp_die('Mensaje no válido.',400);

  $email=sanitize_email((string)get_post_meta($id,'_damc_email',true));
  $subject=sanitize_text_field(wp_unslash($_POST['reply_subject']??''));
  $reply=sanitize_textarea_field(wp_unslash($_POST['reply_message']??''));
  $back=add_query_arg(array('page'=>'damc-message-reply','message_id'=>$id),admin_url('admin.php'));
  if(!is_email($email) || $reply===''){
    wp_safe_redirect(add_query_arg('mail_error','1',$back));exit;
  }

  $sent=wp_mail($email,$subject?:'Respuesta D.A.M.C Web',$reply,array('Content-Type: text/plain; charset=UTF-8'));
  if($sent){
    update_post_meta($id,'_damc_read','1');
    update_post_meta($id,'_damc_last_reply',$reply);
    update_post_meta($id,'_damc_last_reply_time',current_time('d/m/Y H:i'));
    update_post_meta($id,'_damc_case_status','respondido');
    $history=get_post_meta($id,'_damc_reply_history',true);
    if(!is_array($history)) $history=array();
    $history[]=array('time'=>current_time('mysql'),'reply'=>$reply,'admin'=>get_current_user_id());
    update_post_meta($id,'_damc_reply_history',$history);
    wp_safe_redirect(add_query_arg('sent','1',$back));exit;
  }
  wp_safe_redirect(add_query_arg('mail_error','1',$back));exit;
}
add_action('admin_post_damc_message_reply','damc_web_admin_post_message_reply');

function damc_web_admin_post_message_mark_read(){
  if(!current_user_can('manage_options')) wp_die('Acceso restringido.',403);
  $id=absint($_GET['message_id']??0);
  check_admin_referer('damc_message_mark_read_'.$id);
  if($id && get_post_type($id)==='damc_message'){
    update_post_meta($id,'_damc_read','1');
    $status=(string)get_post_meta($id,'_damc_case_status',true);
    if($status==='' || $status==='recibido') update_post_meta($id,'_damc_case_status','revisando');
  }
  wp_safe_redirect(add_query_arg('damc_notice','read',admin_url('edit.php?post_type=damc_message')));exit;
}
add_action('admin_post_damc_message_mark_read','damc_web_admin_post_message_mark_read');

function damc_web_admin_post_message_delete(){
  if(!current_user_can('manage_options')) wp_die('Acceso restringido.',403);
  $id=absint($_GET['message_id']??0);
  check_admin_referer('damc_message_delete_'.$id);
  if($id && get_post_type($id)==='damc_message') wp_trash_post($id);
  wp_safe_redirect(add_query_arg('damc_notice','deleted',admin_url('edit.php?post_type=damc_message')));exit;
}
add_action('admin_post_damc_message_delete','damc_web_admin_post_message_delete');

function damc_web_message_admin_notices(){
  $screen=get_current_screen();
  if(!$screen || $screen->post_type!=='damc_message') return;
  $notice=sanitize_key(wp_unslash($_GET['damc_notice']??''));
  if($notice==='read') echo '<div class="notice notice-success is-dismissible"><p>Mensaje marcado como leído.</p></div>';
  if($notice==='deleted') echo '<div class="notice notice-success is-dismissible"><p>Mensaje movido a la papelera.</p></div>';
}
add_action('admin_notices','damc_web_message_admin_notices',20);

function damc_web_message_admin_screen_css(){
  $screen=get_current_screen();
  $is_list=$screen && $screen->post_type==='damc_message' && $screen->base==='edit';
  $is_reply=isset($_GET['page']) && sanitize_key(wp_unslash($_GET['page']))==='damc-message-reply';
  if(!$is_list && !$is_reply) return;
  ?>
  <style id="damc-message-admin-pro">
    body.post-type-damc_message .wrap h1.wp-heading-inline{font-weight:900;letter-spacing:-.03em}
    body.post-type-damc_message .page-title-action{display:none!important}
    body.post-type-damc_message .subsubsub{margin-top:14px}
    body.post-type-damc_message .wp-list-table{border:0!important;border-radius:16px;overflow:hidden;box-shadow:0 14px 36px rgba(20,48,82,.08)}
    body.post-type-damc_message .wp-list-table thead th,body.post-type-damc_message .wp-list-table tfoot th{background:#f7f9fc;color:#47627f;font-weight:900}
    body.post-type-damc_message .wp-list-table tbody tr{background:#fff}
    body.post-type-damc_message .wp-list-table tbody tr:hover{background:#f9fbfe}
    body.post-type-damc_message .column-damc_sender{width:20%}.column-damc_message{width:26%}.column-damc_case{width:16%}.column-damc_status{width:10%}.column-damc_actions{width:20%}
    .damc-msg-admin-overview{margin:14px 0 18px;padding:16px;display:grid;grid-template-columns:1fr auto;gap:20px;align-items:center;border:1px solid #dbe5ef;border-radius:18px;background:linear-gradient(135deg,#f9fbfe,#f2f6fb);box-shadow:0 14px 32px rgba(25,55,90,.06)}
    .damc-msg-admin-kicker{display:flex;align-items:center;gap:7px;color:#6383aa;font-size:10px;font-weight:900;letter-spacing:.12em}.damc-msg-admin-kicker i{width:7px;height:7px;border-radius:50%;background:#29b66d;box-shadow:0 0 0 4px rgba(41,182,109,.08)}
    .damc-msg-admin-intro>strong{display:block;margin-top:4px;font-size:18px;color:#102b49}.damc-msg-admin-intro>small{display:block;margin-top:2px;color:#778ba3}
    .damc-msg-admin-metrics{display:grid;grid-template-columns:repeat(4,minmax(80px,1fr));gap:7px}.damc-msg-admin-metrics>div{padding:9px 12px;border:1px solid #dfe7ef;border-radius:12px;background:#fff}.damc-msg-admin-metrics span{display:block;color:#71859b;font-size:10px;font-weight:800;text-transform:uppercase}.damc-msg-admin-metrics strong{display:block;margin-top:2px;color:#173754;font-size:18px}.damc-msg-admin-metrics .is-new strong{color:#18734a}.damc-msg-admin-metrics .is-replied strong{color:#245f9f}
    .damc-msg-sender{display:flex;align-items:center;gap:9px}.damc-msg-avatar{width:34px;height:34px;display:grid;place-items:center;flex:0 0 auto;border-radius:10px;background:#eaf2fb;color:#1b5899;font-weight:900}.damc-msg-sender strong{display:block;color:#17334f}.damc-msg-sender a{display:block;margin-top:2px;color:#6382a3;font-size:11px;text-decoration:none}
    .damc-msg-topic{display:inline-block;padding:3px 7px;border-radius:999px;background:#edf4fb;color:#315f92;font-size:10px;font-weight:900}.damc-msg-preview{margin-top:6px;color:#60758c;line-height:1.45;font-size:12px}
    .damc-msg-case{display:inline-block;padding:6px 8px;border:1px solid #e1d7b8;border-radius:8px;background:#fffaf0;color:#7f641d;font-size:10px}.damc-msg-muted{color:#9ba9b7}
    .damc-msg-status{display:inline-flex;padding:5px 8px;border-radius:999px;font-size:10px;font-weight:900}.damc-msg-status.is-recibido{background:#eaf8f0;color:#18734a}.damc-msg-status.is-leido,.damc-msg-status.is-revisando{background:#edf4fb;color:#2e6297}.damc-msg-status.is-respondido{background:#eceffd;color:#474f9e}.damc-msg-status.is-cerrado{background:#f0f1f3;color:#616c78}
    .damc-msg-actions{display:flex;gap:5px;flex-wrap:wrap}.damc-msg-btn{min-height:31px!important;display:inline-flex!important;align-items:center!important;gap:4px!important;border-radius:8px!important;font-size:11px!important;font-weight:800!important}.damc-msg-btn .dashicons{width:15px;height:15px;font-size:15px}.damc-msg-btn.is-reply{background:#15579c!important;border-color:#15579c!important;color:#fff!important}.damc-msg-btn.is-read{color:#296a52!important}.damc-msg-btn.is-delete{color:#b12b40!important;border-color:#e9c5cc!important;background:#fff6f7!important}
    .damc-msg-reply-page{max-width:1180px}.damc-msg-reply-back{display:inline-block;margin:12px 0;color:#53769d;text-decoration:none;font-weight:700}.damc-msg-reply-hero{padding:22px 24px;display:flex;align-items:end;justify-content:space-between;gap:20px;border-radius:18px;background:linear-gradient(135deg,#0b2542,#123c68);color:#fff;box-shadow:0 18px 45px rgba(12,45,78,.18)}.damc-msg-reply-hero span{color:#91b6df;font-size:10px;font-weight:900;letter-spacing:.12em}.damc-msg-reply-hero h1{margin:7px 0 0;color:#fff;font-family:Georgia,serif;font-size:34px}.damc-msg-reply-hero p{margin:5px 0 0;color:#b6cae0}.damc-msg-reply-hero code{padding:8px 10px;border:1px solid rgba(255,255,255,.18);border-radius:9px;background:rgba(255,255,255,.08);color:#e7f2ff}
    .damc-msg-reply-layout{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:18px}.damc-msg-reply-original,.damc-msg-reply-compose{padding:22px;border:1px solid #dce5ee;border-radius:17px;background:#fff;box-shadow:0 14px 34px rgba(21,51,84,.06)}.damc-msg-reply-label{color:#6684a8;font-size:10px;font-weight:900;letter-spacing:.12em}.damc-msg-reply-content{margin-top:15px;padding:16px;border-radius:12px;background:#f6f9fc;color:#35516d;line-height:1.65}.damc-msg-reply-meta{display:grid;grid-template-columns:1fr 1fr;gap:7px;margin-top:12px}.damc-msg-reply-meta div{padding:9px;border:1px solid #e2e8ef;border-radius:10px}.damc-msg-reply-meta small{display:block;color:#8495a7;font-size:9px;text-transform:uppercase}.damc-msg-reply-meta strong{display:block;margin-top:3px;color:#294966}.damc-msg-reply-compose form{display:grid;gap:8px;margin-top:15px}.damc-msg-reply-compose label{font-weight:800;color:#34536f}.damc-msg-reply-compose input,.damc-msg-reply-compose textarea{border-radius:9px!important;border-color:#ccd8e4!important}.damc-msg-reply-compose .button-hero{display:inline-flex;align-items:center;justify-content:center;gap:6px}.damc-msg-history{margin-top:16px;padding:20px;border:1px solid #dce5ee;border-radius:17px;background:#fff}.damc-msg-history h2{margin-top:0}.damc-msg-history article{padding:12px 0;border-top:1px solid #edf1f5}.damc-msg-history article:first-of-type{border-top:0}.damc-msg-history small{color:#8496a8}.damc-msg-history p{margin:6px 0 0;color:#465f77;line-height:1.55}
    @media(max-width:1000px){.damc-msg-admin-overview{grid-template-columns:1fr}.damc-msg-admin-metrics{grid-template-columns:repeat(2,1fr)}.damc-msg-reply-layout{grid-template-columns:1fr}}
  </style>
  <script>
  document.addEventListener('click',function(e){
    var link=e.target.closest('[data-damc-delete-message]');
    if(link && !window.confirm('¿Borrar este mensaje? Se moverá a la papelera.')) e.preventDefault();
  });
  </script>
  <?php
}
add_action('admin_head','damc_web_message_admin_screen_css',100);

function damc_web_message_admin_sortable_columns($columns){
  $columns['date']='date';
  return $columns;
}
add_filter('manage_edit-damc_message_sortable_columns','damc_web_message_admin_sortable_columns');


/** Elimina la captura asociada al borrar definitivamente un reporte. */
function damc_web_delete_report_attachment($post_id){
  if (get_post_type($post_id)!=='damc_report') return;
  $attachment=(int)get_post_meta($post_id,'_damc_attachment_id',true);
  if ($attachment) wp_delete_attachment($attachment,true);
}
add_action('before_delete_post','damc_web_delete_report_attachment');

function damc_web_report_statuses(){ return array('nuevo'=>'Nuevo','revisando'=>'Revisando','resuelto'=>'Resuelto'); }
function damc_web_report_progress($status){ return $status==='resuelto'?100:($status==='revisando'?60:25); }
function damc_web_report_id(){ return 'DAMC-'.gmdate('Ymd').'-'.strtoupper(wp_generate_password(8,false,false)); }


/** Google reCAPTCHA v2 + respaldo local si todavía no hay claves configuradas. */
function damc_web_recaptcha_site_key(){ return trim((string)get_option('damc_recaptcha_site_key','')); }
function damc_web_recaptcha_secret_key(){ return trim((string)get_option('damc_recaptcha_secret_key','')); }
function damc_web_recaptcha_is_enabled(){ return damc_web_recaptcha_site_key()!=='' && damc_web_recaptcha_secret_key()!==''; }
function damc_web_recaptcha_theme(){ $v=(string)get_option('damc_recaptcha_theme','dark'); return in_array($v,array('dark','light'),true)?$v:'dark'; }
function damc_web_verify_google_recaptcha($source=null){
  if($source===null)$source=$_POST;
  if(!damc_web_recaptcha_is_enabled()) return false;
  $token=isset($source['g-recaptcha-response'])?trim(sanitize_text_field(wp_unslash($source['g-recaptcha-response']))):'';
  if($token==='') return false;
  $body=array('secret'=>damc_web_recaptcha_secret_key(),'response'=>$token);
  $ip=damc_web_get_ip(); if($ip!=='')$body['remoteip']=$ip;
  $response=wp_remote_post('https://www.google.com/recaptcha/api/siteverify',array('timeout'=>10,'body'=>$body));
  if(is_wp_error($response)) return false;
  $code=(int)wp_remote_retrieve_response_code($response); if($code!==200)return false;
  $data=json_decode(wp_remote_retrieve_body($response),true);
  if(!is_array($data) || empty($data['success'])) return false;
  if(!empty($data['hostname'])){
    $expected=strtolower((string)wp_parse_url(home_url('/'),PHP_URL_HOST));
    $actual=strtolower((string)$data['hostname']);
    $expected=preg_replace('/^www\./','',$expected); $actual=preg_replace('/^www\./','',$actual);
    if($expected!=='' && $actual!=='' && !hash_equals($expected,$actual)) return false;
  }
  return true;
}

/** CAPTCHA local firmado: se conserva como respaldo mientras no se configuren claves de Google. */
function damc_web_captcha_create($context='general'){
  $context=sanitize_key($context) ?: 'general';
  $a=random_int(2,9); $b=random_int(1,9); $issued=time();
  $nonce=wp_generate_password(12,false,false);
  $payload=$context.'|'.$a.'|'.$b.'|'.$issued.'|'.$nonce;
  $signature=hash_hmac('sha256',$payload,wp_salt('auth'));
  $raw=$payload.'|'.$signature;
  $token=rtrim(strtr(base64_encode($raw),'+/','-_'),'=');
  return array('question'=>$a.' + '.$b,'token'=>$token);
}
function damc_web_captcha_decode($token){
  $token=trim((string)$token);
  if($token==='') return false;
  $encoded=strtr($token,'-_','+/');
  $pad=strlen($encoded)%4; if($pad)$encoded.=str_repeat('=',4-$pad);
  $decoded=base64_decode($encoded,true);
  if($decoded===false) return false;
  $parts=explode('|',$decoded);
  if(count($parts)!==6) return false;
  return $parts;
}
function damc_web_verify_captcha($context,$source=null){
  if($source===null)$source=$_POST;
  if(damc_web_recaptcha_is_enabled()) return damc_web_verify_google_recaptcha($source);
  $context=sanitize_key($context) ?: 'general';
  $token=isset($source['damc_captcha_token'])?sanitize_text_field(wp_unslash($source['damc_captcha_token'])):'';
  $answer=isset($source['damc_captcha_answer'])?trim(sanitize_text_field(wp_unslash($source['damc_captcha_answer']))):'';
  $parts=damc_web_captcha_decode($token);
  if(!$parts || $answer==='' || !preg_match('/^\d{1,3}$/',$answer))return false;
  list($ctx,$a,$b,$issued,$nonce,$signature)=$parts;
  if($ctx!==$context || !ctype_digit($a) || !ctype_digit($b) || !ctype_digit($issued))return false;
  $age=time()-(int)$issued;
  if($age < -120 || $age > 30*MINUTE_IN_SECONDS)return false;
  $payload=$ctx.'|'.$a.'|'.$b.'|'.$issued.'|'.$nonce;
  $expected=hash_hmac('sha256',$payload,wp_salt('auth'));
  if(!hash_equals($expected,$signature))return false;
  return (int)$answer === ((int)$a+(int)$b);
}
function damc_web_captcha_field($context){
  $context=sanitize_key($context) ?: 'general';
  $english=damc_web_is_english_section();
  $text=function($es,$en) use ($english){return $english?$en:$es;};
  if(damc_web_recaptcha_is_enabled()){
    $site_key=damc_web_recaptcha_site_key();
    ?>
    <div class="damc-recaptcha-card">
      <div class="damc-recaptcha-head">
        <div class="damc-recaptcha-mark" aria-hidden="true">✓</div>
        <div class="damc-recaptcha-copy"><strong><?php echo esc_html($text('Verificación Google reCAPTCHA','Google reCAPTCHA verification')); ?></strong><small><?php echo esc_html($text('Marca la casilla para confirmar que no eres un robot.','Check the box to confirm you are not a robot.')); ?></small></div>
      </div>
      <div class="damc-recaptcha-widget"><div class="g-recaptcha" data-sitekey="<?php echo esc_attr($site_key); ?>" data-theme="<?php echo esc_attr(damc_web_recaptcha_theme()); ?>"></div></div>
      <small class="damc-recaptcha-note"><?php echo esc_html($text('Protección anti-bot mediante Google reCAPTCHA.','Anti-bot protection with Google reCAPTCHA.')); ?></small>
    </div>
    <?php
    return;
  }
  $challenge=damc_web_captcha_create($context);
  $input_id='damc-captcha-'.$context;
  ?>
  <div class="damc-captcha-card">
    <div class="damc-captcha-icon" aria-hidden="true">✓</div>
    <div class="damc-captcha-copy">
      <span class="damc-captcha-label"><?php echo esc_html($text('Verificación anti-bot','Anti-bot verification')); ?></span>
      <label class="damc-captcha-question" for="<?php echo esc_attr($input_id); ?>"><?php echo esc_html($text('¿Cuánto es','What is')); ?> <strong><?php echo esc_html($challenge['question']); ?></strong>?</label>
      <small><?php echo esc_html($text('Resuelve la operación para confirmar que eres una persona.','Solve the calculation to confirm you are a person.')); ?></small>
    </div>
    <div class="damc-captcha-answer"><input id="<?php echo esc_attr($input_id); ?>" name="damc_captcha_answer" type="text" inputmode="numeric" pattern="[0-9]+" maxlength="3" required autocomplete="off" aria-label="<?php echo esc_attr($text('Respuesta CAPTCHA','CAPTCHA answer')); ?>"></div>
  </div>
  <input type="hidden" name="damc_captcha_token" value="<?php echo esc_attr($challenge['token']); ?>">
  <?php
}

/** Enlace temporal firmado para mostrar el reporte después de superar CAPTCHA/crearlo. */
function damc_web_report_view_token($rid){
  $rid=strtoupper(trim((string)$rid)); $issued=time();
  $payload=$rid.'|'.$issued;
  $sig=hash_hmac('sha256',$payload,wp_salt('secure_auth'));
  return rtrim(strtr(base64_encode($payload.'|'.$sig),'+/','-_'),'=');
}
function damc_web_verify_report_view_token($rid,$token){
  $rid=strtoupper(trim((string)$rid)); $token=trim((string)$token);
  if($rid==='' || $token==='')return false;
  $encoded=strtr($token,'-_','+/'); $pad=strlen($encoded)%4; if($pad)$encoded.=str_repeat('=',4-$pad);
  $decoded=base64_decode($encoded,true); if($decoded===false)return false;
  $parts=explode('|',$decoded); if(count($parts)!==3)return false;
  list($token_rid,$issued,$sig)=$parts;
  if($token_rid!==$rid || !ctype_digit($issued))return false;
  $age=time()-(int)$issued; if($age < -120 || $age > 15*MINUTE_IN_SECONDS)return false;
  $expected=hash_hmac('sha256',$token_rid.'|'.$issued,wp_salt('secure_auth'));
  return hash_equals($expected,$sig);
}
function damc_web_find_report($id){
  $id=sanitize_text_field($id);
  $posts=get_posts(array('post_type'=>'damc_report','post_status'=>'any','posts_per_page'=>1,'meta_key'=>'_damc_report_id','meta_value'=>$id));
  return $posts ? $posts[0] : null;
}
function damc_web_add_report_history($post_id,$status,$note=''){
  $h=get_post_meta($post_id,'_damc_history',true); if(!is_array($h))$h=array();
  $h[]=array('time'=>current_time('mysql'),'status'=>$status,'note'=>sanitize_text_field($note));
  if(count($h)>50)$h=array_slice($h,-50);
  update_post_meta($post_id,'_damc_history',$h);
}

/** Actividad y seguridad de cuenta. */
function damc_web_activity($user_id,$label,$security=false){
  $user_id=(int)$user_id; if(!$user_id)return;
  $prefs=get_user_meta($user_id,'_damc_privacy_prefs',true); if(!is_array($prefs))$prefs=array('activity'=>1,'avatar'=>0,'session_details'=>1);
  if(!$security && empty($prefs['activity'])) return;
  $items=get_user_meta($user_id,'_damc_activity',true); if(!is_array($items))$items=array();
  $client=damc_web_detect_client();
  $items[]=array('time'=>current_time('mysql'),'label'=>sanitize_text_field($label),'device'=>$client['device'],'browser'=>$client['browser']);
  if(count($items)>30)$items=array_slice($items,-30);
  update_user_meta($user_id,'_damc_activity',$items);
}
function damc_web_password_history($user_id,$source){
  $items=get_user_meta($user_id,'_damc_password_history',true); if(!is_array($items))$items=array();
  $items[]=array('time'=>current_time('mysql'),'source'=>sanitize_text_field($source));
  if(count($items)>12)$items=array_slice($items,-12);
  update_user_meta($user_id,'_damc_password_history',$items);
}
function damc_web_delete_history($user_id,$status){
  $items=get_user_meta($user_id,'_damc_delete_history',true); if(!is_array($items))$items=array();
  $items[]=array('time'=>current_time('mysql'),'status'=>sanitize_text_field($status));
  if(count($items)>20)$items=array_slice($items,-20);
  update_user_meta($user_id,'_damc_delete_history',$items);
}
function damc_web_on_login($user_login,$user){
  damc_web_activity($user->ID,'Inicio de sesión',true);
  foreach(array($user->user_login,$user->user_email) as $name) delete_transient('damc_login_'.md5(strtolower($name).'|'.damc_web_get_ip()));
}
add_action('wp_login','damc_web_on_login',10,2);
function damc_web_profile_updated($user_id,$old_user_data){
  $new=get_userdata($user_id); if(!$new)return;
  if($old_user_data->user_pass!==$new->user_pass){ damc_web_password_history($user_id,'Cambio de contraseña'); damc_web_activity($user_id,'Contraseña actualizada',true); }
  if($old_user_data->user_email!==$new->user_email) damc_web_activity($user_id,'Correo de la cuenta actualizado',true);
}
add_action('profile_update','damc_web_profile_updated',10,2);
function damc_web_after_password_reset($user){ damc_web_password_history($user->ID,'Restablecimiento de contraseña'); damc_web_activity($user->ID,'Contraseña restablecida',true); }
add_action('after_password_reset','damc_web_after_password_reset');


/** Identidad, estado y personalización de la cuenta. */
function damc_web_account_id($user_id){
  $user_id=(int)$user_id; if(!$user_id)return '';
  $value=(string)get_user_meta($user_id,'_damc_account_id',true);
  if($value===''){
    $value='DAMC-AC-'.str_pad((string)$user_id,6,'0',STR_PAD_LEFT).'-'.strtoupper(wp_generate_password(4,false,false));
    update_user_meta($user_id,'_damc_account_id',$value);
  }
  return $value;
}
function damc_web_create_account_identity($user_id){ damc_web_account_id((int)$user_id); }
add_action('user_register','damc_web_create_account_identity',10,1);

function damc_web_account_status_data($user_id){
  $key=sanitize_key((string)get_user_meta((int)$user_id,'_damc_account_status',true));
  if(!in_array($key,array('active','restricted','pending'),true))$key='active';
  $map=array(
    'active'=>array('label'=>'Activa','class'=>'active','text'=>'La cuenta está disponible y puede usar las funciones del Centro de cuenta.'),
    'restricted'=>array('label'=>'Restringida','class'=>'restricted','text'=>'La cuenta tiene restricciones administrativas. Algunas funciones pueden requerir revisión.'),
    'pending'=>array('label'=>'Pendiente','class'=>'pending','text'=>'La cuenta está pendiente de una revisión o configuración administrativa.'),
  );
  return array_merge(array('key'=>$key),$map[$key]);
}
function damc_web_account_level($user_id){
  $level=absint(get_user_meta((int)$user_id,'_damc_account_level',true));
  return max(1,min(99,$level?:1));
}
function damc_web_account_badges($user_id){
  $stored=get_user_meta((int)$user_id,'_damc_account_badges',true);
  if(is_string($stored) && $stored!=='')$stored=array_map('trim',explode(',',$stored));
  if(!is_array($stored) || !$stored)$stored=array('Miembro');
  $badges=array();
  foreach($stored as $badge){ $badge=sanitize_text_field($badge); if($badge!=='' && !in_array($badge,$badges,true))$badges[]=$badge; }
  if(user_can((int)$user_id,'manage_options') && !in_array('Administrador',$badges,true))array_unshift($badges,'Administrador');
  return array_slice($badges,0,8);
}

function damc_web_recovery_transient_key($user_id){ return 'damc_rc_show_'.(int)$user_id.'_'.md5((string)wp_get_session_token()); }
function damc_web_recovery_codes_count($user_id){
  $items=get_user_meta((int)$user_id,'_damc_recovery_code_hashes',true);
  return is_array($items)?count($items):0;
}
function damc_web_generate_recovery_codes($user_id,$count=8){
  $plain=array(); $hashed=array();
  $alphabet='ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
  for($i=0;$i<$count;$i++){
    $raw=''; for($j=0;$j<12;$j++)$raw.=$alphabet[random_int(0,strlen($alphabet)-1)];
    $code=substr($raw,0,4).'-'.substr($raw,4,4).'-'.substr($raw,8,4);
    $plain[]=$code; $hashed[]=wp_hash_password($code);
  }
  update_user_meta((int)$user_id,'_damc_recovery_code_hashes',$hashed);
  update_user_meta((int)$user_id,'_damc_recovery_codes_created',current_time('mysql'));
  set_transient(damc_web_recovery_transient_key($user_id),$plain,5*MINUTE_IN_SECONDS);
  return $plain;
}
function damc_web_take_recovery_codes($user_id){
  $key=damc_web_recovery_transient_key($user_id); $codes=get_transient($key);
  if(is_array($codes))delete_transient($key);
  return is_array($codes)?$codes:array();
}
function damc_web_check_recovery_code($user_id,$code,$consume=false){
  $code=strtoupper(trim(sanitize_text_field((string)$code))); if($code==='')return false;
  $items=get_user_meta((int)$user_id,'_damc_recovery_code_hashes',true); if(!is_array($items))return false;
  foreach($items as $index=>$hash){
    if(is_string($hash) && wp_check_password($code,$hash)){
      if($consume){ unset($items[$index]); update_user_meta((int)$user_id,'_damc_recovery_code_hashes',array_values($items)); }
      return true;
    }
  }
  return false;
}
function damc_web_account_security_confirmed($user,$password,$recovery_code='',$consume=false){
  if($user && $password!=='' && wp_check_password($password,$user->user_pass,$user->ID))return true;
  return $user ? damc_web_check_recovery_code($user->ID,$recovery_code,$consume) : false;
}

function damc_web_account_media_url($user_id,$kind,$size='large'){
  $key=$kind==='banner'?'_damc_profile_banner_id':'_damc_profile_avatar_id';
  $id=absint(get_user_meta((int)$user_id,$key,true));
  return $id ? (string)wp_get_attachment_image_url($id,$size) : '';
}
function damc_web_account_upload_image($field,$user_id,$kind,$max_bytes){
  if(empty($_FILES[$field]) || empty($_FILES[$field]['name']))return true;
  $file=$_FILES[$field];
  if(!empty($file['error']) || (int)($file['size']??0)>$max_bytes)return false;
  require_once ABSPATH.'wp-admin/includes/file.php';
  require_once ABSPATH.'wp-admin/includes/media.php';
  require_once ABSPATH.'wp-admin/includes/image.php';
  $att=media_handle_upload($field,0,array(),array('test_form'=>false));
  if(is_wp_error($att))return false;
  $mime=(string)get_post_mime_type($att);
  if(!in_array($mime,array('image/jpeg','image/png','image/webp'),true)){ wp_delete_attachment($att,true); return false; }
  $meta_key=$kind==='banner'?'_damc_profile_banner_id':'_damc_profile_avatar_id';
  $old=absint(get_user_meta((int)$user_id,$meta_key,true));
  update_user_meta((int)$user_id,$meta_key,(int)$att);
  update_post_meta((int)$att,'_damc_account_media_owner',(int)$user_id);
  if($old && $old!==(int)$att && (int)get_post_meta($old,'_damc_account_media_owner',true)===(int)$user_id)wp_delete_attachment($old,true);
  return true;
}
function damc_web_delete_account_media($user_id,$kind){
  $meta_key=$kind==='banner'?'_damc_profile_banner_id':'_damc_profile_avatar_id';
  $old=absint(get_user_meta((int)$user_id,$meta_key,true)); delete_user_meta((int)$user_id,$meta_key);
  if($old && (int)get_post_meta($old,'_damc_account_media_owner',true)===(int)$user_id)wp_delete_attachment($old,true);
}

/** Campos administrativos: estado, nivel e insignias de cada usuario. */
function damc_web_account_admin_fields($profile_user){
  if(!current_user_can('manage_options'))return;
  $status=damc_web_account_status_data($profile_user->ID); $level=damc_web_account_level($profile_user->ID); $badges=damc_web_account_badges($profile_user->ID);
  ?>
  <h2>D.A.M.C Web · Cuenta</h2>
  <?php wp_nonce_field('damc_account_admin_'.$profile_user->ID,'damc_account_admin_nonce'); ?>
  <table class="form-table" role="presentation"><tbody>
    <tr><th><label for="damc-account-status">Estado de la cuenta</label></th><td><select id="damc-account-status" name="damc_account_status"><option value="active" <?php selected($status['key'],'active'); ?>>Activa</option><option value="restricted" <?php selected($status['key'],'restricted'); ?>>Restringida</option><option value="pending" <?php selected($status['key'],'pending'); ?>>Pendiente</option></select></td></tr>
    <tr><th><label for="damc-account-level">Nivel</label></th><td><input id="damc-account-level" type="number" min="1" max="99" name="damc_account_level" value="<?php echo esc_attr($level); ?>"></td></tr>
    <tr><th><label for="damc-account-badges">Insignias</label></th><td><input id="damc-account-badges" class="regular-text" name="damc_account_badges" value="<?php echo esc_attr(implode(', ',array_filter($badges,function($b){return $b!=='Administrador';}))); ?>"><p class="description">Separadas por comas. “Administrador” se añade automáticamente cuando corresponde.</p></td></tr>
  </tbody></table>
  <?php
}
add_action('show_user_profile','damc_web_account_admin_fields');
add_action('edit_user_profile','damc_web_account_admin_fields');
function damc_web_save_account_admin_fields($user_id){
  if(!current_user_can('manage_options') || !current_user_can('edit_user',$user_id))return;
  if(empty($_POST['damc_account_admin_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['damc_account_admin_nonce'])),'damc_account_admin_'.$user_id))return;
  $status=sanitize_key(wp_unslash($_POST['damc_account_status']??'active')); if(!in_array($status,array('active','restricted','pending'),true))$status='active';
  $level=max(1,min(99,absint($_POST['damc_account_level']??1)));
  $raw=sanitize_text_field(wp_unslash($_POST['damc_account_badges']??'Miembro')); $badges=array_values(array_filter(array_map('trim',explode(',',$raw)))); if(!$badges)$badges=array('Miembro');
  update_user_meta($user_id,'_damc_account_status',$status); update_user_meta($user_id,'_damc_account_level',$level); update_user_meta($user_id,'_damc_account_badges',array_slice($badges,0,8));
}
add_action('personal_options_update','damc_web_save_account_admin_fields');
add_action('edit_user_profile_update','damc_web_save_account_admin_fields');

/** Bloqueo temporal: 5 intentos fallidos durante 15 minutos por usuario + origen. */
function damc_web_login_key($username){ return 'damc_login_'.md5(strtolower(trim((string)$username)).'|'.damc_web_get_ip()); }
function damc_web_auth_lock($user,$username,$password){
  if(!$username) return $user;
  $data=get_transient(damc_web_login_key($username));
  if(is_array($data) && !empty($data['blocked_until']) && time() < (int)$data['blocked_until']){
    $mins=max(1,(int)ceil(((int)$data['blocked_until']-time())/60));
    return new WP_Error('damc_locked',sprintf('Demasiados intentos. Intenta nuevamente en aproximadamente %d minuto(s).',$mins));
  }
  return $user;
}
add_filter('authenticate','damc_web_auth_lock',99,3);
function damc_web_login_failed($username,$error=null){
  if($error instanceof WP_Error && in_array('damc_locked',$error->get_error_codes(),true)) return;
  if(!$username)return;
  $key=damc_web_login_key($username); $data=get_transient($key); if(!is_array($data))$data=array('count'=>0,'blocked_until'=>0);
  $data['count']=(int)$data['count']+1;
  if($data['count']>=5)$data['blocked_until']=time()+15*MINUTE_IN_SECONDS;
  set_transient($key,$data,15*MINUTE_IN_SECONDS);
}
add_action('wp_login_failed','damc_web_login_failed',10,2);


/** 1.7.4: recuperación por código temporal de 6 dígitos. */
function damc_web_password_code_flow_key($flow){
  return 'damc_pwcode_'.hash('sha256',(string)$flow);
}
function damc_web_password_code_create_flow($user=null){
  try{ $flow=bin2hex(random_bytes(24)); }catch(Throwable $e){ $flow=wp_generate_password(48,false,false); }
  $code=(string)random_int(100000,999999);
  $payload=array(
    'user_id'=>$user instanceof WP_User ? (int)$user->ID : 0,
    'code_hash'=>wp_hash_password($code),
    'attempts'=>0,
    'created'=>time(),
  );
  set_transient(damc_web_password_code_flow_key($flow),$payload,15*MINUTE_IN_SECONDS);
  return array($flow,$code);
}
function damc_web_password_code_find_user($identity){
  $identity=trim((string)$identity);
  if($identity==='')return false;
  $user=is_email($identity)?get_user_by('email',$identity):get_user_by('login',$identity);
  return $user instanceof WP_User ? $user : false;
}
function damc_web_password_code_send($user,$code){
  if(!$user instanceof WP_User)return false;
  $site=wp_specialchars_decode(get_bloginfo('name'),ENT_QUOTES);
  $subject='Tu código de recuperación · D.A.M.C Web';
  $message="Hola,\n\nTu código de recuperación para {$site} es:\n\n{$code}\n\nEste código vence en 15 minutos y solo puede usarse para continuar el restablecimiento de contraseña.\n\nSi tú no solicitaste este cambio, puedes ignorar este correo.\n\nD.A.M.C Web";
  $sent=wp_mail($user->user_email,$subject,$message);
  if(!$sent){
    update_option('damc_last_recovery_mail_failure',array('time'=>current_time('mysql'),'user_id'=>(int)$user->ID),false);
  }else{
    delete_option('damc_last_recovery_mail_failure');
  }
  return (bool)$sent;
}
function damc_web_recovery_mail_admin_notice(){
  if(!current_user_can('manage_options'))return;
  $failure=get_option('damc_last_recovery_mail_failure');
  if(!is_array($failure) || empty($failure['time']))return;
  echo '<div class="notice notice-warning"><p><strong>D.A.M.C Web:</strong> el servidor no pudo entregar una solicitud reciente de correo de recuperación mediante <code>wp_mail()</code>. Si los correos siguen sin llegar, configura SMTP en D.A.M.C Web → SMTP y usa el correo de prueba para revisar la conexión.</p></div>';
}
add_action('admin_notices','damc_web_recovery_mail_admin_notice');

/** Procesador único de formularios. No usa JS ni reescribe enlaces. */
function damc_web_handle_forms(){
  if($_SERVER['REQUEST_METHOD']!=='POST' || empty($_POST['damc_action'])) return;
  $action=sanitize_key(wp_unslash($_POST['damc_action']));

  if($action==='site_login'){
    if(!isset($_POST['damc_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['damc_nonce'])),'damc_site_login')) return;
    $login=sanitize_text_field(wp_unslash($_POST['login']??''));
    $password=(string)wp_unslash($_POST['password']??'');
    $remember=!empty($_POST['remember']);
    $raw_redirect=isset($_POST['redirect_to'])?esc_url_raw(wp_unslash($_POST['redirect_to'])):'';
    $signed=wp_signon(array('user_login'=>$login,'user_password'=>$password,'remember'=>$remember),is_ssl());
    if(is_wp_error($signed)){
      $code=in_array('damc_locked',$signed->get_error_codes(),true)?'locked':'error';
      $back=add_query_arg('login',$code,damc_web_page_url('login'));
      if($raw_redirect!=='')$back=add_query_arg('redirect_to',$raw_redirect,$back);
      wp_safe_redirect($back); exit;
    }
    $fallback=user_can($signed,'manage_options')?admin_url():damc_web_page_url('centro-de-cuenta');
    $redirect=$raw_redirect!==''?wp_validate_redirect($raw_redirect,$fallback):$fallback;
    wp_safe_redirect($redirect); exit;
  }

  if($action==='site_lostpassword'){
    if(!isset($_POST['damc_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['damc_nonce'])),'damc_site_lostpassword')) return;
    $identity=trim(sanitize_text_field(wp_unslash($_POST['user_login']??'')));
    if($identity===''){
      wp_safe_redirect(add_query_arg(array('mode'=>'lostpassword','recovery'=>'empty'),damc_web_page_url('login'))); exit;
    }
    $rate_key='damc_password_reset_'.md5(damc_web_get_ip());
    $rate=(int)get_transient($rate_key);
    if($rate>=3){
      wp_safe_redirect(add_query_arg(array('mode'=>'lostpassword','recovery'=>'limited'),damc_web_page_url('login'))); exit;
    }
    set_transient($rate_key,$rate+1,15*MINUTE_IN_SECONDS);
    $user=damc_web_password_code_find_user($identity);
    list($flow,$code)=damc_web_password_code_create_flow($user?:null);
    if($user instanceof WP_User)damc_web_password_code_send($user,$code);
    wp_safe_redirect(add_query_arg(array('mode'=>'check-code','flow'=>$flow),damc_web_page_url('login'))); exit;
  }

  if($action==='site_verify_recovery_code'){
    if(!isset($_POST['damc_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['damc_nonce'])),'damc_site_verify_recovery_code')) return;
    $flow=sanitize_text_field(wp_unslash($_POST['flow']??''));
    $code=preg_replace('/\D+/','',sanitize_text_field(wp_unslash($_POST['recovery_code']??'')));
    $url=add_query_arg(array('mode'=>'check-code','flow'=>$flow),damc_web_page_url('login'));
    if($flow==='' || strlen($code)!==6){ wp_safe_redirect(add_query_arg('recovery','invalid-code',$url)); exit; }
    $key=damc_web_password_code_flow_key($flow);
    $payload=get_transient($key);
    if(!is_array($payload)){ wp_safe_redirect(add_query_arg('recovery','expired-code',$url)); exit; }
    $payload['attempts']=(int)($payload['attempts']??0)+1;
    if($payload['attempts']>5){ delete_transient($key); wp_safe_redirect(add_query_arg('recovery','expired-code',$url)); exit; }
    set_transient($key,$payload,15*MINUTE_IN_SECONDS);
    $uid=(int)($payload['user_id']??0);
    $valid=$uid>0 && !empty($payload['code_hash']) && wp_check_password($code,$payload['code_hash']);
    if(!$valid){ wp_safe_redirect(add_query_arg('recovery','invalid-code',$url)); exit; }
    $user=get_user_by('id',$uid);
    if(!$user instanceof WP_User){ delete_transient($key); wp_safe_redirect(add_query_arg('recovery','expired-code',$url)); exit; }
    $reset_key=get_password_reset_key($user);
    if(is_wp_error($reset_key)){ delete_transient($key); wp_safe_redirect(add_query_arg('recovery','expired-code',$url)); exit; }
    delete_transient($key);
    $reset_url=add_query_arg(array('mode'=>'reset','key'=>$reset_key,'user'=>$user->user_login),damc_web_page_url('login'));
    wp_safe_redirect($reset_url); exit;
  }

  if($action==='site_resend_recovery_code'){
    if(!isset($_POST['damc_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['damc_nonce'])),'damc_site_resend_recovery_code')) return;
    $flow=sanitize_text_field(wp_unslash($_POST['flow']??''));
    $old_payload=get_transient(damc_web_password_code_flow_key($flow));
    if(!is_array($old_payload)){
      wp_safe_redirect(add_query_arg(array('mode'=>'lostpassword','recovery'=>'expired-code'),damc_web_page_url('login'))); exit;
    }
    $resend_key='damc_password_resend_'.md5(damc_web_get_ip().'|'.$flow);
    if(get_transient($resend_key)){
      wp_safe_redirect(add_query_arg(array('mode'=>'check-code','flow'=>$flow,'recovery'=>'wait-resend'),damc_web_page_url('login'))); exit;
    }
    set_transient($resend_key,1,60);
    $user_id=(int)($old_payload['user_id']??0);
    $user=$user_id>0?get_user_by('id',$user_id):false;
    delete_transient(damc_web_password_code_flow_key($flow));
    list($new_flow,$new_code)=damc_web_password_code_create_flow($user?:null);
    if($user instanceof WP_User)damc_web_password_code_send($user,$new_code);
    wp_safe_redirect(add_query_arg(array('mode'=>'check-code','flow'=>$new_flow,'recovery'=>'resent'),damc_web_page_url('login'))); exit;
  }

  if($action==='site_reset_password'){
    if(!isset($_POST['damc_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['damc_nonce'])),'damc_site_reset_password')) return;
    $key=sanitize_text_field(wp_unslash($_POST['reset_key']??''));
    $login=sanitize_text_field(wp_unslash($_POST['reset_login']??''));
    $pass=(string)wp_unslash($_POST['password']??'');
    $confirm=(string)wp_unslash($_POST['password_confirm']??'');
    $reset_url=add_query_arg(array('mode'=>'reset','key'=>$key,'user'=>$login),damc_web_page_url('login'));
    $user=check_password_reset_key($key,$login);
    if(is_wp_error($user)){
      wp_safe_redirect(add_query_arg('recovery','invalid',$reset_url)); exit;
    }
    if(strlen($pass)<8){ wp_safe_redirect(add_query_arg('recovery','short',$reset_url)); exit; }
    if(!hash_equals($pass,$confirm)){ wp_safe_redirect(add_query_arg('recovery','mismatch',$reset_url)); exit; }
    reset_password($user,$pass);
    wp_safe_redirect(add_query_arg('mode','reset-success',damc_web_page_url('login'))); exit;
  }

  if($action==='account_login'){
    if(!isset($_POST['damc_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['damc_nonce'])),'damc_account_login')) return;
    $lang=sanitize_key(wp_unslash($_POST['lang']??''));
    $login=sanitize_text_field(wp_unslash($_POST['login']??'')); $password=(string)wp_unslash($_POST['password']??''); $remember=!empty($_POST['remember']);
    $signed=wp_signon(array('user_login'=>$login,'user_password'=>$password,'remember'=>$remember),is_ssl());
    if(is_wp_error($signed)){ wp_safe_redirect(add_query_arg('cuenta','login-error',$lang==='en'?damc_web_en_url('account'):damc_web_page_url('centro-de-cuenta'))); exit; }
    if($lang==='en'){wp_safe_redirect(damc_web_en_url('account'));exit;}
    $next=sanitize_key(wp_unslash($_POST['next']??'')); $allowed_next=array('centro-de-cuenta','mensajes-contacto','errores-del-sitio');
    wp_safe_redirect(in_array($next,$allowed_next,true)?damc_web_page_url($next):damc_web_page_url('centro-de-cuenta')); exit;
  }
  if($action==='contact'){
    if(!isset($_POST['damc_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['damc_nonce'])),'damc_contact')) return;

    $lang=sanitize_key(wp_unslash($_POST['lang']??''));
    $origin=sanitize_key(wp_unslash($_POST['contact_origin']??''));
    $contact_back=$lang==='en' ? damc_web_en_url('contact') : ($origin==='escribenos-mensaje' ? home_url('/escribenos/mensaje/') : (($origin==='escribenos' || $origin==='escribenos-carta') ? damc_web_page_url('escribenos') : damc_web_page_url('contacto')));

    if(!empty($_POST['website'])){
      wp_safe_redirect(add_query_arg('contacto','ok',$contact_back));
      exit;
    }

    if(!damc_web_verify_captcha('contact')){
      wp_safe_redirect(add_query_arg('contacto','captcha',$contact_back));
      exit;
    }

    $name=sanitize_text_field(wp_unslash($_POST['name']??''));
    $email=sanitize_email(wp_unslash($_POST['email']??''));
    $message=sanitize_textarea_field(wp_unslash($_POST['message']??''));
    $topic=sanitize_text_field(wp_unslash($_POST['topic']??''));

    if(!$name || !is_email($email) || !$message){
      wp_safe_redirect(add_query_arg('contacto','error',$contact_back));
      exit;
    }

    $case_id='';
    if(in_array($origin,array('escribenos','escribenos-mensaje','escribenos-carta'),true)){
      $case_id='DAMC-MSG-'.gmdate('Ymd').'-'.strtoupper(wp_generate_password(6,false,false));
    }

    $post_title=$name.' · '.current_time('Y-m-d H:i');
    if($topic) $post_title=$topic.' · '.$post_title;
    if($case_id) $post_title=$case_id.' · '.$post_title;

    $id=wp_insert_post(array(
      'post_type'=>'damc_message',
      'post_status'=>'publish',
      'post_title'=>$post_title,
      'post_content'=>$message
    ));

    if($id){
      update_post_meta($id,'_damc_name',$name);
      update_post_meta($id,'_damc_email',$email);
      update_post_meta($id,'_damc_read','0');
      if($topic) update_post_meta($id,'_damc_topic',$topic);
      update_post_meta($id,'_damc_source',strpos($origin,'escribenos')===0?$origin:'contacto');

      if($case_id){
        update_post_meta($id,'_damc_case_id',$case_id);
        update_post_meta($id,'_damc_case_status','recibido');
      }
    }

    $to=get_theme_mod('damc_contact_email',get_option('admin_email'));
    $subject=(strpos($origin,'escribenos')===0?'Escríbenos':'Contacto').' D.A.M.C Web · '.$name;
    if($case_id) $subject=$case_id.' · '.$subject;

    $mail_body="Nombre: {$name}\nCorreo: {$email}"
      .($topic?"\nTipo: {$topic}":'')
      .($case_id?"\nCaso: {$case_id}":'')
      ."\n\n{$message}";

    wp_mail($to,$subject,$mail_body,array('Reply-To: '.$name.' <'.$email.'>'));

    $args=array('contacto'=>'ok');
    if($case_id) $args['caso']=$case_id;
    wp_safe_redirect(add_query_arg($args,$contact_back));
    exit;
  }

  if($action==='subscribe'){
    if(!isset($_POST['damc_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['damc_nonce'])),'damc_subscribe')) return;
    $email=sanitize_email(wp_unslash($_POST['email']??'')); $back=wp_get_referer()?:home_url('/');
    if(!is_email($email)){ wp_safe_redirect(add_query_arg('suscripcion','error',$back)); exit; }
    $exists=get_posts(array('post_type'=>'damc_subscriber','post_status'=>'any','posts_per_page'=>1,'meta_key'=>'_damc_email','meta_value'=>$email,'fields'=>'ids'));
    if($exists){ wp_safe_redirect(add_query_arg('suscripcion','existe',$back)); exit; }
    $id=wp_insert_post(array('post_type'=>'damc_subscriber','post_status'=>'publish','post_title'=>$email));
    if($id) update_post_meta($id,'_damc_email',$email);
    wp_safe_redirect(add_query_arg('suscripcion',$id?'ok':'error',$back)); exit;
  }

  if($action==='report'){
    if(!isset($_POST['damc_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['damc_nonce'])),'damc_report')) return;
    $lang=sanitize_key(wp_unslash($_POST['lang']??''));
    $report_back=$lang==='en'?damc_web_en_url('support'):damc_web_page_url('reportar-error');
    $report_status_url=$lang==='en'?damc_web_en_url('report-status'):damc_web_page_url('estado-reporte');
    if(!empty($_POST['company'])){ wp_safe_redirect($report_back); exit; }
    if(!damc_web_verify_captcha('report')){ wp_safe_redirect(add_query_arg('reporte','captcha',$report_back)); exit; }
    $name=sanitize_text_field(wp_unslash($_POST['name']??'')); $email=sanitize_email(wp_unslash($_POST['email']??'')); $url=esc_url_raw(wp_unslash($_POST['page_url']??'')); $desc=sanitize_textarea_field(wp_unslash($_POST['description']??''));
    if(!$name || !is_email($email) || !$desc){ wp_safe_redirect(add_query_arg('reporte','error',$report_back)); exit; }
    $rid=damc_web_report_id(); $client=damc_web_detect_client();
    $post_id=wp_insert_post(array('post_type'=>'damc_report','post_status'=>'publish','post_title'=>$rid,'post_content'=>$desc));
    if(!$post_id || is_wp_error($post_id)){ wp_safe_redirect(add_query_arg('reporte','error',$report_back)); exit; }
    update_post_meta($post_id,'_damc_report_id',$rid); update_post_meta($post_id,'_damc_status','nuevo'); update_post_meta($post_id,'_damc_name',$name); update_post_meta($post_id,'_damc_email',$email); update_post_meta($post_id,'_damc_page_url',$url); update_post_meta($post_id,'_damc_ip',damc_web_get_ip()); update_post_meta($post_id,'_damc_os',$client['os']); update_post_meta($post_id,'_damc_device',$client['device']); update_post_meta($post_id,'_damc_device_name',$client['device_name']); update_post_meta($post_id,'_damc_browser',$client['browser']);
    damc_web_add_report_history($post_id,'nuevo','Reporte recibido');
    if(!empty($_FILES['screenshot']['name'])){
      $file=$_FILES['screenshot']; $allowed=array('image/jpeg','image/png','image/webp');
      if((int)$file['size']<=20*1024*1024 && in_array((string)$file['type'],$allowed,true)){
        require_once ABSPATH.'wp-admin/includes/file.php'; require_once ABSPATH.'wp-admin/includes/media.php'; require_once ABSPATH.'wp-admin/includes/image.php';
        $att=media_handle_upload('screenshot',$post_id,array(),array('test_form'=>false)); if(!is_wp_error($att))update_post_meta($post_id,'_damc_attachment_id',(int)$att);
      }
    }
    wp_mail(get_theme_mod('damc_contact_email',get_option('admin_email')),'Nuevo reporte '.$rid,"ID: {$rid}\nNombre: {$name}\nCorreo: {$email}\nPágina: {$url}\n\n{$desc}");
    $view_token=damc_web_report_view_token($rid);
    wp_safe_redirect(add_query_arg(array('id'=>$rid,'view'=>$view_token),$report_status_url)); exit;
  }

  if($action==='report_admin'){
    if(!is_user_logged_in() || !current_user_can('manage_options')) wp_die('Acceso restringido.',403);
    $post_id=absint($_POST['report_id']??0); check_admin_referer('damc_report_admin_'.$post_id,'damc_nonce');
    $allowed=damc_web_report_statuses(); $status=sanitize_key(wp_unslash($_POST['status']??'')); $note=sanitize_text_field(wp_unslash($_POST['note']??''));
    if($post_id && get_post_type($post_id)==='damc_report' && isset($allowed[$status])){ update_post_meta($post_id,'_damc_status',$status); damc_web_add_report_history($post_id,$status,$note?:'Estado actualizado'); }
    wp_safe_redirect(add_query_arg('actualizado','1',damc_web_page_url('errores-del-sitio'))); exit;
  }

  if($action==='report_delete'){
    if(!is_user_logged_in() || !current_user_can('manage_options')) wp_die('Acceso restringido.',403);
    $post_id=absint($_POST['report_id']??0); check_admin_referer('damc_report_delete_'.$post_id,'damc_nonce');
    if($post_id && get_post_type($post_id)==='damc_report'){
      wp_delete_post($post_id,true);
    }
    wp_safe_redirect(add_query_arg('borrado','1',damc_web_page_url('errores-del-sitio'))); exit;
  }

  if($action==='message_admin'){
    if(!is_user_logged_in() || !current_user_can('manage_options')) wp_die('Acceso restringido.',403);

    $post_id=absint($_POST['message_id']??0);
    check_admin_referer('damc_message_admin_'.$post_id,'damc_nonce');
    $do=sanitize_key(wp_unslash($_POST['do']??''));
    $redirect=damc_web_page_url('mensajes-contacto');

    if($post_id && get_post_type($post_id)==='damc_message'){
      if($do==='read'){
        update_post_meta($post_id,'_damc_read','1');
        wp_safe_redirect(add_query_arg('actualizado','1',$redirect));
        exit;
      }

      if($do==='delete'){
        wp_trash_post($post_id);
        wp_safe_redirect(add_query_arg('borrado','1',$redirect));
        exit;
      }

      if($do==='reply'){
        $reply=sanitize_textarea_field(wp_unslash($_POST['reply_message']??''));
        $email=sanitize_email((string)get_post_meta($post_id,'_damc_email',true));
        $name=sanitize_text_field((string)get_post_meta($post_id,'_damc_name',true));
        $case_id=sanitize_text_field((string)get_post_meta($post_id,'_damc_case_id',true));

        if($reply!=='' && is_email($email)){
          $subject='Respuesta D.A.M.C Web'.($case_id!==''?' · '.$case_id:'');
          $headers=array('Content-Type: text/plain; charset=UTF-8');
          $sent=wp_mail($email,$subject,$reply,$headers);

          if($sent){
            update_post_meta($post_id,'_damc_read','1');
            update_post_meta($post_id,'_damc_last_reply',$reply);
            update_post_meta($post_id,'_damc_last_reply_time',current_time('d/m/Y H:i'));
            update_post_meta($post_id,'_damc_case_status','respondido');

            $history=get_post_meta($post_id,'_damc_reply_history',true);
            if(!is_array($history)) $history=array();
            $history[]=array(
              'time'=>current_time('mysql'),
              'reply'=>$reply,
              'admin'=>get_current_user_id()
            );
            update_post_meta($post_id,'_damc_reply_history',$history);

            wp_safe_redirect(add_query_arg('respondido','1',$redirect));
            exit;
          }

          wp_safe_redirect(add_query_arg('respuesta_error','1',$redirect));
          exit;
        }

        wp_safe_redirect(add_query_arg('respuesta_error','1',$redirect));
        exit;
      }
    }

    wp_safe_redirect($redirect);
    exit;
  }

  if(strpos($action,'account_')===0){
    if(!is_user_logged_in()){ wp_safe_redirect(damc_web_page_url('centro-de-cuenta')); exit; }
    $uid=get_current_user_id(); $user=wp_get_current_user();

    if($action==='account_profile_media'){
      check_admin_referer('damc_account_profile_media','damc_nonce');
      $ok=true;
      if(!empty($_POST['remove_avatar']))damc_web_delete_account_media($uid,'avatar');
      if(!empty($_POST['remove_banner']))damc_web_delete_account_media($uid,'banner');
      if(!damc_web_account_upload_image('profile_avatar',$uid,'avatar',5*1024*1024))$ok=false;
      if(!damc_web_account_upload_image('profile_banner',$uid,'banner',10*1024*1024))$ok=false;
      if($ok)damc_web_activity($uid,'Personalización del perfil actualizada',true);
      wp_safe_redirect(add_query_arg('cuenta',$ok?'perfil-ok':'perfil-error',damc_web_page_url('centro-de-cuenta')).'#personalizacion'); exit;
    }
    if($action==='account_recovery_generate'){
      check_admin_referer('damc_account_recovery_generate','damc_nonce');
      $pass=(string)wp_unslash($_POST['current_password']??'');
      if(!wp_check_password($pass,$user->user_pass,$uid)){ wp_safe_redirect(add_query_arg('cuenta','recovery-error',damc_web_page_url('centro-de-cuenta')).'#codigos-recuperacion'); exit; }
      damc_web_generate_recovery_codes($uid,8); damc_web_activity($uid,'Códigos de recuperación regenerados',true);
      wp_safe_redirect(add_query_arg('cuenta','recovery-ok',damc_web_page_url('centro-de-cuenta')).'#codigos-recuperacion'); exit;
    }
    if($action==='account_recovery_revoke'){
      check_admin_referer('damc_account_recovery_revoke','damc_nonce');
      delete_user_meta($uid,'_damc_recovery_code_hashes'); delete_user_meta($uid,'_damc_recovery_codes_created');
      damc_web_activity($uid,'Códigos de recuperación revocados',true);
      wp_safe_redirect(add_query_arg('cuenta','recovery-revoked',damc_web_page_url('centro-de-cuenta')).'#codigos-recuperacion'); exit;
    }
    if($action==='account_logout_others'){
      check_admin_referer('damc_account_logout_others','damc_nonce');
      if(class_exists('WP_Session_Tokens')) WP_Session_Tokens::get_instance($uid)->destroy_others(wp_get_session_token());
      damc_web_activity($uid,'Se cerraron las demás sesiones',true); wp_safe_redirect(add_query_arg('cuenta','sesiones',damc_web_page_url('centro-de-cuenta'))); exit;
    }
    if($action==='account_privacy'){
      check_admin_referer('damc_account_privacy','damc_nonce');
      $prefs=array('activity'=>empty($_POST['activity'])?0:1,'avatar'=>empty($_POST['avatar'])?0:1,'session_details'=>empty($_POST['session_details'])?0:1);
      update_user_meta($uid,'_damc_privacy_prefs',$prefs); damc_web_activity($uid,'Preferencias de privacidad actualizadas',true); wp_safe_redirect(add_query_arg('cuenta','privacidad',damc_web_page_url('centro-de-cuenta'))); exit;
    }
    if($action==='account_clear_activity'){
      check_admin_referer('damc_account_clear_activity','damc_nonce'); delete_user_meta($uid,'_damc_activity'); wp_safe_redirect(add_query_arg('cuenta','actividad',damc_web_page_url('centro-de-cuenta'))); exit;
    }
    if($action==='account_password_change'){
      check_admin_referer('damc_account_password_change','damc_nonce');
      $current=(string)wp_unslash($_POST['current_password']??''); $recovery=sanitize_text_field(wp_unslash($_POST['recovery_code']??'')); $new=(string)wp_unslash($_POST['new_password']??''); $confirm=(string)wp_unslash($_POST['confirm_password']??'');
      $security_ok=damc_web_account_security_confirmed($user,$current,$recovery,false);
      if(!$security_ok || strlen($new)<8 || $new!==$confirm){ wp_safe_redirect(add_query_arg('cuenta','password-error',damc_web_page_url('centro-de-cuenta'))); exit; }
      if($current==='' && $recovery!=='')damc_web_check_recovery_code($uid,$recovery,true);
      $res=wp_update_user(array('ID'=>$uid,'user_pass'=>$new));
      if(is_wp_error($res)){ wp_safe_redirect(add_query_arg('cuenta','password-error',damc_web_page_url('centro-de-cuenta'))); exit; }
      if(class_exists('WP_Session_Tokens')) WP_Session_Tokens::get_instance($uid)->destroy_all();
      wp_set_auth_cookie($uid,true,is_ssl());
      wp_safe_redirect(add_query_arg('cuenta','password-ok',damc_web_page_url('centro-de-cuenta'))); exit;
    }
    if($action==='account_email_request'){
      check_admin_referer('damc_account_email_request','damc_nonce');
      $new=sanitize_email(wp_unslash($_POST['new_email']??'')); $pass=(string)wp_unslash($_POST['current_password']??''); $recovery=sanitize_text_field(wp_unslash($_POST['recovery_code']??''));
      $security_ok=damc_web_account_security_confirmed($user,$pass,$recovery,false);
      if(!$security_ok || !is_email($new) || email_exists($new)){ wp_safe_redirect(add_query_arg('cuenta','correo-error',damc_web_page_url('centro-de-cuenta'))); exit; }
      if($pass==='' && $recovery!=='')damc_web_check_recovery_code($uid,$recovery,true);
      $code=(string)random_int(100000,999999); $data=array('new_email'=>$new,'code_hash'=>wp_hash_password($code),'expires'=>time()+30*MINUTE_IN_SECONDS,'attempts'=>0);
      if(wp_mail($new,'Código de verificación D.A.M.C Web',"Tu código de verificación es: {$code}\n\nVence en 30 minutos.")){
        update_user_meta($uid,'_damc_email_change',$data); damc_web_activity($uid,'Se solicitó cambiar el correo',true); wp_safe_redirect(add_query_arg('cuenta','correo-codigo',damc_web_page_url('centro-de-cuenta'))); exit;
      }
      wp_safe_redirect(add_query_arg('cuenta','correo-mail',damc_web_page_url('centro-de-cuenta'))); exit;
    }
    if($action==='account_email_verify'){
      check_admin_referer('damc_account_email_verify','damc_nonce'); $data=get_user_meta($uid,'_damc_email_change',true); $code=sanitize_text_field(wp_unslash($_POST['code']??''));
      if(!is_array($data) || empty($data['expires']) || time()>(int)$data['expires']){ delete_user_meta($uid,'_damc_email_change'); wp_safe_redirect(add_query_arg('cuenta','correo-expirado',damc_web_page_url('centro-de-cuenta'))); exit; }
      $data['attempts']=(int)($data['attempts']??0)+1; if($data['attempts']>5){ delete_user_meta($uid,'_damc_email_change'); wp_safe_redirect(add_query_arg('cuenta','correo-bloqueado',damc_web_page_url('centro-de-cuenta'))); exit; }
      if(!wp_check_password($code,$data['code_hash'])){ update_user_meta($uid,'_damc_email_change',$data); wp_safe_redirect(add_query_arg('cuenta','correo-codigo-error',damc_web_page_url('centro-de-cuenta'))); exit; }
      $old=$user->user_email; $res=wp_update_user(array('ID'=>$uid,'user_email'=>$data['new_email']));
      if(!is_wp_error($res)){ delete_user_meta($uid,'_damc_email_change'); wp_mail($old,'Correo actualizado en D.A.M.C Web','El correo de tu cuenta fue actualizado.'); damc_web_activity($uid,'Correo verificado y actualizado',true); wp_safe_redirect(add_query_arg('cuenta','correo-ok',damc_web_page_url('centro-de-cuenta'))); exit; }
      wp_safe_redirect(add_query_arg('cuenta','correo-error',damc_web_page_url('centro-de-cuenta'))); exit;
    }
    if($action==='account_email_cancel'){
      check_admin_referer('damc_account_email_cancel','damc_nonce'); delete_user_meta($uid,'_damc_email_change'); wp_safe_redirect(add_query_arg('cuenta','correo-cancelado',damc_web_page_url('centro-de-cuenta'))); exit;
    }
    if($action==='account_delete_request'){
      check_admin_referer('damc_account_delete_request','damc_nonce'); $pass=(string)wp_unslash($_POST['current_password']??''); $recovery=sanitize_text_field(wp_unslash($_POST['recovery_code']??'')); $confirm=strtoupper(trim(sanitize_text_field(wp_unslash($_POST['confirm']??''))));
      $security_ok=damc_web_account_security_confirmed($user,$pass,$recovery,false);
      if($confirm!=='ELIMINAR' || !$security_ok){ wp_safe_redirect(add_query_arg('cuenta','eliminar-error',damc_web_page_url('centro-de-cuenta'))); exit; }
      if($pass==='' && $recovery!=='')damc_web_check_recovery_code($uid,$recovery,true);
      update_user_meta($uid,'_damc_delete_pending',current_time('mysql')); damc_web_delete_history($uid,'Solicitud enviada'); damc_web_activity($uid,'Solicitud de eliminación enviada',true);
      wp_mail(get_option('admin_email'),'Solicitud de eliminación de cuenta D.A.M.C Web','La cuenta '.$user->user_login.' ('.$user->user_email.') solicitó eliminación de cuenta/datos. Revísala manualmente.');
      wp_safe_redirect(add_query_arg('cuenta','eliminar-pendiente',damc_web_page_url('centro-de-cuenta'))); exit;
    }
    if($action==='account_delete_cancel'){
      check_admin_referer('damc_account_delete_cancel','damc_nonce'); delete_user_meta($uid,'_damc_delete_pending'); damc_web_delete_history($uid,'Solicitud cancelada'); damc_web_activity($uid,'Solicitud de eliminación cancelada',true); wp_safe_redirect(add_query_arg('cuenta','eliminar-cancelado',damc_web_page_url('centro-de-cuenta'))); exit;
    }
  }
}
add_action('template_redirect','damc_web_handle_forms',2);

/** Cuenta y páginas privadas nunca deben almacenarse en caché. */
function damc_web_private_headers(){
  if(is_page(array('centro-de-cuenta','errores-del-sitio','mensajes-contacto','estado-reporte','login'))){ nocache_headers(); }
}
add_action('send_headers','damc_web_private_headers');

function damc_web_private_robots($robots){
  if(is_page(array('centro-de-cuenta','errores-del-sitio','mensajes-contacto','estado-reporte','login'))){ $robots['noindex']=true; $robots['nofollow']=true; }
  return $robots;
}
add_filter('wp_robots','damc_web_private_robots');

/** Excluir páginas internas del sitemap XML nativo. */
function damc_web_sitemap_args($args,$post_type){
  if($post_type!=='page') return $args;
  $ids=array(); foreach(damc_web_internal_slugs() as $slug){ $p=get_page_by_path($slug,OBJECT,'page'); if($p)$ids[]=(int)$p->ID; }
  if($ids) $args['post__not_in']=array_values(array_unique(array_merge(isset($args['post__not_in'])?(array)$args['post__not_in']:array(),$ids)));
  return $args;
}
add_filter('wp_sitemaps_posts_query_args','damc_web_sitemap_args',10,2);

/** Modo mantenimiento global. Administradores pueden seguir navegando. */
function damc_web_maintenance_end_timestamp(){
  $raw=trim((string)get_option('damc_maintenance_end',''));
  if($raw==='') return 0;
  $dt=DateTime::createFromFormat('Y-m-d\\TH:i',$raw,wp_timezone());
  return $dt instanceof DateTime ? (int)$dt->getTimestamp() : 0;
}
function damc_web_maybe_finish_maintenance(){
  if(damc_web_status_key()!=='maintenance') return;
  $end=damc_web_maintenance_end_timestamp();
  if($end>0 && $end<=time()){
    update_option('damc_site_status','operational',false);
    update_option('damc_maintenance_end','',false);
  }
}
add_action('init','damc_web_maybe_finish_maintenance',1);
function damc_web_maintenance_preview_allowed(){
  if(!is_user_logged_in() || !current_user_can('manage_options')) return false;
  if(!isset($_GET['damc_maintenance_preview'],$_GET['_wpnonce'])) return false;
  $flag=sanitize_text_field(wp_unslash($_GET['damc_maintenance_preview']));
  if($flag!=='1') return false;
  return (bool)wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce'])),'damc_maintenance_preview');
}
function damc_web_maintenance_preview_url(){
  $url=add_query_arg(array(
    'damc_maintenance_preview'=>'1',
    'damc_preview_time'=>time(),
  ),home_url('/'));
  return wp_nonce_url($url,'damc_maintenance_preview');
}
function damc_web_maintenance_should_show(){
  $preview=damc_web_maintenance_preview_allowed();
  if($preview) return true;
  // La pantalla de interrupción se activa tanto para Fuera de servicio como para Mantenimiento.
  if(!in_array(damc_web_status_key(),array('down','maintenance'),true)) return false;
  if(is_admin() || wp_doing_ajax() || (defined('REST_REQUEST')&&REST_REQUEST)) return false;
  if(is_user_logged_in() && current_user_can('manage_options')) return false;
  return true;
}
/** Evita que la pantalla normal quede servida desde caché durante una interrupción. */
function damc_web_maintenance_cache_control(){
  // No alterar cabeceras ni caché del panel, AJAX, REST o rutas de autenticación.
  if(is_admin() || wp_doing_ajax() || (defined('REST_REQUEST')&&REST_REQUEST)) return;
  $uri=isset($_SERVER['REQUEST_URI'])?(string)$_SERVER['REQUEST_URI']:'';
  // No interceptar /wp-admin/, wp-login.php ni la ruta pública /login/.
  if(strpos($uri,'/wp-admin')!==false || strpos($uri,'wp-login.php')!==false || preg_match('~/(?:login)/?(?:\?|$)~',$uri)) return;
  if(!in_array(damc_web_status_key(),array('down','maintenance'),true) && !damc_web_maintenance_preview_allowed()) return;
  if(!defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE',true);
  do_action('litespeed_control_set_nocache','D.A.M.C maintenance');
  if(!headers_sent()){
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: Wed, 11 Jan 1984 05:00:00 GMT');
    header('X-LiteSpeed-Cache-Control: no-cache');
  }
}
add_action('init','damc_web_maintenance_cache_control',-999);
add_action('send_headers','damc_web_maintenance_cache_control',1);

function damc_web_maintenance_mode(){
  if(!damc_web_maintenance_should_show()) return;
  $uri=isset($_SERVER['REQUEST_URI'])?(string)$_SERVER['REQUEST_URI']:'';
  if(strpos($uri,'wp-login.php')!==false || preg_match('~/(?:login)/?(?:\\?|$)~',$uri)) return;
  $file=get_stylesheet_directory().'/maintenance.php';
  if(!is_readable($file)) $file=get_template_directory().'/maintenance.php';
  if(is_readable($file)){
    damc_web_maintenance_cache_control();
    status_header(503);
    nocache_headers();
    if(!headers_sent()){
      header('Content-Type: text/html; charset='.get_bloginfo('charset'));
      header('X-Robots-Tag: noindex, nofollow, noarchive',true);
      header('X-DAMC-Maintenance: active');
      $end=damc_web_maintenance_end_timestamp();
      $retry=$end>time()?max(60,min(86400,$end-time())):1800;
      header('Retry-After: '.(int)$retry);
    }
    include $file;
    exit;
  }
}
add_action('template_redirect','damc_web_maintenance_mode',-999);

/** Ajustes del tema / estado. */
function damc_web_sanitize_status($value){ return array_key_exists($value,damc_web_statuses())?$value:'operational'; }
function damc_web_sanitize_maintenance_end($value){
  $value=trim((string)$value);
  if($value==='') return '';
  if(!preg_match('/^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}$/',$value)) return '';
  $dt=DateTime::createFromFormat('Y-m-d\\TH:i',$value,wp_timezone());
  return $dt instanceof DateTime ? $value : '';
}
function damc_web_sanitize_recaptcha_key($value){
  $value=trim(sanitize_text_field((string)$value));
  return preg_replace('/\s+/','',$value);
}
function damc_web_sanitize_recaptcha_theme($value){ return in_array($value,array('dark','light'),true)?$value:'dark'; }
function damc_web_sanitize_google_site_verification($value){
  $value=trim((string)$value);
  if($value==='') return '';
  // Permite pegar la etiqueta <meta ...> completa, google-site-verification=TOKEN o solo el TOKEN.
  if(stripos($value,'<meta')!==false && preg_match('/content\\s*=\\s*[\"\\\']([^\"\\\']+)[\"\\\']/i',$value,$m)){
    $value=$m[1];
  } elseif(stripos($value,'google-site-verification=')===0){
    $value=substr($value,strlen('google-site-verification='));
  }
  $value=trim(wp_strip_all_tags($value));
  return preg_replace('/[^A-Za-z0-9._~\\-]/','',$value);
}

/** 1.7.5: SMTP integrado para códigos de recuperación y demás correos del sitio. */
function damc_web_smtp_bool($value){ return $value ? '1' : '0'; }
function damc_web_smtp_encryption($value){
  $value=strtolower(trim((string)$value));
  return in_array($value,array('tls','ssl','none'),true)?$value:'tls';
}
function damc_web_smtp_port($value){
  $port=absint($value);
  return ($port>=1 && $port<=65535)?$port:587;
}
function damc_web_smtp_crypto_key(){
  return hash('sha256',wp_salt('auth'),true);
}
function damc_web_smtp_encrypt_secret($plain){
  $plain=(string)$plain;
  if($plain==='') return '';
  if(function_exists('openssl_encrypt')){
    try{
      $iv=random_bytes(16);
      $cipher=openssl_encrypt($plain,'AES-256-CBC',damc_web_smtp_crypto_key(),OPENSSL_RAW_DATA,$iv);
      if($cipher!==false) return 'v1:'.base64_encode($iv.$cipher);
    }catch(Throwable $e){}
  }
  return 'plain:'.base64_encode($plain);
}
function damc_web_smtp_decrypt_secret($stored){
  $stored=(string)$stored;
  if($stored==='') return '';
  if(strpos($stored,'v1:')===0 && function_exists('openssl_decrypt')){
    $raw=base64_decode(substr($stored,3),true);
    if($raw!==false && strlen($raw)>16){
      $iv=substr($raw,0,16); $cipher=substr($raw,16);
      $plain=openssl_decrypt($cipher,'AES-256-CBC',damc_web_smtp_crypto_key(),OPENSSL_RAW_DATA,$iv);
      if($plain!==false) return $plain;
    }
    return '';
  }
  if(strpos($stored,'plain:')===0){
    $plain=base64_decode(substr($stored,6),true);
    return $plain===false?'':$plain;
  }
  // Compatibilidad si alguna instalación guardó el valor antes de cifrado.
  return $stored;
}
function damc_web_smtp_sanitize_password($value){
  $value=(string)$value;
  if(trim($value)==='') return (string)get_option('damc_smtp_password','');
  return damc_web_smtp_encrypt_secret($value);
}
function damc_web_smtp_option($key,$default=''){
  $const='DAMC_SMTP_'.strtoupper($key);
  if(defined($const)) return constant($const);
  return get_option('damc_smtp_'.strtolower($key),$default);
}
function damc_web_smtp_is_enabled(){
  return (string)damc_web_smtp_option('ENABLED','0')==='1' && trim((string)damc_web_smtp_option('HOST',''))!=='';
}
function damc_web_smtp_configure_phpmailer($phpmailer){
  if(!damc_web_smtp_is_enabled()) return;
  $host=trim((string)damc_web_smtp_option('HOST',''));
  $port=damc_web_smtp_port(damc_web_smtp_option('PORT',587));
  $encryption=damc_web_smtp_encryption(damc_web_smtp_option('ENCRYPTION','tls'));
  $username=trim((string)damc_web_smtp_option('USERNAME',''));
  $password=defined('DAMC_SMTP_PASSWORD')?(string)DAMC_SMTP_PASSWORD:damc_web_smtp_decrypt_secret((string)get_option('damc_smtp_password',''));
  $auth=(string)damc_web_smtp_option('AUTH','1')==='1';
  $from_email=sanitize_email((string)damc_web_smtp_option('FROM_EMAIL',get_option('admin_email')));
  $from_name=sanitize_text_field((string)damc_web_smtp_option('FROM_NAME','D.A.M.C Web'));

  $phpmailer->isSMTP();
  $phpmailer->Host=$host;
  $phpmailer->Port=$port;
  $phpmailer->SMTPAuth=$auth;
  if($auth){ $phpmailer->Username=$username; $phpmailer->Password=$password; }
  if($encryption==='tls'){
    $phpmailer->SMTPSecure='tls';
    $phpmailer->SMTPAutoTLS=true;
  }elseif($encryption==='ssl'){
    $phpmailer->SMTPSecure='ssl';
    $phpmailer->SMTPAutoTLS=false;
  }else{
    $phpmailer->SMTPSecure='';
    $phpmailer->SMTPAutoTLS=false;
  }
  if($from_email!==''){
    try{ $phpmailer->setFrom($from_email,$from_name!==''?$from_name:'D.A.M.C Web',false); }catch(Exception $e){}
  }
}
add_action('phpmailer_init','damc_web_smtp_configure_phpmailer',20);

function damc_web_smtp_from_email($email){
  if(!damc_web_smtp_is_enabled()) return $email;
  $configured=sanitize_email((string)damc_web_smtp_option('FROM_EMAIL',''));
  return $configured!==''?$configured:$email;
}
function damc_web_smtp_from_name($name){
  if(!damc_web_smtp_is_enabled()) return $name;
  $configured=sanitize_text_field((string)damc_web_smtp_option('FROM_NAME',''));
  return $configured!==''?$configured:$name;
}
add_filter('wp_mail_from','damc_web_smtp_from_email',20);
add_filter('wp_mail_from_name','damc_web_smtp_from_name',20);

function damc_web_smtp_capture_mail_failure($error){
  if(!($error instanceof WP_Error)) return;
  update_option('damc_smtp_last_error',array(
    'time'=>current_time('mysql'),
    'message'=>$error->get_error_message(),
  ),false);
}
add_action('wp_mail_failed','damc_web_smtp_capture_mail_failure');


/**
 * D.A.M.C Web 2.24.1 · página privada movida a /juan/ y mantiene la protección con PIN.
 * El PIN se guarda como hash, no en texto plano.
 */
function damc_friend_letter_pin_bootstrap(){
  if ((string)get_option('damc_friend_letter_pin_hash','') === '') {
    update_option('damc_friend_letter_pin_hash', wp_hash_password('1609'), false);
  }
}
add_action('admin_init','damc_friend_letter_pin_bootstrap',4);
add_action('after_switch_theme','damc_friend_letter_pin_bootstrap',4);

function damc_friend_letter_pin_cookie_name(){
  return 'damc_friend_letter_access';
}
function damc_friend_letter_pin_signature($expires){
  return hash_hmac('sha256','carta-de-amigo|'.(string)$expires,wp_salt('auth'));
}
function damc_friend_letter_is_unlocked(){
  if (is_user_logged_in() && current_user_can('manage_options')) return true;
  $name=damc_friend_letter_pin_cookie_name();
  if (empty($_COOKIE[$name])) return false;
  $raw=sanitize_text_field(wp_unslash($_COOKIE[$name]));
  $parts=explode('.',$raw,2);
  if (count($parts)!==2) return false;
  $expires=(int)$parts[0];
  if ($expires < time()) return false;
  $expected=damc_friend_letter_pin_signature($expires);
  return hash_equals($expected,(string)$parts[1]);
}
function damc_friend_letter_set_unlock_cookie(){
  $expires=time()+(12*HOUR_IN_SECONDS);
  $value=$expires.'.'.damc_friend_letter_pin_signature($expires);
  $secure=is_ssl();
  if (PHP_VERSION_ID >= 70300) {
    setcookie(damc_friend_letter_pin_cookie_name(),$value,array(
      'expires'=>$expires,'path'=>COOKIEPATH ? COOKIEPATH : '/',
      'domain'=>COOKIE_DOMAIN,'secure'=>$secure,'httponly'=>true,'samesite'=>'Lax'
    ));
  } else {
    setcookie(damc_friend_letter_pin_cookie_name(),$value,$expires,(COOKIEPATH ? COOKIEPATH : '/').'; samesite=Lax',COOKIE_DOMAIN,$secure,true);
  }
  $_COOKIE[damc_friend_letter_pin_cookie_name()]=$value;
}
function damc_friend_letter_verify_pin($pin){
  $pin=preg_replace('/\D+/','',(string)$pin);
  if ($pin==='' || strlen($pin)<4 || strlen($pin)>12) return false;
  $hash=(string)get_option('damc_friend_letter_pin_hash','');
  return $hash!=='' && wp_check_password($pin,$hash);
}
function damc_friend_letter_pin_sanitize($value){
  $value=preg_replace('/\D+/','',(string)$value);
  return substr($value,0,12);
}
function damc_friend_letter_admin_save_pin(){
  if (!current_user_can('manage_options')) wp_die('No autorizado.');
  check_admin_referer('damc_friend_letter_pin_save');
  $pin=isset($_POST['damc_friend_letter_pin'])?damc_friend_letter_pin_sanitize(wp_unslash($_POST['damc_friend_letter_pin'])):'';
  if (strlen($pin)<4) {
    wp_safe_redirect(add_query_arg('pin_status','invalid',admin_url('admin.php?page=damc-web-friend-pin'))); exit;
  }
  update_option('damc_friend_letter_pin_hash',wp_hash_password($pin),false);
  wp_safe_redirect(add_query_arg('pin_status','saved',admin_url('admin.php?page=damc-web-friend-pin'))); exit;
}
add_action('admin_post_damc_friend_letter_pin_save','damc_friend_letter_admin_save_pin');

function damc_friend_letter_pin_admin_page(){
  if (!current_user_can('manage_options')) return;
  $status=isset($_GET['pin_status'])?sanitize_key(wp_unslash($_GET['pin_status'])):'';
  ?>
  <div class="wrap">
    <h1>D.A.M.C Web · PIN Carta</h1>
    <p>Protege <code>/juan/</code> con un PIN numérico. El PIN se almacena de forma cifrada mediante hash y no se puede volver a mostrar.</p>
    <?php if($status==='saved'): ?><div class="notice notice-success inline"><p><strong>PIN actualizado correctamente.</strong></p></div><?php endif; ?>
    <?php if($status==='invalid'): ?><div class="notice notice-error inline"><p><strong>El PIN debe tener entre 4 y 12 números.</strong></p></div><?php endif; ?>
    <div class="card" style="max-width:720px;padding:22px;margin-top:20px">
      <h2 style="margin-top:0">Cambiar PIN</h2>
      <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="damc_friend_letter_pin_save">
        <?php wp_nonce_field('damc_friend_letter_pin_save'); ?>
        <table class="form-table" role="presentation"><tr>
          <th><label for="damc_friend_letter_pin">Nuevo PIN</label></th>
          <td><input id="damc_friend_letter_pin" name="damc_friend_letter_pin" type="password" inputmode="numeric" pattern="[0-9]{4,12}" minlength="4" maxlength="12" autocomplete="new-password" required>
          <p class="description">Usa entre 4 y 12 números. El PIN temporal inicial es <code>1609</code> hasta que lo cambies.</p></td>
        </tr></table>
        <?php submit_button('Guardar nuevo PIN'); ?>
      </form>
      <p><a class="button button-secondary" target="_blank" rel="noopener" href="<?php echo esc_url(damc_web_page_url('juan')); ?>">Abrir Recuerdo de Juan</a></p>
    </div>
  </div>
  <?php
}

/** Redirige la URL antigua de la carta a /juan/. */
function damc_friend_letter_legacy_redirect(){
  if (is_admin()) return;
  $path=isset($_SERVER['REQUEST_URI']) ? (string)wp_unslash($_SERVER['REQUEST_URI']) : '';
  $path=(string)parse_url($path,PHP_URL_PATH);
  if ($path!=='' && preg_match('#/carta-de-amigo/?$#i',$path)) {
    wp_safe_redirect(damc_web_page_url('juan'),301);
    exit;
  }
}
add_action('template_redirect','damc_friend_letter_legacy_redirect',1);

function damc_friend_letter_noindex($robots){
  if (is_page('juan')) {
    $robots['noindex']=true;
    $robots['nofollow']=true;
  }
  return $robots;
}
add_filter('wp_robots','damc_friend_letter_noindex');


/**
 * D.A.M.C Web 2.24.1 · fallback robusto para /juan/
 * Evita 404 aunque WordPress todavía no haya regenerado enlaces permanentes
 * o la página real aún no exista en la base de datos.
 */


/**
 * D.A.M.C Web 2.24.1 · páginas propias dentro de /escribenos/.
 */
function damc_web_ensure_escribenos_child_pages(){
  $parent=get_page_by_path('escribenos',OBJECT,'page');
  if(!$parent) return;

  $children=array(
    'mensaje'=>array('title'=>'Mensaje D.A.M.C','template'=>'page-escribenos-mensaje.php'),
    'seguimiento'=>array('title'=>'Seguimiento D.A.M.C','template'=>'page-escribenos-seguimiento.php'),
    'carta'=>array('title'=>'Carta D.A.M.C','template'=>'page-escribenos-carta.php'),
  );

  $changed=false;
  foreach($children as $slug=>$data){
    $path='escribenos/'.$slug;
    $page=get_page_by_path($path,OBJECT,'page');

    if(!$page){
      $id=wp_insert_post(array(
        'post_type'=>'page','post_status'=>'publish',
        'post_title'=>$data['title'],'post_name'=>$slug,
        'post_parent'=>$parent->ID,'post_content'=>''
      ),true);
      if(!is_wp_error($id) && $id){
        update_post_meta($id,'_wp_page_template',$data['template']);
        $changed=true;
      }
      continue;
    }

    $update=array('ID'=>$page->ID);
    $needs=false;
    if((int)$page->post_parent!==(int)$parent->ID){$update['post_parent']=$parent->ID;$needs=true;}
    if($page->post_status!=='publish'){$update['post_status']='publish';$needs=true;}
    if($page->post_title!==$data['title']){$update['post_title']=$data['title'];$needs=true;}
    if($needs){wp_update_post($update);$changed=true;}

    if(get_post_meta($page->ID,'_wp_page_template',true)!==$data['template']){
      update_post_meta($page->ID,'_wp_page_template',$data['template']);
      $changed=true;
    }
  }

  $repair=(string)get_option('damc_escribenos_children_version','');
  if($changed || $repair!=='2.28.0'){
    flush_rewrite_rules(false);
    update_option('damc_escribenos_children_version','2.24.1',false);
  }
}
add_action('init','damc_web_ensure_escribenos_child_pages',3);

function damc_web_escribenos_child_route(){
  if(is_admin()) return '';
  $uri=isset($_SERVER['REQUEST_URI'])?(string)wp_unslash($_SERVER['REQUEST_URI']):'';
  $path=(string)wp_parse_url($uri,PHP_URL_PATH);
  $home_path=(string)wp_parse_url(home_url('/'),PHP_URL_PATH);
  $path='/'.ltrim($path,'/');
  $home_path='/'.trim($home_path,'/');
  if($home_path!=='/' && strpos($path,$home_path.'/')===0) $path=substr($path,strlen($home_path));
  $path=trim($path,'/');
  if(preg_match('~^escribenos/(mensaje|seguimiento|carta)$~',$path,$m)) return $m[1];
  return '';
}

function damc_web_escribenos_child_template_fallback($template){
  $route=damc_web_escribenos_child_route();
  if($route==='') return $template;

  $map=array(
    'mensaje'=>'page-escribenos-mensaje.php',
    'seguimiento'=>'page-escribenos-seguimiento.php',
    'carta'=>'page-escribenos-carta.php',
  );
  $custom=get_template_directory().'/'.$map[$route];
  if(!is_readable($custom)) return $template;

  global $wp_query;
  if($wp_query instanceof WP_Query){
    $wp_query->is_404=false;
    $wp_query->is_page=true;
    $wp_query->is_singular=true;
  }

  status_header(200);
  nocache_headers();
  return $custom;
}
add_filter('template_include','damc_web_escribenos_child_template_fallback',102);

function damc_web_escribenos_child_disable_canonical($redirect_url,$requested_url){
  if(damc_web_escribenos_child_route()!=='') return false;
  return $redirect_url;
}
add_filter('redirect_canonical','damc_web_escribenos_child_disable_canonical',21,2);

/**
 * D.A.M.C Web 2.24.1 · reparación robusta de /escribenos/
 * Crea la página y sirve su plantilla aunque WordPress aún no haya regenerado permalinks.
 */
function damc_web_ensure_escribenos_page(){
  $slug='escribenos';
  $page=get_page_by_path($slug,OBJECT,'page');
  $changed=false;

  if(!$page){
    $id=wp_insert_post(array(
      'post_type'=>'page','post_status'=>'publish','post_title'=>'Escríbenos',
      'post_name'=>$slug,'post_content'=>''
    ),true);
    if(!is_wp_error($id) && $id){
      update_post_meta($id,'_wp_page_template','page-escribenos.php');
      $changed=true;
    }
  }else{
    $update=array('ID'=>$page->ID);
    $needs=false;
    if($page->post_status!=='publish'){$update['post_status']='publish';$needs=true;}
    if($page->post_name!==$slug){$update['post_name']=$slug;$needs=true;}
    if($page->post_title!=='Escríbenos'){$update['post_title']='Escríbenos';$needs=true;}
    if($needs){wp_update_post($update);$changed=true;}
    if(get_post_meta($page->ID,'_wp_page_template',true)!=='page-escribenos.php'){
      update_post_meta($page->ID,'_wp_page_template','page-escribenos.php');
      $changed=true;
    }
  }

  $repair=(string)get_option('damc_escribenos_repair_version','');
  if($changed || $repair!=='2.28.0'){
    flush_rewrite_rules(false);
    update_option('damc_escribenos_repair_version','2.24.1',false);
  }
}
add_action('init','damc_web_ensure_escribenos_page',2);

function damc_web_is_escribenos_request(){
  if(is_admin()) return false;
  $request_path=isset($_SERVER['REQUEST_URI'])?(string)wp_unslash($_SERVER['REQUEST_URI']):'';
  $request_path=(string)wp_parse_url($request_path,PHP_URL_PATH);
  $target_path=(string)wp_parse_url(home_url('/escribenos/'),PHP_URL_PATH);
  return untrailingslashit($request_path)===untrailingslashit($target_path);
}

function damc_web_escribenos_template_fallback($template){
  if(!damc_web_is_escribenos_request()) return $template;
  $custom=get_template_directory().'/page-escribenos.php';
  if(!is_readable($custom)) return $template;

  global $wp_query;
  if($wp_query instanceof WP_Query){
    $wp_query->is_404=false;
    $wp_query->is_page=true;
    $wp_query->is_singular=true;
  }

  status_header(200);
  nocache_headers();
  return $custom;
}
add_filter('template_include','damc_web_escribenos_template_fallback',101);

function damc_web_escribenos_disable_canonical($redirect_url,$requested_url){
  if(damc_web_is_escribenos_request()) return false;
  return $redirect_url;
}
add_filter('redirect_canonical','damc_web_escribenos_disable_canonical',20,2);

function damc_web_escribenos_document_title($parts){
  if(is_page('escribenos') || damc_web_is_escribenos_request()) $parts['title']='Escríbenos';
  return $parts;
}
add_filter('document_title_parts','damc_web_escribenos_document_title',51);



/** D.A.M.C Web 2.24.1 · datos reales del Centro Sismológico Nacional. */
function damc_web_csn_clean_text($value){
  $value=html_entity_decode(wp_strip_all_tags((string)$value),ENT_QUOTES|ENT_HTML5,'UTF-8');
  $value=preg_replace('/\\s+/u',' ',trim($value));
  return is_string($value)?$value:'';
}
function damc_web_csn_absolute_url($href){
  $href=trim((string)$href);
  if($href==='') return 'https://www.sismologia.cl/';
  if(preg_match('~^https?://~i',$href)) return $href;
  return 'https://www.sismologia.cl/'.ltrim($href,'/');
}
function damc_web_csn_parse_catalog($html,$source_url){
  if(!class_exists('DOMDocument')) return array();
  $old=libxml_use_internal_errors(true);
  $dom=new DOMDocument();
  $loaded=@$dom->loadHTML('<?xml encoding="utf-8" ?>'.(string)$html);
  libxml_clear_errors();libxml_use_internal_errors($old);
  if(!$loaded) return array();
  $xp=new DOMXPath($dom);$events=array();
  foreach($xp->query('//table//tr') as $row){
    $cells=$xp->query('./td',$row);
    if(!$cells || $cells->length<5) continue;
    $c0=damc_web_csn_clean_text($cells->item(0)->textContent);
    $c1=damc_web_csn_clean_text($cells->item(1)->textContent);
    $c2=damc_web_csn_clean_text($cells->item(2)->textContent);
    $c3=damc_web_csn_clean_text($cells->item(3)->textContent);
    $c4=damc_web_csn_clean_text($cells->item(4)->textContent);
    if(!preg_match('/(\\d{4}-\\d{2}-\\d{2}\\s+\\d{2}:\\d{2}:\\d{2})\\s*(.*)$/u',$c0,$m)) continue;
    $local=trim($m[1]);$place=trim($m[2]);
    if($place==='') continue;
    $lat=null;$lon=null;
    if(preg_match('/(-?\\d+(?:[.,]\\d+)?)\\s+(-?\\d+(?:[.,]\\d+)?)/u',str_replace(',','.',$c2),$cm)){$lat=(float)$cm[1];$lon=(float)$cm[2];}
    $depth=0.0;if(preg_match('/(-?\\d+(?:[.,]\\d+)?)/u',str_replace(',','.',$c3),$dm))$depth=(float)$dm[1];
    $mag=0.0;$mag_type='';if(preg_match('/(-?\\d+(?:[.,]\\d+)?)\\s*([A-Za-z]+)/u',str_replace(',','.',$c4),$mm)){$mag=(float)$mm[1];$mag_type=$mm[2];}elseif(preg_match('/(-?\\d+(?:[.,]\\d+)?)/u',str_replace(',','.',$c4),$mm))$mag=(float)$mm[1];
    $url=$source_url;$links=$xp->query('.//a[@href]',$cells->item(0));if($links&&$links->length){$url=damc_web_csn_absolute_url($links->item(0)->getAttribute('href'));}
    $events[]=array('id'=>md5($local.'|'.$place.'|'.$lat.'|'.$lon),'local_time'=>$local,'utc_time'=>$c1,'place'=>$place,'latitude'=>$lat,'longitude'=>$lon,'depth'=>$depth,'magnitude'=>$mag,'magnitude_type'=>$mag_type,'url'=>$url,'source'=>'Centro Sismológico Nacional');
  }
  return $events;
}
function damc_web_csn_parse_home($html){
  if(!class_exists('DOMDocument')) return array();
  $old=libxml_use_internal_errors(true);$dom=new DOMDocument();$loaded=@$dom->loadHTML('<?xml encoding="utf-8" ?>'.(string)$html);libxml_clear_errors();libxml_use_internal_errors($old);if(!$loaded)return array();
  $xp=new DOMXPath($dom);$events=array();
  foreach($xp->query('//table//tr') as $row){
    $cells=$xp->query('./td',$row);if(!$cells||$cells->length<3)continue;
    $c0=damc_web_csn_clean_text($cells->item(0)->textContent);$c1=damc_web_csn_clean_text($cells->item(1)->textContent);$c2=damc_web_csn_clean_text($cells->item(2)->textContent);
    if(!preg_match('/(\\d{4}-\\d{2}-\\d{2}\\s+\\d{2}:\\d{2}:\\d{2})\\s*(.*)$/u',$c0,$m))continue;$local=trim($m[1]);$place=trim($m[2]);if($place==='')continue;
    $depth=0.0;if(preg_match('/(-?\\d+(?:[.,]\\d+)?)/u',str_replace(',','.',$c1),$dm))$depth=(float)$dm[1];$mag=0.0;$mag_type='';if(preg_match('/(-?\\d+(?:[.,]\\d+)?)\\s*([A-Za-z]+)/u',str_replace(',','.',$c2),$mm)){$mag=(float)$mm[1];$mag_type=$mm[2];}elseif(preg_match('/(-?\\d+(?:[.,]\\d+)?)/u',str_replace(',','.',$c2),$mm))$mag=(float)$mm[1];
    $url='https://www.sismologia.cl/';$links=$xp->query('.//a[@href]',$cells->item(0));if($links&&$links->length)$url=damc_web_csn_absolute_url($links->item(0)->getAttribute('href'));
    $events[]=array('id'=>md5($local.'|'.$place),'local_time'=>$local,'utc_time'=>'','place'=>$place,'latitude'=>null,'longitude'=>null,'depth'=>$depth,'magnitude'=>$mag,'magnitude_type'=>$mag_type,'url'=>$url,'source'=>'Centro Sismológico Nacional');
  }
  return $events;
}
function damc_web_csn_fetch_url($url){
  $response=wp_remote_get($url,array('timeout'=>12,'redirection'=>3,'headers'=>array('Accept'=>'text/html,application/xhtml+xml','User-Agent'=>'D.A.M.C-Web/'.damc_web_theme_version().' (+'.home_url('/').')')));
  if(is_wp_error($response)) return $response;
  $code=(int)wp_remote_retrieve_response_code($response);if($code<200||$code>=300)return new WP_Error('csn_http','CSN respondió HTTP '.$code);
  $body=(string)wp_remote_retrieve_body($response);if($body==='')return new WP_Error('csn_empty','El CSN respondió sin contenido.');return $body;
}
function damc_web_csn_sismos_data($force=false){
  $cache_key='damc_csn_sismos_240';if(!$force){$cached=get_transient($cache_key);if(is_array($cached)&&!empty($cached['events']))return $cached;}
  $tz=new DateTimeZone('America/Santiago');$now=new DateTimeImmutable('now',$tz);$dates=array($now,$now->modify('-1 day'));$all=array();$errors=array();
  foreach($dates as $date){$url='https://www.sismologia.cl/sismicidad/catalogo/'.$date->format('Y').'/'.$date->format('m').'/'.$date->format('Ymd').'.html';$body=damc_web_csn_fetch_url($url);if(is_wp_error($body)){$errors[]=$body->get_error_message();continue;}$all=array_merge($all,damc_web_csn_parse_catalog($body,$url));}
  if(!$all){$home=damc_web_csn_fetch_url('https://www.sismologia.cl/');if(!is_wp_error($home))$all=damc_web_csn_parse_home($home);else$errors[]=$home->get_error_message();}
  $cutoff=$now->modify('-24 hours');$filtered=array();$seen=array();
  foreach($all as $event){$id=(string)$event['id'];if(isset($seen[$id]))continue;$seen[$id]=true;$dt=DateTimeImmutable::createFromFormat('Y-m-d H:i:s',(string)$event['local_time'],$tz);if($dt&&$dt<$cutoff)continue;$filtered[]=$event;}
  usort($filtered,function($a,$b){return strcmp((string)$b['local_time'],(string)$a['local_time']);});
  if(!$filtered)return new WP_Error('csn_no_data','No se pudieron obtener sismos actuales desde el Centro Sismológico Nacional.'.($errors?' '.implode(' / ',array_slice($errors,0,2)):''));
  $data=array('ok'=>true,'source'=>'Centro Sismológico Nacional','source_url'=>'https://www.sismologia.cl/','fetched_at'=>gmdate('c'),'fetched_at_local'=>$now->format('d/m/Y H:i:s').' CL','events'=>array_values($filtered));set_transient($cache_key,$data,30);return $data;
}
function damc_web_rest_csn_sismos(WP_REST_Request $request){$data=damc_web_csn_sismos_data($request->get_param('refresh')==='1');if(is_wp_error($data))return new WP_REST_Response(array('ok'=>false,'source'=>'Centro Sismológico Nacional','message'=>$data->get_error_message()),503);return rest_ensure_response($data);}
function damc_web_register_csn_rest(){register_rest_route('damc/v1','/sismos',array('methods'=>WP_REST_Server::READABLE,'callback'=>'damc_web_rest_csn_sismos','permission_callback'=>'__return_true'));}

/** D.A.M.C Web 2.28.0 · regiones reales y dashboard Sismos Ultra Pro. */
function damc_web_chile_regions_geojson(){
  $cache_key='damc_chile_regions_geojson_260';
  $cached=get_transient($cache_key);
  if(is_array($cached) && ($cached['type']??'')==='FeatureCollection') return $cached;

  $url='https://raw.githubusercontent.com/caracena/chile-geojson/master/regiones.json';
  $response=wp_remote_get($url,array(
    'timeout'=>18,
    'redirection'=>3,
    'headers'=>array('Accept'=>'application/geo+json, application/json','User-Agent'=>'D.A.M.C-Web/2.28.0')
  ));
  if(is_wp_error($response)) return $response;
  if((int)wp_remote_retrieve_response_code($response)!==200) return new WP_Error('regions_http','No se pudieron obtener los límites regionales de Chile.');

  $data=json_decode((string)wp_remote_retrieve_body($response),true);
  if(!is_array($data) || ($data['type']??'')!=='FeatureCollection' || empty($data['features'])) return new WP_Error('regions_json','El mapa regional recibido no es válido.');
  set_transient($cache_key,$data,7*DAY_IN_SECONDS);
  return $data;
}
function damc_web_rest_chile_regions(){
  $data=damc_web_chile_regions_geojson();
  if(is_wp_error($data)) return new WP_REST_Response(array('ok'=>false,'message'=>$data->get_error_message()),503);
  return rest_ensure_response($data);
}
function damc_web_register_chile_regions_rest(){
  register_rest_route('damc/v1','/chile-regions',array('methods'=>WP_REST_Server::READABLE,'callback'=>'damc_web_rest_chile_regions','permission_callback'=>'__return_true'));
}
add_action('rest_api_init','damc_web_register_chile_regions_rest');

add_action('rest_api_init','damc_web_register_csn_rest');

/** D.A.M.C Web 2.25.4 · /sismos/ regiones reales, zoom por zona y alerta visual M5+. Paquete corregido para WordPress. */
function damc_web_ensure_sismos_page(){
  $slug='sismos'; $page=get_page_by_path($slug,OBJECT,'page'); $changed=false;
  if(!$page){
    $id=wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_title'=>'Sismos en tiempo real','post_name'=>$slug,'post_content'=>''),true);
    if(!is_wp_error($id) && $id){update_post_meta($id,'_wp_page_template','page-sismos.php');$changed=true;}
  }else{
    $update=array('ID'=>$page->ID);$needs=false;
    if($page->post_status!=='publish'){$update['post_status']='publish';$needs=true;}
    if($page->post_title!=='Sismos en tiempo real'){$update['post_title']='Sismos en tiempo real';$needs=true;}
    if($needs){wp_update_post($update);$changed=true;}
    if(get_post_meta($page->ID,'_wp_page_template',true)!=='page-sismos.php'){update_post_meta($page->ID,'_wp_page_template','page-sismos.php');$changed=true;}
  }
  $repair=(string)get_option('damc_sismos_repair_version','');
  if($changed || $repair!=='2.28.0'){flush_rewrite_rules(false);update_option('damc_sismos_repair_version','2.28.0',false);}
}
add_action('init','damc_web_ensure_sismos_page',4);
function damc_web_is_sismos_request(){if(is_admin())return false;$p=isset($_SERVER['REQUEST_URI'])?(string)wp_unslash($_SERVER['REQUEST_URI']):'';$p=(string)wp_parse_url($p,PHP_URL_PATH);$t=(string)wp_parse_url(home_url('/sismos/'),PHP_URL_PATH);return untrailingslashit($p)===untrailingslashit($t);}
function damc_web_sismos_template_fallback($template){if(!damc_web_is_sismos_request())return $template;$custom=get_template_directory().'/page-sismos.php';if(!is_readable($custom))return $template;global $wp_query;if($wp_query instanceof WP_Query){$wp_query->is_404=false;$wp_query->is_page=true;$wp_query->is_singular=true;}status_header(200);nocache_headers();return $custom;}
add_filter('template_include','damc_web_sismos_template_fallback',103);
function damc_web_sismos_disable_canonical($redirect_url,$requested_url){if(damc_web_is_sismos_request())return false;return $redirect_url;}
add_filter('redirect_canonical','damc_web_sismos_disable_canonical',22,2);
function damc_web_sismos_document_title($parts){if(is_page('sismos')||damc_web_is_sismos_request())$parts['title']='Sismos en tiempo real';return $parts;}
add_filter('document_title_parts','damc_web_sismos_document_title',52);
function damc_web_sismos_body_class($classes){
  if(is_page('sismos') || damc_web_is_sismos_request()) $classes[]='damc-sismos-page';
  return $classes;
}
add_filter('body_class','damc_web_sismos_body_class',30);


function damc_web_is_juan_request(){
  if (is_admin()) return false;
  $request_path = isset($_SERVER['REQUEST_URI']) ? (string)wp_unslash($_SERVER['REQUEST_URI']) : '';
  $request_path = (string)wp_parse_url($request_path, PHP_URL_PATH);
  $juan_path = (string)wp_parse_url(home_url('/juan/'), PHP_URL_PATH);
  return untrailingslashit($request_path) === untrailingslashit($juan_path);
}

function damc_web_juan_template_fallback($template){
  if (!damc_web_is_juan_request()) return $template;

  $juan_template = get_template_directory().'/page-juan.php';
  if (!is_readable($juan_template)) return $template;

  global $wp_query;
  if ($wp_query instanceof WP_Query) {
    $wp_query->is_404 = false;
    $wp_query->is_page = true;
    $wp_query->is_singular = true;
  }

  status_header(200);
  nocache_headers();
  return $juan_template;
}
add_filter('template_include','damc_web_juan_template_fallback',100);

function damc_web_juan_noindex_virtual($robots){
  if (damc_web_is_juan_request()) {
    $robots['noindex'] = true;
    $robots['nofollow'] = true;
  }
  return $robots;
}
add_filter('wp_robots','damc_web_juan_noindex_virtual',20);


/** D.A.M.C Web 2.24.1 · título de navegador para /juan/. */
function damc_web_juan_document_title_parts($parts){
  if (is_page('juan') || (function_exists('damc_web_is_juan_request') && damc_web_is_juan_request())) {
    $parts['title'] = 'Recuerdo de Juan';
  }
  return $parts;
}
add_filter('document_title_parts','damc_web_juan_document_title_parts',50);

/**
 * D.A.M.C Web 2.5.2 · contraseña para las páginas principales de Gabinete Presidencial 2046
 * Protege la portada, Presidente, Vicepresidente, Gabinete, Ministerios, Prioridades y Agenda 2046–2050.
 */
function damc_gab2046_password_bootstrap(){
  if((string)get_option('damc_gab2046_password_hash','')===''){
    update_option('damc_gab2046_password_hash',wp_hash_password('2046'),false);
  }
}
add_action('admin_init','damc_gab2046_password_bootstrap',5);
add_action('after_switch_theme','damc_gab2046_password_bootstrap',5);

function damc_gab2046_is_root_request(){
  return function_exists('damc_web_gabinete_2046_request_path') && damc_web_gabinete_2046_request_path()==='gabinete-presidencial-2046';
}
function damc_gab2046_protected_paths(){
  return array(
    'gabinete-presidencial-2046',
    'gabinete-presidencial-2046/presidente',
    'gabinete-presidencial-2046/vicepresidente',
    'gabinete-presidencial-2046/gabinete',
    'gabinete-presidencial-2046/ministerios',
    'gabinete-presidencial-2046/prioridades',
    'gabinete-presidencial-2046/agenda-2046',
  );
}
function damc_gab2046_is_protected_request(){
  if(!function_exists('damc_web_gabinete_2046_request_path')) return false;
  return in_array(damc_web_gabinete_2046_request_path(),damc_gab2046_protected_paths(),true);
}
function damc_gab2046_current_url(){
  $path=function_exists('damc_web_gabinete_2046_request_path')?damc_web_gabinete_2046_request_path():'gabinete-presidencial-2046';
  if(!in_array($path,damc_gab2046_protected_paths(),true)) $path='gabinete-presidencial-2046';
  return home_url('/'.trailingslashit($path));
}
function damc_gab2046_cookie_name(){ return 'damc_gab2046_access'; }
function damc_gab2046_cookie_signature($expires){
  return hash_hmac('sha256','gabinete-presidencial-2046|'.(string)$expires,wp_salt('auth'));
}
function damc_gab2046_is_unlocked(){
  if(is_user_logged_in() && current_user_can('manage_options')) return true;
  $name=damc_gab2046_cookie_name();
  if(empty($_COOKIE[$name])) return false;
  $raw=sanitize_text_field(wp_unslash($_COOKIE[$name]));
  $parts=explode('.',$raw,2);
  if(count($parts)!==2) return false;
  $expires=(int)$parts[0];
  if($expires<time()) return false;
  return hash_equals(damc_gab2046_cookie_signature($expires),(string)$parts[1]);
}
function damc_gab2046_set_unlock_cookie(){
  $expires=time()+(12*HOUR_IN_SECONDS);
  $value=$expires.'.'.damc_gab2046_cookie_signature($expires);
  $secure=is_ssl();
  $path=wp_parse_url(home_url('/gabinete-presidencial-2046/'),PHP_URL_PATH);
  if(!$path) $path='/gabinete-presidencial-2046/';
  if(PHP_VERSION_ID>=70300){
    setcookie(damc_gab2046_cookie_name(),$value,array(
      'expires'=>$expires,'path'=>$path,'domain'=>COOKIE_DOMAIN,'secure'=>$secure,'httponly'=>true,'samesite'=>'Lax'
    ));
  }else{
    setcookie(damc_gab2046_cookie_name(),$value,$expires,$path.'; samesite=Lax',COOKIE_DOMAIN,$secure,true);
  }
  $_COOKIE[damc_gab2046_cookie_name()]=$value;
}
function damc_gab2046_verify_password($password){
  $password=trim((string)$password);
  if($password==='' || strlen($password)<4 || strlen($password)>72) return false;
  $hash=(string)get_option('damc_gab2046_password_hash','');
  return $hash!=='' && wp_check_password($password,$hash);
}
function damc_gab2046_password_sanitize($value){
  $value=trim((string)$value);
  if(strlen($value)>72) $value=substr($value,0,72);
  return $value;
}
function damc_gab2046_password_cache_control(){
  if(!damc_gab2046_is_protected_request()) return;
  if(!defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE',true);
  if(!defined('DONOTCACHEOBJECT')) define('DONOTCACHEOBJECT',true);
  do_action('litespeed_control_set_nocache','D.A.M.C Gabinete 2046 password');
  if(!headers_sent()){
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: Wed, 11 Jan 1984 05:00:00 GMT');
    header('X-LiteSpeed-Cache-Control: no-cache');
  }
}
add_action('init','damc_gab2046_password_cache_control',-998);
add_action('send_headers','damc_gab2046_password_cache_control',2);

function damc_gab2046_render_password_gate($error=''){
  status_header(200);
  nocache_headers();
  if(!headers_sent()) header('X-Robots-Tag: noindex, nofollow, noarchive',true);
  ?><!doctype html>
  <html <?php language_attributes(); ?>>
  <head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
    <meta name="theme-color" content="#071426">
    <title>Acceso · Gabinete Presidencial 2046</title>
    <?php wp_head(); ?>
  </head>
  <body <?php body_class('cab2046-lock-page'); ?>>
    <?php wp_body_open(); ?>
    <main class="cab2046-lock">
      <div class="cab2046-lock-line" aria-hidden="true"><i></i><i></i><i></i></div>
      <section class="cab2046-lock-card" aria-labelledby="cab2046-lock-title">
        <div class="cab2046-lock-brand"><span>46</span><div><small>ACCESO PROTEGIDO</small><strong>Gabinete Presidencial</strong></div></div>
        <span class="cab2046-lock-kicker">PRESIDENCIA · 2046</span>
        <h1 id="cab2046-lock-title">Introduce la contraseña</h1>
        <p>Esta protección se aplica a las páginas principales de <code>/gabinete-presidencial-2046/</code>.</p>
        <div class="cab2046-lock-security" aria-label="Información de seguridad"><span><i></i><b>Sesión protegida</b></span><span><b>Acceso</b><small>12 horas</small></span><span><b>Portal</b><small>2046</small></span></div>
        <?php if($error!==''): ?><div class="cab2046-lock-error" role="alert"><?php echo esc_html($error); ?></div><?php endif; ?>
        <form method="post" action="<?php echo esc_url(damc_gab2046_current_url()); ?>" class="cab2046-lock-form">
          <?php wp_nonce_field('damc_gab2046_unlock','damc_gab2046_nonce'); ?>
          <input type="hidden" name="damc_gab2046_action" value="unlock">
          <label for="damc_gab2046_password">Contraseña</label>
          <div class="cab2046-lock-inputrow">
            <input id="damc_gab2046_password" name="damc_gab2046_password" type="password" minlength="4" maxlength="72" autocomplete="current-password" required autofocus placeholder="••••••••">
            <button type="submit">Entrar <span aria-hidden="true">→</span></button>
          </div>
        </form>
        <div class="cab2046-lock-foot"><span><i aria-hidden="true"></i> Acceso privado</span><a href="<?php echo esc_url(home_url('/')); ?>">Volver a D.A.M.C Web</a></div>
      </section>
    </main>
    <?php wp_footer(); ?>
  </body></html><?php
  exit;
}
function damc_gab2046_password_gate(){
  if(is_admin() || wp_doing_ajax() || (defined('REST_REQUEST')&&REST_REQUEST)) return;
  if(!damc_gab2046_is_protected_request()) return;
  damc_gab2046_password_cache_control();
  if(damc_gab2046_is_unlocked()) return;
  $error='';
  if(isset($_SERVER['REQUEST_METHOD']) && strtoupper((string)$_SERVER['REQUEST_METHOD'])==='POST'){
    $action=isset($_POST['damc_gab2046_action'])?sanitize_key(wp_unslash($_POST['damc_gab2046_action'])):'';
    if($action==='unlock'){
      $nonce=isset($_POST['damc_gab2046_nonce'])?sanitize_text_field(wp_unslash($_POST['damc_gab2046_nonce'])):'';
      $password=isset($_POST['damc_gab2046_password'])?(string)wp_unslash($_POST['damc_gab2046_password']):'';
      if(!wp_verify_nonce($nonce,'damc_gab2046_unlock')){
        $error='La sesión del formulario venció. Inténtalo nuevamente.';
      }elseif(damc_gab2046_verify_password($password)){
        damc_gab2046_set_unlock_cookie();
        wp_safe_redirect(damc_gab2046_current_url());
        exit;
      }else{
        $error='Contraseña incorrecta.';
      }
    }
  }
  damc_gab2046_render_password_gate($error);
}
add_action('template_redirect','damc_gab2046_password_gate',-997);

function damc_gab2046_password_admin_save(){
  if(!current_user_can('manage_options')) wp_die('No autorizado.');
  check_admin_referer('damc_gab2046_password_save');
  $password=isset($_POST['damc_gab2046_new_password'])?damc_gab2046_password_sanitize(wp_unslash($_POST['damc_gab2046_new_password'])):'';
  if(strlen($password)<4){
    wp_safe_redirect(add_query_arg('password_status','invalid',admin_url('admin.php?page=damc-web-gab2046-password'))); exit;
  }
  update_option('damc_gab2046_password_hash',wp_hash_password($password),false);
  wp_safe_redirect(add_query_arg('password_status','saved',admin_url('admin.php?page=damc-web-gab2046-password'))); exit;
}
add_action('admin_post_damc_gab2046_password_save','damc_gab2046_password_admin_save');

function damc_gab2046_password_admin_page(){
  if(!current_user_can('manage_options')) return;
  $status=isset($_GET['password_status'])?sanitize_key(wp_unslash($_GET['password_status'])):'';
  ?>
  <div class="wrap">
    <h1>D.A.M.C Web · Contraseña Gabinete 2046</h1>
    <p>Protege con una sola contraseña la portada y las páginas <code>/presidente/</code>, <code>/vicepresidente/</code>, <code>/gabinete/</code>, <code>/ministerios/</code>, <code>/prioridades/</code> y <code>/agenda-2046/</code>. Las páginas individuales de cada ministerio permanecen públicas.</p>
    <?php if($status==='saved'): ?><div class="notice notice-success inline"><p><strong>Contraseña actualizada correctamente.</strong></p></div><?php endif; ?>
    <?php if($status==='invalid'): ?><div class="notice notice-error inline"><p><strong>La contraseña debe tener entre 4 y 72 caracteres.</strong></p></div><?php endif; ?>
    <div class="card" style="max-width:760px;padding:22px;margin-top:20px">
      <h2 style="margin-top:0">Cambiar contraseña</h2>
      <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="damc_gab2046_password_save">
        <?php wp_nonce_field('damc_gab2046_password_save'); ?>
        <table class="form-table" role="presentation"><tr>
          <th><label for="damc_gab2046_new_password">Nueva contraseña</label></th>
          <td><input id="damc_gab2046_new_password" name="damc_gab2046_new_password" type="password" class="regular-text" minlength="4" maxlength="72" autocomplete="new-password" required>
          <p class="description">La contraseña inicial es <code>2046</code> hasta que la cambies. Se almacena como hash, no en texto plano.</p></td>
        </tr></table>
        <?php submit_button('Guardar contraseña'); ?>
      </form>
      <p><a class="button button-secondary" target="_blank" rel="noopener" href="<?php echo esc_url(home_url('/gabinete-presidencial-2046/')); ?>">Abrir Gabinete Presidencial 2046</a></p>
    </div>
  </div>
  <?php
}
function damc_gab2046_password_noindex($robots){
  if(damc_gab2046_is_protected_request()){
    $robots['noindex']=true;
    $robots['nofollow']=true;
  }
  return $robots;
}
add_filter('wp_robots','damc_gab2046_password_noindex');


/** D.A.M.C Web 2.29.0 · D.A.M.C TV con señal MP4 directa. */
function damc_web_tv_youtube_embed_url($url,$autoplay=true){
  $url=trim((string)$url);
  if($url==='') return '';
  $parts=wp_parse_url($url);
  if(!is_array($parts)) return '';
  $host=strtolower((string)($parts['host']??''));
  $path=trim((string)($parts['path']??''),'/');
  $query=array();
  if(!empty($parts['query'])) parse_str((string)$parts['query'],$query);
  $id='';$playlist='';
  if(strpos($host,'youtu.be')!==false){$segments=explode('/',$path);$id=sanitize_text_field($segments[0]??'');}
  elseif(strpos($host,'youtube.com')!==false || strpos($host,'youtube-nocookie.com')!==false){
    if(!empty($query['v'])) $id=sanitize_text_field((string)$query['v']);
    if(!empty($query['list'])) $playlist=sanitize_text_field((string)$query['list']);
    if(!$id && preg_match('~(?:live|embed|shorts)/([A-Za-z0-9_-]{6,})~',$path,$m)) $id=$m[1];
  }
  $params=array('rel'=>'0','modestbranding'=>'1');
  if($autoplay){$params['autoplay']='1';$params['mute']='1';}
  if($id!=='') return add_query_arg($params,'https://www.youtube-nocookie.com/embed/'.rawurlencode($id));
  if($playlist!=='') return add_query_arg(array_merge($params,array('list'=>$playlist)),'https://www.youtube-nocookie.com/embed/videoseries');
  return '';
}


function damc_web_tv_admin_media($hook){
  if(isset($_GET['page']) && $_GET['page']==='damc-web-tv') wp_enqueue_media();
}
add_action('admin_enqueue_scripts','damc_web_tv_admin_media');

/** Validate the optional featured video URL independently of the main signal. */
function damc_web_tv_featured_mp4_sanitize($input){
  $input=trim((string)$input);
  if($input==='') return '';
  $url=esc_url_raw($input,array('http','https'));
  $path=$url ? (string)wp_parse_url($url,PHP_URL_PATH) : '';
  if(!$url || !preg_match('/\.mp4$/i',$path)){
    add_settings_error('damc_tv_featured_mp4_url','damc_tv_featured_invalid_mp4','Introduce una URL directa a un archivo .mp4 válido.');
    return (string)get_option('damc_tv_featured_mp4_url','');
  }
  return $url;
}

function damc_web_tv_settings_page(){
  if(!current_user_can('manage_options')) return;
  $status=(string)get_option('damc_tv_status','soon');
  ?>
  <div class="wrap damc-tv-admin">
    <h1>D.A.M.C TV</h1>
    <p>Configura la señal que se muestra en <code>/damc-tv/</code>.</p>
    <form method="post" action="options.php">
      <?php settings_fields('damc_web_tv_settings'); ?>
      <table class="form-table" role="presentation">
        <tr><th><label for="damc_tv_title">Nombre de la señal</label></th><td><input id="damc_tv_title" name="damc_tv_title" class="regular-text" value="<?php echo esc_attr(get_option('damc_tv_title','D.A.M.C TV')); ?>"></td></tr>
        <tr><th><label for="damc_tv_subtitle">Descripción</label></th><td><input id="damc_tv_subtitle" name="damc_tv_subtitle" class="regular-text" value="<?php echo esc_attr(get_option('damc_tv_subtitle','La señal digital de D.A.M.C')); ?>"></td></tr>
        <tr><th><label for="damc_tv_mp4_url">Archivo MP4 de la señal</label></th><td>
          <input id="damc_tv_mp4_url" type="url" name="damc_tv_mp4_url" class="large-text" placeholder="https://tu-sitio.cl/wp-content/uploads/video.mp4" value="<?php echo esc_attr(get_option('damc_tv_mp4_url','')); ?>">
          <button type="button" class="button" id="damc_tv_mp4_pick">Elegir MP4 de la biblioteca</button>
          <p class="description">Usa un archivo <strong>.mp4</strong> de la Biblioteca de medios o una URL pública directa. No usa YouTube, Twitch ni HLS.</p>
        </td></tr>
        <tr><th><label for="damc_tv_featured_mp4_url">MP4 destacado (en lugar de las 3 tarjetas)</label></th><td>
          <input id="damc_tv_featured_mp4_url" type="url" name="damc_tv_featured_mp4_url" class="large-text" placeholder="https://tu-sitio.cl/wp-content/uploads/mi-video.mp4" value="<?php echo esc_attr(get_option('damc_tv_featured_mp4_url','')); ?>">
          <button type="button" class="button" id="damc_tv_featured_mp4_pick">Elegir o subir mi MP4</button>
          <p class="description">Este video se muestra en el espacio lateral de <code>/damc-tv/</code>, donde antes estaban Señal, Horario y Plataforma. Puedes subirlo a la biblioteca o pegar su URL pública directa .mp4. Si dejas el campo vacío, se utilizará el MP4 principal.</p>
        </td></tr>
        <tr><th><label for="damc_tv_featured_mp4_title">Título del video destacado</label></th><td><input id="damc_tv_featured_mp4_title" name="damc_tv_featured_mp4_title" class="regular-text" value="<?php echo esc_attr(get_option('damc_tv_featured_mp4_title','Mi video destacado')); ?>" placeholder="Mi video destacado"></td></tr>
        <tr><th><label for="damc_tv_schedule">Horario</label></th><td><input id="damc_tv_schedule" name="damc_tv_schedule" class="regular-text" value="<?php echo esc_attr(get_option('damc_tv_schedule','Disponible cuando haya emisión')); ?>" placeholder="Ej.: 24/7"></td></tr>
        <tr><th><label for="damc_tv_status">Estado</label></th><td><select id="damc_tv_status" name="damc_tv_status"><option value="live" <?php selected($status,'live'); ?>>En vivo</option><option value="soon" <?php selected($status,'soon'); ?>>Próximamente</option><option value="replay" <?php selected($status,'replay'); ?>>Repetición</option><option value="offline" <?php selected($status,'offline'); ?>>Fuera de línea</option></select></td></tr>
        <tr><th><label for="damc_tv_offline_image">Imagen cuando no está en vivo</label></th><td>
          <input id="damc_tv_offline_image" type="url" name="damc_tv_offline_image" class="large-text" placeholder="https://.../imagen.jpg" value="<?php echo esc_attr(get_option('damc_tv_offline_image','')); ?>">
          <p class="description">Se muestra con Próximamente, Repetición o Fuera de línea. Si la URL está vacía o falla, D.A.M.C TV usa automáticamente la portada interna incluida en el tema.</p>
          <?php $preview=get_option('damc_tv_offline_image',''); if(!$preview)$preview=get_template_directory_uri().'/assets/images/damc-tv-offair.svg'; ?>
          <div style="max-width:520px;margin-top:12px;padding:8px;border:1px solid #dcdcde;border-radius:12px;background:#fff"><img src="<?php echo esc_url($preview); ?>" onerror="this.src='<?php echo esc_js(get_template_directory_uri().'/assets/images/damc-tv-offair.svg'); ?>'" alt="Vista previa D.A.M.C TV" style="display:block;width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:8px"><small style="display:block;margin-top:7px;color:#646970">Vista previa de la pantalla sin transmisión.</small></div>
        </td></tr>
        <tr><th><label for="damc_tv_offline_image_alt">Texto alternativo de la imagen</label></th><td><input id="damc_tv_offline_image_alt" name="damc_tv_offline_image_alt" class="regular-text" value="<?php echo esc_attr(get_option('damc_tv_offline_image_alt','D.A.M.C TV')); ?>"></td></tr>
        <tr><th>Reproducción automática</th><td><label><input type="checkbox" name="damc_tv_autoplay" value="1" <?php checked(get_option('damc_tv_autoplay','1'),'1'); ?>> Iniciar automáticamente en silencio cuando el navegador lo permita.</label></td></tr>
        <tr><th>Repetición continua</th><td><label><input type="checkbox" name="damc_tv_loop" value="1" <?php checked(get_option('damc_tv_loop','1'),'1'); ?>> Volver a empezar el MP4 automáticamente al terminar.</label><p class="description">Sirve para mantener una señal continua tipo canal de TV con un video pregrabado.</p></td></tr>
      </table>
      <?php submit_button('Guardar D.A.M.C TV'); ?>
    </form>
    <p><a class="button button-secondary" href="<?php echo esc_url(home_url('/damc-tv/')); ?>" target="_blank" rel="noopener">Abrir D.A.M.C TV</a></p>
    <script>
    (function(){
      function setupMp4Picker(buttonId,inputId){
        var pick=document.getElementById(buttonId),input=document.getElementById(inputId);
        if(!pick||!input||typeof wp==='undefined'||!wp.media)return;
        pick.addEventListener('click',function(){
          var frame=wp.media({title:'Elegir o subir video MP4',button:{text:'Usar este MP4'},library:{type:'video'},multiple:false});
          frame.on('select',function(){
            var selected=frame.state().get('selection').first();
            if(!selected)return;
            var file=selected.toJSON();
            if(!file||file.mime!=='video/mp4'){
              window.alert('Selecciona un archivo de video MP4.');
              return;
            }
            if(file.url) input.value=file.url;
          });
          frame.open();
        });
      }
      setupMp4Picker('damc_tv_mp4_pick','damc_tv_mp4_url');
      setupMp4Picker('damc_tv_featured_mp4_pick','damc_tv_featured_mp4_url');
    })();
    </script>
  </div>
  <?php
}

function damc_web_register_settings(){
  register_setting('damc_web_settings','damc_site_status',array('sanitize_callback'=>'damc_web_sanitize_status','default'=>'operational'));
  register_setting('damc_web_settings','damc_maintenance_title',array('sanitize_callback'=>'sanitize_text_field','default'=>'Mantenimiento en curso'));
  register_setting('damc_web_settings','damc_maintenance_message',array('sanitize_callback'=>'sanitize_text_field','default'=>'Estamos realizando mejoras. Volveremos pronto.'));
  register_setting('damc_web_settings','damc_status_detail',array('sanitize_callback'=>'sanitize_text_field','default'=>''));
  register_setting('damc_web_settings','damc_maintenance_end',array('sanitize_callback'=>'damc_web_sanitize_maintenance_end','default'=>''));

  register_setting('damc_web_tv_settings','damc_tv_title',array('sanitize_callback'=>'sanitize_text_field','default'=>'D.A.M.C TV'));
  register_setting('damc_web_tv_settings','damc_tv_subtitle',array('sanitize_callback'=>'sanitize_text_field','default'=>'La señal digital de D.A.M.C'));
  register_setting('damc_web_tv_settings','damc_tv_mp4_url',array('sanitize_callback'=>'esc_url_raw','default'=>''));
  register_setting('damc_web_tv_settings','damc_tv_featured_mp4_url',array('sanitize_callback'=>'damc_web_tv_featured_mp4_sanitize','default'=>''));
  register_setting('damc_web_tv_settings','damc_tv_featured_mp4_title',array('sanitize_callback'=>'sanitize_text_field','default'=>'Mi video destacado'));
  register_setting('damc_web_tv_settings','damc_tv_stream_url',array('sanitize_callback'=>'esc_url_raw','default'=>''));
  register_setting('damc_web_tv_settings','damc_tv_channel_url',array('sanitize_callback'=>'esc_url_raw','default'=>''));
  register_setting('damc_web_tv_settings','damc_tv_schedule',array('sanitize_callback'=>'sanitize_text_field','default'=>'Disponible cuando haya emisión'));
  register_setting('damc_web_tv_settings','damc_tv_status',array('sanitize_callback'=>function($value){return in_array($value,array('live','soon','replay','offline'),true)?$value:'soon';},'default'=>'soon'));
  register_setting('damc_web_tv_settings','damc_tv_offline_image',array('sanitize_callback'=>'esc_url_raw','default'=>''));
  register_setting('damc_web_tv_settings','damc_tv_offline_image_alt',array('sanitize_callback'=>'sanitize_text_field','default'=>'D.A.M.C TV'));
  register_setting('damc_web_tv_settings','damc_tv_autoplay',array('sanitize_callback'=>function($value){return $value?'1':'0';},'default'=>'1'));
  register_setting('damc_web_tv_settings','damc_tv_loop',array('sanitize_callback'=>function($value){return $value?'1':'0';},'default'=>'1'));

  register_setting('damc_web_recaptcha_settings','damc_recaptcha_site_key',array('sanitize_callback'=>'damc_web_sanitize_recaptcha_key','default'=>''));
  register_setting('damc_web_recaptcha_settings','damc_recaptcha_secret_key',array('sanitize_callback'=>'damc_web_sanitize_recaptcha_key','default'=>''));
  register_setting('damc_web_recaptcha_settings','damc_recaptcha_theme',array('sanitize_callback'=>'damc_web_sanitize_recaptcha_theme','default'=>'dark'));

  register_setting('damc_web_smtp_settings','damc_smtp_enabled',array('sanitize_callback'=>'damc_web_smtp_bool','default'=>'0'));
  register_setting('damc_web_smtp_settings','damc_smtp_host',array('sanitize_callback'=>'sanitize_text_field','default'=>''));
  register_setting('damc_web_smtp_settings','damc_smtp_port',array('sanitize_callback'=>'damc_web_smtp_port','default'=>587));
  register_setting('damc_web_smtp_settings','damc_smtp_encryption',array('sanitize_callback'=>'damc_web_smtp_encryption','default'=>'tls'));
  register_setting('damc_web_smtp_settings','damc_smtp_auth',array('sanitize_callback'=>'damc_web_smtp_bool','default'=>'1'));
  register_setting('damc_web_smtp_settings','damc_smtp_username',array('sanitize_callback'=>'sanitize_text_field','default'=>''));
  register_setting('damc_web_smtp_settings','damc_smtp_password',array('sanitize_callback'=>'damc_web_smtp_sanitize_password','default'=>''));
  register_setting('damc_web_smtp_settings','damc_smtp_from_email',array('sanitize_callback'=>'sanitize_email','default'=>''));
  register_setting('damc_web_smtp_settings','damc_smtp_from_name',array('sanitize_callback'=>'sanitize_text_field','default'=>'D.A.M.C Web'));


  // SEO Pro 1.6.8
  register_setting('damc_web_seo_settings','damc_seo_enabled',array('sanitize_callback'=>function($value){ return $value ? '1' : '0'; },'default'=>'1'));
  register_setting('damc_web_seo_settings','damc_seo_home_title',array('sanitize_callback'=>'sanitize_text_field','default'=>'D.A.M.C Web'));
  register_setting('damc_web_seo_settings','damc_seo_default_description',array('sanitize_callback'=>'sanitize_textarea_field','default'=>'Sitio digital de D.A.M.C para contenido, proyectos, directos, soporte y contacto.'));
  register_setting('damc_web_seo_settings','damc_seo_org_name',array('sanitize_callback'=>'sanitize_text_field','default'=>'D.A.M.C Web'));
  register_setting('damc_web_seo_settings','damc_seo_share_image',array('sanitize_callback'=>'esc_url_raw','default'=>''));
  register_setting('damc_web_seo_settings','damc_seo_x_handle',array('sanitize_callback'=>function($value){ $value=trim(sanitize_text_field((string)$value)); return ltrim($value,'@'); },'default'=>''));
  register_setting('damc_web_seo_settings','damc_seo_google_verification',array('sanitize_callback'=>'damc_web_sanitize_google_site_verification','default'=>''));
}
add_action('admin_init','damc_web_register_settings');
function damc_web_settings_menu(){
  // Panel propio visible en el menú lateral para que Estado/Mantenimiento no quede escondido.
  add_menu_page(
    'D.A.M.C Web · Estado y mantenimiento',
    'D.A.M.C Web',
    'manage_options',
    'damc-web-settings',
    'damc_web_settings_page',
    'dashicons-admin-site-alt3',
    58
  );
  add_submenu_page(
    'damc-web-settings',
    'Estado y mantenimiento',
    'Estado y mantenimiento',
    'manage_options',
    'damc-web-settings',
    'damc_web_settings_page'
  );
  add_submenu_page(
    'damc-web-settings',
    'Google reCAPTCHA',
    'Google reCAPTCHA',
    'manage_options',
    'damc-web-recaptcha',
    'damc_web_recaptcha_settings_page'
  );

  add_submenu_page(
    'damc-web-settings',
    'SMTP',
    'SMTP',
    'manage_options',
    'damc-web-smtp',
    'damc_web_smtp_settings_page'
  );

add_submenu_page(
    'damc-web-settings',
    'SEO',
    'SEO',
    'manage_options',
    'damc-web-seo',
    'damc_web_seo_settings_page'
  );

  add_submenu_page(
    'damc-web-settings',
    'PIN Carta',
    'PIN Carta',
    'manage_options',
    'damc-web-friend-pin',
    'damc_friend_letter_pin_admin_page'
  );

  add_submenu_page(
    'damc-web-settings',
    'Contraseña Gabinete 2046',
    'Contraseña Gabinete 2046',
    'manage_options',
    'damc-web-gab2046-password',
    'damc_gab2046_password_admin_page'
  );

  $reports_hook = add_submenu_page(
    'damc-web-settings',
    'Errores del sitio',
    'Errores del sitio',
    'manage_options',
    'damc-web-errors',
    'damc_web_reports_menu_fallback'
  );
  if ($reports_hook) {
    add_action('load-'.$reports_hook, 'damc_web_reports_menu_redirect');
  }

  // Conserva también el acceso desde Apariencia.
  add_theme_page(
    'D.A.M.C Web · Estado y mantenimiento',
    'Estado y mantenimiento',
    'manage_options',
    'damc-web-status-maintenance',
    'damc_web_settings_page'
  );
}
add_action('admin_menu','damc_web_settings_menu');

function damc_web_reports_menu_redirect(){
  if (!current_user_can('manage_options')) {
    wp_die(esc_html__('No tienes permisos para administrar reportes.', 'damc-web'));
  }
  wp_safe_redirect(damc_web_page_url('errores-del-sitio'));
  exit;
}

function damc_web_reports_menu_fallback(){
  if (!current_user_can('manage_options')) return;
  $url = damc_web_page_url('errores-del-sitio');
  ?>
  <div class="wrap">
    <h1>Errores del sitio</h1>
    <p>Abre el panel privado para revisar y administrar los reportes.</p>
    <p><a class="button button-primary" href="<?php echo esc_url($url); ?>">Abrir Errores del sitio</a></p>
  </div>
  <?php
}

function damc_web_status_changed($old,$new){
  if($old===$new)return;
  update_option('damc_site_status_updated',current_time('mysql'),false);
  if($new==='maintenance') update_option('damc_maintenance_started',current_time('mysql'),false);
  $history=get_option('damc_site_status_history',array()); if(!is_array($history))$history=array();
  $history[]=array('time'=>current_time('mysql'),'status'=>$new); if(count($history)>20)$history=array_slice($history,-20);
  update_option('damc_site_status_history',$history,false);
}
add_action('update_option_damc_site_status','damc_web_status_changed',10,2);

/** 1.2.3: mantiene el estado público sincronizado incluso con cachés agresivas. */
function damc_web_purge_status_caches($old_value=null,$new_value=null){
  wp_cache_delete('damc_site_status','options');
  wp_cache_delete('alloptions','options');
  if(function_exists('wp_cache_flush')) wp_cache_flush();
  if(function_exists('rocket_clean_domain')) rocket_clean_domain();
  if(function_exists('w3tc_flush_all')) w3tc_flush_all();
  if(function_exists('wpfc_clear_all_cache')) wpfc_clear_all_cache(true);
  if(function_exists('sg_cachepress_purge_cache')) sg_cachepress_purge_cache();
  do_action('litespeed_purge_all');
  do_action('cache_enabler_clear_complete_cache');
}
add_action('update_option_damc_site_status','damc_web_purge_status_caches',20,2);

function damc_web_maintenance_purge_on_theme_switch(){
  if(damc_web_status_key()==='maintenance'){
    damc_web_purge_status_caches();
    do_action('litespeed_purge_all');
  }
}
add_action('after_switch_theme','damc_web_maintenance_purge_on_theme_switch',20);


function damc_web_status_now_payload(){
  $key=damc_web_status_key();
  $statuses=damc_web_statuses();
  $data=$statuses[$key]??$statuses['operational'];
  $sections=function_exists('damc_web_section_effective_status') && damc_web_section_effective_status();
  if($sections)$data=array('Mantenimiento por sección','info');
  return array(
    'section_maintenance'=>$sections,
    'key'=>$key,
    'label'=>$data[0],
    'class'=>$data[1],
    'updated'=>(string)get_option('damc_site_status_updated',''),
  );
}
function damc_web_ajax_status_now(){
  nocache_headers();
  if(!headers_sent()){
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
  }
  wp_send_json_success(damc_web_status_now_payload());
}
add_action('wp_ajax_damc_web_status_now','damc_web_ajax_status_now');
add_action('wp_ajax_nopriv_damc_web_status_now','damc_web_ajax_status_now');

function damc_web_status_nocache_headers(){
  if(is_admin()) return;
  if(damc_web_status_key()==='operational' || (function_exists('damc_web_section_effective_status') && damc_web_section_effective_status())) return;
  if(!headers_sent()){
    nocache_headers();
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
  }
}
add_action('send_headers','damc_web_status_nocache_headers',999);

function damc_web_status_ajax_config(){
  if(is_admin()) return;
  $url=admin_url('admin-ajax.php?action=damc_web_status_now');
  echo '<meta name="damc-status-endpoint" content="'.esc_url($url).'">';
}
add_action('wp_head','damc_web_status_ajax_config',2);


remove_action('wp_head','wp_generator');
add_filter('the_generator','__return_empty_string');
function damc_web_login_branding(){ echo '<style>body.login{background:#07111f}body.login #login h1 a{background:none!important;width:64px;height:64px;border-radius:18px;background-color:#2563eb!important;position:relative;text-indent:0;font-size:0;box-shadow:0 12px 34px rgba(0,0,0,.28)}body.login #login h1 a:after{content:"D";position:absolute;inset:0;display:grid;place-items:center;color:#fff;font:900 28px system-ui}body.login form{border:1px solid #d8e1ed;border-radius:18px;box-shadow:none}body.login #nav a,body.login #backtoblog a{color:#dbe7f7!important}</style>'; }
add_action('login_enqueue_scripts','damc_web_login_branding');

/** 1.7.3: recuperación de contraseña completamente integrada al portal /login/. */
function damc_web_custom_lostpassword_url($url,$redirect=''){
  $custom=add_query_arg('mode','lostpassword',damc_web_page_url('login'));
  if($redirect!=='')$custom=add_query_arg('redirect_to',wp_validate_redirect($redirect,''),$custom);
  return $custom;
}
add_filter('lostpassword_url','damc_web_custom_lostpassword_url',20,2);

function damc_web_recovery_email_subject($title,$user_login,$user_data){
  return 'Restablece tu contraseña · D.A.M.C Web';
}
add_filter('retrieve_password_title','damc_web_recovery_email_subject',99,3);

function damc_web_recovery_email_message($message,$key,$user_login,$user_data){
  $reset_url=add_query_arg(array(
    'mode'=>'reset',
    'key'=>$key,
    'user'=>$user_login,
  ),damc_web_page_url('login'));
  $site=wp_specialchars_decode(get_bloginfo('name'),ENT_QUOTES);
  return "Hola,\n\nSe solicitó restablecer la contraseña de tu cuenta en {$site}.\n\nPara crear una contraseña nueva, abre este enlace:\n{$reset_url}\n\nSi tú no solicitaste este cambio, puedes ignorar este correo.\n\nD.A.M.C Web";
}
add_filter('retrieve_password_message','damc_web_recovery_email_message',99,4);

function damc_web_redirect_native_recovery(){
  $action=isset($_REQUEST['action'])?sanitize_key(wp_unslash($_REQUEST['action'])):'login';
  if(in_array($action,array('lostpassword','retrievepassword'),true) && $_SERVER['REQUEST_METHOD']==='GET'){
    wp_safe_redirect(add_query_arg('mode','lostpassword',damc_web_page_url('login'))); exit;
  }
  if(in_array($action,array('rp','resetpass'),true) && $_SERVER['REQUEST_METHOD']==='GET'){
    $key=isset($_GET['key'])?sanitize_text_field(wp_unslash($_GET['key'])):'';
    $login=isset($_GET['login'])?sanitize_text_field(wp_unslash($_GET['login'])):'';
    $url=add_query_arg(array('mode'=>'reset','key'=>$key,'user'=>$login),damc_web_page_url('login'));
    wp_safe_redirect($url); exit;
  }
  if(isset($_GET['checkemail']) && sanitize_key(wp_unslash($_GET['checkemail']))==='confirm'){
    wp_safe_redirect(add_query_arg('mode','check-email',damc_web_page_url('login'))); exit;
  }
}
add_action('login_init','damc_web_redirect_native_recovery',1);

add_filter('login_headerurl',function(){return home_url('/');});
add_filter('login_headertext',function(){return 'D.A.M.C Web';});

/** URL de acceso D.A.M.C: usa /login/ para inicios de sesión normales. */
function damc_web_pretty_login_url($login_url,$redirect,$force_reauth){
  $url=damc_web_page_url('login');
  if($redirect!=='')$url=add_query_arg('redirect_to',$redirect,$url);
  if($force_reauth)$url=add_query_arg('reauth','1',$url);
  return $url;
}
add_filter('login_url','damc_web_pretty_login_url',20,3);


function damc_web_maintenance_admin_notice(){
  if(!current_user_can('manage_options') || damc_web_status_key()!=='maintenance') return;
  $screen=function_exists('get_current_screen')?get_current_screen():null;
  if(!$screen || strpos((string)$screen->id,'dashboard')===false) return;
  $preview=damc_web_maintenance_preview_url();
  echo '<div class="notice notice-warning"><p><strong>D.A.M.C Web: mantenimiento activo.</strong> Como eres administrador, ves el sitio normal. Los visitantes reciben la pantalla 503. <a class="button button-secondary" style="margin-left:8px" target="_blank" rel="noopener" href="'.esc_url($preview).'">Ver pantalla de mantenimiento</a></p></div>';
}
add_action('admin_notices','damc_web_maintenance_admin_notice');

function damc_web_settings_page(){ if(!current_user_can('manage_options'))return; $counts=array('reportes'=>wp_count_posts('damc_report')->publish??0,'mensajes'=>wp_count_posts('damc_message')->publish??0,'suscriptores'=>wp_count_posts('damc_subscriber')->publish??0); $status=(string)get_option('damc_site_status','operational'); if(!array_key_exists($status,damc_web_statuses()))$status='operational'; $status_detail=(string)get_option('damc_status_detail',''); $end=get_option('damc_maintenance_end',''); $status_descriptions=array('operational'=>'Los servicios funcionan normalmente.','minor'=>'Existe una incidencia de bajo impacto.','degraded'=>'Algunas funciones pueden responder lentamente o de forma limitada.','partial'=>'Una parte del sitio o servicio no está disponible. Indica abajo cuál parte está afectada.','down'=>'El servicio principal no está disponible.','maintenance'=>'Se están realizando trabajos programados o mejoras.'); ?>
<div class="wrap damc-admin-status-page"><h1>D.A.M.C Web · Estado y mantenimiento</h1><p>Activa o desactiva el modo mantenimiento y controla el estado público del sitio.</p>
<div class="notice notice-info inline" style="margin:18px 0;padding:10px 14px"><p><strong>Para activar Fuera De Servicio:</strong> en <em>Estado del sitio</em> selecciona <strong>Fuera de servicio</strong> o <strong>Mantenimiento</strong> y pulsa <strong>Guardar cambios</strong>.</p></div><div style="display:flex;gap:12px;flex-wrap:wrap;margin:18px 0"><div class="card" style="padding:14px 18px"><strong><?php echo esc_html($counts['reportes']); ?></strong><br>Reportes</div><div class="card" style="padding:14px 18px"><strong><?php echo esc_html($counts['mensajes']); ?></strong><br>Mensajes</div><div class="card" style="padding:14px 18px"><strong><?php echo esc_html($counts['suscriptores']); ?></strong><br>Suscriptores</div><div class="card" style="padding:14px 18px"><strong><?php echo in_array($status,array('down','maintenance'),true)?'ACTIVO':'INACTIVO'; ?></strong><br>Modo mantenimiento</div></div>
<form method="post" action="options.php"><?php settings_fields('damc_web_settings'); ?><table class="form-table">
<tr><th><label>Estado del sitio</label></th><td><fieldset class="damc-admin-status-choices" aria-label="Estado del sitio"><?php foreach(damc_web_statuses() as $key=>$data): $tone=$data[1]??'info'; ?><label class="damc-admin-status-choice damc-tone-<?php echo esc_attr($tone); ?> <?php echo $status===$key?'is-current':''; ?>"><input type="radio" name="damc_site_status" value="<?php echo esc_attr($key); ?>" <?php checked($status,$key); ?>><span class="damc-admin-status-choice-dot" aria-hidden="true"></span><span class="damc-admin-status-choice-copy"><strong><?php echo esc_html($data[0]); ?></strong><small><?php echo esc_html($status_descriptions[$key]??''); ?></small></span><span class="damc-admin-status-choice-check" aria-hidden="true">✓</span></label><?php endforeach; ?></fieldset><p class="description">Selecciona <strong>Fuera de servicio</strong> o <strong>Mantenimiento</strong> para activar la pantalla Fuera De Servicio (HTTP 503) a visitantes. Los administradores seguirán viendo el sitio normal.</p></td></tr>
<tr><th><label for="damc_status_detail">Parte o servicio afectado</label></th><td><input class="regular-text" type="text" name="damc_status_detail" id="damc_status_detail" value="<?php echo esc_attr($status_detail); ?>" placeholder="Ejemplo: Contacto, En Vivo, Panel o Reportes"><p class="description">Úsalo para indicar qué parte del sitio o servicio está afectada. Se recomienda especialmente cuando el estado sea <strong>Interrupción parcial</strong>, <strong>Servicio degradado</strong> o <strong>Fuera de servicio</strong>.</p></td></tr>
<tr><th><label for="damc_maintenance_title">Título de mantenimiento</label></th><td><input class="regular-text" type="text" name="damc_maintenance_title" id="damc_maintenance_title" value="<?php echo esc_attr(get_option('damc_maintenance_title','Mantenimiento en curso')); ?>"></td></tr>
<tr><th><label for="damc_maintenance_message">Mensaje</label></th><td><input class="regular-text" type="text" name="damc_maintenance_message" id="damc_maintenance_message" value="<?php echo esc_attr(get_option('damc_maintenance_message','Estamos realizando mejoras. Volveremos pronto.')); ?>"><p class="description">Texto que verán los visitantes mientras el modo esté activo.</p></td></tr>
<tr><th><label for="damc_maintenance_end">Finalización opcional</label></th><td><input type="datetime-local" name="damc_maintenance_end" id="damc_maintenance_end" value="<?php echo esc_attr($end); ?>"><p class="description">Si configuras una fecha, se mostrará una cuenta regresiva y el sitio volverá automáticamente a “Todo funcionando” al terminar.</p></td></tr>
</table><?php submit_button('Guardar cambios'); ?></form>
<?php if(in_array($status,array('down','maintenance'),true)): ?><div class="notice notice-warning inline" style="margin-top:18px"><p><strong>Pantalla Fuera De Servicio activa.</strong> Los visitantes reciben HTTP 503 y los administradores pueden seguir navegando normalmente. <a class="button button-secondary" style="margin-left:8px" href="<?php echo esc_url(damc_web_maintenance_preview_url()); ?>" target="_blank" rel="noopener">Vista previa de mantenimiento</a></p></div><?php else: ?><p style="margin-top:18px"><a class="button button-secondary" href="<?php echo esc_url(damc_web_maintenance_preview_url()); ?>" target="_blank" rel="noopener">Vista previa de mantenimiento</a></p><?php endif; ?>
</div><?php }


function damc_web_smtp_settings_page(){
  if(!current_user_can('manage_options')) return;
  $enabled=damc_web_smtp_is_enabled();
  $host=(string)get_option('damc_smtp_host','');
  $port=damc_web_smtp_port(get_option('damc_smtp_port',587));
  $encryption=damc_web_smtp_encryption(get_option('damc_smtp_encryption','tls'));
  $auth=(string)get_option('damc_smtp_auth','1')==='1';
  $username=(string)get_option('damc_smtp_username','');
  $has_password=(string)get_option('damc_smtp_password','')!=='' || defined('DAMC_SMTP_PASSWORD');
  $from_email=(string)get_option('damc_smtp_from_email',get_option('admin_email'));
  $from_name=(string)get_option('damc_smtp_from_name','D.A.M.C Web');
  $last_error=get_option('damc_smtp_last_error',array());
  $test_status=isset($_GET['smtp_test'])?sanitize_key(wp_unslash($_GET['smtp_test'])):'';
  ?>
  <div class="wrap">
    <h1>D.A.M.C Web · SMTP</h1>
    <p>Configura un servidor SMTP para que los códigos de recuperación, avisos y formularios salgan mediante un servicio de correo autenticado.</p>
    <?php if($enabled): ?>
      <div class="notice notice-success inline"><p><strong>SMTP está activo.</strong> Los correos enviados con <code>wp_mail()</code> usarán esta conexión.</p></div>
    <?php else: ?>
      <div class="notice notice-warning inline"><p><strong>SMTP no está activo.</strong> Completa el servidor y marca “Activar SMTP”.</p></div>
    <?php endif; ?>
    <?php if($test_status==='ok'): ?><div class="notice notice-success inline"><p><strong>Correo de prueba aceptado para envío.</strong> Revisa la bandeja de entrada y spam.</p></div><?php endif; ?>
    <?php if($test_status==='fail'): ?><div class="notice notice-error inline"><p><strong>No se pudo enviar el correo de prueba.</strong> Revisa servidor, puerto, cifrado, usuario y contraseña.</p></div><?php endif; ?>

    <div class="card" style="max-width:920px;margin-top:20px;padding:22px">
      <h2 style="margin-top:0">Conexión SMTP</h2>
      <form method="post" action="options.php">
        <?php settings_fields('damc_web_smtp_settings'); ?>
        <table class="form-table" role="presentation">
          <tr><th>Activar SMTP</th><td><label><input type="checkbox" name="damc_smtp_enabled" value="1" <?php checked((string)get_option('damc_smtp_enabled','0'),'1'); ?>> Usar SMTP para los correos del sitio</label></td></tr>
          <tr><th><label for="damc_smtp_host">Servidor SMTP</label></th><td><input class="regular-text code" id="damc_smtp_host" name="damc_smtp_host" value="<?php echo esc_attr($host); ?>" placeholder="smtp.ejemplo.com"><p class="description">Ejemplo Gmail: <code>smtp.gmail.com</code>.</p></td></tr>
          <tr><th><label for="damc_smtp_port">Puerto</label></th><td><input type="number" min="1" max="65535" id="damc_smtp_port" name="damc_smtp_port" value="<?php echo esc_attr($port); ?>"> <span class="description">Normalmente 587 con TLS o 465 con SSL.</span></td></tr>
          <tr><th><label for="damc_smtp_encryption">Cifrado</label></th><td><select id="damc_smtp_encryption" name="damc_smtp_encryption"><option value="tls" <?php selected($encryption,'tls'); ?>>TLS</option><option value="ssl" <?php selected($encryption,'ssl'); ?>>SSL</option><option value="none" <?php selected($encryption,'none'); ?>>Sin cifrado</option></select></td></tr>
          <tr><th>Autenticación</th><td><label><input type="checkbox" name="damc_smtp_auth" value="1" <?php checked($auth); ?>> El servidor requiere usuario y contraseña</label></td></tr>
          <tr><th><label for="damc_smtp_username">Usuario SMTP</label></th><td><input class="regular-text" id="damc_smtp_username" name="damc_smtp_username" value="<?php echo esc_attr($username); ?>" autocomplete="username"><p class="description">Normalmente es tu correo completo.</p></td></tr>
          <tr><th><label for="damc_smtp_password">Contraseña / App Password</label></th><td><input class="regular-text" type="password" id="damc_smtp_password" name="damc_smtp_password" value="" autocomplete="new-password" placeholder="<?php echo $has_password?'Configurada · dejar vacío para conservar':'Introduce la contraseña SMTP'; ?>"><p class="description">No se vuelve a mostrar después de guardarla. Cuando OpenSSL está disponible, se almacena cifrada con una clave derivada de la instalación.</p></td></tr>
          <tr><th><label for="damc_smtp_from_email">Correo remitente</label></th><td><input class="regular-text" type="email" id="damc_smtp_from_email" name="damc_smtp_from_email" value="<?php echo esc_attr($from_email); ?>" placeholder="correo@dominio.cl"></td></tr>
          <tr><th><label for="damc_smtp_from_name">Nombre remitente</label></th><td><input class="regular-text" id="damc_smtp_from_name" name="damc_smtp_from_name" value="<?php echo esc_attr($from_name); ?>" placeholder="D.A.M.C Web"></td></tr>
        </table>
        <?php submit_button('Guardar SMTP'); ?>
      </form>
    </div>

    <div class="card" style="max-width:920px;margin-top:18px;padding:22px">
      <h2 style="margin-top:0">Enviar correo de prueba</h2>
      <p>Guarda primero la configuración. El test confirma que el servidor aceptó el mensaje para envío; la entrega final también depende del proveedor y de filtros anti-spam.</p>
      <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="damc_smtp_test">
        <?php wp_nonce_field('damc_smtp_test','damc_smtp_nonce'); ?>
        <input class="regular-text" type="email" name="test_email" required value="<?php echo esc_attr(get_option('admin_email')); ?>">
        <?php submit_button('Enviar correo de prueba','secondary','submit',false); ?>
      </form>
      <?php if(is_array($last_error) && !empty($last_error['message'])): ?>
        <p style="margin-top:16px"><strong>Último error registrado:</strong> <?php echo esc_html($last_error['message']); ?><?php if(!empty($last_error['time'])) echo ' · '.esc_html($last_error['time']); ?></p>
      <?php endif; ?>
    </div>

    <div class="card" style="max-width:920px;margin-top:18px;padding:22px">
      <h2 style="margin-top:0">Ejemplo para Gmail</h2>
      <p><strong>Servidor:</strong> <code>smtp.gmail.com</code> · <strong>Puerto:</strong> <code>587</code> · <strong>Cifrado:</strong> TLS · <strong>Autenticación:</strong> activada.</p>
      <p>Para Gmail normalmente debes usar una <strong>contraseña de aplicación</strong>, no la contraseña normal de tu cuenta. No compartas esa contraseña en el chat ni la publiques.</p>
    </div>
  </div>
  <?php
}

function damc_web_smtp_test_handler(){
  if(!current_user_can('manage_options')) wp_die('No autorizado.');
  check_admin_referer('damc_smtp_test','damc_smtp_nonce');
  $to=sanitize_email(wp_unslash($_POST['test_email']??''));
  if($to==='') $to=get_option('admin_email');
  delete_option('damc_smtp_last_error');
  $subject='Prueba SMTP · D.A.M.C Web';
  $message="Este es un correo de prueba enviado desde D.A.M.C Web.\n\nSi recibiste este mensaje, la salida SMTP del sitio está funcionando.";
  $ok=wp_mail($to,$subject,$message);
  $url=add_query_arg(array('page'=>'damc-web-smtp','smtp_test'=>$ok?'ok':'fail'),admin_url('admin.php'));
  wp_safe_redirect($url); exit;
}
add_action('admin_post_damc_smtp_test','damc_web_smtp_test_handler');

function damc_web_recaptcha_settings_page(){
  if(!current_user_can('manage_options'))return;
  $site=damc_web_recaptcha_site_key(); $secret=damc_web_recaptcha_secret_key(); $enabled=damc_web_recaptcha_is_enabled(); $theme=damc_web_recaptcha_theme();
  ?>
  <div class="wrap">
    <h1>D.A.M.C Web · Google reCAPTCHA</h1>
    <p>Configura Google reCAPTCHA v2 con la casilla <strong>“No soy un robot”</strong> para Contacto, Reportar error y Consultar estado del reporte.</p>
    <?php if($enabled): ?>
      <div class="notice notice-success inline"><p><strong>Google reCAPTCHA está activo.</strong> Las tres páginas protegidas ya usan la validación de Google.</p></div>
    <?php else: ?>
      <div class="notice notice-warning inline"><p><strong>Faltan las claves.</strong> Hasta que guardes Site Key y Secret Key, el tema seguirá usando el CAPTCHA local de respaldo.</p></div>
    <?php endif; ?>
    <div class="card" style="max-width:850px;margin-top:20px;padding:20px">
      <h2 style="margin-top:0">Configuración</h2>
      <p>En la consola de Google reCAPTCHA registra el dominio de este sitio y selecciona <strong>reCAPTCHA v2 → Casilla “No soy un robot”</strong>. Después pega las dos claves aquí.</p>
      <form method="post" action="options.php">
        <?php settings_fields('damc_web_recaptcha_settings'); ?>
        <table class="form-table" role="presentation">
          <tr><th><label for="damc_recaptcha_site_key">Site Key</label></th><td><input class="regular-text code" type="text" name="damc_recaptcha_site_key" id="damc_recaptcha_site_key" value="<?php echo esc_attr($site); ?>" autocomplete="off"><p class="description">Esta clave es pública y se usa para mostrar el widget.</p></td></tr>
          <tr><th><label for="damc_recaptcha_secret_key">Secret Key</label></th><td><input class="regular-text code" type="password" name="damc_recaptcha_secret_key" id="damc_recaptcha_secret_key" value="<?php echo esc_attr($secret); ?>" autocomplete="new-password"><p class="description">Se guarda de forma segura en el sitio y solo se usa en el servidor para validar la respuesta.</p></td></tr>
          <tr><th><label for="damc_recaptcha_theme">Tema del widget</label></th><td><select name="damc_recaptcha_theme" id="damc_recaptcha_theme"><option value="dark" <?php selected($theme,'dark'); ?>>Oscuro</option><option value="light" <?php selected($theme,'light'); ?>>Claro</option></select></td></tr>
        </table>
        <?php submit_button('Guardar Google reCAPTCHA'); ?>
      </form>
    </div>
  </div>
  <?php
}

/** Columnas útiles en admin para reportes y mensajes. */
function damc_web_report_columns($cols){ return array('cb'=>$cols['cb'],'title'=>'ID','damc_status'=>'Estado','damc_email'=>'Correo','damc_device'=>'Dispositivo','date'=>'Fecha'); }
add_filter('manage_damc_report_posts_columns','damc_web_report_columns');
function damc_web_report_column($column,$post_id){ if($column==='damc_status')echo esc_html(damc_web_report_statuses()[get_post_meta($post_id,'_damc_status',true)]??'Nuevo'); elseif($column==='damc_email')echo esc_html(get_post_meta($post_id,'_damc_email',true)); elseif($column==='damc_device')echo esc_html(get_post_meta($post_id,'_damc_device',true)); }
add_action('manage_damc_report_posts_custom_column','damc_web_report_column',10,2);

/** Redes sociales. */
function damc_web_social_links(){
  $labels=array('instagram'=>'Instagram','youtube'=>'YouTube','tiktok'=>'TikTok','x'=>'X','linktree'=>'Linktree','website'=>'Sitio web');
  $out=array();
  foreach($labels as $id=>$label){
    $url=trim((string)get_theme_mod('damc_social_'.$id,''));
    if($url)$out[$id]=array('label'=>$label,'url'=>$url,'is_secondary'=>false);
  }
  return $out;
}
function damc_web_social_alt_links(){
  $labels=array('instagram'=>'Instagram 2','youtube'=>'YouTube 2','tiktok'=>'TikTok 2','x'=>'X 2');
  $out=array();
  foreach($labels as $id=>$label){
    $url=trim((string)get_theme_mod('damc_social_alt_'.$id,''));
    if($url)$out[$id]=array('label'=>$label,'url'=>$url,'is_secondary'=>true);
  }
  return $out;
}

/** SVG internos, sin dependencias externas. */
function damc_web_social_svg($id){
  switch($id){
    case 'x':
      return '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M18.9 2H22l-6.77 7.74L23.2 22h-6.24l-4.89-6.4L6.47 22H3.36l7.26-8.3L2.98 2h6.4l4.42 5.84L18.9 2Zm-1.1 17.85h1.72L8.44 4.04H6.6L17.8 19.85Z"/></svg>';
    case 'instagram':
      return '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.2" y="3.2" width="17.6" height="17.6" rx="5.2" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4.15" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.45" cy="6.65" r="1.15" fill="currentColor"/></svg>';
    case 'youtube':
      return '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M22.2 7.05a2.9 2.9 0 0 0-2.05-2.06C18.34 4.5 12 4.5 12 4.5s-6.34 0-8.15.49A2.9 2.9 0 0 0 1.8 7.05 30 30 0 0 0 1.3 12a30 30 0 0 0 .5 4.95 2.9 2.9 0 0 0 2.05 2.06c1.81.49 8.15.49 8.15.49s6.34 0 8.15-.49a2.9 2.9 0 0 0 2.05-2.06A30 30 0 0 0 22.7 12a30 30 0 0 0-.5-4.95ZM10 15.4V8.6l5.85 3.4L10 15.4Z"/></svg>';
    case 'tiktok':
      return '<svg viewBox="0 0 24 24" aria-hidden="true"><path class="tk-shadow-a" d="M15.4 3.2v9.5a4.8 4.8 0 1 1-3.9-4.72v2.85a2.08 2.08 0 1 0 1.15 1.87V3.2h2.75Z"/><path class="tk-shadow-b" d="M15.4 3.2c.37 2.28 1.7 3.65 3.9 4.1v2.78c-1.46-.04-2.76-.46-3.9-1.27V3.2Z"/><path class="tk-main" d="M16.1 2.5v9.5a4.8 4.8 0 1 1-3.9-4.72v2.85A2.08 2.08 0 1 0 13.35 12V2.5h2.75Zm0 0c.37 2.28 1.7 3.65 3.9 4.1v2.78c-1.46-.04-2.76-.46-3.9-1.27V2.5Z"/></svg>';
    case 'linktree':
      return '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M11 3h2v9.05l2.88-2.88 1.42 1.42L13 14.89V18h4v2h-4v1h-2v-1H7v-2h4v-3.11l-4.3-4.3 1.42-1.42L11 12.05V3Zm-4.95 3.4 1.41-1.4L12 9.54 16.54 5l1.41 1.4L12 12.36 6.05 6.4Z"/></svg>';
    case 'website':
      return '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.9"/><path d="M3.6 12h16.8M12 3c2.2 2.4 3.3 5.4 3.3 9S14.2 18.6 12 21M12 3C9.8 5.4 8.7 8.4 8.7 12S9.8 18.6 12 21" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>';
  }
  return '';
}

/** Renderiza redes. Si $show_empty es true, muestra también botones desactivados. */
function damc_web_render_socials($show_empty=false,$variant='default'){
  $configured=damc_web_social_links();
  $secondary=damc_web_social_alt_links();
  $labels=array('x'=>'X','instagram'=>'Instagram','youtube'=>'YouTube','tiktok'=>'TikTok');
  if($variant==='footer-pro' && isset($configured['linktree'])) $labels['linktree']='Linktree';
  elseif($variant!=='footer-pro' && isset($configured['linktree'])) $labels['linktree']='Linktree';
  if($variant!=='footer-pro' && isset($configured['website'])) $labels['website']='Sitio web';
  if(!$show_empty && !$configured && !$secondary)return;
  $wrap_class='social-links social-icon-links'.($variant==='footer-pro'?' social-icon-links-pro':'');
  echo '<div class="'.esc_attr($wrap_class).'" aria-label="Redes sociales">';

  foreach($labels as $id=>$label){
    $svg=damc_web_social_svg($id);
    $has=isset($configured[$id]);
    if($variant==='footer-pro'){
      // En el footer, Linktree solo aparece cuando está configurado.
      if($id==='linktree' && !$has) continue;
      $tags=$has?'<span class="social-tags"><span class="social-tag social-tag-primary">Principal</span>'.($id==='linktree'?'<span class="social-tag social-tag-new">Nueva cuenta</span>':'').'</span>':'';
    } else {
      $tags='';
    }
    if($has){
      echo '<a class="social-link social-'.esc_attr($id).'" href="'.esc_url($configured[$id]['url']).'" target="_blank" rel="noopener noreferrer" aria-label="'.esc_attr($label).'" title="'.esc_attr($label).'"><span class="social-icon-shell"><span class="social-dot" aria-hidden="true">'.$svg.'</span></span><span class="social-label">'.esc_html($label).'</span>'.$tags.'</a>';
    } elseif($show_empty && $variant!=='footer-pro'){
      echo '<span class="social-link social-'.esc_attr($id).' is-disabled" aria-label="'.esc_attr($label).' sin configurar" title="Configura '.esc_attr($label).' desde el Personalizador"><span class="social-icon-shell"><span class="social-dot" aria-hidden="true">'.$svg.'</span></span><span class="social-label">'.esc_html($label).'</span></span>';
    } elseif($show_empty && $variant==='footer-pro' && in_array($id,array('x','instagram','youtube','tiktok'),true)){
      // Se mantienen los cuatro canales principales visibles, pero sin badges si están vacíos.
      echo '<span class="social-link social-'.esc_attr($id).' is-disabled" aria-label="'.esc_attr($label).' sin configurar" title="Configura '.esc_attr($label).' desde el Personalizador"><span class="social-icon-shell"><span class="social-dot" aria-hidden="true">'.$svg.'</span></span><span class="social-label">'.esc_html($label).'</span></span>';
    }
  }

  if($variant==='footer-pro'){
    foreach(array('x'=>'X','instagram'=>'Instagram','youtube'=>'YouTube','tiktok'=>'TikTok') as $id=>$label){
      if(!isset($secondary[$id])) continue;
      $secondary_label=$label.' 2';
      $svg=damc_web_social_svg($id);
      $badge='<span class="social-mini-badge">2</span>';
      $tags='<span class="social-tags"><span class="social-tag social-tag-secondary">Secundaria</span><span class="social-tag social-tag-new">Nueva cuenta</span></span>';
      echo '<a class="social-link social-'.esc_attr($id).' social-secondary" href="'.esc_url($secondary[$id]['url']).'" target="_blank" rel="noopener noreferrer" aria-label="'.esc_attr($secondary_label).'" title="'.esc_attr($secondary_label).'"><span class="social-icon-shell"><span class="social-dot" aria-hidden="true">'.$svg.'</span>'.$badge.'</span><span class="social-label">'.esc_html($secondary_label).'</span>'.$tags.'</a>';
    }
  }
  echo '</div>';
}

function damc_web_body_classes($classes){ if(is_page())$classes[]='damc-page'; $classes[]='damc-status-'.damc_web_status_key(); return $classes; }
add_filter('body_class','damc_web_body_classes');


function damc_web_disable_cache_for_live_page(){
  if (is_admin()) return;
  if (is_page('en-vivo') || is_page_template('page-en-vivo.php')) {
    if (!headers_sent()) {
      nocache_headers();
      header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
      header('Pragma: no-cache');
      header('Expires: Wed, 11 Jan 1984 05:00:00 GMT');
      header('Vary: Cookie, User-Agent', false);
    }
  }
}
add_action('template_redirect','damc_web_disable_cache_for_live_page',1);


/** Centro de cuenta: evitar versiones antiguas separadas por caché móvil. */
function damc_web_account_force_nocache(){
  if (is_admin() || !is_page('centro-de-cuenta')) return;
  if (!defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE', true);
  if (!defined('DONOTCACHEOBJECT')) define('DONOTCACHEOBJECT', true);
  nocache_headers();
  if (!headers_sent()) {
    header('Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: Wed, 11 Jan 1984 05:00:00 GMT');
    header('Vary: Cookie, User-Agent', false);
  }
  // LiteSpeed Cache reconoce esta señal cuando el plugin está instalado.
  do_action('litespeed_control_set_nocache', 'Centro de cuenta privado D.A.M.C');
}
add_action('template_redirect','damc_web_account_force_nocache',1);


/** Insignia verificada: exclusivamente para usuarios con rol Administrator. */
function damc_web_is_verified_admin($user_id=0){
  $user_id=$user_id ? absint($user_id) : get_current_user_id();
  if(!$user_id) return false;
  $user=get_userdata($user_id);
  if(!$user) return false;
  return in_array('administrator',(array)$user->roles,true);
}


/**
 * D.A.M.C Web 1.5.8 · wp-admin Pro
 * Mejora visual conservadora: no elimina menús, pantallas ni funciones de WordPress/plugins.
 */
function damc_web_admin_body_class($classes){
  $classes .= ' damc-admin-pro';
  if (function_exists('get_current_screen')) {
    $screen = get_current_screen();
    if ($screen && $screen->id === 'dashboard') $classes .= ' damc-admin-dashboard';
  }
  return $classes;
}
add_filter('admin_body_class','damc_web_admin_body_class');

function damc_web_admin_assets($hook=''){
  $min_file=get_template_directory().'/assets/css/admin.min.css';
  $css_file=file_exists($min_file)?$min_file:get_template_directory().'/assets/css/admin.css';
  $css_url=file_exists($min_file)
    ? get_template_directory_uri().'/assets/css/admin.min.css'
    : get_template_directory_uri().'/assets/css/admin.css';

  wp_enqueue_style(
    'damc-web-admin',
    $css_url,
    array(),
    file_exists($css_file)?filemtime($css_file):damc_web_theme_version()
  );

  // El contador del 16/09/2026 ya terminó: no se carga JS extra en todo wp-admin.
  if($hook==='index.php'){
    $script=get_template_directory().'/assets/js/admin-dashboard.js';
    wp_enqueue_script(
      'damc-web-admin-dashboard',
      get_template_directory_uri().'/assets/js/admin-dashboard.js',
      array(),
      file_exists($script)?filemtime($script):damc_web_theme_version(),
      true
    );
    if(function_exists('wp_script_add_data')) wp_script_add_data('damc-web-admin-dashboard','strategy','defer');
  }
}
add_action('admin_enqueue_scripts','damc_web_admin_assets');


/** 2.32.19 · contador de wp-admin finalizado; se omite para ahorrar HTML/JS. */
function damc_web_admin_global_countdown(){
  return;
}


/** 2.32.19 · Heartbeat más liviano en pantallas administrativas no editoras. */
function damc_web_admin_heartbeat_settings($settings){
  if(!is_admin()) return $settings;
  global $pagenow;
  if(in_array($pagenow,array('post.php','post-new.php'),true)) return $settings;
  $settings['interval']=60;
  return $settings;
}
add_filter('heartbeat_settings','damc_web_admin_heartbeat_settings');


/** v2.42.2: resumen con caché; evita recorrer todos los mensajes y reportes. */
function damc_web_admin_dashboard_summary(){
  $key='damc_admin_dashboard_summary_23219';
  $cached=get_transient($key);
  if(is_array($cached)) return $cached;
  global $wpdb;
  $reports_obj=wp_count_posts('damc_report');
  $messages_obj=wp_count_posts('damc_message');
  $pages_obj=wp_count_posts('page');
  $reports=isset($reports_obj->publish)?(int)$reports_obj->publish:0;
  $messages=isset($messages_obj->publish)?(int)$messages_obj->publish:0;
  $pages=isset($pages_obj->publish)?(int)$pages_obj->publish:0;
  $unread_messages=(int)$wpdb->get_var($wpdb->prepare(
    "SELECT COUNT(*) FROM {$wpdb->posts} p WHERE p.post_type=%s AND p.post_status='publish' AND NOT EXISTS (SELECT 1 FROM {$wpdb->postmeta} pm WHERE pm.post_id=p.ID AND pm.meta_key=%s AND pm.meta_value='1')",
    'damc_message','_damc_read'
  ));
  $replied_messages=(int)$wpdb->get_var($wpdb->prepare(
    "SELECT COUNT(*) FROM {$wpdb->posts} p WHERE p.post_type=%s AND p.post_status='publish' AND EXISTS (SELECT 1 FROM {$wpdb->postmeta} pm WHERE pm.post_id=p.ID AND pm.meta_key=%s AND pm.meta_value=%s)",
    'damc_message','_damc_case_status','respondido'
  ));
  $open_reports=(int)$wpdb->get_var($wpdb->prepare(
    "SELECT COUNT(*) FROM {$wpdb->posts} p WHERE p.post_type=%s AND p.post_status='publish' AND NOT EXISTS (SELECT 1 FROM {$wpdb->postmeta} pm WHERE pm.post_id=p.ID AND pm.meta_key=%s AND pm.meta_value=%s)",
    'damc_report','_damc_status','resuelto'
  ));
  $activity=array();
  foreach(array('damc_message'=>'message','damc_report'=>'report') as $post_type=>$type){
    $items=get_posts(array('post_type'=>$post_type,'post_status'=>'publish','posts_per_page'=>3,'orderby'=>'date','order'=>'DESC','no_found_rows'=>true,'update_post_term_cache'=>false));
    foreach($items as $item){
      $name=$type==='message'?(string)get_post_meta($item->ID,'_damc_name',true):(string)get_post_meta($item->ID,'_damc_report_id',true);
      $detail=$type==='message'?(string)get_post_meta($item->ID,'_damc_case_id',true):(string)get_post_meta($item->ID,'_damc_status',true);
      $url=$type==='message'?add_query_arg(array('page'=>'damc-message-reply','message_id'=>$item->ID),admin_url('admin.php')):get_edit_post_link($item->ID,'raw');
      $activity[]=array('type'=>$type,'time'=>get_post_time('U',true,$item),'title'=>$name!==''?$name:($type==='message'?'Nuevo mensaje':'Reporte del sitio'),'meta'=>$detail!==''?$detail:($type==='message'?'Mensaje D.A.M.C':'Nuevo'),'url'=>$url?:admin_url());
    }
  }
  usort($activity,function($a,$b){return ($b['time']??0)<=>($a['time']??0);});
  $data=array('reports'=>$reports,'messages'=>$messages,'pages'=>$pages,'unread_messages'=>$unread_messages,'replied_messages'=>$replied_messages,'open_reports'=>$open_reports,'activity'=>array_slice($activity,0,5));
  set_transient($key,$data,45);
  return $data;
}

function damc_web_admin_dashboard_summary_flush(){
  delete_transient('damc_admin_dashboard_summary_23219');
}
add_action('save_post_damc_message','damc_web_admin_dashboard_summary_flush');
add_action('save_post_damc_report','damc_web_admin_dashboard_summary_flush');
add_action('save_post_page','damc_web_admin_dashboard_summary_flush');
add_action('trashed_post','damc_web_admin_dashboard_summary_flush');
add_action('untrashed_post','damc_web_admin_dashboard_summary_flush');
add_action('deleted_post','damc_web_admin_dashboard_summary_flush');


/** D.A.M.C Web 1.6.1 · Dashboard D.A.M.C Pro */
function damc_web_dashboard_cleanup(){
  if (!current_user_can('manage_options')) return;
  // El dashboard D.A.M.C reemplaza estos bloques nativos con un resumen compacto.
  remove_meta_box('dashboard_quick_press','dashboard','side');
  remove_meta_box('dashboard_primary','dashboard','side');
  remove_meta_box('dashboard_site_health','dashboard','normal');
  remove_meta_box('dashboard_right_now','dashboard','normal');
  remove_meta_box('dashboard_activity','dashboard','normal');
}
add_action('wp_dashboard_setup','damc_web_dashboard_cleanup',100);

function damc_web_custom_welcome_panel(){
  if (!current_user_can('manage_options')) return;

  $reports_obj = wp_count_posts('damc_report');
  $messages_obj = wp_count_posts('damc_message');
  $pages_obj = wp_count_posts('page');
  $reports = isset($reports_obj->publish) ? (int)$reports_obj->publish : 0;
  $messages = isset($messages_obj->publish) ? (int)$messages_obj->publish : 0;
  $pages = isset($pages_obj->publish) ? (int)$pages_obj->publish : 0;
  $user = wp_get_current_user();
  $status_label = damc_web_status_label();
  $status_class = damc_web_status_class();
  $theme_version = damc_web_theme_version();
  $wp_version = get_bloginfo('version');

  $message_ids=get_posts(array(
    'post_type'=>'damc_message','post_status'=>'publish','posts_per_page'=>-1,'fields'=>'ids'
  ));
  $unread_messages=0;
  $replied_messages=0;
  foreach($message_ids as $message_id){
    if(get_post_meta($message_id,'_damc_read',true)!=='1') $unread_messages++;
    if((string)get_post_meta($message_id,'_damc_case_status',true)==='respondido') $replied_messages++;
  }

  $report_ids=get_posts(array(
    'post_type'=>'damc_report','post_status'=>'publish','posts_per_page'=>-1,'fields'=>'ids'
  ));
  $open_reports=0;
  foreach($report_ids as $report_id){
    if((string)get_post_meta($report_id,'_damc_status',true)!=='resuelto') $open_reports++;
  }

  $activity=array();
  $recent_messages=get_posts(array('post_type'=>'damc_message','post_status'=>'publish','posts_per_page'=>3,'orderby'=>'date','order'=>'DESC'));
  foreach($recent_messages as $item){
    $name=(string)get_post_meta($item->ID,'_damc_name',true);
    $case=(string)get_post_meta($item->ID,'_damc_case_id',true);
    $activity[]=array(
      'type'=>'message','time'=>get_post_time('U',true,$item),'date'=>$item->post_date_gmt,
      'title'=>$name!==''?$name:'Nuevo mensaje',
      'meta'=>$case!==''?$case:'Mensaje D.A.M.C',
      'url'=>add_query_arg(array('page'=>'damc-message-reply','message_id'=>$item->ID),admin_url('admin.php')),
    );
  }
  $recent_reports=get_posts(array('post_type'=>'damc_report','post_status'=>'publish','posts_per_page'=>3,'orderby'=>'date','order'=>'DESC'));
  foreach($recent_reports as $item){
    $rid=(string)get_post_meta($item->ID,'_damc_report_id',true);
    $rstatus=(string)get_post_meta($item->ID,'_damc_status',true);
    $activity[]=array(
      'type'=>'report','time'=>get_post_time('U',true,$item),'date'=>$item->post_date_gmt,
      'title'=>$rid!==''?$rid:'Reporte del sitio',
      'meta'=>$rstatus!==''?ucfirst($rstatus):'Nuevo',
      'url'=>get_edit_post_link($item->ID,'raw')?:admin_url('edit.php?post_type=damc_report'),
    );
  }
  usort($activity,function($a,$b){return ($b['time']??0)<=>($a['time']??0);});
  $activity=array_slice($activity,0,5);

  $hour=(int)current_time('G');
  $greeting=$hour<12?'Buenos días':($hour<20?'Buenas tardes':'Buenas noches');
  ?>
  <div class="damc-cc" data-damc-command-center>
    <div class="damc-cc-grid-bg" aria-hidden="true"></div>
    <div class="damc-cc-glow damc-cc-glow-a" aria-hidden="true"></div>
    <div class="damc-cc-glow damc-cc-glow-b" aria-hidden="true"></div>

    <section class="damc-cc-hero">
      <div class="damc-cc-copy">
        <span class="damc-cc-kicker"><i aria-hidden="true"></i>CENTRO DE ADMINISTRACIÓN · D.A.M.C WEB</span>
        <h2><span data-damc-admin-greeting><?php echo esc_html($greeting); ?></span>,<br><em><?php echo esc_html($user->display_name ?: $user->user_login); ?>.</em></h2>
        <p>Controla el sitio, los mensajes, reportes y contenido desde un escritorio más claro, rápido y conectado.</p>

        <div class="damc-cc-actions">
          <a class="damc-cc-btn is-primary" href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener"><span class="dashicons dashicons-external"></span>Ver sitio</a>
          <a class="damc-cc-btn" href="<?php echo esc_url(admin_url('edit.php?post_type=damc_message')); ?>"><span class="dashicons dashicons-email-alt"></span>Mensajes</a>
          <a class="damc-cc-btn" href="<?php echo esc_url(admin_url('admin.php?page=damc-web-settings')); ?>"><span class="dashicons dashicons-admin-settings"></span>Configuración</a>
        </div>
      </div>

      <aside class="damc-cc-status-card">
        <div class="damc-cc-status-top">
          <span><i></i>SISTEMA D.A.M.C</span>
          <strong>v<?php echo esc_html($theme_version); ?></strong>
        </div>
        <div class="damc-cc-logo-wrap">
          <span class="damc-cc-ring is-one" aria-hidden="true"></span>
          <span class="damc-cc-ring is-two" aria-hidden="true"></span>
          <div class="damc-cc-logo" aria-hidden="true">D</div>
        </div>
        <div class="damc-cc-status-pill is-<?php echo esc_attr($status_class); ?>"><i></i><?php echo esc_html($status_label); ?></div>
        <div class="damc-cc-clock">
          <small>HORA DE CHILE</small>
          <strong data-damc-admin-live-time>--:--:--</strong>
        </div>
      </aside>
    </section>

    <section class="damc-cc-metrics" aria-label="Resumen del sitio">
      <a href="<?php echo esc_url(admin_url('edit.php?post_type=damc_message')); ?>" class="is-message">
        <span class="damc-cc-metric-icon dashicons dashicons-email-alt"></span>
        <div><small>MENSAJES</small><strong><?php echo esc_html((string)$messages); ?></strong><p><?php echo esc_html((string)$unread_messages); ?> nuevos · <?php echo esc_html((string)$replied_messages); ?> respondidos</p></div>
        <b>→</b>
      </a>
      <a href="<?php echo esc_url(admin_url('edit.php?post_type=damc_report')); ?>" class="is-report">
        <span class="damc-cc-metric-icon dashicons dashicons-warning"></span>
        <div><small>REPORTES</small><strong><?php echo esc_html((string)$reports); ?></strong><p><?php echo esc_html((string)$open_reports); ?> pendientes de resolver</p></div>
        <b>→</b>
      </a>
      <a href="<?php echo esc_url(admin_url('edit.php?post_type=page')); ?>" class="is-page">
        <span class="damc-cc-metric-icon dashicons dashicons-admin-page"></span>
        <div><small>PÁGINAS</small><strong><?php echo esc_html((string)$pages); ?></strong><p>Contenido publicado</p></div>
        <b>→</b>
      </a>
      <div class="is-account">
        <span class="damc-cc-metric-icon dashicons dashicons-admin-users"></span>
        <div><small>CUENTA</small><strong><?php echo esc_html($user->display_name ?: $user->user_login); ?></strong><p>Administrador</p></div>
      </div>
    </section>

    <section class="damc-cc-main-grid">
      <div class="damc-cc-panel damc-cc-shortcuts-panel">
        <header class="damc-cc-panel-head">
          <div><span>ACCESOS RÁPIDOS</span><h3>Herramientas principales</h3></div>
          <small>Todo a un clic</small>
        </header>
        <div class="damc-cc-shortcuts">
          <a href="<?php echo esc_url(admin_url('edit.php?post_type=damc_message')); ?>"><span class="dashicons dashicons-email-alt"></span><div><strong>Mensajes D.A.M.C</strong><small>Responder y administrar</small></div><b>→</b></a>
          <a href="<?php echo esc_url(admin_url('edit.php?post_type=damc_report')); ?>"><span class="dashicons dashicons-warning"></span><div><strong>Errores del sitio</strong><small>Revisar incidencias</small></div><b>→</b></a>
          <a href="<?php echo esc_url(damc_web_page_url('en-vivo')); ?>" target="_blank" rel="noopener"><span class="dashicons dashicons-video-alt3"></span><div><strong>En Vivo</strong><small>Abrir transmisión</small></div><b>↗</b></a>
          <a href="<?php echo esc_url(damc_web_page_url('centro-de-cuenta')); ?>" target="_blank" rel="noopener"><span class="dashicons dashicons-admin-users"></span><div><strong>Centro de cuenta</strong><small>Seguridad y sesiones</small></div><b>↗</b></a>
          <a href="<?php echo esc_url(admin_url('post-new.php?post_type=page')); ?>"><span class="dashicons dashicons-plus-alt2"></span><div><strong>Nueva página</strong><small>Crear contenido</small></div><b>→</b></a>
          <a href="<?php echo esc_url(admin_url('admin.php?page=damc-web-settings')); ?>"><span class="dashicons dashicons-admin-settings"></span><div><strong>Configuración</strong><small>Estado y mantenimiento</small></div><b>→</b></a>
        </div>
      </div>

      <div class="damc-cc-panel damc-cc-activity-panel">
        <header class="damc-cc-panel-head">
          <div><span>ACTIVIDAD</span><h3>Lo más reciente</h3></div>
          <span class="damc-cc-live"><i></i>En vivo</span>
        </header>
        <div class="damc-cc-activity">
          <?php if(!$activity): ?>
            <div class="damc-cc-empty"><span class="dashicons dashicons-clock"></span><strong>Sin actividad reciente</strong><small>Los nuevos mensajes y reportes aparecerán aquí.</small></div>
          <?php else: foreach($activity as $item): ?>
            <a href="<?php echo esc_url($item['url']); ?>">
              <span class="damc-cc-activity-icon is-<?php echo esc_attr($item['type']); ?> dashicons <?php echo $item['type']==='message'?'dashicons-email-alt':'dashicons-warning'; ?>"></span>
              <div><strong><?php echo esc_html($item['title']); ?></strong><small><?php echo esc_html($item['meta']); ?></small></div>
              <time><?php echo esc_html(human_time_diff((int)$item['time'],current_time('timestamp')).' atrás'); ?></time>
            </a>
          <?php endforeach; endif; ?>
        </div>
      </div>
    </section>

    <section class="damc-cc-system">
      <header class="damc-cc-panel-head">
        <div><span>SISTEMA</span><h3>Estado técnico</h3></div>
        <a href="<?php echo esc_url(admin_url('site-health.php')); ?>">Abrir Salud del sitio <span class="dashicons dashicons-arrow-right-alt2"></span></a>
      </header>
      <div class="damc-cc-system-grid">
        <article><span class="dashicons dashicons-heart"></span><div><small>SALUD DEL SITIO</small><strong>Diagnóstico disponible</strong></div></article>
        <article><span class="dashicons dashicons-admin-generic"></span><div><small>ESTADO</small><strong><?php echo esc_html($status_label); ?></strong></div></article>
        <article><span class="dashicons dashicons-editor-code"></span><div><small>PHP</small><strong><?php echo esc_html(PHP_VERSION); ?></strong></div></article>
        <article><span class="dashicons dashicons-wordpress-alt"></span><div><small>WORDPRESS</small><strong><?php echo esc_html($wp_version); ?></strong></div></article>
        <article><span class="dashicons dashicons-admin-appearance"></span><div><small>TEMA D.A.M.C</small><strong><?php echo esc_html($theme_version); ?></strong></div></article>
        <article><span class="dashicons dashicons-shield"></span><div><small>ACCESO</small><strong>Administrador</strong></div></article>
      </div>
    </section>

    <footer class="damc-cc-footer">
      <span>D.A.M.C Web · Centro de administración</span>
      <span>Sesión activa como <strong><?php echo esc_html($user->display_name ?: $user->user_login); ?></strong></span>
    </footer>
  </div>
  <?php
}

function damc_web_replace_default_welcome_panel(){
  if (!current_user_can('manage_options')) return;
  remove_action('welcome_panel','wp_welcome_panel');
  add_action('welcome_panel','damc_web_custom_welcome_panel');
}
add_action('load-index.php','damc_web_replace_default_welcome_panel',1);


/** D.A.M.C Web 1.6.7 · presentación premium del sitemap XML nativo. */
function damc_web_sitemap_stylesheet_css($css){
  return <<<'CSS'
:root{color-scheme:dark}
*{box-sizing:border-box}
html{background:#050d18}
body{
  margin:0;
  min-width:320px;
  background:
    radial-gradient(circle at 10% -10%,rgba(54,119,255,.20),transparent 30%),
    radial-gradient(circle at 90% 10%,rgba(54,211,153,.08),transparent 24%),
    linear-gradient(180deg,#06111f 0%,#071523 48%,#050d18 100%);
  color:#eef5ff;
  font-family:Inter,-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Arial,sans-serif;
  line-height:1.55;
  min-height:100vh;
}
body:before{
  content:"";
  position:fixed;
  inset:0;
  pointer-events:none;
  opacity:.22;
  background-image:linear-gradient(rgba(122,172,255,.055) 1px,transparent 1px),linear-gradient(90deg,rgba(122,172,255,.055) 1px,transparent 1px);
  background-size:42px 42px;
  -webkit-mask-image:linear-gradient(to bottom,#000,transparent 78%);
  mask-image:linear-gradient(to bottom,#000,transparent 78%);
}
#sitemap{
  position:relative;
  z-index:1;
  width:min(1180px,calc(100% - 36px));
  margin:0 auto;
  padding:48px 0 64px;
}
#sitemap__header{
  position:relative;
  overflow:hidden;
  padding:34px 36px 32px;
  border:1px solid rgba(123,174,255,.20);
  border-radius:28px;
  background:linear-gradient(145deg,rgba(14,34,59,.96),rgba(7,21,38,.94));
  box-shadow:0 28px 80px rgba(0,0,0,.34),inset 0 1px 0 rgba(255,255,255,.05);
}
#sitemap__header:after{
  content:"";
  position:absolute;
  width:320px;
  height:320px;
  right:-130px;
  top:-190px;
  border-radius:50%;
  border:1px solid rgba(108,164,255,.18);
  box-shadow:0 0 70px rgba(47,112,234,.08) inset;
}
.damc-sitemap-brand{display:flex;align-items:center;gap:12px;margin-bottom:25px}
.damc-sitemap-mark{
  width:44px;height:44px;border-radius:14px;display:grid;place-items:center;
  background:linear-gradient(145deg,#2c73ea,#123979);border:1px solid rgba(151,195,255,.30);
  box-shadow:0 12px 30px rgba(37,99,235,.24);font-size:1.32rem;font-weight:950;color:#fff
}
.damc-sitemap-brand-copy{display:grid;line-height:1.15}
.damc-sitemap-brand-copy strong{font-size:1rem;letter-spacing:.01em}
.damc-sitemap-brand-copy small{margin-top:4px;color:#86a6d0;font-size:.72rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
.damc-sitemap-kicker{
  display:inline-flex;align-items:center;gap:9px;margin-bottom:13px;padding:7px 11px;border-radius:999px;
  border:1px solid rgba(109,167,255,.20);background:rgba(54,112,199,.09);color:#93bbfa;
  font-size:.72rem;font-weight:900;letter-spacing:.13em;text-transform:uppercase
}
.damc-sitemap-kicker:before{content:"";width:8px;height:8px;border-radius:50%;background:#64a3ff;box-shadow:0 0 0 6px rgba(100,163,255,.09)}
#sitemap__header h1{
  position:relative;z-index:1;margin:0;max-width:800px;color:#fff;
  font-size:clamp(2.35rem,6vw,4.8rem);line-height:.98;letter-spacing:-.045em;font-weight:950
}
#sitemap__header>p{position:relative;z-index:1;max-width:760px;margin:18px 0 0;color:#adbed3;font-size:clamp(.98rem,1.5vw,1.13rem)}
.damc-sitemap-meta{position:relative;z-index:1;display:flex;flex-wrap:wrap;gap:9px;margin-top:24px}
.damc-sitemap-meta span,.damc-sitemap-meta a{
  display:inline-flex;align-items:center;min-height:38px;padding:0 13px;border-radius:12px;
  border:1px solid rgba(117,167,255,.16);background:rgba(7,22,39,.58);color:#c5d8f1;
  font-size:.78rem;font-weight:850;text-decoration:none
}
.damc-sitemap-meta a{color:#9fc5ff;border-color:rgba(117,167,255,.28);background:rgba(42,91,166,.16)}
.damc-sitemap-meta a:hover{background:rgba(58,111,195,.25);color:#fff}
#sitemap__content{margin-top:20px}
#sitemap__content>.text{
  margin:0 0 14px;padding:14px 17px;border:1px solid rgba(116,167,247,.15);border-radius:16px;
  background:rgba(11,29,49,.82);color:#9fb4cd;font-size:.9rem;box-shadow:0 12px 28px rgba(0,0,0,.13)
}
#sitemap__content>.text:before{content:"Resumen · ";color:#dbe9fb;font-weight:900}
#sitemap__table{
  width:100%;border:1px solid rgba(119,168,241,.18);border-collapse:separate;border-spacing:0;
  overflow:hidden;border-radius:22px;background:rgba(8,23,40,.90);box-shadow:0 22px 60px rgba(0,0,0,.24)
}
#sitemap__table thead{background:linear-gradient(180deg,rgba(29,61,101,.82),rgba(17,42,72,.76))}
#sitemap__table tr th{
  padding:15px 17px;text-align:left;color:#93b7e7;font-size:.72rem;font-weight:950;letter-spacing:.11em;text-transform:uppercase;
  border-bottom:1px solid rgba(124,174,248,.17)
}
#sitemap__table tr td{
  padding:16px 17px;color:#aebfd3;border-bottom:1px solid rgba(118,163,225,.10);vertical-align:middle;font-size:.9rem
}
#sitemap__table tbody tr:last-child td{border-bottom:0}
#sitemap__table tbody tr{transition:background .18s ease,transform .18s ease}
#sitemap__table tbody tr:hover{background:rgba(43,93,164,.13)}
#sitemap__table td.loc{direction:ltr;min-width:0}
#sitemap__table td.loc a{
  display:inline-block;max-width:100%;color:#d7e9ff;text-decoration:none;font-weight:800;overflow-wrap:anywhere;word-break:break-word
}
#sitemap__table td.loc a:hover{color:#79b0ff;text-decoration:none}
#sitemap__table td.lastmod,#sitemap__table td.changefreq,#sitemap__table td.priority{color:#8fa7c3;font-variant-numeric:tabular-nums;white-space:nowrap}
a{color:#8cb9ff}
@media(prefers-reduced-motion:no-preference){
  #sitemap__header{animation:damcSitemapIn .48s cubic-bezier(.2,.8,.2,1) both}
  #sitemap__content{animation:damcSitemapIn .58s .06s cubic-bezier(.2,.8,.2,1) both}
  .damc-sitemap-kicker:before{animation:damcSitemapPulse 2.2s ease-out infinite}
}
@keyframes damcSitemapIn{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
@keyframes damcSitemapPulse{0%{box-shadow:0 0 0 0 rgba(100,163,255,.34)}70%{box-shadow:0 0 0 10px rgba(100,163,255,0)}100%{box-shadow:0 0 0 0 rgba(100,163,255,0)}}
@media(max-width:720px){
  #sitemap{width:min(100% - 22px,1180px);padding:22px 0 42px}
  #sitemap__header{padding:24px 20px;border-radius:22px}
  .damc-sitemap-brand{margin-bottom:20px}.damc-sitemap-mark{width:40px;height:40px;border-radius:13px}
  #sitemap__header h1{font-size:clamp(2.25rem,12vw,3.55rem)}
  .damc-sitemap-meta{display:grid;grid-template-columns:1fr 1fr}.damc-sitemap-meta>*{justify-content:center;text-align:center}.damc-sitemap-meta a{grid-column:1/-1}
  #sitemap__table{display:block;border:0;background:transparent;box-shadow:none;overflow:visible}
  #sitemap__table thead{display:none}
  #sitemap__table tbody{display:grid;gap:10px}
  #sitemap__table tbody tr{display:grid;padding:15px 15px 13px;border:1px solid rgba(119,168,241,.16);border-radius:17px;background:rgba(8,23,40,.90);box-shadow:0 12px 28px rgba(0,0,0,.13)}
  #sitemap__table tr td{display:block;padding:0;border:0;white-space:normal}
  #sitemap__table td.loc a{font-size:.9rem;line-height:1.45}
  #sitemap__table td.lastmod,#sitemap__table td.changefreq,#sitemap__table td.priority{margin-top:10px;padding-top:9px;border-top:1px solid rgba(118,163,225,.10);font-size:.76rem}
  #sitemap__table td.lastmod:before{content:"Última modificación · ";color:#7395bd;font-weight:800}
  #sitemap__table td.changefreq:before{content:"Frecuencia · ";color:#7395bd;font-weight:800}
  #sitemap__table td.priority:before{content:"Prioridad · ";color:#7395bd;font-weight:800}
}
@media(max-width:420px){.damc-sitemap-meta{grid-template-columns:1fr}.damc-sitemap-meta a{grid-column:auto}}
@media(prefers-reduced-motion:reduce){#sitemap__header,#sitemap__content,.damc-sitemap-kicker:before{animation:none!important}}
CSS;
}
add_filter('wp_sitemaps_stylesheet_css','damc_web_sitemap_stylesheet_css',50);

function damc_web_sitemap_brand_xsl($xsl_content,$is_index=false){
  $title = 'D.A.M.C Web · Mapa del sitio XML';
  $kicker = $is_index ? 'Índice XML oficial' : 'Contenido del sitemap';
  $description = $is_index
    ? 'Este índice reúne los mapas XML públicos de D.A.M.C Web para facilitar el rastreo y la indexación del contenido.'
    : 'Este mapa contiene direcciones públicas de D.A.M.C Web y se actualiza automáticamente cuando cambia el contenido.';
  $visual_url = esc_url(home_url('/mapa-del-sitio/'));
  $home = esc_url(home_url('/'));

  $header = '<div id="sitemap__header">'
    .'<div class="damc-sitemap-brand"><span class="damc-sitemap-mark">D</span><span class="damc-sitemap-brand-copy"><strong>D.A.M.C Web</strong><small>Sitemap oficial</small></span></div>'
    .'<span class="damc-sitemap-kicker">'.esc_xml($kicker).'</span>'
    .'<h1>'.esc_xml($title).'</h1>'
    .'<p>'.esc_xml($description).'</p>'
    .'<div class="damc-sitemap-meta"><span>XML válido</span><span>Actualización automática</span><a href="'.$visual_url.'">Abrir mapa visual</a><a href="'.$home.'">Volver al sitio</a></div>'
    .'</div>';

  $xsl_content = preg_replace('~<title>.*?</title>~s','<title>'.esc_xml($title).'</title>',$xsl_content,1);
  $xsl_content = preg_replace('~<div id="sitemap__header">.*?</div>\s*<div id="sitemap__content">~s',$header.'<div id="sitemap__content">',$xsl_content,1);
  return $xsl_content;
}

function damc_web_sitemap_content_brand($xsl_content){
  return damc_web_sitemap_brand_xsl($xsl_content,false);
}
add_filter('wp_sitemaps_stylesheet_content','damc_web_sitemap_content_brand',50);

function damc_web_sitemap_index_content_brand($xsl_content){
  return damc_web_sitemap_brand_xsl($xsl_content,true);
}
add_filter('wp_sitemaps_stylesheet_index_content','damc_web_sitemap_index_content_brand',50);


/** D.A.M.C Web 1.7.0 · Verificación de Google Search Console. */
function damc_web_google_site_verification_meta(){
  if(is_admin() || is_feed()) return;
  $token=trim((string)get_option('damc_seo_google_verification',''));
  if($token==='') return;
  echo "\n<!-- Google Search Console · D.A.M.C Web -->\n";
  echo '<meta name="google-site-verification" content="'.esc_attr($token).'">'."\n";
}
add_action('wp_head','damc_web_google_site_verification_meta',1);

/** D.A.M.C Web 1.7.0 · SEO Pro + Search Console. */
function damc_web_external_seo_active(){
  return defined('WPSEO_VERSION')
    || defined('RANK_MATH_VERSION')
    || defined('AIOSEO_VERSION')
    || defined('SEOPRESS_VERSION')
    || defined('THE_SEO_FRAMEWORK_VERSION')
    || class_exists('WPSEO_Frontend')
    || class_exists('RankMath\\Helper')
    || function_exists('aioseo');
}

function damc_web_seo_enabled(){
  return get_option('damc_seo_enabled','1') === '1' && !damc_web_external_seo_active();
}

function damc_web_seo_clean_excerpt($text,$length=158){
  $text = trim(preg_replace('/\\s+/u',' ',wp_strip_all_tags(strip_shortcodes((string)$text))));
  if($text==='') return '';
  return wp_html_excerpt($text,$length,'…');
}

function damc_web_seo_title(){
  if(!empty($GLOBALS['damc_press_context']['release'])) return damc_web_press_title('');
  if(is_singular()){
    $custom=trim((string)get_post_meta(get_queried_object_id(),'_damc_seo_title',true));
    if($custom!=='') return $custom;
    $title=single_post_title('',false);
    if($title) return $title.' · '.get_bloginfo('name');
  }
  if(is_front_page()){
    $custom=trim((string)get_option('damc_seo_home_title','D.A.M.C Web'));
    if($custom!=='') return $custom;
  }
  if(is_search()) return (damc_web_is_english_section()?'Search results':'Resultados de búsqueda').' · '.get_bloginfo('name');
  if(is_404()) return damc_web_not_found_title('');
  return wp_get_document_title();
}

function damc_web_seo_description(){
  if(!empty($GLOBALS['damc_press_context']['release'])){
    $context=$GLOBALS['damc_press_context'];$release=$context['release'];
    $body=$context['english']?(string)get_post_meta($release->ID,'_damc_press_en_body',true):($release->post_excerpt?:$release->post_content);
    return damc_web_seo_clean_excerpt($body,160);
  }
  if(is_404()) return damc_web_not_found_description();
  if(is_search()) return damc_web_is_english_section()?'Search D.A.M.C Web pages, posts and sections with content filters.':'Busca páginas, publicaciones y secciones de D.A.M.C Web con filtros por tipo de contenido.';
  if(is_singular()){
    $id=get_queried_object_id();
    $custom=trim((string)get_post_meta($id,'_damc_seo_description',true));
    if($custom!=='') return damc_web_seo_clean_excerpt($custom,160);
    $post=get_post($id);
    $discovery_description=damc_web_discovery_description($post);
    if($discovery_description!=='') return $discovery_description;
    if($post){
      if(has_excerpt($post)){
        $desc=damc_web_seo_clean_excerpt(get_the_excerpt($post),160);
        if($desc!=='') return $desc;
      }
      $desc=damc_web_seo_clean_excerpt($post->post_content,160);
      if($desc!=='') return $desc;
    }
  }
  $default=trim((string)get_option('damc_seo_default_description',''));
  if($default!=='') return damc_web_seo_clean_excerpt($default,160);
  $tagline=trim((string)get_bloginfo('description'));
  return damc_web_seo_clean_excerpt($tagline,160);
}

function damc_web_seo_url(){
  if(is_singular()){
    $canonical=wp_get_canonical_url(get_queried_object_id());
    if($canonical) return $canonical;
  }
  if(is_front_page()) return home_url('/');
  if(is_home()){
    $posts_page=(int)get_option('page_for_posts');
    return $posts_page ? get_permalink($posts_page) : home_url('/');
  }
  if(is_category()||is_tag()||is_tax()){
    $link=get_term_link(get_queried_object());
    if(!is_wp_error($link)) return $link;
  }
  if(is_post_type_archive()){
    $link=get_post_type_archive_link(get_query_var('post_type'));
    if($link) return $link;
  }
  return home_url(add_query_arg(array(),$GLOBALS['wp']->request ? trailingslashit($GLOBALS['wp']->request) : ''));
}

function damc_web_seo_image(){
  if(is_singular() && has_post_thumbnail(get_queried_object_id())){
    $image=wp_get_attachment_image_url(get_post_thumbnail_id(get_queried_object_id()),'full');
    if($image) return $image;
  }
  $custom=trim((string)get_option('damc_seo_share_image',''));
  if($custom!=='') return $custom;
  $icon=get_site_icon_url(512);
  return $icon ?: '';
}

function damc_web_seo_filter_document_title($title){
  if(!damc_web_seo_enabled()) return $title;
  if(is_singular()){
    $custom=trim((string)get_post_meta(get_queried_object_id(),'_damc_seo_title',true));
    if($custom!=='') return $custom;
  }
  if(is_front_page()){
    $custom=trim((string)get_option('damc_seo_home_title',''));
    if($custom!=='') return $custom;
  }
  return $title;
}
add_filter('pre_get_document_title','damc_web_seo_filter_document_title',30);

function damc_web_seo_robots($robots){
  if(!damc_web_seo_enabled()) return $robots;
  $private_slugs=array('centro-de-cuenta','errores-del-sitio','mensajes-contacto','estado-reporte','login');
  $custom_noindex=is_singular() && get_post_meta(get_queried_object_id(),'_damc_seo_noindex',true)==='1';
  if(is_search() || is_404() || (is_page() && in_array(get_post_field('post_name',get_queried_object_id()),$private_slugs,true)) || $custom_noindex){
    $robots['noindex']=true;
    if(is_page() && in_array(get_post_field('post_name',get_queried_object_id()),$private_slugs,true)) $robots['nofollow']=true;
  }
  return $robots;
}
add_filter('wp_robots','damc_web_seo_robots',30);

function damc_web_seo_head(){
  if(!damc_web_seo_enabled() || is_admin() || is_feed() || is_robots() || is_trackback()) return;
  $title=damc_web_seo_title();
  $description=damc_web_seo_description();
  $url=damc_web_seo_url();
  $image=damc_web_seo_image();
  $site=get_bloginfo('name') ?: 'D.A.M.C Web';
  $locale=damc_web_is_english_section()?'en_US':str_replace('-','_',get_bloginfo('language'));
  $type=is_singular('post') ? 'article' : 'website';

  echo "\n<!-- D.A.M.C Web SEO Pro 1.7.0 -->\n";
  if($description!=='') echo '<meta name="description" content="'.esc_attr($description).'">'."\n";
  if(is_front_page()) echo '<link rel="canonical" href="'.esc_url(home_url('/')).'">'."\n";
  echo '<meta property="og:locale" content="'.esc_attr($locale).'">'."\n";
  echo '<meta property="og:type" content="'.esc_attr($type).'">'."\n";
  echo '<meta property="og:title" content="'.esc_attr($title).'">'."\n";
  if($description!=='') echo '<meta property="og:description" content="'.esc_attr($description).'">'."\n";
  echo '<meta property="og:url" content="'.esc_url($url).'">'."\n";
  echo '<meta property="og:site_name" content="'.esc_attr($site).'">'."\n";
  if($image!=='') echo '<meta property="og:image" content="'.esc_url($image).'">'."\n";
  echo '<meta name="twitter:card" content="'.($image!==''?'summary_large_image':'summary').'">'."\n";
  echo '<meta name="twitter:title" content="'.esc_attr($title).'">'."\n";
  if($description!=='') echo '<meta name="twitter:description" content="'.esc_attr($description).'">'."\n";
  if($image!=='') echo '<meta name="twitter:image" content="'.esc_url($image).'">'."\n";
  $handle=trim((string)get_option('damc_seo_x_handle',''));
  if($handle!=='') echo '<meta name="twitter:site" content="@'.esc_attr($handle).'">'."\n";

  $graph=array();
  if(is_front_page()){
    $org_name=trim((string)get_option('damc_seo_org_name','D.A.M.C Web')) ?: 'D.A.M.C Web';
    $org=array('@type'=>'Organization','@id'=>home_url('/').'#organization','name'=>$org_name,'url'=>home_url('/'));
    if($image!=='') $org['logo']=array('@type'=>'ImageObject','url'=>$image);
    $same_as=array_filter(array(
      get_theme_mod('damc_social_instagram',''),get_theme_mod('damc_social_youtube',''),get_theme_mod('damc_social_tiktok',''),get_theme_mod('damc_social_x','')
    ));
    if($same_as) $org['sameAs']=array_values($same_as);
    $website=array('@type'=>'WebSite','@id'=>home_url('/').'#website','url'=>home_url('/'),'name'=>$site,'description'=>$description,'publisher'=>array('@id'=>home_url('/').'#organization'),'inLanguage'=>damc_web_is_english_section()?'en':get_bloginfo('language'));
    $graph[]=$org; $graph[]=$website;
  } elseif(is_singular()){
    $post=get_post(get_queried_object_id());
    $page=array('@type'=>is_singular('post')?'Article':'WebPage','@id'=>$url.'#webpage','url'=>$url,'name'=>$title,'description'=>$description,'inLanguage'=>is_singular('post')?damc_web_article_language(get_queried_object_id()):(damc_web_is_english_section()?'en':get_bloginfo('language')));
    if($post){
      $page['datePublished']=get_the_date(DATE_W3C,$post);
      $page['dateModified']=get_the_modified_date(DATE_W3C,$post);
    }
    if($image!=='') $page['image']=$image;
    $graph[]=$page;
  }
  if($graph){
    $schema=array('@context'=>'https://schema.org','@graph'=>$graph);
    echo '<script type="application/ld+json">'.wp_json_encode($schema,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE).'</script>'."\n";
  }
  echo "<!-- /D.A.M.C Web SEO Pro -->\n";
}
add_action('wp_head','damc_web_seo_head',4);

function damc_web_seo_meta_box(){
  if(!current_user_can('edit_posts')) return;
  add_meta_box('damc-web-seo','D.A.M.C Web · SEO','damc_web_seo_meta_box_html',array('page','post'),'normal','default');
}
add_action('add_meta_boxes','damc_web_seo_meta_box');

function damc_web_seo_meta_box_html($post){
  wp_nonce_field('damc_web_save_seo_meta','damc_web_seo_nonce');
  $title=get_post_meta($post->ID,'_damc_seo_title',true);
  $desc=get_post_meta($post->ID,'_damc_seo_description',true);
  $noindex=get_post_meta($post->ID,'_damc_seo_noindex',true)==='1';
  ?>
  <div class="damc-seo-metabox">
    <p><label><strong>Título SEO</strong><br><input class="widefat" type="text" name="damc_seo_title" maxlength="70" value="<?php echo esc_attr($title); ?>" placeholder="Déjalo vacío para usar el título normal"></label></p>
    <p><label><strong>Descripción SEO</strong><br><textarea class="widefat" name="damc_seo_description" rows="3" maxlength="180" placeholder="Descripción breve para buscadores y redes sociales"><?php echo esc_textarea($desc); ?></textarea></label></p>
    <p><label><input type="checkbox" name="damc_seo_noindex" value="1" <?php checked($noindex); ?>> No indexar esta página en buscadores</label></p>
    <p class="description">Si instalas Yoast, Rank Math, AIOSEO o SEOPress, D.A.M.C SEO deja de imprimir etiquetas automáticamente para evitar duplicados.</p>
  </div>
  <?php
}

function damc_web_save_seo_meta($post_id){
  if(!isset($_POST['damc_web_seo_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['damc_web_seo_nonce'])),'damc_web_save_seo_meta')) return;
  if(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
  if(!current_user_can('edit_post',$post_id)) return;
  update_post_meta($post_id,'_damc_seo_title',isset($_POST['damc_seo_title'])?sanitize_text_field(wp_unslash($_POST['damc_seo_title'])):'');
  update_post_meta($post_id,'_damc_seo_description',isset($_POST['damc_seo_description'])?sanitize_textarea_field(wp_unslash($_POST['damc_seo_description'])):'');
  update_post_meta($post_id,'_damc_seo_noindex',isset($_POST['damc_seo_noindex'])?'1':'0');
}
add_action('save_post','damc_web_save_seo_meta');

function damc_web_seo_settings_page(){
  if(!current_user_can('manage_options')) return;
  $external=damc_web_external_seo_active();
  $sitemap=home_url('/wp-sitemap.xml');
  $desc=(string)get_option('damc_seo_default_description','');
  $image=(string)get_option('damc_seo_share_image','');
  $google_verification=(string)get_option('damc_seo_google_verification','');
  ?>
  <div class="wrap damc-seo-admin">
    <div class="damc-seo-admin-hero">
      <span class="damc-seo-admin-kicker">D.A.M.C Web · SEO Pro</span>
      <h1>SEO del sitio</h1>
      <p>Configura cómo aparece D.A.M.C Web en buscadores y al compartir enlaces en redes sociales.</p>
      <div class="damc-seo-admin-status"><span class="is-ok">Sitemap XML activo</span><span class="<?php echo $external?'is-warn':'is-ok'; ?>"><?php echo $external?'Plugin SEO detectado · etiquetas del tema en pausa':'SEO del tema activo'; ?></span></div>
    </div>

    <div class="damc-seo-admin-grid">
      <form method="post" action="options.php" class="damc-seo-admin-card">
        <?php settings_fields('damc_web_seo_settings'); ?>
        <h2>Ajustes generales</h2>
        <label class="damc-seo-toggle"><input type="checkbox" name="damc_seo_enabled" value="1" <?php checked(get_option('damc_seo_enabled','1'),'1'); ?>><span>Activar SEO integrado del tema</span></label>
        <label><span>Título SEO de Inicio</span><input type="text" name="damc_seo_home_title" maxlength="70" value="<?php echo esc_attr(get_option('damc_seo_home_title','D.A.M.C Web')); ?>"></label>
        <label><span>Descripción general</span><textarea name="damc_seo_default_description" rows="4" maxlength="180"><?php echo esc_textarea($desc); ?></textarea><small>Recomendado: alrededor de 140–160 caracteres.</small></label>
        <label><span>Nombre de organización</span><input type="text" name="damc_seo_org_name" value="<?php echo esc_attr(get_option('damc_seo_org_name','D.A.M.C Web')); ?>"></label>
        <label><span>Imagen predeterminada para compartir</span><input type="url" name="damc_seo_share_image" value="<?php echo esc_attr($image); ?>" placeholder="https://..."><small>Si una página tiene imagen destacada, se usa esa primero.</small></label>
        <label><span>Usuario de X</span><div class="damc-seo-prefix"><b>@</b><input type="text" name="damc_seo_x_handle" value="<?php echo esc_attr(get_option('damc_seo_x_handle','')); ?>" placeholder="usuario"></div></label>
        <label><span>Google Search Console</span><input type="text" name="damc_seo_google_verification" value="<?php echo esc_attr($google_verification); ?>" placeholder="Pega el código o la etiqueta meta de verificación"><small>Puedes pegar solo el código, <code>google-site-verification=...</code> o la etiqueta &lt;meta&gt; completa. Usa en Search Console una propiedad <strong>Prefijo de la URL</strong> y el método <strong>Etiqueta HTML</strong>. Una propiedad de tipo Dominio requiere DNS y no se puede verificar con esta etiqueta.</small></label>
        <?php submit_button('Guardar SEO'); ?>
      </form>

      <aside class="damc-seo-admin-side">
        <section class="damc-seo-admin-card damc-seo-checklist">
          <h2>Estado SEO</h2>
          <div><span>✓</span><p><strong>Sitemap XML</strong><small>Disponible para buscadores.</small></p></div>
          <div><span>✓</span><p><strong>Meta descripción</strong><small><?php echo $desc!==''?'Configurada':'Usará la descripción del sitio'; ?></small></p></div>
          <div><span>✓</span><p><strong>Open Graph + X Cards</strong><small>Vista previa al compartir enlaces.</small></p></div>
          <div><span>✓</span><p><strong>Schema.org</strong><small>Datos estructurados WebSite, Organization y WebPage.</small></p></div>
          <div><span><?php echo $google_verification!==''?'✓':'•'; ?></span><p><strong>Google Search Console</strong><small><?php echo $google_verification!==''?'Código de verificación configurado.':'Pendiente de configurar.'; ?></small></p></div>
          <div><span>✓</span><p><strong>Páginas privadas</strong><small>Centro de cuenta, reportes internos y mensajes llevan noindex.</small></p></div>
        </section>
        <section class="damc-seo-admin-card damc-seo-links">
          <h2>Herramientas</h2>
          <a href="<?php echo esc_url($sitemap); ?>" target="_blank" rel="noopener">Abrir Sitemap XML <span>↗</span></a>
          <a href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener">Abrir sitio <span>↗</span></a>
          <p>El SEO ayuda a que los buscadores entiendan mejor el sitio, pero no garantiza posiciones específicas en los resultados.</p>
        </section>
      </aside>
    </div>
  </div>
  <?php
}


/**
 * D.A.M.C Web 1.8.3 · versión viva del tema.
 * Permite refrescar el número de versión del footer incluso si una página HTML quedó cacheada.
 */
function damc_web_register_version_endpoint(){
  register_rest_route('damc/v1','/theme-version',array(
    'methods' => 'GET',
    'callback' => function(){
      if (!headers_sent()) {
        nocache_headers();
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
      }
      return rest_ensure_response(array(
        'version' => damc_web_theme_version(),
      ));
    },
    'permission_callback' => '__return_true',
  ));
}
add_action('rest_api_init','damc_web_register_version_endpoint');

function damc_web_live_footer_version_script(){
  if (is_admin()) return;
  $endpoint = rest_url('damc/v1/theme-version');
  ?>
  <script id="damc-live-theme-version">
  (function(){
    var nodes=document.querySelectorAll('[data-damc-theme-version]');
    if(!nodes.length||!window.fetch)return;
    var url=<?php echo wp_json_encode($endpoint); ?>;
    var sep=url.indexOf('?')===-1?'?':'&';
    fetch(url+sep+'_='+Date.now(),{cache:'no-store',credentials:'same-origin'})
      .then(function(r){if(!r.ok)throw new Error('version');return r.json();})
      .then(function(data){
        if(!data||!data.version)return;
        nodes.forEach(function(node){node.textContent=data.version;});
      })
      .catch(function(){});
  })();
  </script>
  <?php
}
add_action('wp_footer','damc_web_live_footer_version_script',99);


/**
 * D.A.M.C Web 1.9.8 · Estado seguro del servidor con país estimado.
 * Expone únicamente datos generales para la página pública de estado.
 */
function damc_web_server_family(){
  $raw=isset($_SERVER['SERVER_SOFTWARE'])?strtolower((string)$_SERVER['SERVER_SOFTWARE']):'';
  if(strpos($raw,'litespeed')!==false)return 'LiteSpeed';
  if(strpos($raw,'nginx')!==false)return 'nginx';
  if(strpos($raw,'apache')!==false)return 'Apache';
  if(strpos($raw,'iis')!==false)return 'Microsoft IIS';
  return 'Servidor web';
}
function damc_web_country_flag($code){
  $code=strtoupper(preg_replace('/[^A-Z]/','',(string)$code));
  if(strlen($code)!==2)return '';
  $flag='';
  foreach(str_split($code) as $char){
    $cp=127397+ord($char);
    if(function_exists('mb_chr'))$flag.=mb_chr($cp,'UTF-8');
    else $flag.=html_entity_decode('&#'.$cp.';',ENT_NOQUOTES,'UTF-8');
  }
  return $flag;
}
function damc_web_server_country(){
  $cached=get_transient('damc_server_country_v3');
  if(is_array($cached)&&isset($cached['country']))return $cached;

  $result=array('country'=>'No detectado','city'=>'','region'=>'','code'=>'','flag'=>'','asn'=>'No disponible','provider'=>'No disponible','source'=>'unavailable');
  $response=wp_remote_get('https://ipwho.is/?fields=success,country,country_code,city,region,connection',array(
    'timeout'=>4,
    'redirection'=>2,
    'sslverify'=>true,
    'headers'=>array('Accept'=>'application/json'),
    'user-agent'=>'D.A.M.C-Web/'.damc_web_theme_version().' WordPress',
  ));
  if(!is_wp_error($response)&&wp_remote_retrieve_response_code($response)===200){
    $data=json_decode(wp_remote_retrieve_body($response),true);
    if(is_array($data)&&!empty($data['success'])&&!empty($data['country'])){
      $country=sanitize_text_field((string)$data['country']);
      $city=isset($data['city'])?sanitize_text_field((string)$data['city']):'';
      $region=isset($data['region'])?sanitize_text_field((string)$data['region']):'';
      $code=isset($data['country_code'])?strtoupper(sanitize_text_field((string)$data['country_code'])):'';
      $connection=(isset($data['connection'])&&is_array($data['connection']))?$data['connection']:array();
      $asn_raw=isset($connection['asn'])?sanitize_text_field((string)$connection['asn']):'';
      $asn=$asn_raw!==''?(stripos($asn_raw,'AS')===0?$asn_raw:'AS'.$asn_raw):'No disponible';
      $provider='';
      foreach(array('isp','org','domain') as $provider_key){
        if(!empty($connection[$provider_key])){$provider=sanitize_text_field((string)$connection[$provider_key]);break;}
      }
      if($provider==='')$provider='No disponible';
      $result=array(
        'country'=>$country,
        'city'=>$city,
        'region'=>$region,
        'code'=>$code,
        'flag'=>damc_web_country_flag($code),
        'asn'=>$asn,
        'provider'=>$provider,
        'source'=>'estimated',
      );
    }
  }
  set_transient('damc_server_country_v3',$result,12*HOUR_IN_SECONDS);
  return $result;
}

function damc_web_format_server_bytes($bytes){
  $bytes=max(0,(float)$bytes);
  $units=array('B','KB','MB','GB','TB');
  $i=0;
  while($bytes>=1024 && $i<count($units)-1){ $bytes/=1024; $i++; }
  $precision=$i>=3?1:0;
  return number_format_i18n($bytes,$precision).' '.$units[$i];
}

function damc_web_ini_bytes($value){
  $value=trim((string)$value);
  if($value==='' || $value==='-1') return -1;
  $last=strtolower(substr($value,-1));
  $number=(float)$value;
  if($last==='g') $number*=1024*1024*1024;
  elseif($last==='m') $number*=1024*1024;
  elseif($last==='k') $number*=1024;
  return (int)$number;
}

function damc_web_server_memory_info(){
  $total=0; $available=0; $source='php';
  $meminfo='/proc/meminfo';
  if(is_readable($meminfo)){
    $raw=@file_get_contents($meminfo);
    if(is_string($raw) && $raw!==''){
      if(preg_match('/^MemTotal:\s+(\d+)\s+kB/im',$raw,$m)) $total=(int)$m[1]*1024;
      if(preg_match('/^MemAvailable:\s+(\d+)\s+kB/im',$raw,$m)) $available=(int)$m[1]*1024;
      elseif(preg_match('/^MemFree:\s+(\d+)\s+kB/im',$raw,$m)) $available=(int)$m[1]*1024;
      if($total>0) $source='system';
    }
  }
  if($total>0){
    $used=max(0,$total-$available);
    return array(
      'label'=>damc_web_format_server_bytes($used).' / '.damc_web_format_server_bytes($total),
      'note'=>damc_web_format_server_bytes($available).' disponibles',
      'source'=>$source,
    );
  }
  $usage=function_exists('memory_get_usage')?memory_get_usage(true):0;
  $limit=damc_web_ini_bytes(ini_get('memory_limit'));
  return array(
    'label'=>damc_web_format_server_bytes($usage).($limit>0?' / '.damc_web_format_server_bytes($limit):''),
    'note'=>$limit>0?'Uso PHP / límite PHP':'Uso de memoria del proceso PHP',
    'source'=>'php',
  );
}

function damc_web_server_timezone_name(){
  $candidates=array();
  if(is_readable('/etc/timezone')) $candidates[]=trim((string)@file_get_contents('/etc/timezone'));
  $candidates[]=date_default_timezone_get();
  foreach($candidates as $candidate){
    $candidate=trim((string)$candidate);
    if($candidate==='')continue;
    try{ new DateTimeZone($candidate); return $candidate; }catch(Exception $e){}
  }
  return 'UTC';
}

function damc_web_server_runtime_info(){
  $timezone=damc_web_server_timezone_name();
  try{$tz=new DateTimeZone($timezone);}catch(Exception $e){$tz=new DateTimeZone('UTC');$timezone='UTC';}
  $now=new DateTimeImmutable('now',$tz);
  $max_execution=(int)ini_get('max_execution_time');
  return array(
    'server_time'=>$now->format('H:i:s'),
    'server_date'=>$now->format('d/m/Y'),
    'timezone'=>$timezone,
    'php_max_execution'=>$max_execution>0?$max_execution.' s':'Sin límite',
    'php_max_execution_seconds'=>$max_execution,
  );
}

function damc_web_register_server_health_route(){
  register_rest_route('damc/v1','/server-health',array(
    'methods'=>'GET',
    'callback'=>'damc_web_server_health_response',
    'permission_callback'=>'__return_true',
  ));
}
add_action('rest_api_init','damc_web_register_server_health_route');
function damc_web_server_health_response(){
  $runtime=damc_web_server_runtime_info();
  $country=damc_web_server_country();
  $memory=damc_web_server_memory_info();
  return rest_ensure_response(array(
    'ok'=>true,
    'status'=>'online',
    'domain'=>(string)wp_parse_url(home_url('/'),PHP_URL_HOST),
    'https'=>is_ssl(),
    'server'=>damc_web_server_family(),
    'php'=>PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION,
    'php_max_execution'=>(string)($runtime['php_max_execution']??'No disponible'),
    'ram'=>(string)($memory['label']??'No disponible'),
    'ram_note'=>(string)($memory['note']??''),
    'ram_source'=>(string)($memory['source']??'unavailable'),
    'country'=>(string)($country['country']??'No detectado'),
    'city'=>(string)($country['city']??''),
    'region'=>(string)($country['region']??''),
    'country_code'=>(string)($country['code']??''),
    'country_flag'=>(string)($country['flag']??''),
    'asn'=>(string)($country['asn']??'No disponible'),
    'network_provider'=>(string)($country['provider']??'No disponible'),
    'country_source'=>(string)($country['source']??'unavailable'),
    'server_time'=>(string)($runtime['server_time']??''),
    'server_date'=>(string)($runtime['server_date']??''),
    'server_timezone'=>(string)($runtime['timezone']??'UTC'),
    'checked_at'=>(string)($runtime['server_time']??''),
    'timezone'=>(string)($runtime['timezone']??'UTC'),
  ));
}


/** D.A.M.C Web 2.30.4 · Instagram: agrega aviso de seguridad recibido de Meta como referencia del incidente. */
function damc_web_ensure_instagram_hackeada_page(){
  $slug='instagram-hackeada';
  $page=get_page_by_path($slug,OBJECT,'page');
  $changed=false;
  if(!$page){
    $id=wp_insert_post(array(
      'post_type'=>'page',
      'post_status'=>'publish',
      'post_title'=>'Aviso de seguridad — Instagram',
      'post_name'=>$slug,
      'post_content'=>'',
    ),true);
    if(!is_wp_error($id)&&$id){update_post_meta($id,'_wp_page_template','page-instagram-hackeada.php');$changed=true;}
  }else{
    if($page->post_status!=='publish'){wp_update_post(array('ID'=>$page->ID,'post_status'=>'publish'));$changed=true;}
    if(get_post_meta($page->ID,'_wp_page_template',true)!=='page-instagram-hackeada.php'){update_post_meta($page->ID,'_wp_page_template','page-instagram-hackeada.php');$changed=true;}
  }
  $repair=(string)get_option('damc_instagram_hackeada_repair_version','');
  if($changed||$repair!=='2.30.4'){flush_rewrite_rules(false);update_option('damc_instagram_hackeada_repair_version','2.30.4',false);}
}
add_action('init','damc_web_ensure_instagram_hackeada_page',6);

function damc_web_is_instagram_hackeada_request(){
  if(is_admin())return false;
  $p=isset($_SERVER['REQUEST_URI'])?(string)wp_unslash($_SERVER['REQUEST_URI']):'';
  $p=(string)wp_parse_url($p,PHP_URL_PATH);
  $t=(string)wp_parse_url(home_url('/instagram-hackeada/'),PHP_URL_PATH);
  return untrailingslashit($p)===untrailingslashit($t);
}
function damc_web_instagram_hackeada_template_fallback($template){
  if(!damc_web_is_instagram_hackeada_request())return $template;
  $custom=get_template_directory().'/page-instagram-hackeada.php';
  if(!is_readable($custom))return $template;
  global $wp_query;
  if($wp_query instanceof WP_Query){$wp_query->is_404=false;$wp_query->is_page=true;$wp_query->is_singular=true;}
  status_header(200);nocache_headers();return $custom;
}
add_filter('template_include','damc_web_instagram_hackeada_template_fallback',105);
function damc_web_instagram_hackeada_disable_canonical($redirect_url,$requested_url){if(damc_web_is_instagram_hackeada_request())return false;return $redirect_url;}
add_filter('redirect_canonical','damc_web_instagram_hackeada_disable_canonical',24,2);
function damc_web_instagram_hackeada_title($parts){if(is_page('instagram-hackeada')||damc_web_is_instagram_hackeada_request())$parts['title']='Aviso de seguridad — Instagram';return $parts;}
add_filter('document_title_parts','damc_web_instagram_hackeada_title',54);
function damc_web_instagram_hackeada_body_class($classes){if(is_page('instagram-hackeada')||damc_web_is_instagram_hackeada_request())$classes[]='damc-instagram-hackeada-page';return $classes;}
add_filter('body_class','damc_web_instagram_hackeada_body_class',32);


/** D.A.M.C Web 2.32.1 · “Olvidaste tu contraseña” abre recuperación facial por cámara. */
function damc_web_b64url_encode($data){return rtrim(strtr(base64_encode($data),'+/','-_'),'=');}
function damc_web_b64url_decode($data){$data=strtr((string)$data,'-_','+/');$pad=strlen($data)%4;if($pad)$data.=str_repeat('=',4-$pad);return base64_decode($data,true);}
function damc_web_webauthn_origin(){
  $parts=wp_parse_url(home_url('/'));$scheme=strtolower((string)($parts['scheme']??'https'));$host=strtolower((string)($parts['host']??''));$port=isset($parts['port'])?':'.(int)$parts['port']:'';
  return $scheme.'://'.$host.$port;
}
function damc_web_webauthn_rpid(){return strtolower((string)wp_parse_url(home_url('/'),PHP_URL_HOST));}
function damc_web_webauthn_pem($der){if(!$der)return '';return "-----BEGIN PUBLIC KEY-----\n".chunk_split(base64_encode($der),64,"\n")."-----END PUBLIC KEY-----\n";}
function damc_web_webauthn_client_ok($client_b64,$challenge,$type){
  $raw=damc_web_b64url_decode($client_b64);if($raw===false)return new WP_Error('bad_client','Respuesta biométrica no válida.');
  $data=json_decode($raw,true);if(!is_array($data))return new WP_Error('bad_client','Respuesta biométrica no válida.');
  if(!hash_equals((string)$type,(string)($data['type']??'')))return new WP_Error('bad_type','Tipo de validación no válido.');
  if(!hash_equals((string)$challenge,(string)($data['challenge']??'')))return new WP_Error('bad_challenge','La validación expiró o no coincide.');
  $origin=rtrim((string)($data['origin']??''),'/');$expected=rtrim(damc_web_webauthn_origin(),'/');
  if(!hash_equals($expected,$origin))return new WP_Error('bad_origin','El origen de seguridad no coincide.');
  return $raw;
}
function damc_web_webauthn_authdata_ok($auth_b64){
  $raw=damc_web_b64url_decode($auth_b64);if($raw===false||strlen($raw)<37)return new WP_Error('bad_authdata','Datos del autenticador no válidos.');
  $rp_hash=substr($raw,0,32);$expected=hash('sha256',damc_web_webauthn_rpid(),true);if(!hash_equals($expected,$rp_hash))return new WP_Error('bad_rp','El dispositivo no corresponde a este sitio.');
  $flags=ord($raw[32]);if(!(($flags&0x01)===0x01) || !(($flags&0x04)===0x04))return new WP_Error('no_uv','El dispositivo no confirmó la presencia y verificación del usuario.');
  $count=unpack('N',substr($raw,33,4));return array('raw'=>$raw,'sign_count'=>(int)($count[1]??0));
}
function damc_web_webauthn_rate_ok(){
  $ip=function_exists('damc_web_get_ip')?damc_web_get_ip():($_SERVER['REMOTE_ADDR']??'');$key='damc_wa_rate_'.md5((string)$ip);$n=(int)get_transient($key);if($n>=12)return false;set_transient($key,$n+1,10*MINUTE_IN_SECONDS);return true;
}
function damc_web_webauthn_user_by_identity($identity){
  $identity=trim((string)$identity);if($identity==='')return false;

  // 1) Correo exacto.
  if(is_email($identity)){
    $user=get_user_by('email',$identity);
    if($user instanceof WP_User)return $user;
  }

  // 2) Nombre de usuario exacto.
  $user=get_user_by('login',$identity);
  if($user instanceof WP_User)return $user;

  // 3) Variante saneada del nombre de usuario.
  $sanitized=sanitize_user($identity,true);
  if($sanitized!=='' && $sanitized!==$identity){
    $user=get_user_by('login',$sanitized);
    if($user instanceof WP_User)return $user;
  }

  // 4) Nombre visible exacto, solo si existe una única coincidencia.
  $matches=get_users(array('search'=>'*'.$identity.'*','search_columns'=>array('display_name'),'number'=>3,'fields'=>'all'));
  $exact=array();
  foreach($matches as $candidate){
    if($candidate instanceof WP_User && strcasecmp(trim((string)$candidate->display_name),$identity)===0)$exact[]=$candidate;
  }
  return count($exact)===1?$exact[0]:false;
}

function damc_web_webauthn_register_routes(){
  register_rest_route('damc/v1','/passkey/register/begin',array('methods'=>'POST','callback'=>'damc_web_webauthn_register_begin','permission_callback'=>function(){return is_user_logged_in();}));
  register_rest_route('damc/v1','/passkey/register/finish',array('methods'=>'POST','callback'=>'damc_web_webauthn_register_finish','permission_callback'=>function(){return is_user_logged_in();}));
  register_rest_route('damc/v1','/passkey/auth/begin',array('methods'=>'POST','callback'=>'damc_web_webauthn_auth_begin','permission_callback'=>'__return_true'));
  register_rest_route('damc/v1','/passkey/auth/finish',array('methods'=>'POST','callback'=>'damc_web_webauthn_auth_finish','permission_callback'=>'__return_true'));
  register_rest_route('damc/v1','/passkey/remove',array('methods'=>'POST','callback'=>'damc_web_webauthn_remove','permission_callback'=>function(){return is_user_logged_in();}));
}
add_action('rest_api_init','damc_web_webauthn_register_routes');

function damc_web_webauthn_register_begin(WP_REST_Request $request){
  $user=wp_get_current_user();if(!$user->ID)return new WP_Error('not_logged','Debes iniciar sesión.',array('status'=>401));
  $token=damc_web_b64url_encode(random_bytes(24));$challenge=damc_web_b64url_encode(random_bytes(32));
  set_transient('damc_wa_reg_'.md5($token),array('uid'=>(int)$user->ID,'challenge'=>$challenge),5*MINUTE_IN_SECONDS);

  // No excluimos la credencial anterior: el usuario autenticado puede crear una nueva
  // para reemplazarla. Esto evita NotAllowedError al usar “Configurar de nuevo”.
  return rest_ensure_response(array('token'=>$token,'publicKey'=>array(
    'challenge'=>$challenge,'rp'=>array('name'=>'D.A.M.C Web','id'=>damc_web_webauthn_rpid()),
    'user'=>array('id'=>damc_web_b64url_encode(hash('sha256','damc-user-'.$user->ID,true)),'name'=>$user->user_login,'displayName'=>$user->display_name?:$user->user_login),
    'pubKeyCredParams'=>array(array('type'=>'public-key','alg'=>-7),array('type'=>'public-key','alg'=>-257)),
    'timeout'=>120000,'attestation'=>'none','authenticatorSelection'=>array('authenticatorAttachment'=>'platform','residentKey'=>'preferred','requireResidentKey'=>false,'userVerification'=>'required'),
    'excludeCredentials'=>array()
  )));
}
function damc_web_webauthn_register_finish(WP_REST_Request $request){
  $user=wp_get_current_user();$p=(array)$request->get_json_params();$token=sanitize_text_field((string)($p['token']??''));$state=get_transient('damc_wa_reg_'.md5($token));
  if(!$user->ID||!is_array($state)||(int)$state['uid']!==(int)$user->ID)return new WP_Error('expired','La configuración expiró. Intenta nuevamente.',array('status'=>400));
  $client=damc_web_webauthn_client_ok((string)($p['clientDataJSON']??''),(string)$state['challenge'],'webauthn.create');if(is_wp_error($client))return $client;
  if(!empty($p['authenticatorData'])){$auth=damc_web_webauthn_authdata_ok((string)$p['authenticatorData']);if(is_wp_error($auth))return $auth;$sign_count=(int)$auth['sign_count'];}else{$sign_count=0;}
  $id=sanitize_text_field((string)($p['rawId']??$p['id']??''));$der=damc_web_b64url_decode((string)($p['publicKey']??''));$alg=(int)($p['algorithm']??-7);
  if($id===''||$der===false||strlen($der)<40)return new WP_Error('bad_key','No se pudo guardar la credencial biométrica.',array('status'=>400));
  $record=array('id'=>$id,'public_key'=>base64_encode($der),'alg'=>$alg,'sign_count'=>$sign_count,'created_at'=>current_time('mysql'),'device'=>'Plataforma / WebAuthn');
  update_user_meta($user->ID,'_damc_webauthn_credential',$record);

  // Verifica inmediatamente que WordPress realmente guardó la credencial.
  $saved=get_user_meta($user->ID,'_damc_webauthn_credential',true);
  if(!is_array($saved)||empty($saved['id'])||empty($saved['public_key'])||!hash_equals((string)$id,(string)$saved['id'])){
    return new WP_Error('save_failed','WordPress no pudo guardar la credencial biométrica. Intenta configurarla nuevamente.',array('status'=>500));
  }

  if(function_exists('damc_web_activity'))damc_web_activity($user->ID,'Validación biométrica configurada',true);
  delete_transient('damc_wa_reg_'.md5($token));
  return rest_ensure_response(array('ok'=>true,'configured'=>true,'user'=>$user->user_login));
}
function damc_web_webauthn_auth_begin(WP_REST_Request $request){
  if(!damc_web_webauthn_rate_ok())return new WP_Error('limited','Demasiados intentos. Espera unos minutos.',array('status'=>429));

  $p=(array)$request->get_json_params();
  $is_test=!empty($p['test']) && is_user_logged_in();

  if($is_test){
    $user=wp_get_current_user();
  }else{
    $user=damc_web_webauthn_user_by_identity((string)($p['identity']??''));
  }

  if(!$user instanceof WP_User || !$user->ID){
    return new WP_Error('unavailable','No hay una validación biométrica disponible para esos datos. Revisa el usuario/correo o configúrala primero iniciando sesión.',array('status'=>400));
  }

  $cred=get_user_meta($user->ID,'_damc_webauthn_credential',true);
  if(!is_array($cred)||empty($cred['id'])||empty($cred['public_key'])){
    return new WP_Error('not_configured','Esta cuenta todavía no tiene una validación biométrica guardada. Entra con contraseña o recupera por correo, luego configúrala antes de cerrar sesión.',array('status'=>400));
  }

  $token=damc_web_b64url_encode(random_bytes(24));
  $challenge=damc_web_b64url_encode(random_bytes(32));
  set_transient(
    'damc_wa_auth_'.md5($token),
    array(
      'uid'=>(int)$user->ID,
      'challenge'=>$challenge,
      'credential_id'=>(string)$cred['id'],
      'test'=>$is_test?1:0
    ),
    5*MINUTE_IN_SECONDS
  );

  return rest_ensure_response(array(
    'token'=>$token,
    'test'=>$is_test,
    'publicKey'=>array(
      'challenge'=>$challenge,
      'timeout'=>120000,
      'rpId'=>damc_web_webauthn_rpid(),
      'userVerification'=>'required',
      'allowCredentials'=>array(array('type'=>'public-key','id'=>(string)$cred['id']))
    )
  ));
}
function damc_web_webauthn_auth_finish(WP_REST_Request $request){
  if(!damc_web_webauthn_rate_ok())return new WP_Error('limited','Demasiados intentos. Espera unos minutos.',array('status'=>429));
  $p=(array)$request->get_json_params();$token=sanitize_text_field((string)($p['token']??''));$key='damc_wa_auth_'.md5($token);$state=get_transient($key);
  if(!is_array($state))return new WP_Error('expired','La validación expiró. Intenta nuevamente.',array('status'=>400));
  $uid=(int)($state['uid']??0);$user=get_user_by('id',$uid);$cred=$user?get_user_meta($uid,'_damc_webauthn_credential',true):null;
  if(!$user||!is_array($cred))return new WP_Error('unavailable','La validación no está disponible.',array('status'=>400));
  $raw_id=sanitize_text_field((string)($p['rawId']??$p['id']??''));if(!hash_equals((string)$cred['id'],$raw_id)||!hash_equals((string)$state['credential_id'],$raw_id))return new WP_Error('credential','La credencial no coincide.',array('status'=>400));
  $client_raw=damc_web_webauthn_client_ok((string)($p['clientDataJSON']??''),(string)$state['challenge'],'webauthn.get');if(is_wp_error($client_raw))return $client_raw;
  $auth=damc_web_webauthn_authdata_ok((string)($p['authenticatorData']??''));if(is_wp_error($auth))return $auth;
  $signature=damc_web_b64url_decode((string)($p['signature']??''));$der=base64_decode((string)$cred['public_key'],true);if($signature===false||$der===false)return new WP_Error('signature','Firma biométrica no válida.',array('status'=>400));
  $signed=$auth['raw'].hash('sha256',$client_raw,true);$pem=damc_web_webauthn_pem($der);$ok=openssl_verify($signed,$signature,$pem,OPENSSL_ALGO_SHA256);
  if($ok!==1)return new WP_Error('signature','No se pudo verificar la firma del dispositivo.',array('status'=>403));
  $old=(int)($cred['sign_count']??0);$new=(int)$auth['sign_count'];if($old>0&&$new>0&&$new<=$old)return new WP_Error('counter','La credencial no superó la comprobación de seguridad.',array('status'=>403));
  $cred['sign_count']=$new;update_user_meta($uid,'_damc_webauthn_credential',$cred);delete_transient($key);

  if(!empty($state['test'])){
    if(!is_user_logged_in() || get_current_user_id()!==$uid)return new WP_Error('test_session','La prueba necesita la sesión de esa misma cuenta.',array('status'=>403));
    if(function_exists('damc_web_activity'))damc_web_activity($uid,'Prueba biométrica correcta',true);
    return rest_ensure_response(array('ok'=>true,'test'=>true,'message'=>'La validación biométrica funciona correctamente.'));
  }

  $reset_key=get_password_reset_key($user);if(is_wp_error($reset_key))return new WP_Error('reset','No se pudo iniciar el cambio de contraseña.',array('status'=>500));
  if(function_exists('damc_web_activity'))damc_web_activity($uid,'Identidad validada mediante biometría',true);
  $url=add_query_arg(array('mode'=>'reset','key'=>$reset_key,'user'=>$user->user_login),damc_web_page_url('login'));
  return rest_ensure_response(array('ok'=>true,'reset_url'=>$url));
}
function damc_web_webauthn_remove(WP_REST_Request $request){$uid=get_current_user_id();if(!$uid)return new WP_Error('not_logged','Debes iniciar sesión.',array('status'=>401));delete_user_meta($uid,'_damc_webauthn_credential');if(function_exists('damc_web_activity'))damc_web_activity($uid,'Validación biométrica eliminada',true);return rest_ensure_response(array('ok'=>true));}

function damc_web_ensure_biometric_page(){
  $changed=false;
  $parent=get_page_by_path('login',OBJECT,'page');
  if(!$parent){
    $parent_id=wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_title'=>'Iniciar sesión','post_name'=>'login','post_content'=>''),true);
    if(!is_wp_error($parent_id)&&$parent_id){$parent=get_post($parent_id);$changed=true;}
  }
  $parent_id=$parent?(int)$parent->ID:0;

  $page=get_page_by_path('login/validacion-facial',OBJECT,'page');
  if(!$page){
    // Reutiliza una página raíz antigua si existe y la mueve debajo de /login/.
    $legacy=get_page_by_path('validacion-facial',OBJECT,'page');
    if($legacy){
      wp_update_post(array('ID'=>$legacy->ID,'post_parent'=>$parent_id,'post_status'=>'publish','post_title'=>'Validación facial','post_name'=>'validacion-facial'));
      $page=get_post($legacy->ID);$changed=true;
    }else{
      $id=wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_title'=>'Validación facial','post_name'=>'validacion-facial','post_parent'=>$parent_id,'post_content'=>''),true);
      if(!is_wp_error($id)&&$id){$page=get_post($id);$changed=true;}
    }
  }
  if($page){
    $update=array('ID'=>$page->ID);$needs=false;
    if((int)$page->post_parent!==$parent_id){$update['post_parent']=$parent_id;$needs=true;}
    if($page->post_status!=='publish'){$update['post_status']='publish';$needs=true;}
    if($page->post_name!=='validacion-facial'){$update['post_name']='validacion-facial';$needs=true;}
    if($needs){wp_update_post($update);$changed=true;}
    if(get_post_meta($page->ID,'_wp_page_template',true)!=='page-validacion-facial.php'){update_post_meta($page->ID,'_wp_page_template','page-validacion-facial.php');$changed=true;}
  }
  $repair=(string)get_option('damc_bio_repair_version','');
  if($changed||$repair!=='2.32.1'){flush_rewrite_rules(false);update_option('damc_bio_repair_version','2.32.1',false);}
}
add_action('init','damc_web_ensure_biometric_page',7);

function damc_web_is_biometric_request(){
  if(is_admin())return false;
  $p=(string)wp_parse_url(isset($_SERVER['REQUEST_URI'])?wp_unslash($_SERVER['REQUEST_URI']):'',PHP_URL_PATH);
  $targets=array(
    (string)wp_parse_url(home_url('/login/validacion-facial/'),PHP_URL_PATH),
    (string)wp_parse_url(home_url('/validacion-facial/'),PHP_URL_PATH)
  );
  foreach($targets as $t){if(untrailingslashit($p)===untrailingslashit($t))return true;}
  return false;
}

/* Ruta directa de respaldo: evita que un 404 o reglas antiguas oculten la página. */
function damc_web_biometric_force_route(){
  if(!damc_web_is_biometric_request())return;
  $target=add_query_arg('mode','facial',damc_web_page_url('login'));
  wp_safe_redirect($target,302);
  exit;
}
add_action('template_redirect','damc_web_biometric_force_route',0);

function damc_web_biometric_template($template){if(!damc_web_is_biometric_request())return $template;$custom=get_template_directory().'/page-validacion-facial.php';if(!is_readable($custom))return $template;global $wp_query;if($wp_query instanceof WP_Query){$wp_query->is_404=false;$wp_query->is_page=true;$wp_query->is_singular=true;}status_header(200);nocache_headers();return $custom;}
add_filter('template_include','damc_web_biometric_template',106);
function damc_web_biometric_canonical($url,$requested){if(damc_web_is_biometric_request())return false;return $url;}
add_filter('redirect_canonical','damc_web_biometric_canonical',24,2);
function damc_web_biometric_title($parts){if(damc_web_is_biometric_request())$parts['title']='Validación facial · D.A.M.C Access';return $parts;}
add_filter('document_title_parts','damc_web_biometric_title',55);
function damc_web_biometric_body_class($classes){if(damc_web_is_biometric_request())$classes[]='damc-biometric-page';return $classes;}
add_filter('body_class','damc_web_biometric_body_class',33);


/**
 * D.A.M.C Face ID 2.32.0
 * Reconocimiento facial propio con cámara del navegador.
 * El descriptor se cifra en el servidor y una coincidencia exitosa exige además
 * el código de recuperación enviado al correo antes de cambiar la contraseña.
 */
function damc_web_face_key(){
  $material=(defined('AUTH_KEY')?AUTH_KEY:'').(defined('SECURE_AUTH_KEY')?SECURE_AUTH_KEY:'').home_url('/');
  return hash('sha256',$material,true);
}
function damc_web_face_encrypt($descriptor){
  $json=wp_json_encode(array_values($descriptor));
  if(!is_string($json)||$json==='')return false;
  $key=damc_web_face_key();
  if(function_exists('sodium_crypto_secretbox')){
    $nonce=random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
    $cipher=sodium_crypto_secretbox($json,$nonce,$key);
    return 's1.'.base64_encode($nonce.$cipher);
  }
  if(function_exists('openssl_encrypt')){
    $iv=random_bytes(12);$tag='';
    $cipher=openssl_encrypt($json,'aes-256-gcm',$key,OPENSSL_RAW_DATA,$iv,$tag);
    if($cipher===false)return false;
    return 'o1.'.base64_encode($iv.$tag.$cipher);
  }
  return false;
}
function damc_web_face_decrypt($stored){
  if(!is_string($stored)||strpos($stored,'.')===false)return false;
  list($v,$payload)=explode('.',$stored,2);$raw=base64_decode($payload,true);if($raw===false)return false;
  $key=damc_web_face_key();$json=false;
  if($v==='s1'&&function_exists('sodium_crypto_secretbox_open')){
    $n=SODIUM_CRYPTO_SECRETBOX_NONCEBYTES;if(strlen($raw)<$n+16)return false;
    $json=sodium_crypto_secretbox_open(substr($raw,$n),substr($raw,0,$n),$key);
  }elseif($v==='o1'&&function_exists('openssl_decrypt')){
    if(strlen($raw)<28)return false;$iv=substr($raw,0,12);$tag=substr($raw,12,16);$cipher=substr($raw,28);
    $json=openssl_decrypt($cipher,'aes-256-gcm',$key,OPENSSL_RAW_DATA,$iv,$tag);
  }
  if(!is_string($json)||$json==='')return false;
  $data=json_decode($json,true);return is_array($data)?$data:false;
}
function damc_web_face_descriptor($value){
  if(!is_array($value)||count($value)!==128)return false;
  $out=array();
  foreach($value as $v){
    if(!is_numeric($v))return false;$n=(float)$v;
    if(!is_finite($n)||$n<-5||$n>5)return false;
    $out[]=$n;
  }
  return $out;
}
function damc_web_face_distance($a,$b){
  if(!is_array($a)||!is_array($b)||count($a)!==128||count($b)!==128)return INF;
  $sum=0.0;for($i=0;$i<128;$i++){$d=(float)$a[$i]-(float)$b[$i];$sum+=$d*$d;}
  return sqrt($sum);
}
function damc_web_face_rate_ok(){
  $key='damc_face_try_'.md5(function_exists('damc_web_get_ip')?damc_web_get_ip():'unknown');
  $count=(int)get_transient($key);
  if($count>=8)return false;
  set_transient($key,$count+1,15*MINUTE_IN_SECONDS);
  return true;
}
function damc_web_face_similarity($distance){
  $distance=max(0.0,(float)$distance);
  return max(0.0,min(1.0,1.0-($distance/0.72)));
}
function damc_web_face_enroll(WP_REST_Request $request){
  $uid=get_current_user_id();if(!$uid)return new WP_Error('login','Debes iniciar sesión.',array('status'=>401));
  $p=(array)$request->get_json_params();$d=damc_web_face_descriptor($p['descriptor']??null);
  if(!$d)return new WP_Error('descriptor','No se recibió un patrón facial válido.',array('status'=>400));
  $enc=damc_web_face_encrypt($d);if(!$enc)return new WP_Error('encrypt','El servidor no pudo cifrar el patrón facial.',array('status'=>500));
  update_user_meta($uid,'_damc_face_template',$enc);
  update_user_meta($uid,'_damc_face_meta',array('created_at'=>current_time('mysql'),'model'=>'face-api.js-0.22.2','samples'=>max(1,min(5,(int)($p['samples']??3)))));
  $saved=(string)get_user_meta($uid,'_damc_face_template',true);
  if($saved==='')return new WP_Error('save','WordPress no pudo guardar el patrón facial.',array('status'=>500));
  if(function_exists('damc_web_activity'))damc_web_activity($uid,'Rostro registrado para recuperación',true);
  return rest_ensure_response(array('ok'=>true,'configured'=>true));
}
function damc_web_face_test(WP_REST_Request $request){
  $uid=get_current_user_id();if(!$uid)return new WP_Error('login','Debes iniciar sesión.',array('status'=>401));
  $p=(array)$request->get_json_params();$d=damc_web_face_descriptor($p['descriptor']??null);
  $stored=damc_web_face_decrypt((string)get_user_meta($uid,'_damc_face_template',true));
  if(!$d||!$stored)return new WP_Error('missing','Primero registra tu rostro.',array('status'=>400));
  $distance=damc_web_face_distance($d,$stored);$threshold=0.48;
  if($distance>$threshold)return new WP_Error('nomatch','El rostro no coincide suficientemente con el registrado. Mejora la luz o registra tu rostro nuevamente.',array('status'=>403));
  return rest_ensure_response(array('ok'=>true,'distance'=>$distance,'similarity'=>damc_web_face_similarity($distance)));
}
function damc_web_face_verify(WP_REST_Request $request){
  if(!damc_web_face_rate_ok())return new WP_Error('limited','Demasiados intentos. Espera unos minutos.',array('status'=>429));
  $p=(array)$request->get_json_params();$identity=trim(sanitize_text_field((string)($p['identity']??'')));
  $d=damc_web_face_descriptor($p['descriptor']??null);
  if($identity===''||!$d)return new WP_Error('invalid','Completa el usuario/correo y realiza el escaneo facial.',array('status'=>400));

  $user=function_exists('damc_web_webauthn_user_by_identity')?damc_web_webauthn_user_by_identity($identity):false;
  // Mensaje genérico: no revela si la cuenta existe o si tiene rostro registrado.
  if(!$user instanceof WP_User)return new WP_Error('unavailable','No se pudo confirmar el rostro para esa cuenta.',array('status'=>400));
  $stored=damc_web_face_decrypt((string)get_user_meta($user->ID,'_damc_face_template',true));
  if(!$stored)return new WP_Error('unavailable','No se pudo confirmar el rostro para esa cuenta. Si nunca lo registraste, usa recuperación por correo.',array('status'=>400));

  $distance=damc_web_face_distance($d,$stored);$threshold=0.48;
  if($distance>$threshold)return new WP_Error('nomatch','El rostro no coincide. Intenta nuevamente con buena iluminación o usa recuperación por correo.',array('status'=>403));

  if(!function_exists('damc_web_password_code_create_flow')||!function_exists('damc_web_password_code_send')){
    return new WP_Error('recovery','El sistema de recuperación por correo no está disponible.',array('status'=>500));
  }
  list($flow,$code)=damc_web_password_code_create_flow($user);
  damc_web_password_code_send($user,$code);
  if(function_exists('damc_web_activity'))damc_web_activity($user->ID,'Validación facial correcta para recuperación',true);
  $next=add_query_arg(array('mode'=>'check-code','flow'=>$flow,'recovery'=>'face-ok'),damc_web_page_url('login'));
  return rest_ensure_response(array('ok'=>true,'next_url'=>$next,'similarity'=>damc_web_face_similarity($distance)));
}
function damc_web_face_remove(WP_REST_Request $request){
  $uid=get_current_user_id();if(!$uid)return new WP_Error('login','Debes iniciar sesión.',array('status'=>401));
  delete_user_meta($uid,'_damc_face_template');delete_user_meta($uid,'_damc_face_meta');
  if(function_exists('damc_web_activity'))damc_web_activity($uid,'Rostro de recuperación eliminado',true);
  return rest_ensure_response(array('ok'=>true));
}
function damc_web_face_routes(){
  register_rest_route('damc/v1','/face/enroll',array('methods'=>'POST','callback'=>'damc_web_face_enroll','permission_callback'=>function(){return is_user_logged_in();}));
  register_rest_route('damc/v1','/face/test',array('methods'=>'POST','callback'=>'damc_web_face_test','permission_callback'=>function(){return is_user_logged_in();}));
  register_rest_route('damc/v1','/face/verify',array('methods'=>'POST','callback'=>'damc_web_face_verify','permission_callback'=>'__return_true'));
  register_rest_route('damc/v1','/face/remove',array('methods'=>'POST','callback'=>'damc_web_face_remove','permission_callback'=>function(){return is_user_logged_in();}));
}
add_action('rest_api_init','damc_web_face_routes');


/** 2.36.0: bilingual presentation and independently editable English hero. */
function damc_web_bilingual_body_classes($classes){
  $classes[]='damc-global-pro';
  if (damc_web_is_english_section()) $classes[]='damc-lang-en';
  if (is_page('english')) $classes[]='damc-home-en';
  return $classes;
}
add_filter('body_class','damc_web_bilingual_body_classes');
function damc_web_english_hero_customize($customizer){
  $customizer->add_section('damc_english_hero',array('title'=>'D.A.M.C Web · English homepage','priority'=>37));
  foreach (array('damc_en_hero_title'=>array('Hero title','D.A.M.C Web'),'damc_en_hero_text'=>array('Hero description','A space for content, projects, news and connection.')) as $key=>$value){
    $customizer->add_setting($key,array('default'=>$value[1],'sanitize_callback'=>'sanitize_text_field'));
    $customizer->add_control($key,array('label'=>$value[0],'section'=>'damc_english_hero','type'=>'text'));
  }
}
add_action('customize_register','damc_web_english_hero_customize');

require_once get_template_directory().'/inc/experience.php';

require_once get_template_directory().'/inc/not-found.php';
require_once get_template_directory().'/inc/discovery.php';
require_once get_template_directory().'/inc/announcements.php';
require_once get_template_directory().'/inc/reading-preferences.php';
require_once get_template_directory().'/inc/section-maintenance.php';
require_once get_template_directory().'/inc/press-room.php';

require_once get_template_directory().'/inc/security-center-pro.php';
require_once get_template_directory().'/inc/admin-panel-pro.php';
require_once get_template_directory().'/inc/personalization-pro.php';

// D.A.M.C Web 2.42.4 · Herramientas del sitio, sin modificar las rutas faciales.
require_once get_template_directory().'/inc/activity-pro.php';
require_once get_template_directory().'/inc/security-advanced.php';
require_once get_template_directory().'/inc/performance-pro.php';
require_once get_template_directory().'/inc/backups-pro.php';
require_once get_template_directory().'/inc/appearance-pro.php';
require_once get_template_directory().'/inc/admin-suite-pro.php';


// D.A.M.C Web 2.42.5 · Gestión de sesiones, SEO, errores 404, accesibilidad e imágenes.
require_once get_template_directory().'/inc/session-manager-pro.php';
require_once get_template_directory().'/inc/seo-audit-pro.php';
require_once get_template_directory().'/inc/not-found-monitor-pro.php';
require_once get_template_directory().'/inc/accessibility-pro.php';
require_once get_template_directory().'/inc/image-optimization-pro.php';
require_once get_template_directory().'/inc/admin-tools-245.php';


// D.A.M.C Web 2.42.6 · Suite bilingüe, portada y avisos.
require_once get_template_directory().'/inc/site-suite-246.php';

// D.A.M.C Web 2.42.7 · Monitor, menú, mantenimiento, versiones, soporte y constructor.
require_once get_template_directory().'/inc/site-suite-247.php';

/** v2.42.7 · CSS compacto del Menú inteligente Pro. */
function damc_247_public_assets(){
  $file=get_template_directory().'/assets/css/site-247-menu.css';
  wp_enqueue_style('damc-247-smart-menu',get_template_directory_uri().'/assets/css/site-247-menu.css',array('damc-web-style'),is_file($file)?filemtime($file):damc_web_theme_version());
}
add_action('wp_enqueue_scripts','damc_247_public_assets',45);


// D.A.M.C Web 2.42.8 · Suite de protección, emisión, actualización y cuenta.
require_once get_template_directory().'/inc/site-suite-248.php';

// D.A.M.C Web 2.42.9 · Únicamente diseño de portadas públicas ES/EN.
require_once get_template_directory().'/inc/home-premium-249.php';

// D.A.M.C Web 2.42.11 — Liquid Glass sólo en la navegación pública.
require_once get_template_directory().'/inc/menu-liquid-glass-24211.php';


/** v2.42.13 — Cambio programado del nombre PÚBLICO D.A.M.C Web → D.A.M.C. */
require_once get_template_directory().'/inc/rebranding-programado-24213.php';


/** v2.42.20 · Presentación XSL de sitemap XML (sin alterar datos ni rutas). */
require_once get_template_directory().'/inc/sitemap-xml-premium-24220.php';

// v2.42.23 — Encuestas y comunidad, sin selector público Temas Premium.
require_once get_template_directory().'/inc/engagement-suite-24222.php';


// v2.42.24 — Chat moderado y perfiles públicos voluntarios (sin Temas Premium).
require_once get_template_directory().'/inc/community-chat-profiles-24224.php';


// v2.42.25 — Control opcional del clic derecho en el sitio público.
require_once get_template_directory().'/inc/context-menu-control-24225.php';


/** v2.42.28 · Portada Cinematic Pro: assets sólo en la portada pública ES/EN. */
function damc_24228_public_cinematic_assets() {
    if (is_admin() || !function_exists('damc_249_is_home') || !damc_249_is_home()) return;
    $base = get_template_directory();
    $url = get_template_directory_uri();
    $css = '/assets/css/home-cinematic-24228.css';
    $js = '/assets/js/home-cinematic-24228.js';
    wp_enqueue_style('damc-cinematic-24228', $url . $css, array('damc-home-premium-2410'), filemtime($base . $css));
    wp_enqueue_script('damc-cinematic-24228', $url . $js, array(), filemtime($base . $js), true);
    if (function_exists('wp_script_add_data')) wp_script_add_data('damc-cinematic-24228', 'strategy', 'defer');
}
add_action('wp_enqueue_scripts', 'damc_24228_public_cinematic_assets', 110);

/** D.A.M.C Web 2.43.3 — Horizon Studio. Sólo diseño público, sin afectar /login/ ni /wp-admin/. */
add_filter('body_class', function($classes) {
  if (!is_admin() && !is_page('login') && !is_page_template('page-login.php')) $classes[] = 'damc-horizon-theme';
  return $classes;
}, 130);
add_action('wp_enqueue_scripts', function() {
  if (is_admin() || is_page('login') || is_page_template('page-login.php')) return;
  $path = get_template_directory() . '/assets/css/horizon-2433.css';
  if (is_file($path)) wp_enqueue_style('damc-horizon-2433', get_template_directory_uri() . '/assets/css/horizon-2433.css', array('damc-web-style'), filemtime($path));
}, 200);

/** D.A.M.C Web 2.43.4: barra compacta de identidad, solo área pública. */
add_action('wp_enqueue_scripts', function() {
  if (is_admin() || is_page('login') || is_page('vhod') || is_page_template('page-login.php')) return;
  $relative = '/assets/css/identity-banner-2434.css';
  $file = get_template_directory() . $relative;
  if (!is_file($file)) return;
  wp_enqueue_style('damc-identity-banner-2434', get_template_directory_uri() . $relative, array('damc-horizon-2433'), filemtime($file));
}, 220);

/** v2.43.5 Trust Bar Ultra Glass: solo en las páginas públicas fuera de login. */
add_action('wp_enqueue_scripts',function(){
  if(is_admin() || is_page('login') || is_page('vhod') || is_page_template('page-login.php'))return;
  $base=get_template_directory();$url=get_template_directory_uri();
  $css='/assets/css/identity-banner-2435.css';$js='/assets/js/identity-banner-2435.js';
  if(is_file($base.$css))wp_enqueue_style('damc-trust-2435',$url.$css,array('damc-identity-banner-2434'),filemtime($base.$css));
  if(is_file($base.$js))wp_enqueue_script('damc-trust-2435',$url.$js,array(),filemtime($base.$js),true);
},230);

/** v2.43.6 — Aviso de identidad estilo estadounidense adaptado a D.A.M.C. Solo área pública. */
add_action('wp_enqueue_scripts',function(){
  if(is_admin() || is_page('login') || is_page('vhod') || is_page_template('page-login.php'))return;
  $rel='/assets/css/identity-banner-2436.css';$file=get_template_directory().$rel;
  if(is_file($file))wp_enqueue_style('damc-us-identity-2436',get_template_directory_uri().$rel,array('damc-trust-2435'),filemtime($file));
},240);

/** 2.43.11 · Extensión pública de Gabinete Presidencial 2046 exclusivamente. */
require_once get_template_directory().'/inc/gabinete-2046-ultra-24311.php';



/** v2.43.25 — retiramos la página D.A.M.C TV, sin eliminar el MP4 de respaldo. */
require_once get_template_directory().'/inc/retire-tv-24325.php';

/** v2.44.0 — consolidación estable sin D.A.M.C TV: sin cambios funcionales; versión, caché y documentación actualizadas. */

/** v2.45.0 — página institucional «¿Qué es D.A.M.C?» bilingüe con textos editables en el Personalizador. */
require_once get_template_directory().'/inc/que-es-damc-2450.php';


/** D.A.M.C Web PRO 2.49.1 — carga corregida del rediseño integral. */
function damc_2490_visual_refresh_assets(){
  if(is_admin() || is_page('login') || is_page('vhod') || is_page_template('page-login.php')) return;
  $relative='/assets/css/pro-visual-refresh-2490.css';
  $file=get_template_directory().$relative;
  if(is_file($file)){
    wp_enqueue_style('damc-pro-visual-refresh-2491',get_template_directory_uri().$relative,array('damc-web-style'),filemtime($file));
  }
}
add_action('wp_enqueue_scripts','damc_2490_visual_refresh_assets',140);


/* D.A.M.C Web PRO 2.49.4: load footer redesign after every theme stylesheet. */
add_action('wp_enqueue_scripts', function () {
    $damc_footer_css = get_template_directory() . '/assets/css/footer-pro-2494.css';
    if (is_file($damc_footer_css)) {
        wp_enqueue_style(
            'damc-footer-pro-2494',
            get_template_directory_uri() . '/assets/css/footer-pro-2494.css',
            array(),
            filemtime($damc_footer_css)
        );
    }
}, 9999);
