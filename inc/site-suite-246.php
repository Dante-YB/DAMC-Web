<?php
/** D.A.M.C Web v2.42.6: editable bilingual home, scheduled notices and motion. */
if(!defined('ABSPATH'))exit;

function damc_246_sections(){
  return array('hero'=>'Portada principal','dock'=>'Accesos rápidos','updates'=>'Novedades','status'=>'Estado del sitio','explore'=>'Explorar','tools'=>'Herramientas','contact'=>'Franja de contacto');
}
function damc_246_home_config(){
  $keys=array_keys(damc_246_sections());
  $saved=get_option('damc_246_home_config',array());
  $order=isset($saved['order'])&&is_array($saved['order'])?array_values(array_intersect($saved['order'],$keys)):array();
  $order=array_values(array_unique(array_merge($order,$keys)));
  $enabled=array_fill_keys($keys,true);
  if(isset($saved['enabled'])&&is_array($saved['enabled'])){
    foreach($keys as $k)$enabled[$k]=!empty($saved['enabled'][$k]);
  }
  if(!array_filter($enabled))$enabled['hero']=true;
  return array('order'=>$order,'enabled'=>$enabled);
}
function damc_246_defaults(){
  return array(
    'kicker'=>array('Etiqueta de portada','CONTENIDO · PROYECTOS · COMUNIDAD','CONTENT · PROJECTS · COMMUNITY'),
    'news_title'=>array('Título de novedades','Lo nuevo en D.A.M.C','The latest from D.A.M.C'),
    'news_intro'=>array('Descripción de novedades','Anuncios importantes y contenido reciente del sitio.','Announcements in English and posts in their original language.'),
    'explore_title'=>array('Título de explorar','Explora el sitio','Explore the site'),
    'tools_title'=>array('Título de herramientas','Todo lo que necesitas','Everything you need'),
    'contact_kicker'=>array('Etiqueta de contacto','SIGAMOS CONECTADOS','LET’S STAY CONNECTED'),
    'hero_cta'=>array('Botón principal','Conoce a D.A.M.C','Meet D.A.M.C'),
    'explore_intro'=>array('Descripción de explorar','Accesos principales de D.A.M.C Web.','Find your way around D.A.M.C Web.'),
    'tools_intro'=>array('Descripción de herramientas','Soporte, ayuda y navegación desde un solo lugar.','Support, help and navigation in one place.'),
    'contact_intro'=>array('Descripción de contacto','Propuestas, consultas y mensajes. Hablemos.','Ideas, questions and messages. Let’s talk.'),
    'contact_button'=>array('Botón de contacto','Escribir a D.A.M.C','Write to D.A.M.C'),
  );
}
function damc_246_text($key,$lang='es',$fallback=''){
  $lang=$lang==='en'?'en':'es';
  $available=damc_246_defaults();
  if(!isset($available[$key]))return $fallback;
  $values=get_option('damc_246_translations',array());
  if(isset($values[$key][$lang])&&is_string($values[$key][$lang])&&trim($values[$key][$lang])!=='')return $values[$key][$lang];
  return $fallback!==''?$fallback:$available[$key][$lang==='es'?1:2];
}
function damc_246_hero_image_url(){
  $id=absint(get_option('damc_246_hero_image_id',0));
  if(!$id || !wp_attachment_is_image($id))return '';
  return (string)wp_get_attachment_image_url($id,'full');
}
function damc_246_fx(){
  $fx=get_option('damc_246_fx','premium');
  return in_array($fx,array('premium','soft','off'),true)?$fx:'premium';
}
add_filter('body_class',function($classes){$classes[]='damc-246-fx-'.damc_246_fx();return $classes;},22);

