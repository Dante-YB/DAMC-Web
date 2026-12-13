<?php
/** Public search and bilingual discovery pages, D.A.M.C Web 2.40.0. */
if (!defined('ABSPATH')) exit;

function damc_web_discovery_choice($key,$choices,$fallback){
  $value=isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_key(wp_unslash($_GET[$key])) : '';
  return in_array($value,$choices,true)?$value:$fallback;
}

function damc_web_discovery_type(){
  return damc_web_discovery_choice('damc_type',array('all','pages','posts','sections'),'all');
}

function damc_web_discovery_page_number($key){
  $value=isset($_GET[$key]) && is_string($_GET[$key]) ? wp_unslash($_GET[$key]) : '';
  return ctype_digit($value)?max(1,min(10000,(int)$value)):1;
}

function damc_web_discovery_url($feature='search',$english=null){
  if($english===null) $english=damc_web_is_english_section();
  return $english?damc_web_en_url($feature==='news'?'news':'search'):damc_web_page_url($feature==='news'?'novedades':'buscar');
}

/** Check the complete hierarchy, including custom PIN and account routes. */
function damc_web_discovery_page_public($page,$english=null){
  if(!$page instanceof WP_Post || $page->post_type!=='page') return false;
  $blocked=array_merge(damc_web_internal_slugs(),array(
    'account','report-status','juan','carta-de-amigo','carta-de-amor','gabinete-presidencial-2046',
    'validacion-facial','mensajes','bandeja-de-entrada','damc-tv'
  ));
  $protected_templates=array('page-juan.php','page-gabinete-presidencial-2046.php','page-gabinete-seccion-2046.php','page-gabinete-ministerio-2046.php','page-login.php','page-centro-de-cuenta.php','page-validacion-facial.php','page-escribenos-seguimiento.php');
  $in_english=false;
  $family=array_merge(array((int)$page->ID),get_post_ancestors($page));
  foreach($family as $id){
    $ancestor=(int)$id===(int)$page->ID?$page:get_post($id);
    if(!$ancestor || $ancestor->post_status!=='publish' || $ancestor->post_password!=='' || in_array($ancestor->post_name,$blocked,true)) return false;
    $template=get_post_meta($ancestor->ID,'_wp_page_template',true);
    if(in_array($template,$protected_templates,true)) return false;
    if($ancestor->post_name==='english' || in_array($template,array('page-english.php','page-english-section.php'),true)) $in_english=true;
  }
  if($english!==null && $in_english!==(bool)$english) return false;
  return true;
}

function damc_web_discovery_page_allowed($page,$english=null){
  return damc_web_discovery_page_public($page,$english) && (bool)apply_filters('damc_web_discovery_page_allowed',true,$page);
}

function damc_web_discovery_pages(){
  static $pages=null;
  if($pages===null) $pages=get_pages(array('post_status'=>'publish','sort_column'=>'post_title'));
  return is_array($pages)?$pages:array();
}

/** Native main query: public posts/pages only; no reports or private data. */
function damc_web_discovery_search_query($query){
  if(is_admin() || !$query->is_main_query() || !$query->is_search()) return;
  $type=damc_web_discovery_type();
  $english=damc_web_discovery_choice('damc_lang',array('es','en'),'es')==='en';
  $query->set('post_type',$type==='posts'?'post':($type==='pages'?'page':array('post','page')));
  $query->set('post_status','publish');
  $query->set('has_password',false);
  $query->set('posts_per_page',12);
  $query->set('ignore_sticky_posts',true);
  $query->set('no_found_rows',false);
  $term=$query->get('s');
  if($type==='sections' || !is_string($term) || trim($term)===''){
    $query->set('post__in',array(0));
    $query->set('post__not_in',array());
    return;
  }
  if($type==='posts'){ $query->set('post__in',array()); return; }
  $allowed=array();$excluded=(array)$query->get('post__not_in');
  foreach(damc_web_discovery_pages() as $page){
    if(damc_web_discovery_page_allowed($page,$english)) $allowed[]=(int)$page->ID;
    else $excluded[]=(int)$page->ID;
  }
  if($type==='pages'){
    $allowed=array_values(array_diff($allowed,array_map('intval',$excluded)));
    $query->set('post__in',$allowed?:array(0));
    $query->set('post__not_in',array());
  }else{
    $query->set('post__in',array());
    $query->set('post__not_in',array_values(array_unique(array_map('intval',$excluded))));
  }
}
add_action('pre_get_posts','damc_web_discovery_search_query',30);

