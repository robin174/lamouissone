<?php
/**
 * Header image, building blocks and, for areas, the additional lists.
 * Shared by pages, areas, olives and services.
 */
get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'templates/page-header' );
	?>
	<div class="wrap blocks">
		<?php get_template_part( 'templates/building-blocks' ); ?>

		<?php if ( is_page( 'privacy-policy' ) ) : ?>
			<p class="note"><?php printf( esc_html__( 'This page was last updated: %s', 'lamouissone' ), esc_html( get_the_modified_date() ) ); ?></p>
		<?php endif; ?>
	</div>
	<?php
	if ( 'area' === get_post_type() ) {
		get_template_part( 'templates/area-lists' );
	}
endwhile;

get_footer();
