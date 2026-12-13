<?php
/* Template Name: D.A.M.C · Sala de prensa / Press room */
if(!defined('ABSPATH'))exit;
$context=$GLOBALS['damc_press_context']??array('english'=>damc_web_is_english_section(),'requested'=>false,'release'=>false);
$english=(bool)$context['english'];$release=$context['release'];
$text=function($es,$en)use($english){return $english?$en:$es;};
get_header();
if(post_password_required()){
  echo '<section class="content-shell"><div class="container prose">'.get_the_password_form().'</div></section>';
  get_footer();return;
}
?>
<section class="page-hero damc-press-hero" data-damc-animate="panel"><div class="container">
  <span class="eyebrow">D.A.M.C WEB · <?php echo $text('INFORMACIÓN PARA MEDIOS','MEDIA INFORMATION'); ?></span>
  <h1 data-damc-animate="heading"><?php echo $text('Sala de prensa','Press room'); ?></h1>
  <p><?php echo $text('Comunicados, recursos y contacto para medios, en un solo lugar.','Press releases, resources and media contact, all in one place.'); ?></p>
  <div class="damc-press-hero-actions"><a class="btn btn-primary" href="<?php echo esc_url(damc_web_press_url($english).'#comunicados'); ?>"><?php echo $text('Ver comunicados','View press releases'); ?> <span aria-hidden="true">↗</span></a><a class="btn btn-secondary" href="<?php echo esc_url(damc_web_press_url($english).'#material'); ?>"><?php echo $text('Material para medios','Media assets'); ?></a></div>
</div></section>
<section class="content-shell damc-press-shell"><div class="container">
<?php if($context['requested'] && !$release): ?>
  <div class="damc-press-empty" role="status"><span aria-hidden="true">↗</span><div><h2><?php echo $text('Comunicado no disponible','Press release unavailable'); ?></h2><p><?php echo $text('No encontramos un comunicado público en este idioma. Explora los comunicados disponibles.','We could not find a public release in this language. Explore the available press releases.'); ?></p><a class="btn btn-primary" href="<?php echo esc_url(damc_web_press_url($english)); ?>"><?php echo $text('Volver a la sala de prensa','Back to the press room'); ?></a></div></div>
<?php elseif($release):
  $title=$english?(string)get_post_meta($release->ID,'_damc_press_en_title',true):get_the_title($release);
  $body=$english?(string)get_post_meta($release->ID,'_damc_press_en_body',true):$release->post_content;
?>
  <a class="damc-press-back" href="<?php echo esc_url(damc_web_press_url($english).'#comunicados'); ?>">← <?php echo $text('Todos los comunicados','All press releases'); ?></a>
  <article class="prose damc-press-release" lang="<?php echo $english?'en':'es'; ?>" data-damc-animate="panel"><header><span class="damc-press-kicker"><?php echo $text('COMUNICADO','PRESS RELEASE'); ?></span><h2><?php echo esc_html($title); ?></h2><time datetime="<?php echo esc_attr(get_the_date('c',$release)); ?>"><?php echo esc_html(get_the_date($english?'Y-m-d':'d/m/Y',$release)); ?></time></header><div class="damc-press-release-body"><?php echo wp_kses_post(wpautop($body)); ?></div>
    <?php $pdf=damc_web_press_attachment((int)get_post_meta($release->ID,'_damc_press_pdf_'.($english?'en':'es'),true),'application/pdf');if($pdf): ?><footer class="damc-press-release-footer"><a class="btn btn-secondary" href="<?php echo esc_url($pdf['url']); ?>" target="_blank" rel="noopener"><?php echo $text('Abrir PDF','Open PDF'); ?> <span aria-hidden="true">↗</span></a><span><?php echo esc_html($pdf['size']); ?></span></footer><?php endif; ?>
  </article>
