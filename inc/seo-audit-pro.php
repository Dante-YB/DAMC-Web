<?php
/** D.A.M.C Web 2.42.5 · Diagnóstico SEO complementario. No duplica etiquetas meta. */
if(!defined('ABSPATH'))exit;
function damc_245_seo_audit_page(){
  if(!current_user_can('manage_options'))wp_die('Sin autorización.',403);
  $ids=get_posts(array('post_type'=>array('post','page'),'post_status'=>'publish','posts_per_page'=>40,'orderby'=>'modified','order'=>'DESC','fields'=>'ids','no_found_rows'=>true,'update_post_term_cache'=>false));
  $total=0;$missing_desc=0;$missing_images=0;
  $rows=array();
  foreach($ids as $id){
    $id=(int)$id;
    $title=trim((string)get_post_meta($id,'_damc_seo_title',true));
    $desc=trim((string)get_post_meta($id,'_damc_seo_description',true));
    $noindex=get_post_meta($id,'_damc_seo_noindex',true)==='1';
    $thumbnail=has_post_thumbnail($id);
    $rows[]=array('id'=>$id,'title'=>$title?:get_the_title($id),'description'=>$desc,'thumbnail'=>$thumbnail,'noindex'=>$noindex,'kind'=>get_post_type($id));
    $total++;if(!$desc)$missing_desc++;if(!$thumbnail)$missing_images++;
  }
  $seo_active=function_exists('damc_web_seo_enabled')&&damc_web_seo_enabled();
  $external=function_exists('damc_web_external_seo_active')&&damc_web_external_seo_active();
  ?>
  <div class="wrap damc-suite"><div class="damc-suite-hero"><span>POSICIONAMIENTO · D.A.M.C WEB</span><h1>SEO Pro · Diagnóstico</h1><p>Revisa metadatos, imágenes para compartir e indexación. Conserva el SEO existente y evita publicar dos juegos de etiquetas si detecta otro plugin SEO.</p></div>
  <div class="damc-suite-metrics"><div><span>Contenido revisado</span><strong><?php echo esc_html($total); ?></strong></div><div><span>Sin descripción SEO propia</span><strong><?php echo esc_html($missing_desc); ?></strong></div><div><span>Sin imagen destacada</span><strong><?php echo esc_html($missing_images); ?></strong></div><div><span>Motor SEO del tema</span><strong><?php echo $seo_active?'Activo':($external?'Plugin SEO':'Pausado'); ?></strong></div></div>
  <section class="damc-suite-panel"><h2>Configuración e indexación</h2><p><?php if($external): ?>Se detectó un plugin SEO: el generador de etiquetas del tema permanece en pausa para evitar duplicaciones.<?php elseif($seo_active): ?>Las etiquetas de título, descripción, Open Graph, Twitter y JSON-LD continúan disponibles desde el SEO integrado.<?php else: ?>El SEO integrado está desactivado. Puedes gestionarlo desde su página de configuración.<?php endif; ?></p><div class="damc-245-links"><a class="button button-primary" href="<?php echo esc_url(admin_url('admin.php?page=damc-web-seo')); ?>">Configuración SEO</a><a class="button" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url(home_url('/wp-sitemap.xml')); ?>">Sitemap de WordPress</a><a class="button" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url(home_url('/robots.txt')); ?>">Robots.txt</a></div><p class="description">Faltar una descripción propia no significa que falte la descripción pública: el SEO del tema puede generar una automáticamente. Las imágenes también pueden usar la predeterminada configurada en SEO.</p></section>
  <section class="damc-suite-panel"><h2>Últimas 40 páginas y entradas publicadas</h2><div class="damc-245-table-wrap"><table class="widefat striped"><thead><tr><th>Página</th><th>Descripción personalizada</th><th>Imagen destacada</th><th>Indexación configurada</th><th>Editar</th></tr></thead><tbody><?php foreach($rows as $row): ?><tr><td><strong><?php echo esc_html($row['title']); ?></strong><br><small><?php echo esc_html($row['kind']); ?></small></td><td><?php echo $row['description']?'Configurada':'Generada automáticamente'; ?></td><td><?php echo $row['thumbnail']?'Sí':'No'; ?></td><td><?php echo $row['noindex']?'No indexar':'Normal'; ?></td><td><a class="button" href="<?php echo esc_url(get_edit_post_link($row['id'],'raw')); ?>">Editar SEO</a></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="5">No hay contenido publicado para revisar.</td></tr><?php endif; ?></tbody></table></div><p class="description">El estado de indexación es orientativo: buscadores externos deciden finalmente qué indexar.</p></section></div>
  <?php
}
