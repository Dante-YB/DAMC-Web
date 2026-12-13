<?php
/** D.A.M.C Web 2.41.0: article speech and visitor accent preferences. */
if (!defined('ABSPATH')) exit;

function damc_web_article_language($post_id=0){
  $value=get_post_meta($post_id?:get_queried_object_id(),'_damc_article_language',true);
  if(in_array($value,array('es','en'),true)) return $value;
  return strpos(strtolower(get_locale()),'en')===0?'en':'es';
}

function damc_web_article_url($post,$english=null){
  if($english===null) $english=damc_web_is_english_section();
  return add_query_arg('damc_lang',$english?'en':'es',get_permalink($post));
}

/** Preserve interface language on native paginated article links. */
function damc_web_article_page_link($link){
  if(!is_singular('post') || !in_the_loop()) return $link;
  return preg_replace_callback('~(<a\b[^>]*\bhref=)(["\'])(.*?)\2~i',function($matches){
    $url=html_entity_decode($matches[3],ENT_QUOTES,'UTF-8');
    $url=add_query_arg('damc_lang',damc_web_is_english_section()?'en':'es',$url);
    return $matches[1].$matches[2].esc_url($url).$matches[2];
  },$link);
}
add_filter('wp_link_pages_link','damc_web_article_page_link');

function damc_web_article_language_box(){
  add_meta_box('damc-article-language','D.A.M.C · Idioma del artículo / Article language','damc_web_article_language_field','post','side');
}
add_action('add_meta_boxes_post','damc_web_article_language_box');

function damc_web_article_language_field($post){
  wp_nonce_field('damc_article_language_save','damc_article_language_nonce');
  $language=damc_web_article_language($post->ID);
  ?><p><label for="damc-article-language-select">Idioma del texto / Text language</label></p><select id="damc-article-language-select" name="damc_article_language" class="widefat"><option value="es" <?php selected($language,'es'); ?>>Español</option><option value="en" <?php selected($language,'en'); ?>>English</option></select><p>Configura la voz inicial del lector. No traduce el contenido. / Sets the initial reading voice language; it does not translate content.</p><?php
}

