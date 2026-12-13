<?php
/** D.A.M.C Web 2.42.0: temporary page/section closures, independent of global maintenance. */
if (!defined('ABSPATH')) exit;

function damc_web_section_date($value){
  if(!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/',$value)) return 0;
  $date=DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$value,wp_timezone());
  return $date && $date->format('Y-m-d\TH:i')===$value?(int)$date->getTimestamp():0;
}

function damc_web_section_eligible($page){
  if(!$page instanceof WP_Post || $page->post_type!=='page' || $page->post_status!=='publish') return false;
  if((int)$page->ID===(int)get_option('page_on_front')) return false;
  $reserved=array('inicio','english','login','centro-de-cuenta','account','estado-del-sitio','status','estado-reporte','report-status','errores-del-sitio','mensajes-contacto','validacion-facial');
  foreach(array_merge(array((int)$page->ID),get_post_ancestors($page)) as $id){
    $ancestor=get_post($id);
    if(!$ancestor) return false;
    if($ancestor->post_name==='english' && (int)$id!==(int)$page->ID) continue;
    if(in_array($ancestor->post_name,$reserved,true)) return false;
  }
  return true;
}

function damc_web_section_pair_id($page_id){
  $page=get_post($page_id);if(!$page instanceof WP_Post) return 0;
  $uri=get_page_uri($page);$map=damc_web_language_pair_map();
  if(strpos($uri,'english/')===0){
    $relative=substr($uri,8);$key=array_search($relative,$map,true);
    $path=$key!==false?$key:$relative;
  }else{
    $path='english/'.(isset($map[$uri])?$map[$uri]:$uri);
  }
  $pair=get_page_by_path($path,OBJECT,'page');
  return $pair && damc_web_section_eligible($pair)?(int)$pair->ID:0;
}

function damc_web_section_rules(){
  $rules=get_option('damc_section_maintenance',array());
  return is_array($rules)?array_slice($rules,0,32):array();
}

function damc_web_section_rule_active($rule){
  if(!is_array($rule) || empty($rule['enabled']) || empty($rule['page_id']) || !damc_web_section_eligible(get_post((int)$rule['page_id']))) return false;
  $end=damc_web_section_date($rule['until']??'');
  return !$end || $end>time();
}

/** Closures never grant access: an administrator continues through the existing gates. */
function damc_web_section_match($page_id,$include_inactive=false,$only_root=0){
  $page=get_post((int)$page_id);if(!damc_web_section_eligible($page)) return false;
  $family=array_merge(array((int)$page_id),array_map('intval',get_post_ancestors($page)));
  foreach(damc_web_section_rules() as $rule){
    if(!is_array($rule) || empty($rule['page_id'])) continue;
    $root=(int)$rule['page_id'];
    if($only_root && $root!==(int)$only_root) continue;
    if(!$include_inactive && !damc_web_section_rule_active($rule)) continue;
    if(!damc_web_section_eligible(get_post($root))) continue;
    $roots=array($root);
    if(!empty($rule['pair'])){ $pair=damc_web_section_pair_id($root);if($pair)$roots[]=$pair; }
    foreach($roots as $id){
      if((int)$page_id===$id || (!empty($rule['children']) && in_array($id,$family,true))) return $rule;
    }
  }
  return false;
}

function damc_web_section_has_active(){
  foreach(damc_web_section_rules() as $rule) if(damc_web_section_rule_active($rule)) return true;
  return false;
}

function damc_web_section_effective_status(){
  return get_option('damc_site_status','operational')==='operational' && damc_web_section_has_active();
}

function damc_web_section_service_status($service){
  if(!damc_web_section_effective_status()) return false;
  $closed=$service==='site';
  $english=damc_web_is_english_section();
  $paths=$service==='contact'?array($english?'english/contact':'contacto'):($service==='reports'?array($english?'english/support':'reportar-error'):array());
  foreach($paths as $path){$page=get_page_by_path($path,OBJECT,'page');if($page && damc_web_section_match($page->ID))$closed=true;}
  return array('key'=>$closed?'partial':'operational','label'=>$closed?'Mantenimiento por sección':($service==='server'?'En línea':'Todo funcionando'),'class'=>$closed?'info':'success','matched'=>$closed);
}

