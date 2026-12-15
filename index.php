<?php
/**
 * Archives, search results and anything without a more specific template.
 */
get_header(); ?>

<div class="wrap">
	<?php get_template_part( 'templates/logo' ); ?>

	<?php if ( is_search() ) : ?>
		<h1 class="section-title"><?php printf( esc_html__( 'Search: %s', 'lamouissone' ), esc_html( get_search_query() ) ); ?></h1>
	<?php elseif ( is_archive() ) : ?>
		<h1 class="section-title"><?php the_archive_title(); ?></h1>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<div class="card-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'templates/card', 'post' === get_post_type() ? 'news' : 'area' );
			endwhile;
			?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p class="text-center"><?php esc_html_e( 'Sorry, nothing was found.', 'lamouissone' ); ?></p>
	<?php endif; ?>
</div>

<?php get_footer();
