<?php
/** D.A.M.C Web 2.42.0: bilingual press releases and curated public media. */
if (!defined('ABSPATH')) exit;

function damc_web_press_register(){
  $caps=array();
  foreach(array('edit_post','read_post','delete_post','edit_posts','edit_others_posts','publish_posts','read_private_posts','delete_posts','delete_private_posts','delete_published_posts','delete_others_posts','edit_private_posts','edit_published_posts','create_posts') as $cap)$caps[$cap]='manage_options';
  $base=array('public'=>false,'publicly_queryable'=>false,'exclude_from_search'=>true,'show_ui'=>true,'show_in_rest'=>false,'rewrite'=>false,'query_var'=>false,'has_archive'=>false,'capabilities'=>$caps,'map_meta_cap'=>false);
  register_post_type('damc_press_release',array_merge($base,array(
    'labels'=>array('name'=>'Comunicados / Press releases','singular_name'=>'Comunicado / Press release','menu_name'=>'Sala de prensa','add_new'=>'Añadir comunicado','add_new_item'=>'Añadir comunicado / Add release','edit_item'=>'Editar comunicado','all_items'=>'Comunicados','not_found'=>'No hay comunicados.'),
    'show_in_menu'=>true,'menu_icon'=>'dashicons-media-document','menu_position'=>26,'supports'=>array('title','editor','excerpt','revisions')
  )));
  register_post_type('damc_press_asset',array_merge($base,array(
    'labels'=>array('name'=>'Material para medios / Media assets','singular_name'=>'Material / Media asset','add_new'=>'Añadir material','add_new_item'=>'Añadir material / Add media asset','edit_item'=>'Editar material','all_items'=>'Material para medios','not_found'=>'No hay materiales.'),
    'show_in_menu'=>'edit.php?post_type=damc_press_release','supports'=>array('title','editor','revisions')
  )));
}
add_action('init','damc_web_press_register');

function damc_web_press_ensure_pages(){
  if(!current_user_can('manage_options') || get_option('damc_press_pages_version','')==='2.42.0')return;
  $root=get_page_by_path('english',OBJECT,'page');if(!$root)return;
  $done=true;
  foreach(array(array('sala-de-prensa','Sala de prensa',0),array('press','Press room',(int)$root->ID)) as $row){
    $path=$row[2]?'english/press':'sala-de-prensa';$page=get_page_by_path($path,OBJECT,'page');
    if(!$page){
      $id=wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_title'=>$row[1],'post_name'=>$row[0],'post_parent'=>$row[2],'post_content'=>''),true);
      if(is_wp_error($id)||!$id){$done=false;continue;}
    }else{$id=(int)$page->ID;}
    update_post_meta($id,'_wp_page_template','page-press-room.php');
  }
  if($done)update_option('damc_press_pages_version','2.42.0',false);
}
add_action('admin_init','damc_web_press_ensure_pages',20);
add_action('after_switch_theme','damc_web_press_ensure_pages',40);