function damc_web_section_sanitize($value){
  if(!current_user_can('manage_options')) return damc_web_section_rules();
  if(!is_array($value)) return array();
  unset($value['empty']);
  $rules=array();$seen=array();
  foreach(array_slice($value,0,32) as $row){
    if(!is_array($row)) continue;
    $id=isset($row['page_id']) && is_scalar($row['page_id'])?absint($row['page_id']):0;
    if(!$id || isset($seen[$id]) || !damc_web_section_eligible(get_post($id))) continue;
    $seen[$id]=true;$rule=array('page_id'=>$id);
    foreach(array('enabled','children','pair') as $key)$rule[$key]=isset($row[$key]) && is_scalar($row[$key]) && (string)$row[$key]==='1'?1:0;
    foreach(array('title_es','title_en','message_es','message_en') as $key){
      $raw=isset($row[$key]) && is_string($row[$key])?$row[$key]:'';
      $rule[$key]=wp_html_excerpt(strpos($key,'message')===0?sanitize_textarea_field($raw):sanitize_text_field($raw),strpos($key,'message')===0?1000:160,'');
    }
    $raw=isset($row['until']) && is_string($row['until'])?$row['until']:'';
    $rule['until']=damc_web_section_date($raw)?$raw:'';
    $rules[]=$rule;
  }
  return $rules;
}

function damc_web_section_register_settings(){
  register_setting('damc_sections_settings','damc_section_maintenance',array('type'=>'array','default'=>array(),'show_in_rest'=>false,'sanitize_callback'=>'damc_web_section_sanitize'));
}
add_action('admin_init','damc_web_section_register_settings');

function damc_web_section_menu(){
  add_submenu_page('damc-web-settings','Mantenimiento por sección / Section maintenance','Mantenimiento por sección','manage_options','damc-section-maintenance','damc_web_section_admin');
}
add_action('admin_menu','damc_web_section_menu',30);

