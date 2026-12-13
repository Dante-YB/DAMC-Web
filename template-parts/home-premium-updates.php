<?php
/** 2.42.9 · Novedades editoriales públicas, diseño destacado y tarjetas pequeñas. */
if (!defined('ABSPATH')) exit;
$damc_249_en = isset($damc_249_lang) && $damc_249_lang === 'en';
$damc_249_t = static function($es,$en)use($damc_249_en){return $damc_249_en?$en:$es;};
?>
<section class="section damc-updates damc-249-updates" id="novedades"><div class="container">
  <div class="section-head home-section-head damc-249-updates-heading" data-damc-animate="panel">
    <div><span class="home-section-kicker"><?php echo esc_html($damc_249_t('EN PRIMER PLANO','IN THE SPOTLIGHT')); ?></span><h2><?php echo esc_html(damc_246_text('news_title',$damc_249_en?'en':'es',$damc_249_t('Lo nuevo en D.A.M.C','The latest from D.A.M.C'))); ?></h2><p><?php echo esc_html(damc_246_text('news_intro',$damc_249_en?'en':'es',$damc_249_t('Anuncios importantes y contenido reciente del sitio.','Announcements in English and posts in their original language.'))); ?></p></div>
    <a class="damc-249-news-all" href="<?php echo esc_url(damc_web_discovery_url('news',$damc_249_en)); ?>"><?php echo esc_html($damc_249_t('Todas las novedades','All updates')); ?> <span aria-hidden="true">↗</span></a>
  </div>
  <?php damc_web_discovery_form('compact',$damc_249_en); ?>
  <?php damc_web_discovery_home_notices($damc_249_en); ?>
  <?php $damc_249_posts = new WP_Query(array('post_type'=>'post','post_status'=>'publish','has_password'=>false,'posts_per_page'=>4,'ignore_sticky_posts'=>true,'no_found_rows'=>true)); ?>
  <?php if ($damc_249_posts->have_posts()) : $damc_249_index=0; ?>
    <div class="damc-249-stories" aria-label="<?php echo esc_attr($damc_249_t('Publicaciones recientes','Recent posts')); ?>">
      <?php while ($damc_249_posts->have_posts()) : $damc_249_posts->the_post();
        $damc_249_lead=($damc_249_index===0);
        $damc_249_url=damc_web_article_url(get_the_ID(),$damc_249_en);
        $damc_249_title=get_the_title()?:$damc_249_t('Publicación','Post');
        $damc_249_categories=get_the_category();
        $damc_249_cat=(!empty($damc_249_categories)&&isset($damc_249_categories[0]->name))?$damc_249_categories[0]->name:$damc_249_t('ACTUALIDAD','LATEST');
      ?>
        <article class="damc-249-story <?php echo $damc_249_lead?'damc-249-story-lead':'damc-249-story-side'; ?>" data-damc-animate="panel">
          <div class="damc-249-story-media">
            <?php if (has_post_thumbnail()) : ?>
              <a tabindex="-1" aria-hidden="true" href="<?php echo esc_url($damc_249_url); ?>"><?php the_post_thumbnail($damc_249_lead?'large':'medium',array('loading'=>'lazy','alt'=>'','decoding'=>'async')); ?></a>
            <?php else : ?>
              <span class="damc-249-story-placeholder" aria-hidden="true"><b>D<span>.</span></b></span>
            <?php endif; ?>
          </div>
          <div class="damc-249-story-body">
            <div class="damc-249-story-meta"><span><?php echo esc_html($damc_249_lead?$damc_249_t('DESTACADO','FEATURED'):$damc_249_cat); ?></span><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time></div>
            <h3><a href="<?php echo esc_url($damc_249_url); ?>"><?php echo esc_html($damc_249_title); ?></a></h3>
            <?php if($damc_249_lead): ?><p><?php echo esc_html(wp_trim_words(get_the_excerpt(),27)); ?></p><?php endif; ?>
            <a class="damc-249-story-read" href="<?php echo esc_url($damc_249_url); ?>" aria-label="<?php echo esc_attr($damc_249_t('Leer: ','Read: ').$damc_249_title); ?>"><?php echo esc_html($damc_249_t('Leer publicación','Read story')); ?> <span aria-hidden="true">↗</span></a>
          </div>
        </article>
      <?php $damc_249_index++; endwhile; ?>
    </div>
  <?php else : ?>
    <div class="damc-updates-empty damc-249-updates-empty"><div><span class="home-section-kicker"><?php echo esc_html($damc_249_t('PRÓXIMAMENTE','COMING SOON')); ?></span><h3><?php echo esc_html($damc_249_t('Las próximas historias comienzan aquí','The next stories start here')); ?></h3><p><?php echo esc_html($damc_249_t('Pronto encontrarás nuevas publicaciones. Mientras tanto, explora las novedades y los proyectos.','New stories will appear here. Meanwhile, explore the latest news and projects.')); ?></p></div><a class="btn btn-secondary" href="<?php echo esc_url($damc_249_en?damc_web_en_url('news'):damc_web_page_url('novedades')); ?>"><?php echo esc_html($damc_249_t('Explorar novedades','Explore news')); ?> →</a></div>
  <?php endif; wp_reset_postdata(); ?>
</div></section>
