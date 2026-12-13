<?php
if (!defined('ABSPATH')) exit;
$damc_discovery_en=damc_web_is_english_section();
$damc_discovery_text=function($es,$en) use ($damc_discovery_en){return $damc_discovery_en?$en:$es;};
$damc_discovery_term=is_search()?get_search_query(false):'';
$damc_discovery_type=damc_web_discovery_type();
$damc_discovery_sections=in_array($damc_discovery_type,array('all','sections'),true)?damc_web_discovery_sections($damc_discovery_term,$damc_discovery_en):array();
$damc_discovery_current=max(1,(int)get_query_var('paged'));
$damc_discovery_results=$damc_discovery_query instanceof WP_Query && $damc_discovery_term!=='' && $damc_discovery_type!=='sections';
$damc_discovery_has_results=$damc_discovery_results && !empty($damc_discovery_query->posts);
$damc_discovery_tabs=$damc_discovery_en?array('all'=>'Everything','pages'=>'Pages','posts'=>'Posts','sections'=>'Sections'):array('all'=>'Todo','pages'=>'Páginas','posts'=>'Publicaciones','sections'=>'Secciones');
?>
<div class="damc-discovery" lang="<?php echo $damc_discovery_en?'en':'es'; ?>">
  <section class="damc-discovery-hero" aria-labelledby="damc-discovery-title">
    <div class="container damc-discovery-hero-inner">
      <div><span class="damc-discovery-kicker"><?php echo $damc_discovery_text('ENCUENTRA TU PRÓXIMO DESTINO','FIND YOUR NEXT DESTINATION'); ?></span><h1 id="damc-discovery-title" data-damc-animate="heading"><?php echo $damc_discovery_text('Buscador avanzado','Advanced search'); ?></h1><p><?php echo $damc_discovery_text('Todo lo que buscas, más cerca. Filtra el contenido y descubre las secciones de D.A.M.C Web.','Find what you need faster. Filter content and discover the sections of D.A.M.C Web.'); ?></p><a class="damc-discovery-hero-link" href="<?php echo esc_url(damc_web_discovery_url('news',$damc_discovery_en)); ?>"><?php echo $damc_discovery_text('Explorar las novedades','Explore the news center'); ?> <span aria-hidden="true">↗</span></a></div>
      <div class="damc-discovery-hero-mark" aria-hidden="true"><svg width="76" height="76" viewBox="0 0 80 80" fill="none"><circle cx="34" cy="34" r="22" stroke="currentColor" stroke-width="3"/><path d="m51 51 18 18M24 34h20M34 24v20" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg><span>D.A.M.C WEB</span><small>ES / EN</small></div>
    </div>
  </section>
  <div class="container damc-discovery-body">
    <?php damc_web_discovery_form('full',$damc_discovery_en); ?>
    <nav class="damc-discovery-tabs" aria-label="<?php echo esc_attr($damc_discovery_text('Filtrar resultados','Filter results')); ?>">
      <?php foreach($damc_discovery_tabs as $damc_discovery_value=>$damc_discovery_label): $damc_discovery_tab_url=$damc_discovery_term!==''?add_query_arg(array('s'=>$damc_discovery_term,'damc_lang'=>$damc_discovery_en?'en':'es','damc_type'=>$damc_discovery_value),home_url('/')):add_query_arg('damc_type',$damc_discovery_value,damc_web_discovery_url('search',$damc_discovery_en)); ?>
      <a href="<?php echo esc_url($damc_discovery_tab_url); ?>" <?php if($damc_discovery_value===$damc_discovery_type) echo 'aria-current="page"'; ?>><?php echo esc_html($damc_discovery_label); ?></a>
      <?php endforeach; ?>
    </nav>
    <?php if($damc_discovery_term!==''): ?><div class="damc-discovery-result-heading"><h2><?php echo esc_html($damc_discovery_text('Resultados para “','Results for “').$damc_discovery_term.'”'); ?></h2><a href="<?php echo esc_url(damc_web_discovery_url('search',$damc_discovery_en)); ?>"><?php echo $damc_discovery_text('Limpiar búsqueda','Clear search'); ?></a></div><?php endif; ?>

    <?php if($damc_discovery_sections && $damc_discovery_current===1): ?>
    <section class="damc-discovery-block" aria-labelledby="damc-section-results">
      <div class="damc-discovery-section-heading"><div><span class="damc-discovery-kicker"><?php echo $damc_discovery_text('ACCESOS DIRECTOS','QUICK LINKS'); ?></span><h2 id="damc-section-results" data-damc-animate="heading"><?php echo $damc_discovery_text('Secciones del sitio','Website sections'); ?></h2></div><span class="damc-discovery-count"><?php echo esc_html(count($damc_discovery_sections).' '.$damc_discovery_text('secciones','sections')); ?></span></div>
      <div class="damc-discovery-section-grid">
        <?php foreach($damc_discovery_sections as $damc_discovery_section): ?>
        <a class="damc-discovery-section-card" href="<?php echo esc_url($damc_discovery_section['url']); ?>" data-damc-animate="panel"><span class="damc-discovery-section-symbol" aria-hidden="true">↗</span><h3><?php echo esc_html($damc_discovery_section['title']); ?></h3><p><?php echo esc_html($damc_discovery_section['description']); ?></p></a>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>

    <?php if($damc_discovery_has_results): ?>
    <section class="damc-discovery-block" aria-labelledby="damc-content-results">
      <div class="damc-discovery-section-heading"><div><span class="damc-discovery-kicker"><?php echo $damc_discovery_text('CONTENIDO','CONTENT'); ?></span><h2 id="damc-content-results" data-damc-animate="heading"><?php echo esc_html($damc_discovery_type==='all'?$damc_discovery_text('Páginas y publicaciones','Pages and posts'):$damc_discovery_tabs[$damc_discovery_type]); ?></h2></div><span class="damc-discovery-count"><?php echo esc_html(number_format_i18n($damc_discovery_query->found_posts).' '.$damc_discovery_text('resultados','results')); ?></span></div>
      <p class="damc-discovery-hint"><?php echo $damc_discovery_text('Las publicaciones se muestran en su idioma original.','Posts are shown in their original language.'); ?></p>
      <div class="damc-discovery-result-grid">
        <?php foreach($damc_discovery_query->posts as $damc_discovery_post):
          if(!$damc_discovery_post instanceof WP_Post || !in_array($damc_discovery_post->post_type,array('post','page'),true) || $damc_discovery_post->post_status!=='publish' || $damc_discovery_post->post_password!=='') continue;
          if($damc_discovery_post->post_type==='page' && !damc_web_discovery_page_allowed($damc_discovery_post,$damc_discovery_en)) continue;
          $damc_discovery_title=get_the_title($damc_discovery_post)?:$damc_discovery_text('Sin título','Untitled');
          $damc_discovery_result_url=$damc_discovery_post->post_type==='post'?damc_web_article_url($damc_discovery_post,$damc_discovery_en):get_permalink($damc_discovery_post);
          $damc_discovery_excerpt=wp_trim_words(get_the_excerpt($damc_discovery_post),28);
          if($damc_discovery_excerpt==='') $damc_discovery_excerpt=$damc_discovery_text('Abre esta página para conocer su contenido y herramientas.','Open this page to explore its content and tools.');
        ?>
        <article class="damc-discovery-card damc-discovery-result" data-damc-animate="panel"><div class="damc-discovery-meta"><span><?php echo $damc_discovery_post->post_type==='page'?$damc_discovery_text('Página','Page'):$damc_discovery_text('Publicación','Post'); ?></span></div><h3><a href="<?php echo esc_url($damc_discovery_result_url); ?>"><?php echo esc_html($damc_discovery_title); ?></a></h3><p><?php echo esc_html($damc_discovery_excerpt); ?></p><a class="damc-discovery-read" href="<?php echo esc_url($damc_discovery_result_url); ?>" aria-label="<?php echo esc_attr($damc_discovery_text('Abrir: ','Open: ').$damc_discovery_title); ?>"><?php echo $damc_discovery_text('Abrir contenido','Open content'); ?> <span aria-hidden="true">→</span></a></article>
        <?php endforeach; ?>
      </div>
      <?php the_posts_pagination(array('mid_size'=>1,'screen_reader_text'=>$damc_discovery_text('Páginas de resultados','Result pages'),'prev_text'=>$damc_discovery_text('← Anterior','← Previous'),'next_text'=>$damc_discovery_text('Siguiente →','Next →'),'add_args'=>array('damc_type'=>$damc_discovery_type,'damc_lang'=>$damc_discovery_en?'en':'es'))); ?>
    </section>
    <?php elseif(!$damc_discovery_sections || ($damc_discovery_results && $damc_discovery_current>1)): ?>
    <div class="damc-discovery-empty" data-damc-animate="panel"><span aria-hidden="true">⌕</span><div><h2><?php echo $damc_discovery_term!==''?$damc_discovery_text('No encontramos resultados','No results found'):$damc_discovery_text('Escribe lo que quieres encontrar','Tell us what you are looking for'); ?></h2><p><?php echo $damc_discovery_text('Prueba con una palabra más corta, cambia el filtro o explora las secciones.','Try a shorter word, change the filter or explore the sections.'); ?></p><a class="btn btn-secondary" href="<?php echo esc_url(add_query_arg('damc_type','sections',damc_web_discovery_url('search',$damc_discovery_en))); ?>"><?php echo $damc_discovery_text('Explorar secciones','Explore sections'); ?></a></div></div>
    <?php elseif($damc_discovery_results && !$damc_discovery_has_results): ?><p class="damc-discovery-hint"><?php echo $damc_discovery_text('No hay páginas o publicaciones coincidentes. Puedes usar los accesos de arriba.','No matching pages or posts. Try the section links above.'); ?></p><?php endif; ?>
  </div>
</div>