function damc_246_save_redirect($page){
  wp_safe_redirect(add_query_arg('updated','1',admin_url('admin.php?page='.$page)));
  exit;
}
function damc_246_save_home(){
  if(!current_user_can('manage_options'))wp_die('Acceso denegado.',403);
  check_admin_referer('damc_246_home_save');
  $raw=isset($_POST['damc_home'])&&is_array($_POST['damc_home'])?wp_unslash($_POST['damc_home']):array();
  $keys=array_keys(damc_246_sections());
  $sort=array();$enabled=array();
  foreach($keys as $idx=>$key){
    $entry=isset($raw[$key])&&is_array($raw[$key])?$raw[$key]:array();
    $sort[$key]=isset($entry['order'])?max(1,min(count($keys),(int)$entry['order'])):$idx+1;
    $enabled[$key]=!empty($entry['enabled']);
  }
  if(!array_filter($enabled))$enabled['hero']=true;
  $order=$keys;
  usort($order,function($a,$b)use($sort,$keys){return ($sort[$a]<=>$sort[$b])?: (array_search($a,$keys,true)<=>array_search($b,$keys,true));});
  update_option('damc_246_home_config',array('order'=>$order,'enabled'=>$enabled),false);
  foreach(array('damc_hero_title','damc_hero_text','damc_en_hero_title','damc_en_hero_text') as $key){
    if(isset($_POST[$key])&&is_string($_POST[$key])){
      $value=sanitize_text_field(wp_unslash($_POST[$key]));
      if($value!=='')set_theme_mod($key,(function_exists('mb_substr')?mb_substr($value,0,260):substr($value,0,260)));
    }
  }
  $id=isset($_POST['damc_246_image'])?absint($_POST['damc_246_image']):0;
  update_option('damc_246_hero_image_id',$id&&wp_attachment_is_image($id)?$id:0,false);
  $fx=isset($_POST['damc_246_fx'])?sanitize_key(wp_unslash($_POST['damc_246_fx'])):'soft';
  update_option('damc_246_fx',in_array($fx,array('premium','soft','off'),true)?$fx:'soft',false);
  damc_246_save_redirect('damc-246-home');
}
add_action('admin_post_damc_246_save_home','damc_246_save_home');
function damc_246_save_translations(){
  if(!current_user_can('manage_options'))wp_die('Acceso denegado.',403);
  check_admin_referer('damc_246_translations_save');
  $raw=isset($_POST['damc_translations'])&&is_array($_POST['damc_translations'])?wp_unslash($_POST['damc_translations']):array();
  $saved=array();
  foreach(damc_246_defaults() as $key=>$data){
    foreach(array('es','en') as $lang){
      $value=isset($raw[$key][$lang])&&is_string($raw[$key][$lang])?$raw[$key][$lang]:'';
      $saved[$key][$lang]=(function_exists('mb_substr')?mb_substr(sanitize_text_field($value),0,260):substr(sanitize_text_field($value),0,260));
    }
  }
  update_option('damc_246_translations',$saved,false);
  damc_246_save_redirect('damc-246-translations');
}
add_action('admin_post_damc_246_save_translations','damc_246_save_translations');

