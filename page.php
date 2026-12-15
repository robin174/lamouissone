<?php
/**
 * Default page: title and editor content.
 */
get_header(); ?>

<div class="wrap">
	<?php while ( have_posts() ) : the_post(); ?>
		<article class="entry flow">
			<h1><?php the_title(); ?></h1>
			<?php the_content(); ?>
			<?php wp_link_pages(); ?>
		</article>
	<?php endwhile; ?>
</div>

<?php get_footer();