function damc_web_discovery_sections($term='',$english=null){
  if($english===null) $english=damc_web_is_english_section();
  $definitions=array(
    array('sala-de-prensa','press','Sala de prensa','Press room','Comunicados y material público para medios.','Press releases and public media assets.','prensa press comunicados releases medios media logos fotos photos'),
    array('novedades','news','Centro de novedades','News center','Anuncios importantes y publicaciones recientes.','Important announcements and recent posts.','noticias avisos news updates announcements'),
    array('en-vivo','live','En Vivo','Live','Directos y estado de las transmisiones.','Live content and broadcast status.','directos streaming live'),
    array('perfil','profile','Perfil','Profile','Conoce a D.A.M.C y su proyecto.','Meet D.A.M.C and the project.','about biografia biography perfil'),
    array('equipo','team','Equipo','Team','Personas y roles del proyecto.','The people and roles behind the project.','personas people equipo team'),
    array('sismos','earthquakes','Sismos','Earthquakes','Monitoreo de sismos en Chile.','Earthquake monitoring in Chile.','sismos terremotos earthquakes chile'),
    array('contacto','contact','Contacto','Contact','Envía un mensaje al sitio.','Send a message to the website.','contacto contact mensaje message'),
    array('escribenos','write-us','Escríbenos','Write to us','Herramientas para escribir y conectar.','Tools to write and connect.','carta letter escribenos write'),
    array('preguntas-frecuentes','faq','Preguntas frecuentes','Frequently asked questions','Respuestas sobre el sitio y sus herramientas.','Answers about the website and its tools.','preguntas ayuda help faq'),
    array('estado-del-sitio','status','Estado del sitio','Site status','Consulta el estado actual del sitio.','Check the current website status.','estado status funcionamiento system'),
    array('reportar-error','support','Reportar un problema','Report a problem','Crea un reporte y sigue su progreso.','Create a report and follow its progress.','soporte error support report ayuda'),
    array('mapa-del-sitio','site-map','Mapa del sitio','Site map','Encuentra las páginas públicas del sitio.','Find the public website pages.','mapa sitemap secciones sections')
  );
  $needle=strtolower(remove_accents(wp_strip_all_tags($term)));
  $tokens=preg_split('/\s+/u',trim($needle),-1,PREG_SPLIT_NO_EMPTY);
  $sections=array();
  foreach($definitions as $item){
    $path=$english?'english/'.$item[1]:$item[0];
    $page=get_page_by_path($path,OBJECT,'page');
    if(!damc_web_discovery_page_allowed($page,$english)) continue;
    $haystack=strtolower(remove_accents(implode(' ',array_slice($item,2))));
    $matches=true;
    foreach($tokens?:array() as $token){if(strpos($haystack,$token)===false){$matches=false;break;}}
    if($matches) $sections[]=array('id'=>(int)$page->ID,'title'=>$item[$english?3:2],'description'=>$item[$english?5:4],'url'=>get_permalink($page));
  }
  return $sections;
}