<?php else:
  while(have_posts()):the_post();if(trim(get_the_content())!==''): ?><div class="prose damc-press-intro"><?php the_content(); ?></div><?php endif;endwhile;
  $releases=damc_web_press_query('release',$english,damc_web_discovery_page_number('comunicados_pagina'));
  $valid_releases=array_values(array_filter($releases->posts,function($item)use($english){return damc_web_press_public_release($item,$english);}));
?>
  <section id="comunicados" class="damc-press-section" aria-labelledby="damc-press-release-heading">
    <div class="damc-press-section-head"><div><span class="damc-press-kicker"><?php echo $text('VOCES DEL PROYECTO','FROM THE PROJECT'); ?></span><h2 id="damc-press-release-heading" data-damc-animate="heading"><?php echo $text('Comunicados','Press releases'); ?></h2></div><span><?php echo $text('Más recientes primero','Newest first'); ?></span></div>
    <?php if($valid_releases): ?><div class="damc-press-releases"><?php foreach($valid_releases as $item):
      if(!damc_web_press_public_release($item,$english))continue;
      $title=$english?(string)get_post_meta($item->ID,'_damc_press_en_title',true):get_the_title($item);
      $body=$english?(string)get_post_meta($item->ID,'_damc_press_en_body',true):($item->post_excerpt?:$item->post_content);
      $excerpt=wp_trim_words(wp_strip_all_tags(strip_shortcodes($body)),32);
    ?><article class="damc-press-card" data-damc-animate="panel"><div class="damc-press-card-meta"><span><?php echo $text('Comunicado','Press release'); ?></span><time datetime="<?php echo esc_attr(get_the_date('c',$item)); ?>"><?php echo esc_html(get_the_date($english?'Y-m-d':'d/m/Y',$item)); ?></time></div><h3><a href="<?php echo esc_url(damc_web_press_url($english,$item->ID)); ?>"><?php echo esc_html($title?:$text('Comunicado','Press release')); ?></a></h3><p><?php echo esc_html($excerpt); ?></p><a class="damc-press-read" href="<?php echo esc_url(damc_web_press_url($english,$item->ID)); ?>" aria-label="<?php echo esc_attr($text('Leer: ','Read: ').$title); ?>"><?php echo $text('Leer comunicado','Read release'); ?> <span aria-hidden="true">→</span></a></article><?php endforeach; ?></div><?php damc_web_press_pagination($releases,'comunicados_pagina',$english); ?>
    <?php else: ?><div class="damc-press-empty"><span aria-hidden="true">✦</span><div><h3><?php echo $text('Los próximos comunicados aparecerán aquí','Future releases will appear here'); ?></h3><p><?php echo $text('Todavía no hay comunicados públicos disponibles.','No public press releases are available yet.'); ?></p></div></div><?php endif; ?>
  </section>
  <?php $assets=damc_web_press_query('asset',$english,damc_web_discovery_page_number('material_pagina'));$valid_assets=array();
    foreach($assets->posts as $item){if($item->post_type!=='damc_press_asset'||$item->post_status!=='publish'||$item->post_password!=='')continue;$file=damc_web_press_attachment((int)get_post_meta($item->ID,'_damc_press_file',true));if($file)$valid_assets[]=array('post'=>$item,'file'=>$file);}
  ?>
  <section id="material" class="damc-press-section" aria-labelledby="damc-press-material-heading">
    <div class="damc-press-section-head"><div><span class="damc-press-kicker"><?php echo $text('RECURSOS','RESOURCES'); ?></span><h2 id="damc-press-material-heading" data-damc-animate="heading"><?php echo $text('Material para medios','Media assets'); ?></h2></div><span><?php echo $text('Archivos publicados por D.A.M.C','Files published by D.A.M.C'); ?></span></div>
    <?php if($valid_assets): ?><div class="damc-press-assets"><?php foreach($valid_assets as $entry):$item=$entry['post'];$file=$entry['file'];
      $title=$english?(string)get_post_meta($item->ID,'_damc_press_en_title',true):get_the_title($item);
      $body=$english?(string)get_post_meta($item->ID,'_damc_press_en_body',true):$item->post_content;
      $kind=(string)get_post_meta($item->ID,'_damc_press_kind',true);
      $names=array('photos'=>array('Fotografía','Photo'),'logos'=>array('Logo','Logo'),'documents'=>array('Documento','Document'),'videos'=>array('Video','Video'),'brand-kit'=>array('Kit de marca','Brand kit'));
      $category=isset($names[$kind])?$names[$kind][$english?1:0]:$text('Material','Media asset');
    ?><article class="damc-press-asset" data-damc-animate="panel"><div class="damc-press-asset-preview"><?php if(strpos($file['mime'],'image/')===0): ?><?php echo wp_get_attachment_image($file['id'],'medium_large',false,array('loading'=>'lazy','alt'=>'','sizes'=>'(max-width: 760px) 100vw, 360px')); ?><?php else: ?><svg viewBox="0 0 64 64" width="54" height="54" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M16 6h23l9 10v42H16z"/><path d="M38 6v12h10M23 30h18M23 38h18M23 46h12"/></svg><?php endif; ?></div><div class="damc-press-asset-copy"><span class="damc-press-kicker"><?php echo esc_html($category); ?></span><h3><?php echo esc_html($title?:$text('Material para medios','Media asset')); ?></h3><?php if(trim($body)!==''): ?><p><?php echo esc_html(wp_trim_words(wp_strip_all_tags($body),24)); ?></p><?php endif; ?><div class="damc-press-file-meta"><span><?php echo esc_html(strtoupper(pathinfo($file['filename'],PATHINFO_EXTENSION))); ?></span><?php if($file['size']): ?><span><?php echo esc_html($file['size']); ?></span><?php endif; ?></div><a class="damc-press-read" href="<?php echo esc_url($file['url']); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr($text('Abrir archivo: ','Open file: ').$title); ?>"><?php echo $text('Abrir archivo','Open file'); ?> <span aria-hidden="true">↗</span></a></div></article><?php endforeach; ?></div>
    <?php else: ?><div class="damc-press-empty"><span aria-hidden="true">↓</span><div><h3><?php echo $text('Material en preparación','Materials are being prepared'); ?></h3><p><?php echo $text('Aquí aparecerán fotografías, logos y documentos cuando se publiquen.','Photos, logos and documents will appear here once published.'); ?></p></div></div><?php endif; ?>
    <?php damc_web_press_pagination($assets,'material_pagina',$english); ?>
  </section>
