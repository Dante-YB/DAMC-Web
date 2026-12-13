<?php
/** D.A.M.C Web 2.42.5 · Diagnóstico multimedia y WebP opcional para nuevas miniaturas. */
if(!defined('ABSPATH'))exit;
function damc_245_media_decoding($attrs,$attachment,$size){
  if(!isset($attrs['decoding']))$attrs['decoding']='async';
  // No se fuerza lazy loading: WordPress determina las imágenes prioritarias del primer pliegue.
  return $attrs;
}
add_filter('wp_get_attachment_image_attributes','damc_245_media_decoding',30,3);
function damc_245_media_output_format($formats){
  if(get_option('damc_245_webp_new',false) && function_exists('wp_image_editor_supports') && wp_image_editor_supports(array('mime_type'=>'image/webp'))){
    $formats['image/jpeg']='image/webp';
    $formats['image/png']='image/webp';
  }
  return $formats;
}
add_filter('image_editor_output_format','damc_245_media_output_format',20);
function damc_245_media_settings(){
  if(!current_user_can('manage_options'))wp_die('Sin autorización.',403);
  check_admin_referer('damc_245_media_options');
  update_option('damc_245_webp_new',!empty($_POST['new_webp'])?1:0,false);
  if(function_exists('damc_pro_activity_add'))damc_pro_activity_add('sitio','Ajustes de imágenes actualizados');
  wp_safe_redirect(add_query_arg(array('page'=>'damc-image-pro','saved'=>'1'),admin_url('admin.php')));exit;
}
add_action('admin_post_damc_245_media_settings','damc_245_media_settings');

function damc_245_media_page(){
  if(!current_user_can('manage_options'))wp_die('Sin autorización.',403);
  $supports=wp_image_editor_supports(array('mime_type'=>'image/webp'));
  $ids=get_posts(array('post_type'=>'attachment','post_mime_type'=>'image','post_status'=>'inherit','posts_per_page'=>70,'fields'=>'ids','orderby'=>'date','order'=>'DESC','no_found_rows'=>true,'update_post_term_cache'=>false));
  $rows=array();$large=0;$without_alt=0;
  foreach($ids as $id){
    $file=get_attached_file($id);
    $bytes=($file && is_readable($file))?(int)@filesize($file):0;
    $alt=trim((string)get_post_meta($id,'_wp_attachment_image_alt',true));
    $mime=get_post_mime_type($id);
    if($bytes>1024*1024)$large++;
    if($alt==='')$without_alt++;
    $rows[]=array('id'=>$id,'title'=>get_the_title($id),'bytes'=>$bytes,'alt'=>$alt,'mime'=>$mime);
  }
  usort($rows,function($a,$b){return $b['bytes']<=>$a['bytes'];});
  ?>
  <div class="wrap damc-suite"><div class="damc-suite-hero"><span>MULTIMEDIA · RENDIMIENTO</span><h1>Optimización de imágenes</h1><p>Analiza imágenes grandes, texto alternativo y la compatibilidad de WebP. Mantiene tus archivos originales y los tamaños responsivos generados por WordPress.</p></div>
  <?php if(isset($_GET['saved'])): ?><div class="notice notice-success"><p>Preferencias guardadas.</p></div><?php endif; ?>
  <div class="damc-suite-metrics"><div><span>Imágenes revisadas</span><strong><?php echo esc_html(count($rows)); ?></strong></div><div><span>Más de 1 MB</span><strong><?php echo esc_html($large); ?></strong></div><div><span>Sin texto ALT</span><strong><?php echo esc_html($without_alt); ?></strong></div><div><span>Soporte WebP</span><strong><?php echo $supports?'Disponible':'No disponible'; ?></strong></div></div>
  <div class="damc-suite-grid"><section class="damc-suite-panel"><h2>Miniaturas WebP al subir imágenes nuevas</h2><p>WordPress puede generar tamaños secundarios WebP en futuras subidas de JPG/PNG. Se conserva el archivo original y no se convierten los archivos existentes.</p><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="damc_245_media_settings"><?php wp_nonce_field('damc_245_media_options'); ?><label class="damc-suite-choice"><input name="new_webp" value="1" type="checkbox" <?php checked((bool)get_option('damc_245_webp_new',false)); ?> <?php disabled(!$supports); ?>> Generar miniaturas WebP en las próximas subidas (opcional)</label><p><button class="button button-primary" <?php disabled(!$supports); ?>>Guardar imágenes</button></p></form><p class="description">Apagado por defecto. Actívalo solo si comprobaste que tu hosting genera WebP correctamente. No altera la calidad de imágenes ya publicadas.</p></section><section class="damc-suite-panel"><h2>Mejoras de carga existentes</h2><p>Se conserva <code>srcset</code> y la carga diferida inteligente de WordPress. Las imágenes creadas con sus funciones incorporan <code>decoding="async"</code> cuando corresponde.</p><p><a class="button" href="<?php echo esc_url(admin_url('upload.php')); ?>">Abrir biblioteca multimedia</a> <a class="button" href="<?php echo esc_url(admin_url('upload.php?mode=grid')); ?>">Ver imágenes</a></p><p class="description">La auditoría revisa las 70 imágenes más recientes y muestra primero las más pesadas. La reducción efectiva depende del archivo y del hosting.</p></section></div>
  <section class="damc-suite-panel"><h2>Imágenes por tamaño</h2><div class="damc-245-table-wrap"><table class="widefat striped"><thead><tr><th>Imagen</th><th>Peso</th><th>Formato</th><th>Texto alternativo</th><th>Editar</th></tr></thead><tbody><?php if(!$rows): ?><tr><td colspan="5">Todavía no hay archivos de imagen.</td></tr><?php endif; ?><?php foreach(array_slice($rows,0,50) as $row): ?><tr><td><strong><?php echo esc_html($row['title']); ?></strong></td><td><?php echo $row['bytes']?esc_html(size_format($row['bytes'],1)):'No disponible'; ?><?php if($row['bytes']>1024*1024): ?> <span class="damc-suite-tag">Pesada</span><?php endif; ?></td><td><?php echo esc_html($row['mime']); ?></td><td><?php echo $row['alt']!==''?'Incluido':'Revisar ALT'; ?></td><td><a class="button" href="<?php echo esc_url(get_edit_post_link($row['id'],'raw')); ?>">Editar</a></td></tr><?php endforeach; ?></tbody></table></div></section></div>
  <?php
}