function damc_246_menu(){
  $hooks=array();
  $hooks[]=add_submenu_page('damc-web-settings','Traducciones ES / EN Pro','Traducciones ES / EN','manage_options','damc-246-translations','damc_246_translations_page');
  $hooks[]=add_submenu_page('damc-web-settings','Editor de portada Pro','Editor de portada Pro','manage_options','damc-246-home','damc_246_home_page');
  foreach($hooks as $hook){
    if($hook)add_action('load-'.$hook,'damc_246_admin_load');
  }
}
add_action('admin_menu','damc_246_menu',45);
function damc_246_admin_load(){
  add_action('admin_enqueue_scripts',function(){
    wp_enqueue_style('damc-site-246',get_template_directory_uri().'/assets/css/site-246.css',array(),damc_web_theme_version());
    wp_enqueue_media();
    wp_enqueue_script('damc-site-246-admin',get_template_directory_uri().'/assets/js/site-246-admin.js',array(),damc_web_theme_version(),true);
  });
}
function damc_246_admin_header($title,$desc){
  if(!current_user_can('manage_options'))wp_die('Acceso denegado.',403);
  echo '<div class="wrap damc-246-admin"><div class="damc-246-admin-hero"><span>D.A.M.C WEB · 2.42.6</span><h1>'.esc_html($title).'</h1><p>'.esc_html($desc).'</p></div>';
  if(isset($_GET['updated']) && sanitize_key(wp_unslash($_GET['updated']))==='1')echo '<div class="notice notice-success is-dismissible"><p>Configuración guardada correctamente.</p></div>';
}
function damc_246_translations_page(){
  damc_246_admin_header('Traducciones ES / EN Pro','Edita los textos principales en ambos idiomas y accede al editor de cada página correspondiente. No utiliza traducción automática.');
  $saved=get_option('damc_246_translations',array());
  ?>
  <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="damc-246-panel">
    <input type="hidden" name="action" value="damc_246_save_translations"><?php wp_nonce_field('damc_246_translations_save'); ?>
    <h2>Textos editables de la portada</h2>
    <p>Los cambios se muestran en las portadas española e inglesa. Si dejas un campo vacío, se utiliza el texto original.</p>
    <div class="damc-246-translation-grid"><strong>Elemento</strong><strong>Español</strong><strong>English</strong></div>
    <?php foreach(damc_246_defaults() as $key=>$data): ?>
    <div class="damc-246-translation-grid">
      <strong><?php echo esc_html($data[0]); ?></strong>
      <?php foreach(array('es','en') as $lang): $fallback=$data[$lang==='es'?1:2]; ?>
      <label><span class="screen-reader-text"><?php echo esc_html($data[0].' '.$lang); ?></span><input class="widefat" maxlength="260" type="text" name="damc_translations[<?php echo esc_attr($key); ?>][<?php echo esc_attr($lang); ?>]" value="<?php echo esc_attr($saved[$key][$lang]??''); ?>" placeholder="<?php echo esc_attr($fallback); ?>"></label>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
    <?php submit_button('Guardar traducciones'); ?>
  </form>
  <div class="damc-246-panel"><h2>Edición de páginas por idioma</h2><p>Las páginas de inglés y español tienen sus propios editores de WordPress. Aquí puedes abrir cada una directamente. Algunas plantillas incluyen contenido predeterminado del tema, y el contenido escrito en el editor puede aparecer debajo de esas secciones.</p>
    <table class="widefat striped"><thead><tr><th>Sección</th><th>Español</th><th>English</th></tr></thead><tbody>
    <?php
    $pairs=array('perfil'=>'profile','equipo'=>'team','en-vivo'=>'live','contacto'=>'contact','preguntas-frecuentes'=>'faq','estado-del-sitio'=>'status','politica-de-privacidad'=>'privacy','terminos-y-condiciones'=>'terms','mapa-del-sitio'=>'site-map','damc-tv'=>'damc-tv');
    foreach($pairs as $es=>$en):
      $a=get_page_by_path($es);$b=get_page_by_path('english/'.$en);
      echo '<tr><td><strong>'.esc_html($es).' / '.esc_html($en).'</strong></td>';
      foreach(array($a,$b) as $page){
        echo '<td>';
        if($page instanceof WP_Post)echo '<a href="'.esc_url(get_edit_post_link($page->ID,'raw')).'">Editar página</a>';
        else echo '<span class="description">Página no encontrada</span>';
        echo '</td>';
      }
      echo '</tr>';
    endforeach;
    ?>
    </tbody></table>
    <p><a class="button" href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener noreferrer">Ver portada ES ↗</a> <a class="button" href="<?php echo esc_url(damc_web_en_url()); ?>" target="_blank" rel="noopener noreferrer">View EN homepage ↗</a></p>
  </div></div>
  <?php
}
function damc_246_home_page(){
  damc_246_admin_header('Editor de portada Pro','Reordena u oculta secciones en las portadas ES y EN. Modifica los títulos y el fondo sin editar archivos PHP.');
  $cfg=damc_246_home_config();$labels=damc_246_sections();$photo=damc_246_hero_image_url();
  ?>
  <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="damc-246-panel">
    <input type="hidden" name="action" value="damc_246_save_home"><?php wp_nonce_field('damc_246_home_save'); ?>
    <h2>Orden y visibilidad de secciones</h2><p>Un número menor aparece antes. Como mínimo quedará una sección visible.</p>
    <table class="widefat striped"><thead><tr><th>Sección</th><th>Visible</th><th>Orden</th></tr></thead><tbody>
    <?php foreach($cfg['order'] as $i=>$key): ?>
    <tr><td><strong><?php echo esc_html($labels[$key]); ?></strong></td><td><label><input type="checkbox" name="damc_home[<?php echo esc_attr($key); ?>][enabled]" value="1" <?php checked($cfg['enabled'][$key]); ?>> Mostrar</label></td><td><select name="damc_home[<?php echo esc_attr($key); ?>][order]" aria-label="<?php echo esc_attr('Orden de '.$labels[$key]); ?>"><?php for($n=1;$n<=count($labels);$n++): ?><option value="<?php echo (int)$n; ?>" <?php selected($i+1,$n); ?>><?php echo (int)$n; ?></option><?php endfor; ?></select></td></tr>
    <?php endforeach; ?>
    </tbody></table>
    <h2>Banner y presentación principal</h2>
    <?php foreach(array(
      'damc_hero_title'=>array('Título ES','D.A.M.C Web'),
      'damc_hero_text'=>array('Texto ES','Un espacio digital para contenido, proyectos, novedades y contacto.'),
      'damc_en_hero_title'=>array('Title EN','D.A.M.C Web'),
      'damc_en_hero_text'=>array('Description EN','A space for content, projects, news and connection.')
    ) as $key=>$data): ?>
    <p><label><strong><?php echo esc_html($data[0]); ?></strong><br><input type="text" class="widefat" maxlength="260" name="<?php echo esc_attr($key); ?>" value="<?php echo esc_attr(get_theme_mod($key,$data[1])); ?>"></label></p>
    <?php endforeach; ?>
    <p><strong>Imagen de fondo del banner (opcional)</strong></p>
    <input type="hidden" id="damc-246-image" name="damc_246_image" value="<?php echo (int)get_option('damc_246_hero_image_id',0); ?>">
    <div class="damc-246-preview" data-damc-246-preview><?php if($photo): ?><img src="<?php echo esc_url($photo); ?>" alt="Vista previa del fondo de portada"><?php else: ?><p>No hay imagen; se conserva el fondo original.</p><?php endif; ?></div>
    <p><button type="button" class="button" data-damc-246-pick>Elegir imagen</button> <button type="button" class="button" data-damc-246-clear>Quitar imagen</button></p>
    <h2>Animaciones Premium</h2><p>Se respeta la preferencia de movimiento reducido del dispositivo. Sin efectos Liquid Glass.</p>
    <select name="damc_246_fx"><option value="premium" <?php selected(damc_246_fx(),'premium'); ?>>Premium · transiciones y efectos suaves</option><option value="soft" <?php selected(damc_246_fx(),'soft'); ?>>Suaves · menos movimiento</option><option value="off" <?php selected(damc_246_fx(),'off'); ?>>Sin efectos adicionales</option></select>
    <?php submit_button('Guardar portada y animaciones'); ?>
  </form></div>
  <?php
}

