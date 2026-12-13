<?php get_header(); ?>
<section class="page-hero" data-damc-animate="panel"><div class="container"><span class="eyebrow">Página</span><h1 data-damc-animate="heading"><?php the_title(); ?></h1></div></section>
<section class="content-shell"><div class="container"><article class="prose"><?php while(have_posts()):the_post(); the_content(); endwhile; ?></article></div></section>
<?php get_footer(); ?>
