<?php
/**
 * Single news post.
 */
get_header(); ?>

<div class="wrap">
	<?php get_template_part( 'templates/logo' ); ?>
	<div class="single-card">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'templates/card-news' );
		endwhile;
		?>
	</div>
</div>

<?php get_footer();
