<?php get_header(); ?>
<main id="main" class="basic-page"><div class="container narrow"><?php while ( have_posts() ) : the_post(); ?><h1><?php the_title(); ?></h1><div class="content-prose"><?php the_content(); ?></div><?php endwhile; ?></div></main>
<?php get_footer(); ?>