function damc_web_section_admin_row($index,$rule,array $pages){
  $prefix='damc_section_maintenance['.$index.']';$dom='damc-rule-'.$index;
  $rule=wp_parse_args($rule,array('page_id'=>0,'enabled'=>0,'children'=>1,'pair'=>1,'title_es'=>'','title_en'=>'','message_es'=>'','message_en'=>'','until'=>''));
  ?>
  <fieldset class="damc-admin-rule" data-section-rule><legend>Sección / Section</legend>
    <div class="damc-admin-rule-top"><label><input type="checkbox" name="<?php echo esc_attr($prefix.'[enabled]'); ?>" value="1" <?php checked($rule['enabled'],1); ?>> Activar cierre / Enable closure</label><button type="button" class="button-link-delete" data-section-remove>Quitar / Remove</button></div>
    <label for="<?php echo esc_attr($dom.'-page'); ?>">Página / Page</label><select id="<?php echo esc_attr($dom.'-page'); ?>" name="<?php echo esc_attr($prefix.'[page_id]'); ?>" required><option value="">Selecciona una página / Select a page</option><?php foreach($pages as $page): ?><option value="<?php echo (int)$page->ID; ?>" <?php selected($rule['page_id'],$page->ID); ?>><?php echo esc_html(get_page_uri($page).' · '.$page->post_title); ?></option><?php endforeach; ?></select>
    <div class="damc-admin-rule-checks"><label><input type="checkbox" name="<?php echo esc_attr($prefix.'[children]'); ?>" value="1" <?php checked($rule['children'],1); ?>> Incluir subpáginas / Include subpages</label><label><input type="checkbox" name="<?php echo esc_attr($prefix.'[pair]'); ?>" value="1" <?php checked($rule['pair'],1); ?>> Incluir pareja ES/EN / Include ES/EN counterpart</label></div>
    <div class="damc-admin-rule-grid"><?php foreach(array('es'=>'Español','en'=>'English') as $lang=>$label): ?><div><label for="<?php echo esc_attr($dom.'-title-'.$lang); ?>">Título / Title · <?php echo esc_html($label); ?></label><input id="<?php echo esc_attr($dom.'-title-'.$lang); ?>" name="<?php echo esc_attr($prefix.'[title_'.$lang.']'); ?>" value="<?php echo esc_attr($rule['title_'.$lang]); ?>" maxlength="160"><label for="<?php echo esc_attr($dom.'-message-'.$lang); ?>">Mensaje / Message · <?php echo esc_html($label); ?></label><textarea id="<?php echo esc_attr($dom.'-message-'.$lang); ?>" name="<?php echo esc_attr($prefix.'[message_'.$lang.']'); ?>" rows="3" maxlength="1000"><?php echo esc_textarea($rule['message_'.$lang]); ?></textarea></div><?php endforeach; ?></div>
    <label for="<?php echo esc_attr($dom.'-until'); ?>">Reabrir automáticamente / Automatically reopen</label><input type="datetime-local" id="<?php echo esc_attr($dom.'-until'); ?>" name="<?php echo esc_attr($prefix.'[until]'); ?>" value="<?php echo esc_attr($rule['until']); ?>">
    <p class="description">Opcional, zona horaria de WordPress: <?php echo esc_html(wp_timezone_string()); ?>. Sin fecha, reabre desmarcando Activar cierre y guardando. / Optional; without a date, disable the closure and save.</p>
    <?php if((int)$rule['page_id']): ?><p><strong><?php echo damc_web_section_rule_active($rule)?'Activo / Active':'Inactivo o finalizado / Inactive or ended'; ?></strong> · <a href="<?php echo esc_url(wp_nonce_url(add_query_arg('damc_section_preview',(int)$rule['page_id'],get_permalink((int)$rule['page_id'])),'damc_section_preview_'.(int)$rule['page_id'])); ?>" target="_blank" rel="noopener">Vista previa / Preview</a></p><?php endif; ?>
  </fieldset>
  <?php
}

function damc_web_section_admin(){
  if(!current_user_can('manage_options')) return;
  $pages=array_values(array_filter(get_pages(array('post_status'=>'publish','sort_column'=>'post_title')),'damc_web_section_eligible'));
  $rules=damc_web_section_rules();
  ?>
  <div class="wrap damc-admin-services"><h1>Mantenimiento por sección / Section maintenance</h1><p>Cierra páginas concretas mientras el resto del sitio sigue disponible. / Close selected pages while the rest of the site stays available.</p>
    <div class="notice notice-info inline"><p>Los administradores pueden seguir trabajando. El acceso, las páginas de cuenta y el estado del sitio permanecen disponibles. Los cierres se aplican al guardar; limpia o comprueba la caché de tu hosting. / Administrators retain access; sign-in, account and status pages remain available.</p></div>
    <form action="options.php" method="post" data-section-form><?php settings_fields('damc_sections_settings'); ?><input type="hidden" name="damc_section_maintenance[empty]" value="">
      <div data-section-rules data-next-index="<?php echo count($rules); ?>"><?php foreach($rules as $index=>$rule)damc_web_section_admin_row($index,$rule,$pages); ?></div>
      <template data-section-template><?php damc_web_section_admin_row('__DAMC_INDEX__',array(),$pages); ?></template>
      <p><button class="button" type="button" data-section-add>Añadir sección / Add section</button></p><p data-section-admin-status role="status" aria-live="polite"></p><?php submit_button('Guardar cierres / Save closures'); ?>
    </form>
  </div>
  <?php
}

