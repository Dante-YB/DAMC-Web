<?php get_header(); ?>
<section class="page-hero" data-damc-animate="panel"><div class="container"><span class="eyebrow">D.A.M.C Web</span><h1 data-damc-animate="heading"><?php echo is_home()?'Publicaciones':esc_html(get_the_archive_title()); ?></h1></div></section>
<section class="content-shell"><div class="container"><div class="grid"><?php if(have_posts()):while(have_posts()):the_post(); ?><article class="card" data-damc-animate="panel"><h2 data-damc-animate="heading"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php echo esc_html(wp_trim_words(get_the_excerpt(),24)); ?></p></article><?php endwhile;else:?><div class="prose"><p>No hay contenido disponible.</p></div><?php endif; ?></div></div></section>
<?php get_footer(); ?>