/* Expand existing bilingual CPT announcements instead of adding another post type. */
function damc_246_notice_schedule_metabox(){
  add_meta_box('damc-246-notice-window','Programación Pro · Ventana horaria','damc_246_notice_schedule_fields','damc_notice','normal','default');
}
add_action('add_meta_boxes_damc_notice','damc_246_notice_schedule_metabox');
function damc_246_notice_schedule_fields($post){
  wp_nonce_field('damc_246_notice_save','damc_246_notice_nonce');
  $start=(string)get_post_meta($post->ID,'_damc_246_notice_start',true);
  $end=(string)get_post_meta($post->ID,'_damc_246_notice_end',true);
  $place=(string)get_post_meta($post->ID,'_damc_246_notice_placement',true);
  if(!in_array($place,array('top','news','both'),true))$place='news';
  echo '<p>Opcional: define cuándo mostrar el anuncio según la zona horaria de WordPress. La fecha de publicación y el campo «Visible hasta» de la versión anterior siguen funcionando.</p>';
  echo '<p><label>Desde <input type="datetime-local" name="damc_246_start" value="'.esc_attr($start).'"></label> &nbsp; <label>Hasta <input type="datetime-local" name="damc_246_end" value="'.esc_attr($end).'"></label></p>';
  echo '<p><label>Ubicación <select name="damc_246_placement">';
  foreach(array('news'=>'Solo sección de novedades (anterior)','top'=>'Aviso superior + novedades','both'=>'Aviso destacado superior + novedades') as $key=>$name){echo '<option value="'.esc_attr($key).'" '.selected($place,$key,false).'>'.esc_html($name).'</option>';}
  echo '</select></label></p><p class="description">En inglés se muestra únicamente cuando el anuncio tiene título y mensaje en inglés. No genera traducciones automáticas.</p>';
}
function damc_246_valid_local_datetime($value){
  if(!is_string($value)||!preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/',$value))return '';
  $dt=DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$value,wp_timezone());
  return $dt&&$dt->format('Y-m-d\TH:i')===$value?$value:'';
}
function damc_246_save_notice($id,$post){
  if(!$post instanceof WP_Post||$post->post_type!=='damc_notice'||(defined('DOING_AUTOSAVE')&&DOING_AUTOSAVE)||wp_is_post_revision($id))return;
  $nonce=isset($_POST['damc_246_notice_nonce'])&&is_string($_POST['damc_246_notice_nonce'])?sanitize_text_field(wp_unslash($_POST['damc_246_notice_nonce'])):'';
  if(!$nonce||!wp_verify_nonce($nonce,'damc_246_notice_save')||!current_user_can('edit_post',$id))return;
  foreach(array('start','end') as $key){
    $val=isset($_POST['damc_246_'.$key])&&is_string($_POST['damc_246_'.$key])?wp_unslash($_POST['damc_246_'.$key]):'';
    update_post_meta($id,'_damc_246_notice_'.$key,damc_246_valid_local_datetime($val));
  }
  $place=isset($_POST['damc_246_placement'])?sanitize_key(wp_unslash($_POST['damc_246_placement'])):'news';
  update_post_meta($id,'_damc_246_notice_placement',in_array($place,array('top','news','both'),true)?$place:'news');
}
add_action('save_post_damc_notice','damc_246_save_notice',25,2);
function damc_246_notice_is_active($post){
  if(!$post instanceof WP_Post||$post->post_type!=='damc_notice'||$post->post_status!=='publish'||$post->post_password!=='')return false;
  $now=current_datetime();
  if(get_post_timestamp($post)>$now->getTimestamp())return false;
  foreach(array('start','end') as $side){
    $raw=(string)get_post_meta($post->ID,'_damc_246_notice_'.$side,true);
    if(!$raw)continue;
    $val=damc_246_valid_local_datetime($raw);
    if(!$val)continue;
    $dt=DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$val,wp_timezone());
    if(!$dt)continue;
    if($side==='start'&&$dt>$now)return false;
    if($side==='end'&&$dt<$now)return false;
  }
  $until=(string)get_post_meta($post->ID,'_damc_notice_until',true);
  return $until===''||$until>=current_time('Y-m-d');
}
function damc_246_top_notice(){
  if(is_admin()||is_page(array('login','juan','gabinete-presidencial-2046')) || (function_exists('damc_web_is_gabinete_2046_request')&&damc_web_is_gabinete_2046_request()))return;
  $en=function_exists('damc_web_is_english_section')&&damc_web_is_english_section();
  $q=new WP_Query(array('post_type'=>'damc_notice','post_status'=>'publish','posts_per_page'=>12,'no_found_rows'=>true,'ignore_sticky_posts'=>true,'orderby'=>'date','order'=>'DESC','update_post_term_cache'=>false));
  foreach($q->posts as $p){
    if(!damc_246_notice_is_active($p))continue;
    $place=(string)get_post_meta($p->ID,'_damc_246_notice_placement',true);
    if(!in_array($place,array('top','both'),true))continue;
    $title=$en?(string)get_post_meta($p->ID,'_damc_notice_en_title',true):get_the_title($p);
    $body=$en?(string)get_post_meta($p->ID,'_damc_notice_en_body',true):$p->post_content;
    if(trim($title)===''||trim(wp_strip_all_tags($body))==='')continue;
    $link=(string)get_post_meta($p->ID,'_damc_notice_url_'.($en?'en':'es'),true);
    $important=get_post_meta($p->ID,'_damc_notice_important',true)==='1';
    ?>
    <aside class="damc-246-announcement <?php echo $important?'is-important':''; ?>" data-damc-246-announcement="<?php echo (int)$p->ID; ?>" aria-label="<?php echo esc_attr($en?'Announcement':'Anuncio'); ?>">
      <div class="container damc-246-announcement-inner"><span class="damc-246-announcement-label"><?php echo $en?'NOTICE':'AVISO'; ?></span><div><strong><?php echo esc_html($title); ?></strong><p><?php echo esc_html(wp_trim_words(wp_strip_all_tags($body),22)); ?></p></div><?php if($link): ?><a href="<?php echo esc_url($link); ?>"><?php echo $en?'More info':'Ver detalles'; ?> ↗</a><?php endif; ?><button type="button" data-damc-246-dismiss aria-label="<?php echo esc_attr($en?'Dismiss announcement':'Cerrar anuncio'); ?>">×</button></div>
    </aside>
    <?php
    break;
  }
}
add_action('wp_body_open','damc_246_top_notice',6);

function damc_246_assets(){
  $f=get_template_directory().'/assets/css/site-246.css';
  wp_enqueue_style('damc-site-246',get_template_directory_uri().'/assets/css/site-246.css',array('damc-web-presentation'),file_exists($f)?filemtime($f):damc_web_theme_version());
  $js=get_template_directory().'/assets/js/site-246.js';
  wp_enqueue_script('damc-site-246',get_template_directory_uri().'/assets/js/site-246.js',array(),file_exists($js)?filemtime($js):damc_web_theme_version(),true);
  if(function_exists('wp_script_add_data'))wp_script_add_data('damc-site-246','strategy','defer');
}
add_action('wp_enqueue_scripts','damc_246_assets',55);