function damc_web_press_is_room($page=null){
  $page=$page?:get_queried_object();
  return $page instanceof WP_Post && $page->post_type==='page' && (in_array(get_page_uri($page),array('sala-de-prensa','english/press'),true) || get_post_meta($page->ID,'_wp_page_template',true)==='page-press-room.php');
}
function damc_web_press_url($english=false,$release_id=0){
  $url=$english?damc_web_en_url('press'):damc_web_page_url('sala-de-prensa');
  return $release_id?add_query_arg('comunicado',(int)$release_id,$url):$url;
}
function damc_web_press_en_ready($post){
  return trim((string)get_post_meta($post->ID,'_damc_press_en_title',true))!=='' && trim(wp_strip_all_tags((string)get_post_meta($post->ID,'_damc_press_en_body',true)))!=='';
}
function damc_web_press_public_release($post,$english=false){
  return $post instanceof WP_Post && $post->post_type==='damc_press_release' && $post->post_status==='publish' && $post->post_password==='' && (!$english || damc_web_press_en_ready($post));
}
function damc_web_press_context(){
  if(!damc_web_press_is_room() || post_password_required(get_queried_object()))return;
  $english=damc_web_is_english_section();$requested=array_key_exists('comunicado',$_GET);$release=false;
  if($requested){
    $raw=is_string($_GET['comunicado'])?wp_unslash($_GET['comunicado']):'';
    $id=ctype_digit($raw)?absint($raw):0;
    $candidate=$id?get_post($id):null;
    if(damc_web_press_public_release($candidate,$english))$release=$candidate;
    else{status_header(404);nocache_headers();if(!headers_sent())header('X-Robots-Tag: noindex, follow');}
  }
  $GLOBALS['damc_press_context']=array('english'=>$english,'requested'=>$requested,'release'=>$release);
}
add_action('template_redirect','damc_web_press_context',1);
function damc_web_press_language_context($url){
  $context=$GLOBALS['damc_press_context']??array();$release=$context['release']??false;
  return $release && damc_web_press_en_ready($release)?add_query_arg('comunicado',(int)$release->ID,$url):$url;
}
function damc_web_press_title($title){
  $context=$GLOBALS['damc_press_context']??array();$release=$context['release']??false;
  if(!$release)return $title;
  return ($context['english']?(string)get_post_meta($release->ID,'_damc_press_en_title',true):get_the_title($release)).' · '.get_bloginfo('name');
}
add_filter('pre_get_document_title','damc_web_press_title',90);
function damc_web_press_canonical($url,$page){
  $context=$GLOBALS['damc_press_context']??array();$release=$context['release']??false;
  if(!$release || !$page instanceof WP_Post || (int)$page->ID!==get_queried_object_id() || !damc_web_press_is_room($page))return $url;
  return damc_web_press_url((bool)$context['english'],$release->ID);
}
add_filter('get_canonical_url','damc_web_press_canonical',30,2);

function damc_web_press_attachment($id,$mime=null,$editing_post=0){
  $attachment=get_post((int)$id);
  if(!$attachment instanceof WP_Post || $attachment->post_type!=='attachment' || !in_array($attachment->post_status,array('inherit','publish'),true) || $attachment->post_password!=='')return false;
  $allowed=array('application/pdf'=>array('pdf'),'application/zip'=>array('zip'),'application/x-zip-compressed'=>array('zip'),'image/jpeg'=>array('jpg','jpeg'),'image/png'=>array('png'),'image/webp'=>array('webp'),'image/gif'=>array('gif'),'video/mp4'=>array('mp4'));
  $type=get_post_mime_type($attachment);$file=get_attached_file($attachment->ID);
  if(!isset($allowed[$type]) || ($mime && $type!==$mime) || !is_string($file) || !in_array(strtolower(pathinfo($file,PATHINFO_EXTENSION)),$allowed[$type],true))return false;
  if((int)$attachment->post_parent && (int)$attachment->post_parent!==(int)$editing_post){
    $parent=get_post((int)$attachment->post_parent);
    if(!$parent || $parent->post_status!=='publish' || $parent->post_password!=='')return false;
    if($parent->post_type==='page' && !damc_web_discovery_page_public($parent))return false;
    if(!in_array($parent->post_type,array('page','post','damc_press_release','damc_press_asset'),true))return false;
  }
  $url=wp_get_attachment_url($attachment->ID);
  if(!$url || !in_array(strtolower((string)wp_parse_url($url,PHP_URL_SCHEME)),array('http','https'),true))return false;
  return array('id'=>(int)$attachment->ID,'url'=>$url,'mime'=>$type,'filename'=>wp_basename($file),'size'=>is_file($file)?size_format(filesize($file)): '');
}

