<?php
/** Editable ES/EN announcements; no public single posts or REST endpoint. */
if (!defined('ABSPATH')) exit;

function damc_web_notice_register(){
  register_post_type('damc_notice',array(
    'labels'=>array('name'=>'Anuncios / Announcements','singular_name'=>'Anuncio / Announcement','menu_name'=>'Anuncios D.A.M.C','add_new'=>'Añadir anuncio','add_new_item'=>'Añadir anuncio / Add announcement','edit_item'=>'Editar anuncio / Edit announcement','all_items'=>'Todos los anuncios','search_items'=>'Buscar anuncios','not_found'=>'No hay anuncios.'),
    'public'=>false,'publicly_queryable'=>false,'exclude_from_search'=>true,'show_ui'=>true,'show_in_menu'=>true,'show_in_rest'=>false,
    'rewrite'=>false,'query_var'=>false,'has_archive'=>false,'menu_icon'=>'dashicons-megaphone','menu_position'=>25,
    'capability_type'=>'post','map_meta_cap'=>true,'supports'=>array('title','editor','revisions')
  ));
}
add_action('init','damc_web_notice_register');

function damc_web_notice_meta_box(){
  add_meta_box('damc-notice-settings','D.A.M.C · Español e inglés / Spanish & English','damc_web_notice_fields','damc_notice','normal','high');
}
add_action('add_meta_boxes_damc_notice','damc_web_notice_meta_box');

function damc_web_notice_fields($post){
  wp_nonce_field('damc_notice_save','damc_notice_nonce');
  $values=array();
  foreach(array('en_title','en_body','until','url_es','url_en','important') as $key) $values[$key]=(string)get_post_meta($post->ID,'_damc_notice_'.$key,true);
  ?>
  <p><strong>Español:</strong> usa el título y el editor principal para escribir el anuncio. / Use the main title and editor for the Spanish version.</p>
  <p>La versión inglesa aparece cuando completas su título y mensaje. / The English version appears when its title and message are complete.</p>
  <p><label for="damc-notice-en-title"><strong>Título en inglés / English title</strong></label><br><input class="widefat" id="damc-notice-en-title" name="damc_notice_en_title" maxlength="180" value="<?php echo esc_attr($values['en_title']); ?>"></p>
  <p><label for="damc-notice-en-body"><strong>Mensaje en inglés / English message</strong></label><br><textarea class="widefat" id="damc-notice-en-body" name="damc_notice_en_body" rows="7"><?php echo esc_textarea($values['en_body']); ?></textarea></p>
  <p><label><input type="checkbox" name="damc_notice_important" value="1" <?php checked($values['important'],'1'); ?>> <strong>Marcar como importante / Mark as important</strong></label></p>
  <p><label for="damc-notice-until"><strong>Visible hasta / Visible until</strong></label><br><input id="damc-notice-until" name="damc_notice_until" type="date" value="<?php echo esc_attr($values['until']); ?>"> <span>Opcional; inclusive, según la zona horaria de WordPress. / Optional; inclusive in the WordPress timezone.</span></p>
  <p><label for="damc-notice-url-es"><strong>Enlace en español / Spanish link</strong></label><br><input class="widefat" id="damc-notice-url-es" name="damc_notice_url_es" type="url" value="<?php echo esc_attr($values['url_es']); ?>" placeholder="https://"></p>
  <p><label for="damc-notice-url-en"><strong>Enlace en inglés / English link</strong></label><br><input class="widefat" id="damc-notice-url-en" name="damc_notice_url_en" type="url" value="<?php echo esc_attr($values['url_en']); ?>" placeholder="https://"></p>
  <p>Publica, programa o guarda como borrador con los controles de WordPress. / Publish, schedule or save a draft with the WordPress controls.</p>
  <?php
}

function damc_web_notice_post_field($key){
  return isset($_POST[$key]) && is_string($_POST[$key])?wp_unslash($_POST[$key]):'';
}

function damc_web_notice_save($post_id,$post){
  if(!$post instanceof WP_Post || $post->post_type!=='damc_notice' || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_revision($post_id)) return;
  $nonce=damc_web_notice_post_field('damc_notice_nonce');
  if(!$nonce || !wp_verify_nonce($nonce,'damc_notice_save') || !current_user_can('edit_post',$post_id)) return;
  update_post_meta($post_id,'_damc_notice_en_title',sanitize_text_field(damc_web_notice_post_field('damc_notice_en_title')));
  update_post_meta($post_id,'_damc_notice_en_body',sanitize_textarea_field(damc_web_notice_post_field('damc_notice_en_body')));
  update_post_meta($post_id,'_damc_notice_important',damc_web_notice_post_field('damc_notice_important')==='1'?'1':'0');
  $until=damc_web_notice_post_field('damc_notice_until');
  $date=preg_match('/^\d{4}-\d{2}-\d{2}$/',$until)?DateTime::createFromFormat('!Y-m-d',$until,wp_timezone()):false;
  update_post_meta($post_id,'_damc_notice_until',$date && $date->format('Y-m-d')===$until?$until:'');
  foreach(array('es','en') as $lang) update_post_meta($post_id,'_damc_notice_url_'.$lang,esc_url_raw(damc_web_notice_post_field('damc_notice_url_'.$lang),array('http','https')));
}
add_action('save_post_damc_notice','damc_web_notice_save',10,2);

