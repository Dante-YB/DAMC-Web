<?php
/** Tira editorial: solo publicaciones reales publicadas. Sin noticias inventadas. */
if (!defined('ABSPATH')) exit;
$damc_2410_featured_posts = get_posts(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>3,'has_password'=>false,'ignore_sticky_posts'=>true,'suppress_filters'=>false));
if (!empty($damc_2410_featured_posts)) :
?>
<section class="damc-2410-briefing" aria-label="<?php echo esc_attr($damc_2410_t('Últimas publicaciones','Latest posts')); ?>"><div class="container damc-2410-briefing-inner">
  <div class="damc-2410-briefing-head"><span><?php echo esc_html($damc_2410_t('ÚLTIMAS PUBLICACIONES','LATEST PUBLISHED')); ?></span><strong><?php echo esc_html($damc_2410_t('En la web','On the web')); ?></strong></div>
  <div class="damc-2410-briefing-posts">
  <?php foreach ($damc_2410_featured_posts as $damc_2410_post) : ?>
   <a href="<?php echo esc_url(damc_web_article_url($damc_2410_post->ID,$damc_2410_en)); ?>"><span><?php echo esc_html(get_the_date('d.m.Y',$damc_2410_post)); ?></span><strong><?php echo esc_html(get_the_title($damc_2410_post->ID)); ?></strong><span aria-hidden="true">↗</span></a>
  <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>
