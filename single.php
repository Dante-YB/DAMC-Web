<?php get_header(); ?>
<?php while (have_posts()) : the_post();
  $damc_article_en=damc_web_is_english_section();
  $damc_article_text=function($es,$en) use ($damc_article_en){return $damc_article_en?$en:$es;};
  $damc_article_id=get_the_ID();
  $damc_article_language=damc_web_article_language($damc_article_id);
?>
<section class="page-hero damc-article-hero" data-damc-animate="panel"><div class="container">
  <a class="damc-article-back" href="<?php echo esc_url(damc_web_discovery_url('news',$damc_article_en)); ?>">← <?php echo $damc_article_text('Centro de novedades','News center'); ?></a>
  <span class="eyebrow">D.A.M.C WEB · <?php echo $damc_article_text('PUBLICACIÓN','POST'); ?></span>
  <h1 data-damc-animate="heading" data-damc-read-title lang="<?php echo esc_attr($damc_article_language); ?>"><?php the_title(); ?></h1>
  <div class="damc-article-meta"><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date($damc_article_en?'Y-m-d':'j/m/Y')); ?></time><?php if(!post_password_required()): ?><span aria-hidden="true">/</span><span><?php $damc_read_words=preg_split('/\s+/u',trim(wp_strip_all_tags(strip_shortcodes(get_the_content()))),-1,PREG_SPLIT_NO_EMPTY); $damc_read_minutes=max(1,(int)ceil(count($damc_read_words)/200)); echo esc_html($damc_read_minutes.$damc_article_text(' min de lectura aprox.',' min read approx.')); ?></span><?php endif; ?></div>
</div></section>
<section class="content-shell damc-article-shell"><div class="container">
  <?php if(has_post_thumbnail() && !post_password_required()): ?><div class="damc-article-cover"><?php the_post_thumbnail('large',array('loading'=>'eager')); ?></div><?php endif; ?>
  <?php damc_web_render_article_reader($damc_article_id); ?>
  <article id="damc-article-<?php echo (int)$damc_article_id; ?>" class="prose damc-article-body" lang="<?php echo esc_attr($damc_article_language); ?>"><?php the_content(); wp_link_pages(array('before'=>'<nav class="damc-page-links" aria-label="'.esc_attr($damc_article_text('Páginas de la publicación','Article pages')).'">','after'=>'</nav>')); ?></article>
  <nav class="damc-article-navigation" aria-label="<?php echo esc_attr($damc_article_text('Más publicaciones','More posts')); ?>">
    <?php $damc_previous=get_previous_post(); if($damc_previous instanceof WP_Post): ?><div><a href="<?php echo esc_url(damc_web_article_url($damc_previous,$damc_article_en)); ?>" rel="prev">← <?php echo esc_html(get_the_title($damc_previous)?:$damc_article_text('Anterior','Previous')); ?></a></div><?php endif; ?>
    <?php $damc_next=get_next_post(); if($damc_next instanceof WP_Post): ?><div><a href="<?php echo esc_url(damc_web_article_url($damc_next,$damc_article_en)); ?>" rel="next"><?php echo esc_html(get_the_title($damc_next)?:$damc_article_text('Siguiente','Next')); ?> →</a></div><?php endif; ?>
  </nav>
</div></section>
<?php endwhile; ?>
<?php get_footer(); ?>