function damc_web_notice_query($english=false,$page=1,$limit=6){
  $meta=array('relation'=>'AND',array('relation'=>'OR',
    array('key'=>'_damc_notice_until','compare'=>'NOT EXISTS'),
    array('key'=>'_damc_notice_until','value'=>'','compare'=>'='),
    array('key'=>'_damc_notice_until','value'=>current_time('Y-m-d'),'compare'=>'>=','type'=>'DATE')
  ));
  // 2.42.6: the existing news cards respect optional announcement windows as well.
  $now=current_datetime()->format('Y-m-d\TH:i');
  $meta[]=array('relation'=>'OR',
    array('key'=>'_damc_246_notice_start','compare'=>'NOT EXISTS'),
    array('key'=>'_damc_246_notice_start','value'=>'','compare'=>'='),
    array('key'=>'_damc_246_notice_start','value'=>$now,'compare'=>'<=','type'=>'CHAR')
  );
  $meta[]=array('relation'=>'OR',
    array('key'=>'_damc_246_notice_end','compare'=>'NOT EXISTS'),
    array('key'=>'_damc_246_notice_end','value'=>'','compare'=>'='),
    array('key'=>'_damc_246_notice_end','value'=>$now,'compare'=>'>=','type'=>'CHAR')
  );
  if($english){
    $meta[]=array('key'=>'_damc_notice_en_title','value'=>'','compare'=>'!=');
    $meta[]=array('key'=>'_damc_notice_en_body','value'=>'','compare'=>'!=');
  }
  return new WP_Query(array('post_type'=>'damc_notice','post_status'=>'publish','has_password'=>false,'posts_per_page'=>$limit,'paged'=>$page,'orderby'=>'date','order'=>'DESC','meta_query'=>$meta,'no_found_rows'=>$limit===2));
}

function damc_web_notice_card($notice,$english=false,$compact=false){
  if(!$notice instanceof WP_Post || $notice->post_type!=='damc_notice' || $notice->post_status!=='publish' || $notice->post_password!=='') return;
  if(function_exists('damc_246_notice_is_active') && !damc_246_notice_is_active($notice)) return;
  $title=$english?(string)get_post_meta($notice->ID,'_damc_notice_en_title',true):get_the_title($notice);
  $body=$english?(string)get_post_meta($notice->ID,'_damc_notice_en_body',true):$notice->post_content;
  if($english && (trim($title)==='' || trim($body)==='')) return;
  $until=(string)get_post_meta($notice->ID,'_damc_notice_until',true);
  if($until!=='' && $until<current_time('Y-m-d')) return;
  $url=(string)get_post_meta($notice->ID,'_damc_notice_url_'.($english?'en':'es'),true);
  $important=get_post_meta($notice->ID,'_damc_notice_important',true)==='1';
  ?>
  <article id="damc-notice-<?php echo (int)$notice->ID; ?>" class="damc-discovery-card damc-notice-card<?php echo $important?' damc-notice-important':''; ?>" data-damc-animate="panel">
    <div class="damc-discovery-meta"><span class="damc-notice-badge"><?php echo $important?($english?'Important':'Importante'):($english?'Announcement':'Anuncio'); ?></span><time datetime="<?php echo esc_attr(get_the_date('c',$notice)); ?>"><?php echo esc_html(wp_date($english?'Y-m-d':'j/m/Y',get_post_timestamp($notice))); ?></time></div>
    <h3><?php echo esc_html($title?:($english?'Announcement':'Anuncio')); ?></h3>
    <?php if($compact): ?><p><?php echo esc_html(wp_trim_words(wp_strip_all_tags($body),30)); ?></p><?php else: ?><div class="damc-notice-body"><?php echo $english?wpautop(esc_html($body)):wp_kses_post(wpautop($body)); ?></div><?php endif; ?>
    <?php if($url!==''): ?><a class="damc-discovery-read" href="<?php echo esc_url($url); ?>" aria-label="<?php echo esc_attr(($english?'Learn more: ':'Ver más: ').$title); ?>"><?php echo $english?'Learn more':'Ver más'; ?> <span aria-hidden="true">→</span></a><?php endif; ?>
    <?php if($compact): ?><a class="damc-discovery-read" href="<?php echo esc_url(damc_web_discovery_url('news',$english).'#damc-notice-'.(int)$notice->ID); ?>"><?php echo $english?'Read announcement':'Leer anuncio'; ?> <span aria-hidden="true">→</span></a><?php endif; ?>
  </article>
  <?php
}