function damc_web_section_signature(){
  $active=array();foreach(damc_web_section_rules() as $rule)if(damc_web_section_rule_active($rule))$active[]=$rule;
  return md5(wp_json_encode($active));
}
function damc_web_section_sync_cache($old=null,$new=null){
  $rules=damc_web_section_rules();if(!$rules && get_option('damc_section_runtime_signature','')==='')return;
  $signature=damc_web_section_signature();
  if(get_option('damc_section_runtime_signature','')===$signature && $old===$new)return;
  update_option('damc_section_runtime_signature',$signature,false);
  damc_web_purge_status_caches();
}
add_action('init','damc_web_section_sync_cache',20);
add_action('update_option_damc_section_maintenance','damc_web_section_sync_cache',20,2);

function damc_web_section_nocache(){
  if(!defined('DONOTCACHEPAGE'))define('DONOTCACHEPAGE',true);
  nocache_headers();do_action('litespeed_control_set_nocache','D.A.M.C section maintenance');
  if(!headers_sent()){header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');header('X-LiteSpeed-Cache-Control: no-cache');}
}

function damc_web_section_gate(){
  if(is_admin() || wp_doing_ajax() || (defined('REST_REQUEST')&&REST_REQUEST)) return;
  $queried=get_queried_object();
  $page_id=$queried instanceof WP_Post && $queried->post_type==='page'?(int)$queried->ID:0;
  // Some existing theme routes render a real page through their 404 fallback.
  // Never use a category/user ID as a page ID: those ID spaces can overlap.
  if(!$page_id && is_404() && isset($GLOBALS['wp']->request)){
    $page=get_page_by_path(trim((string)$GLOBALS['wp']->request,'/'),OBJECT,'page');
    if($page)$page_id=(int)$page->ID;
  }
  $preview=false;$rule=false;$english=damc_web_is_english_section();
  if(current_user_can('manage_options')){
    $root=isset($_GET['damc_section_preview']) && is_string($_GET['damc_section_preview'])?absint($_GET['damc_section_preview']):0;
    $nonce=isset($_GET['_wpnonce']) && is_string($_GET['_wpnonce'])?sanitize_text_field(wp_unslash($_GET['_wpnonce'])):'';
    if(!$root || !wp_verify_nonce($nonce,'damc_section_preview_'.$root)) return;
    $rule=damc_web_section_match($page_id,true,$root);$preview=(bool)$rule;
  }else{
    $rule=damc_web_section_match($page_id);
    // Form handlers accept POSTs on several routes: stop closed services before side effects.
    if(!$rule && ($_SERVER['REQUEST_METHOD']??'GET')==='POST'){
      $action=isset($_POST['damc_action']) && is_string($_POST['damc_action'])?sanitize_key(wp_unslash($_POST['damc_action'])):'';
      $lang=isset($_POST['lang']) && is_string($_POST['lang'])?sanitize_key(wp_unslash($_POST['lang'])):'';
      $origin=isset($_POST['contact_origin']) && is_string($_POST['contact_origin'])?sanitize_key(wp_unslash($_POST['contact_origin'])):'';
      $english=$lang==='en';$path='';
      if($action==='report')$path=$english?'english/support':'reportar-error';
      if($action==='contact')$path=$english?'english/contact':($origin==='escribenos-mensaje'?'escribenos/mensaje':($origin==='escribenos-carta'?'escribenos/carta':($origin==='escribenos'?'escribenos':'contacto')));
      $paths=$path?array($path):array();
      foreach($paths as $path){$page=get_page_by_path($path,OBJECT,'page');if($page && ($rule=damc_web_section_match($page->ID)))break;}
    }
  }
  if(!$rule) return;
  $GLOBALS['damc_section_screen']=array('rule'=>$rule,'preview'=>$preview,'english'=>$english);
  damc_web_section_nocache();status_header($preview?200:503);
  if(!headers_sent()){
    header('Content-Type: text/html; charset='.get_bloginfo('charset'));header('X-Robots-Tag: noindex, nofollow, noarchive');header('X-DAMC-Maintenance: section');
    $end=damc_web_section_date($rule['until']??'');header('Retry-After: '.($end>time()?max(60,min(86400,$end-time())):1800));
  }
  // This gate terminates before the theme's form and password handlers; no original page is rendered.
  include get_template_directory().'/section-maintenance.php';exit;
}
add_action('template_redirect','damc_web_section_gate',-998);

function damc_web_section_closed_ids(){
  $ids=array();if(!damc_web_section_has_active())return $ids;
  foreach(get_pages(array('post_status'=>'publish')) as $page)if(damc_web_section_match($page->ID))$ids[]=(int)$page->ID;
  return $ids;
}
function damc_web_section_query_args($args){
  if(current_user_can('manage_options'))return $args;
  $ids=damc_web_section_closed_ids();
  if($ids)$args['post__not_in']=array_values(array_unique(array_merge((array)($args['post__not_in']??array()),$ids)));
  return $args;
}
add_filter('rest_page_query','damc_web_section_query_args',99);
add_filter('rest_post_search_query','damc_web_section_query_args',99);
add_filter('damc_web_discovery_page_allowed',function($allowed,$page){return $allowed && !damc_web_section_match($page->ID);},99,2);

function damc_web_section_rest_guard($result,$server,$request){
  if($result!==null || current_user_can('manage_options') || !in_array($request->get_method(),array('GET','HEAD'),true))return $result;
  $route=$request->get_route();$id=0;
  if(preg_match('~^/wp/v2/pages/(\d+)(?:/|$)~',$route,$match))$id=(int)$match[1];
  if($id && $request->get_param('context')==='edit' && current_user_can('edit_post',$id))return $result;
  if(in_array($route,array('/damc/v1/sismos','/damc/v1/chile-regions'),true)){
    // These feeds are shared by both languages: keep them up while either page is open.
    $closed=array();
    foreach(array('sismos','english/earthquakes') as $path){
      $page=get_page_by_path($path,OBJECT,'page');if(!$page || $page->post_status!=='publish')continue;
      if(!damc_web_section_match($page->ID))return $result;
      $closed[]=(int)$page->ID;
    }
    $id=$closed?$closed[0]:0;
  }
  if($route==='/oembed/1.0/embed'){
    $url=$request->get_param('url');if(is_string($url))$id=(int)url_to_postid($url);
  }
  if(!$id || !damc_web_section_match($id))return $result;
  return new WP_Error('damc_section_maintenance','Esta sección está temporalmente en mantenimiento. / This section is temporarily under maintenance.',array('status'=>503));
}
add_filter('rest_pre_dispatch','damc_web_section_rest_guard',99,3);

function damc_web_section_public_summary($english=false){
  $items=array();
  foreach(damc_web_section_rules() as $rule){
    if(!damc_web_section_rule_active($rule))continue;
    $id=(int)$rule['page_id'];$pair=damc_web_section_pair_id($id);
    foreach(array_unique(array_filter(array($id,!empty($rule['pair'])?$pair:0))) as $candidate){
      $page=get_post($candidate);
      // Check the same password, private ancestor and protected-template rules as public search.
      if(damc_web_discovery_page_public($page,$english))$items[$candidate]=array('page'=>$page,'rule'=>$rule);
    }
  }
  if(!$items)return;
  ?><section class="damc-section-summary" aria-label="<?php echo esc_attr($english?'Sections under maintenance':'Secciones en mantenimiento'); ?>"><h2><?php echo $english?'Sections under maintenance':'Secciones en mantenimiento'; ?></h2><ul><?php foreach($items as $item): ?><li><strong><?php echo esc_html(get_the_title($item['page'])); ?></strong><?php $end=damc_web_section_date($item['rule']['until']??'');if($end): ?><span><?php echo esc_html(($english?'Reopens: ':'Reapertura: ').wp_date($english?'Y-m-d H:i':'d/m/Y H:i',$end,wp_timezone()).' · '.wp_timezone_string()); ?></span><?php endif; ?></li><?php endforeach; ?></ul></section><?php
}
