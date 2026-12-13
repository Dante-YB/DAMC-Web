<?php
if (!defined('ABSPATH')) exit;
$hz_posts = get_posts(array('post_type'=>'post','post_status'=>'publish','numberposts'=>4,'orderby'=>'date','order'=>'DESC','suppress_filters'=>false));
?>
<section class="hz-news" id="hz-actualidad" aria-labelledby="hz-news-title"><div class="container">
  <div class="hz-section-head"><div><span class="hz-section-eyebrow">EL PULSO DE D.A.M.C <span aria-hidden="true">/ 01</span></span><h2 id="hz-news-title">Lo último <em>de aquí.</em></h2><p>Historias, novedades y contenido para mantenerte al día.</p></div><a href="<?php echo esc_url(damc_web_discovery_url('news', false)); ?>" class="hz-section-link">Ver todas las novedades <span aria-hidden="true">↗</span></a></div>
  <div class="hz-news-grid">
    <?php if ($hz_posts): foreach($hz_posts as $hz_i=>$hz_post):
      $hz_thumb = get_the_post_thumbnail_url($hz_post, $hz_i===0?'large':'medium_large');
      $hz_summary = wp_trim_words(wp_strip_all_tags(has_excerpt($hz_post)?$hz_post->post_excerpt:$hz_post->post_content),19,'…');
    ?>
      <a class="hz-news-card<?php echo $hz_i===0?' hz-news-lead':''; ?>" href="<?php echo esc_url(get_permalink($hz_post)); ?>">
        <span class="hz-news-img<?php echo $hz_thumb?' hz-has-img':''; ?>"<?php if($hz_thumb): ?> style="background-image:url('<?php echo esc_url($hz_thumb); ?>')"<?php endif; ?>><span class="hz-news-monogram" aria-hidden="true">D.</span><span class="hz-news-ordinal" aria-hidden="true">0<?php echo (int)($hz_i+1); ?></span></span>
        <span class="hz-news-body"><small><?php echo esc_html(get_the_date('d M Y',$hz_post)); ?> <span aria-hidden="true">/</span> PUBLICACIÓN</small><strong><?php echo esc_html(get_the_title($hz_post)); ?></strong><span><?php echo esc_html($hz_summary); ?></span><b>Leer historia <span aria-hidden="true">↗</span></b></span>
      </a>
    <?php endforeach; else: ?>
      <a class="hz-news-card hz-news-lead" href="<?php echo esc_url(damc_web_page_url('gabinete-presidencial-2046')); ?>"><span class="hz-news-img hz-news-placeholder-tv"><span class="hz-news-monogram" aria-hidden="true">D.</span><span class="hz-news-ordinal" aria-hidden="true">01</span></span><span class="hz-news-body"><small>PROYECTO / 2046</small><strong>Gabinete Presidencial 2046</strong><span>Explora las propuestas y ministerios del proyecto.</span><b>Explorar canal <span aria-hidden="true">↗</span></b></span></a>
      <a class="hz-news-card" href="<?php echo esc_url(damc_web_page_url('comunidad')); ?>"><span class="hz-news-img hz-news-placeholder-community"><span class="hz-news-monogram" aria-hidden="true">✳</span></span><span class="hz-news-body"><small>COMUNIDAD / PERSONAS</small><strong>Un espacio para compartir</strong><span>Participa y descubre lo que comparte la comunidad.</span><b>Entrar <span aria-hidden="true">↗</span></b></span></a>
      <a class="hz-news-card" href="<?php echo esc_url(damc_web_page_url('encuestas')); ?>"><span class="hz-news-img hz-news-placeholder-polls"><span class="hz-news-monogram" aria-hidden="true">◉</span></span><span class="hz-news-body"><small>ENCUESTAS / OPINIÓN</small><strong>Tu voz tiene espacio</strong><span>Participa en las votaciones y conoce los resultados.</span><b>Participar <span aria-hidden="true">↗</span></b></span></a>
    <?php endif; ?>
  </div>
</div></section>
