<?php
/** Shared navigation and motion preferences for D.A.M.C Web 2.38.0. */
if (!defined('ABSPATH')) exit;

function damc_web_sanitize_motion_mode($value){
  return in_array($value,array('balanced','subtle','off'),true) ? $value : 'balanced';
}

function damc_web_experience_settings(){
  return array(
    'motionMode'=>damc_web_sanitize_motion_mode(get_theme_mod('damc_motion_mode','balanced')),
    'pageIndex'=>(bool)get_theme_mod('damc_page_index',true),
  );
}

function damc_web_page_uses_captcha(){
  if(is_page(array('contacto','escribenos','reportar-error','estado-reporte'))) return true;
  $page=get_queried_object();
  return damc_web_is_english_section() && $page instanceof WP_Post && in_array($page->post_name,array('contact','support','report-status'),true);
}

function damc_web_language_context_url($url){
  $page=get_queried_object();
  if(function_exists('damc_web_press_is_room') && damc_web_press_is_room($page)) return damc_web_press_language_context($url);
  if($page instanceof WP_Post && in_array(get_page_uri($page),array('buscar','english/search'),true)) return add_query_arg('damc_type',damc_web_discovery_type(),$url);
  if($page instanceof WP_Post && in_array(get_page_uri($page),array('novedades','english/news'),true)) return add_query_arg('damc_news',damc_web_discovery_choice('damc_news',array('all','announcements','posts'),'all'),$url);
  if(!$page instanceof WP_Post || !in_array($page->post_name,array('estado-reporte','report-status'),true)) return $url;
  $args=array();
  foreach(array('id','view') as $key){
    if(isset($_GET[$key]) && is_string($_GET[$key])) $args[$key]=sanitize_text_field(wp_unslash($_GET[$key]));
  }
  return $args?add_query_arg($args,$url):$url;
}

/** Same nonce, honeypot and signed-token checks as the Spanish report page. */
function damc_web_prepare_english_report_lookup(){
  $error=false;
  $posted_id='';
  if(($_SERVER['REQUEST_METHOD']??'GET')==='POST' && !empty($_POST['damc_lookup'])){
    $posted_id=strtoupper(trim(sanitize_text_field(wp_unslash($_POST['id']??''))));
    $nonce_ok=isset($_POST['damc_lookup_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['damc_lookup_nonce'])),'damc_report_lookup');
    if($posted_id!=='' && $nonce_ok && empty($_POST['company']) && damc_web_verify_captcha('report_lookup')){
      wp_safe_redirect(add_query_arg(array('id'=>$posted_id,'view'=>damc_web_report_view_token($posted_id)),damc_web_en_url('report-status')));
      exit;
    }
    $error=true;
  }
  $id=$posted_id!==''?$posted_id:strtoupper(trim(sanitize_text_field(wp_unslash($_GET['id']??''))));
  $token=sanitize_text_field(wp_unslash($_GET['view']??''));
  $allowed=$id!=='' && (current_user_can('manage_options') || damc_web_verify_report_view_token($id,$token));
  if($id!=='' || $error) nocache_headers();
  return array('id'=>$id,'token'=>$token,'allowed'=>$allowed,'error'=>$error,'report'=>$allowed?damc_web_find_report($id):null);
}

function damc_web_experience_bootstrap(){
  $config=wp_json_encode(damc_web_experience_settings());
  // Set the preference before styles paint, including on standalone maintenance.
  echo '<script>window.damcExperience='.$config.';(function(){var r=document.documentElement,c=window.damcExperience,p=c.motionMode==="off";try{var s=localStorage.getItem("damc-motion");if(s==="on"||s==="off")p=s==="off";}catch(e){}if(window.matchMedia&&window.matchMedia("(prefers-reduced-motion: reduce)").matches)p=true;r.setAttribute("data-damc-motion",p?"off":"on");r.setAttribute("data-damc-motion-level",c.motionMode==="subtle"?"subtle":"balanced");})();</script>';
}
add_action('wp_head','damc_web_experience_bootstrap',0);

function damc_web_experience_customize($customizer){
  $customizer->add_section('damc_experience',array(
    'title'=>'D.A.M.C Web · Navegación y animaciones / Navigation & motion',
    'priority'=>38,
  ));
  $customizer->add_setting('damc_motion_mode',array(
    'default'=>'balanced','sanitize_callback'=>'damc_web_sanitize_motion_mode',
  ));
  $customizer->add_control('damc_motion_mode',array(
    'section'=>'damc_experience','type'=>'select','label'=>'Animaciones / Animations',
    'description'=>'Cada visitante puede pausar el movimiento. Se respeta la preferencia del dispositivo. / Visitors can pause motion; device preferences take priority.',
    'choices'=>array('balanced'=>'Coordinadas / Balanced','subtle'=>'Suaves / Subtle','off'=>'Desactivadas inicialmente / Initially off'),
  ));
  $customizer->add_setting('damc_page_index',array(
    'default'=>true,'sanitize_callback'=>function($value){return (bool)$value;},
  ));
  $customizer->add_control('damc_page_index',array(
    'section'=>'damc_experience','type'=>'checkbox',
    'label'=>'Índice en artículos y páginas largas / Index on long pages',
  ));
}
add_action('customize_register','damc_web_experience_customize');

/** Real page hierarchy; links remain usable without JavaScript. */
function damc_web_render_page_rail(){
  if(is_front_page() || is_page('english')) return;
  $english=damc_web_is_english_section();
  $home=$english ? damc_web_en_url() : home_url('/');
  $items=array(array('title'=>$english?'Home':'Inicio','url'=>$home));
  $post=get_queried_object();
  if(is_page() && $post instanceof WP_Post){
    foreach(array_reverse(get_post_ancestors($post)) as $id){
      if(get_post_status($id)!=='publish') continue;
      $url=get_permalink($id);
      if($url===$home || (int)$id===(int)get_option('page_on_front')) continue;
      $items[]=array('title'=>wp_strip_all_tags(get_the_title($id)),'url'=>$url);
    }
  }
  if(is_search()) $title=$english?'Search results':'Resultados de búsqueda';
  elseif(is_404()) $title=$english?'Page not found':'Página no encontrada';
  elseif(is_singular()) $title=get_the_title(get_queried_object_id());
  elseif(is_home()) $title=$english?'News':'Novedades';
  else $title=get_the_archive_title();
  $items[]=array('title'=>wp_strip_all_tags($title),'url'=>'');
  $map=damc_web_language_pair_map();
  $paired=is_search() || (is_page() && $post instanceof WP_Post && ($english ? in_array($post->post_name,$map,true) : isset($map[$post->post_name])));
  ?>
  <div class="damc-page-rail" data-damc-page-rail>
    <div class="container damc-page-rail-inner">
      <nav class="damc-breadcrumbs" aria-label="<?php echo esc_attr($english?'Breadcrumbs':'Ruta de navegación'); ?>">
        <ol><?php foreach($items as $item): ?><li><?php if($item['url']): ?><a href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['title']); ?></a><?php else: ?><span aria-current="page"><?php echo esc_html($item['title']); ?></span><?php endif; ?></li><?php endforeach; ?></ol>
      </nav>
      <?php if($paired): ?><a class="damc-rail-language" href="<?php echo esc_url(damc_web_language_switch_url()); ?>" lang="<?php echo $english?'es':'en'; ?>" hreflang="<?php echo $english?'es':'en'; ?>"><span aria-hidden="true"><?php echo $english?'ES':'EN'; ?></span><?php echo $english?'Español':'English'; ?><span aria-hidden="true">↗</span></a><?php endif; ?>
    </div>
  </div>
  <?php
}