function damc_web_discovery_form($variant='full',$english=null){
  if($english===null) $english=damc_web_is_english_section();
  $id=wp_unique_id('damc-discovery-');
  $type=damc_web_discovery_type();
  $term=is_search()?get_search_query(false):'';
  $labels=$english?array('all'=>'Everything','pages'=>'Pages','posts'=>'Posts','sections'=>'Sections'):array('all'=>'Todo','pages'=>'Páginas','posts'=>'Publicaciones','sections'=>'Secciones');
  ?>
  <form class="damc-discovery-form<?php echo $variant==='compact'?' damc-discovery-form-compact':''; ?>" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
    <input type="hidden" name="damc_lang" value="<?php echo $english?'en':'es'; ?>">
    <div class="damc-discovery-fields">
      <label class="damc-discovery-field" for="<?php echo esc_attr($id.'term'); ?>"><span><?php echo $english?'What are you looking for?':'¿Qué quieres encontrar?'; ?></span><input id="<?php echo esc_attr($id.'term'); ?>" type="search" name="s" maxlength="160" value="<?php echo esc_attr($term); ?>" placeholder="<?php echo esc_attr($english?'Search D.A.M.C Web…':'Busca en D.A.M.C Web…'); ?>" enterkeyhint="search" aria-describedby="<?php echo esc_attr($id.'hint'); ?>"></label>
      <label class="damc-discovery-field" for="<?php echo esc_attr($id.'type'); ?>"><span><?php echo $english?'Content type':'Tipo de contenido'; ?></span><select id="<?php echo esc_attr($id.'type'); ?>" name="damc_type"><?php foreach($labels as $value=>$label): ?><option value="<?php echo esc_attr($value); ?>" <?php selected($type,$value); ?>><?php echo esc_html($label); ?></option><?php endforeach; ?></select></label>
      <button class="btn btn-primary" type="submit"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg><?php echo $english?'Search':'Buscar'; ?></button>
    </div>
    <p class="damc-discovery-hint" id="<?php echo esc_attr($id.'hint'); ?>"><?php echo $english?'Search pages and posts, or explore the main sections.':'Busca páginas y publicaciones, o explora las secciones principales.'; ?></p>
  </form>
  <?php
}

function damc_web_discovery_template($template){
  if(!is_page()) return $template;
  $page=get_queried_object();
  if($page instanceof WP_Post && in_array(get_page_uri($page),array('buscar','novedades','english/search','english/news'),true)) return get_template_directory().'/page-discovery.php';
  return $template;
}
add_filter('template_include','damc_web_discovery_template',110);

function damc_web_discovery_assets(){
  $file=get_template_directory().'/assets/css/discovery.css';
  wp_enqueue_style('damc-web-discovery',get_template_directory_uri().'/assets/css/discovery.css',array('damc-web-presentation'),filemtime($file));
}
add_action('wp_enqueue_scripts','damc_web_discovery_assets',30);

function damc_web_discovery_pagination($query,$key,$english,$filter='all'){
  if((int)$query->max_num_pages<2) return;
  $current=damc_web_discovery_page_number($key);
  $args=array('damc_news'=>$filter,$key=>999999);
  $other=$key==='news_page'?'notice_page':'news_page';
  if(damc_web_discovery_page_number($other)>1) $args[$other]=damc_web_discovery_page_number($other);
  $anchor=$key==='news_page'?'damc-recent-posts':'damc-announcements';
  $base=add_query_arg($args,damc_web_discovery_url('news',$english));
  $links=paginate_links(array('base'=>str_replace('999999','%#%',$base),'format'=>'','current'=>$current,'total'=>(int)$query->max_num_pages,'type'=>'list','mid_size'=>1,'prev_text'=>$english?'← Previous':'← Anterior','next_text'=>$english?'Next →':'Siguiente →','add_fragment'=>'#'.$anchor));
  if($links) echo '<nav class="damc-discovery-pagination" aria-label="'.esc_attr($english?($key==='news_page'?'Post pages':'Announcement pages'):($key==='news_page'?'Páginas de publicaciones':'Páginas de anuncios')).'">'.wp_kses_post($links).'</nav>';
}