<?php endif; ?>
<?php $settings=wp_parse_args(get_option('damc_press_settings',array()),array('name'=>'','email'=>'','usage_es'=>'','usage_en'=>''));$usage=$settings[$english?'usage_en':'usage_es']; ?>
<aside class="damc-press-contact" data-damc-animate="panel"><div><span class="damc-press-kicker"><?php echo $text('HABLEMOS','GET IN TOUCH'); ?></span><h2><?php echo $text('Contacto para medios','Media contact'); ?></h2><p><?php echo $text('Para consultas, entrevistas o información adicional, contacta con D.A.M.C.','For enquiries, interviews or additional information, contact D.A.M.C.'); ?></p><?php if($settings['name']!==''): ?><strong><?php echo esc_html($settings['name']); ?></strong><?php endif; ?><?php if(is_email($settings['email'])): ?><a class="damc-press-email" href="mailto:<?php echo esc_attr($settings['email']); ?>"><?php echo esc_html($settings['email']); ?></a><?php else: ?><a class="btn btn-secondary" href="<?php echo esc_url($english?damc_web_en_url('contact'):damc_web_page_url('contacto')); ?>"><?php echo $text('Abrir contacto','Open contact'); ?> <span aria-hidden="true">→</span></a><?php endif; ?></div><?php if($usage!==''): ?><div class="damc-press-usage"><h3><?php echo $text('Uso del material','Using the material'); ?></h3><p><?php echo nl2br(esc_html($usage)); ?></p></div><?php endif; ?></aside>
</div></section>
<?php get_footer(); ?>