function damc_web_press_boxes(){
  foreach(array('damc_press_release','damc_press_asset') as $type)add_meta_box('damc-press-fields','D.A.M.C · Español e inglés / Spanish & English','damc_web_press_fields',$type,'normal','high');
}
add_action('add_meta_boxes','damc_web_press_boxes');
function damc_web_press_media_field($post,$key,$label,$mime=''){
  $id=(int)get_post_meta($post->ID,'_damc_press_'.$key,true);
  $attachment=damc_web_press_attachment($id,$mime,$post->ID);$dom='damc-press-'.$key;
  ?><div class="damc-admin-media" data-press-media><strong><?php echo esc_html($label); ?></strong><input type="hidden" name="<?php echo esc_attr('damc_press_'.$key); ?>" value="<?php echo $attachment?$id:0; ?>" data-media-id><p data-media-name><?php echo esc_html($attachment?$attachment['filename']:'Sin archivo / No file'); ?></p><button type="button" class="button" data-media-select data-media-mime="<?php echo esc_attr($mime); ?>">Elegir archivo / Choose file</button> <button type="button" class="button-link-delete" data-media-remove>Quitar archivo / Remove file</button><p class="description">Selecciona material público desde la Biblioteca de medios. / Select public material from the Media Library.</p></div><?php
}
function damc_web_press_fields($post){
  wp_nonce_field('damc_press_save','damc_press_nonce');
  $title=(string)get_post_meta($post->ID,'_damc_press_en_title',true);$body=(string)get_post_meta($post->ID,'_damc_press_en_body',true);
  ?><p>Escribe la versión española con el título y editor principal. Completa estos campos para publicar la versión inglesa. / Use the main editor for Spanish; complete these fields for the English version.</p><p><label for="damc-press-en-title"><strong>Título en inglés / English title</strong></label><input class="widefat" id="damc-press-en-title" name="damc_press_en_title" value="<?php echo esc_attr($title); ?>" maxlength="180"></p><label for="damc_press_en_body"><strong><?php echo $post->post_type==='damc_press_release'?'Comunicado en inglés / English release':'Descripción en inglés / English description'; ?></strong></label><?php wp_editor($body,'damc_press_en_body',array('textarea_name'=>'damc_press_en_body','textarea_rows'=>10,'media_buttons'=>false,'teeny'=>true)); ?>
  <?php if($post->post_type==='damc_press_release'): damc_web_press_media_field($post,'pdf_es','PDF en español / Spanish PDF (opcional)','application/pdf');damc_web_press_media_field($post,'pdf_en','PDF en inglés / English PDF (optional)','application/pdf'); ?>
    <p>Los comunicados ingleses aparecen cuando tienen título y texto en inglés. / English releases appear when both English title and text are complete.</p>
    <?php if($post->post_status==='publish'): ?><p><a class="button" href="<?php echo esc_url(damc_web_press_url(false,$post->ID)); ?>" target="_blank" rel="noopener">Ver comunicado / View release</a></p><?php endif; ?>
  <?php else: $kind=(string)get_post_meta($post->ID,'_damc_press_kind',true); ?>
    <p><label for="damc-press-kind"><strong>Tipo de material / Material category</strong></label><select id="damc-press-kind" name="damc_press_kind"><?php foreach(array('photos'=>'Fotografías / Photos','logos'=>'Logos / Logos','documents'=>'Documentos / Documents','videos'=>'Videos / Videos','brand-kit'=>'Kit de marca / Brand kit') as $key=>$label): ?><option value="<?php echo esc_attr($key); ?>" <?php selected($kind,$key); ?>><?php echo esc_html($label); ?></option><?php endforeach; ?></select></p>
    <?php damc_web_press_media_field($post,'file','Archivo público / Public file'); ?><p>El título inglés es necesario para mostrar el material en la Sala de prensa inglesa. / An English title is required for the English press room.</p>
  <?php endif;
}
function damc_web_press_post_field($key){return isset($_POST[$key]) && is_string($_POST[$key])?wp_unslash($_POST[$key]):'';}
function damc_web_press_save($post_id,$post){
  static $saving=false;
  if($saving || !$post instanceof WP_Post || !in_array($post->post_type,array('damc_press_release','damc_press_asset'),true) || (defined('DOING_AUTOSAVE')&&DOING_AUTOSAVE) || wp_is_post_revision($post_id))return;
  if(!current_user_can('manage_options') || !current_user_can('edit_post',$post_id) || !wp_verify_nonce(damc_web_press_post_field('damc_press_nonce'),'damc_press_save'))return;
  update_post_meta($post_id,'_damc_press_en_title',sanitize_text_field(damc_web_press_post_field('damc_press_en_title')));
  update_post_meta($post_id,'_damc_press_en_body',wp_kses_post(damc_web_press_post_field('damc_press_en_body')));
  $missing=false;
  $keys=$post->post_type==='damc_press_asset'?array('file'):array('pdf_es','pdf_en');
  foreach($keys as $key){
    $id=absint(damc_web_press_post_field('damc_press_'.$key));$valid=damc_web_press_attachment($id,$key==='file'?null:'application/pdf',$post_id);
    update_post_meta($post_id,'_damc_press_'.$key,$valid?$id:0);
    if($key==='file'&&!$valid)$missing=true;
  }
  if($post->post_type==='damc_press_asset'){
    $kind=sanitize_key(damc_web_press_post_field('damc_press_kind'));
    update_post_meta($post_id,'_damc_press_kind',in_array($kind,array('photos','logos','documents','videos','brand-kit'),true)?$kind:'documents');
  }
  if($missing && in_array($post->post_status,array('publish','future'),true)){
    $saving=true;wp_update_post(array('ID'=>$post_id,'post_status'=>'draft'));$saving=false;
    set_transient('damc_press_validation_'.get_current_user_id(),'El material se guardó como borrador: selecciona un archivo público permitido. / Saved as a draft: select an allowed public file.',120);
  }
}
add_action('save_post_damc_press_release','damc_web_press_save',10,2);
add_action('save_post_damc_press_asset','damc_web_press_save',10,2);
add_action('admin_notices',function(){
  if(!current_user_can('manage_options'))return;$key='damc_press_validation_'.get_current_user_id();$message=get_transient($key);
  if($message){delete_transient($key);echo '<div class="notice notice-warning"><p>'.esc_html($message).'</p></div>';}
});