function damc_web_discovery_recent_posts($page=1,$limit=6){
  return new WP_Query(array('post_type'=>'post','post_status'=>'publish','has_password'=>false,'posts_per_page'=>$limit,'paged'=>$page,'ignore_sticky_posts'=>true,'orderby'=>'date','order'=>'DESC'));
}

function damc_web_discovery_post_card($post,$english=false){
  if(!$post instanceof WP_Post || $post->post_type!=='post' || $post->post_status!=='publish' || $post->post_password!=='') return;
  $title=get_the_title($post)?:($english?'Untitled post':'Publicación sin título');
  $url=damc_web_article_url($post,$english);
  ?>
  <article class="damc-discovery-card damc-discovery-post" data-damc-animate="panel">
    <?php if(has_post_thumbnail($post)): ?><a class="damc-discovery-image" href="<?php echo esc_url($url); ?>" tabindex="-1" aria-hidden="true"><?php echo get_the_post_thumbnail($post,'medium_large',array('loading'=>'lazy','alt'=>'')); ?></a><?php else: ?><div class="damc-discovery-image damc-discovery-placeholder" aria-hidden="true"><span>D<span>.</span></span><small>D.A.M.C WEB</small></div><?php endif; ?>
    <div class="damc-discovery-card-copy"><div class="damc-discovery-meta"><span><?php echo $english?'Post':'Publicación'; ?></span><time datetime="<?php echo esc_attr(get_the_date('c',$post)); ?>"><?php echo esc_html(wp_date($english?'Y-m-d':'j/m/Y',get_post_timestamp($post))); ?></time></div><h3><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($title); ?></a></h3><p><?php echo esc_html(wp_trim_words(get_the_excerpt($post),26)); ?></p><a class="damc-discovery-read" href="<?php echo esc_url($url); ?>" aria-label="<?php echo esc_attr(($english?'Read: ':'Leer: ').$title); ?>"><?php echo $english?'Read post':'Leer publicación'; ?><span aria-hidden="true">→</span></a></div>
  </article>
  <?php
}

function damc_web_discovery_home_notices($english=false){
  $query=damc_web_notice_query($english,1,2);
  ?>
  <div class="damc-discovery-home-notices">
    <div class="damc-discovery-home-heading"><div><span class="damc-discovery-kicker"><?php echo $english?'ANNOUNCEMENTS':'ANUNCIOS'; ?></span><h3><?php echo $english?'Stay up to date':'Mantente al día'; ?></h3></div><a class="btn btn-secondary" href="<?php echo esc_url(damc_web_discovery_url('news',$english)); ?>"><?php echo $english?'Open news center':'Abrir centro de novedades'; ?> <span aria-hidden="true">→</span></a></div>
    <?php if($query->posts): ?><div class="damc-discovery-notice-grid"><?php foreach($query->posts as $notice) damc_web_notice_card($notice,$english,true); ?></div><?php else: ?><p class="damc-discovery-hint"><?php echo $english?'No active announcements. Find the latest posts below.':'No hay anuncios activos. Encuentra las publicaciones recientes abajo.'; ?></p><?php endif; ?>
  </div>
  <?php
}

/** Descriptions for the new pages; a custom SEO description keeps priority. */
function damc_web_discovery_description($page){
  if(!$page instanceof WP_Post || $page->post_type!=='page') return '';
  $path=get_page_uri($page);
  if($path==='buscar') return 'Busca páginas, publicaciones y secciones de D.A.M.C Web con filtros por tipo de contenido.';
  if($path==='english/search') return 'Search D.A.M.C Web pages, posts and sections with content filters.';
  if($path==='novedades') return 'Anuncios importantes y publicaciones recientes de D.A.M.C Web en un solo lugar.';
  if($path==='english/news') return 'Important announcements and recent D.A.M.C Web posts, all in one place.';
  if($path==='sala-de-prensa') return 'Comunicados, recursos y contacto para medios de D.A.M.C Web.';
  if($path==='english/press') return 'D.A.M.C Web press releases, media resources and contact details.';
  return '';
}