function damc_web_article_language_save($post_id){
  if((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_revision($post_id) || !current_user_can('edit_post',$post_id)) return;
  $nonce=isset($_POST['damc_article_language_nonce']) && is_string($_POST['damc_article_language_nonce'])?sanitize_text_field(wp_unslash($_POST['damc_article_language_nonce'])):'';
  if(!$nonce || !wp_verify_nonce($nonce,'damc_article_language_save')) return;
  $value=isset($_POST['damc_article_language']) && is_string($_POST['damc_article_language'])?sanitize_key(wp_unslash($_POST['damc_article_language'])):'';
  if(in_array($value,array('es','en'),true)) update_post_meta($post_id,'_damc_article_language',$value);
}
add_action('save_post_post','damc_web_article_language_save');

function damc_web_reader_strings($english=false){
  $pairs=array(
    'listen'=>array('Escuchar','Listen'),'resume'=>array('Continuar','Continue'),'replay'=>array('Volver a escuchar','Listen again'),
    'ready'=>array('Listo para escuchar.','Ready to listen.'),'starting'=>array('Preparando la lectura…','Preparing the reading…'),
    'playing'=>array('Leyendo el artículo.','Reading the article.'),'paused'=>array('Lectura en pausa.','Reading paused.'),
    'finished'=>array('Lectura terminada.','Reading finished.'),'stopped'=>array('Lectura detenida.','Reading stopped.'),
    'unsupported'=>array('La lectura en voz alta no está disponible en este navegador.','Read aloud is not available in this browser.'),
    'empty'=>array('Esta página del artículo no contiene texto para escuchar.','This article page has no text to read aloud.'),
    'error'=>array('No se pudo continuar. Prueba otra voz o velocidad.','Reading could not continue. Try another voice or speed.'),
    'langError'=>array('No hay una voz disponible para este idioma. Prueba otra voz o idioma.','No voice is available for this language. Try another voice or language.'),
    'notAllowed'=>array('El navegador bloqueó la lectura. Pulsa Escuchar para intentarlo de nuevo.','The browser blocked reading. Press Listen to try again.'),
    'autoVoice'=>array('Automática','Automatic'),'progress'=>array('Progreso de lectura','Reading progress'),
  );
  $strings=array();foreach($pairs as $key=>$pair) $strings[$key]=$pair[$english?1:0];
  return $strings;
}

function damc_web_render_article_reader($post_id){
  if(post_password_required($post_id)) return;
  $english=damc_web_is_english_section();
  $text=function($es,$en) use ($english){return $english?$en:$es;};
  $language=damc_web_article_language($post_id);
  $id='damc-reader-'.(int)$post_id;
  ?>
  <section class="damc-reader" data-damc-reader data-reader-target="damc-article-<?php echo (int)$post_id; ?>" data-reader-language="<?php echo esc_attr($language); ?>" aria-labelledby="<?php echo esc_attr($id.'-title'); ?>" hidden>
    <div class="damc-reader-heading"><span class="damc-reader-icon" aria-hidden="true"><svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 13v-1a8 8 0 0 1 16 0v1M4 12v7h4v-7zm12 0v7h4v-7z"/></svg></span><div><span class="damc-reader-kicker"><?php echo $text('A TU RITMO','AT YOUR OWN PACE'); ?></span><h2 id="<?php echo esc_attr($id.'-title'); ?>"><?php echo $text('Escuchar artículo','Listen to this article'); ?></h2></div></div>
    <div class="damc-reader-actions"><button class="btn btn-primary" type="button" data-reader-play><span aria-hidden="true">▶</span><span data-reader-play-label><?php echo $text('Escuchar','Listen'); ?></span></button><button class="btn btn-secondary" type="button" data-reader-pause disabled><span aria-hidden="true">Ⅱ</span><?php echo $text('Pausar','Pause'); ?></button><button class="btn btn-secondary" type="button" data-reader-stop disabled><span aria-hidden="true">■</span><?php echo $text('Detener','Stop'); ?></button></div>
    <div class="damc-reader-settings">
      <label for="<?php echo esc_attr($id.'-lang'); ?>"><span><?php echo $text('Idioma de la voz','Voice language'); ?></span><select id="<?php echo esc_attr($id.'-lang'); ?>" data-reader-lang><option value="es" <?php selected($language,'es'); ?>>Español</option><option value="en" <?php selected($language,'en'); ?>>English</option></select></label>
      <label for="<?php echo esc_attr($id.'-voice'); ?>"><span><?php echo $text('Voz','Voice'); ?></span><select id="<?php echo esc_attr($id.'-voice'); ?>" data-reader-voice><option value=""><?php echo $text('Automática','Automatic'); ?></option></select></label>
      <label for="<?php echo esc_attr($id.'-rate'); ?>"><span><?php echo $text('Velocidad','Speed'); ?></span><select id="<?php echo esc_attr($id.'-rate'); ?>" data-reader-rate><?php foreach(array('0.75','1','1.25','1.5','1.75','2') as $rate): ?><option value="<?php echo esc_attr($rate); ?>" <?php selected($rate,'1'); ?>><?php echo esc_html($rate.'×'); ?></option><?php endforeach; ?></select></label>
    </div>
    <div class="damc-reader-progress"><progress data-reader-progress max="100" value="0" aria-label="<?php echo esc_attr($text('Progreso de lectura','Reading progress')); ?>"></progress><span data-reader-percent aria-hidden="true">0%</span></div>
    <p class="damc-reader-status" data-reader-status role="status" aria-live="polite" aria-atomic="true"><?php echo $text('Listo para escuchar.','Ready to listen.'); ?></p>
    <p class="damc-reader-help"><?php echo $text('Las voces dependen de tu navegador y dispositivo. El idioma cambia la pronunciación, sin traducir el texto.','Voices depend on your browser and device. Changing the language changes pronunciation; it does not translate the text.'); ?></p>
  </section>
  <?php
}

function damc_web_accent_bootstrap(){
  // Apply the saved palette before styles paint; no user data enters CSS.
  echo '<script>(function(){try{var p=localStorage.getItem("damc-accent"),a=["blue","emerald","violet","amber","rose"];if(a.indexOf(p)!==-1)document.documentElement.setAttribute("data-damc-accent",p);}catch(e){}})();</script>';
}
add_action('wp_head','damc_web_accent_bootstrap',1);

function damc_web_reading_preferences_assets(){
  $base=get_template_directory();$uri=get_template_directory_uri();
  wp_enqueue_style('damc-web-reading-preferences',$uri.'/assets/css/reading-preferences.css',array('damc-web-discovery'),filemtime($base.'/assets/css/reading-preferences.css'));
  wp_enqueue_script('damc-web-preferences',$uri.'/assets/js/preferences.js',array('damc-web-motion'),filemtime($base.'/assets/js/preferences.js'),true);
  if(is_singular('post')){
    wp_enqueue_script('damc-web-reading',$uri.'/assets/js/reading.js',array('damc-web-preferences'),filemtime($base.'/assets/js/reading.js'),true);
    wp_add_inline_script('damc-web-reading','window.damcReaderUI='.wp_json_encode(damc_web_reader_strings(damc_web_is_english_section())).';','before');
  }
}
add_action('wp_enqueue_scripts','damc_web_reading_preferences_assets',40);

function damc_web_render_accent_picker($english=null){
  static $printed=false;if($printed) return;$printed=true;
  if($english===null) $english=damc_web_is_english_section();
  $text=function($es,$en) use ($english){return $english?$en:$es;};
  $options=array('default'=>array('Original','Original','#c5323d'),'blue'=>array('Azul','Blue','#1d4ed8'),'emerald'=>array('Esmeralda','Emerald','#087443'),'violet'=>array('Violeta','Violet','#693bc4'),'amber'=>array('Dorado','Gold','#8a5500'),'rose'=>array('Rosa','Rose','#aa284f'));
  ?>
  <details class="damc-accent-picker" id="damc-color-preferences" data-damc-accent-picker hidden>
    <summary><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M12 3a9 9 0 1 0 0 18h1a2 2 0 0 0 0-4h-.5a1.5 1.5 0 0 1 0-3H16a5 5 0 0 0 5-5c0-3.3-4-6-9-6Z"/><circle cx="7" cy="10" r=".6"/><circle cx="11" cy="7" r=".6"/><circle cx="16" cy="8" r=".6"/></svg><?php echo $text('Colores','Colors'); ?></summary>
    <div class="damc-accent-panel"><button class="damc-accent-close" type="button" data-accent-close aria-label="<?php echo esc_attr($text('Cerrar colores','Close colors')); ?>">×</button><fieldset><legend><?php echo $text('Elige tu acento','Choose your accent'); ?></legend><p><?php echo $text('Personaliza botones, enlaces y detalles. Tu elección se guarda en este navegador.','Personalize buttons, links and details. Your choice is saved in this browser.'); ?></p><div class="damc-accent-options"><?php foreach($options as $value=>$option): ?><label class="damc-accent-option"><input type="radio" name="damc-accent-choice" value="<?php echo esc_attr($value); ?>" <?php checked($value,'default'); ?>><span><i style="--damc-swatch:<?php echo esc_attr($option[2]); ?>" aria-hidden="true"></i><?php echo esc_html($option[$english?1:0]); ?><b aria-hidden="true">✓</b></span></label><?php endforeach; ?></div></fieldset><?php if(function_exists('damc_web_pro_render_visual_controls'))damc_web_pro_render_visual_controls(); ?><button class="damc-accent-reset" type="button" data-accent-reset><?php echo $text('Restaurar el original','Restore original'); ?></button><p class="damc-accent-status" data-accent-status role="status" aria-live="polite" aria-atomic="true"></p></div>
  </details>
  <?php
}
add_action('wp_footer','damc_web_render_accent_picker',12);