function damc_web_press_settings_sanitize($value){
  if(!current_user_can('manage_options'))return get_option('damc_press_settings',array());
  $value=is_array($value)?$value:array();$out=array();
  foreach(array('name','email','usage_es','usage_en') as $key){
    $raw=isset($value[$key])&&is_string($value[$key])?$value[$key]:'';
    $out[$key]=$key==='email'?sanitize_email($raw):($key==='name'?sanitize_text_field($raw):sanitize_textarea_field($raw));
  }
  return $out;
}
add_action('admin_init',function(){register_setting('damc_press_options','damc_press_settings',array('type'=>'array','default'=>array(),'show_in_rest'=>false,'sanitize_callback'=>'damc_web_press_settings_sanitize'));});
add_action('admin_menu',function(){add_submenu_page('edit.php?post_type=damc_press_release','Configuración de prensa / Press settings','Contacto y uso del material','manage_options','damc-press-settings','damc_web_press_settings_page');},30);
function damc_web_press_settings_page(){
  if(!current_user_can('manage_options'))return;$settings=wp_parse_args(get_option('damc_press_settings',array()),array('name'=>'','email'=>'','usage_es'=>'','usage_en'=>''));
  ?><div class="wrap damc-admin-services"><h1>Sala de prensa / Press room</h1><p>Datos públicos opcionales para medios. / Optional public contact and material-use details.</p><p><a class="button" href="<?php echo esc_url(damc_web_press_url()); ?>">Sala de prensa ES</a> <a class="button" href="<?php echo esc_url(damc_web_press_url(true)); ?>">Press room EN</a></p><form method="post" action="options.php"><?php settings_fields('damc_press_options'); ?><table class="form-table"><?php foreach(array('name'=>'Nombre de contacto / Contact name','email'=>'Correo de prensa / Press email','usage_es'=>'Condiciones de uso · Español','usage_en'=>'Material-use terms · English') as $key=>$label): ?><tr><th><label for="damc-press-<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label></th><td><?php if(strpos($key,'usage')===0): ?><textarea class="large-text" rows="5" id="damc-press-<?php echo esc_attr($key); ?>" name="damc_press_settings[<?php echo esc_attr($key); ?>]"><?php echo esc_textarea($settings[$key]); ?></textarea><?php else: ?><input class="regular-text" type="<?php echo $key==='email'?'email':'text'; ?>" id="damc-press-<?php echo esc_attr($key); ?>" name="damc_press_settings[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($settings[$key]); ?>"><?php endif; ?></td></tr><?php endforeach; ?></table><?php submit_button('Guardar / Save'); ?></form></div><?php
}

function damc_web_press_query($kind,$english=false,$page=1){
  $meta=array('relation'=>'AND');
  if($english)$meta[]=array('key'=>'_damc_press_en_title','value'=>'','compare'=>'!=');
  if($english && $kind==='release')$meta[]=array('key'=>'_damc_press_en_body','value'=>'','compare'=>'!=');
  if($kind==='asset')$meta[]=array('key'=>'_damc_press_file','value'=>0,'compare'=>'>','type'=>'NUMERIC');
  return new WP_Query(array('post_type'=>$kind==='asset'?'damc_press_asset':'damc_press_release','post_status'=>'publish','has_password'=>false,'posts_per_page'=>$kind==='asset'?9:6,'paged'=>max(1,(int)$page),'orderby'=>'date','order'=>'DESC','meta_query'=>$meta,'ignore_sticky_posts'=>true));
}
function damc_web_press_pagination($query,$key,$english=false){
  if($query->max_num_pages<2)return;
  $current=damc_web_discovery_page_number($key);$placeholder=99999999;
  $base=str_replace((string)$placeholder,'%#%',add_query_arg($key,$placeholder,remove_query_arg(array('comunicado'),damc_web_press_url($english))));
  // Keep the independent page number of the other list.
  $other=$key==='comunicados_pagina'?'material_pagina':'comunicados_pagina';$other_page=damc_web_discovery_page_number($other);
  $links=paginate_links(array('base'=>$base,'format'=>'','current'=>$current,'total'=>$query->max_num_pages,'type'=>'list','mid_size'=>1,'prev_text'=>$english?'← Previous':'← Anterior','next_text'=>$english?'Next →':'Siguiente →','add_args'=>$other_page>1?array($other=>$other_page):array(),'add_fragment'=>$key==='comunicados_pagina'?'#comunicados':'#material'));
  if($links)echo '<nav class="damc-press-pagination" aria-label="'.esc_attr($english?'Press room result pages':'Páginas de resultados de prensa').'">'.wp_kses_post($links).'</nav>';
}

function damc_web_press_assets(){
  $uri=get_template_directory_uri();$dir=get_template_directory();
  wp_enqueue_style('damc-web-press-room',$uri.'/assets/css/press-room.css',array('damc-web-reading-preferences'),filemtime($dir.'/assets/css/press-room.css'));
}
add_action('wp_enqueue_scripts','damc_web_press_assets',45);
function damc_web_services_admin_assets($hook){
  $screen=get_current_screen();$press=$screen && in_array($screen->post_type,array('damc_press_release','damc_press_asset'),true);
  $section=isset($_GET['page'])&&is_string($_GET['page'])&&$_GET['page']==='damc-section-maintenance';
  $settings=isset($_GET['page'])&&is_string($_GET['page'])&&$_GET['page']==='damc-press-settings';
  if(!$press&&!$section&&!$settings)return;
  if($press)wp_enqueue_media();
  $dir=get_template_directory();$uri=get_template_directory_uri();
  wp_enqueue_style('damc-services-admin',$uri.'/assets/css/services-admin.css',array(),filemtime($dir.'/assets/css/services-admin.css'));
  wp_enqueue_script('damc-services-admin',$uri.'/assets/js/services-admin.js',$press?array('media-views'):array(),filemtime($dir.'/assets/js/services-admin.js'),true);
}
add_action('admin_enqueue_scripts','damc_web_services_admin_assets');
