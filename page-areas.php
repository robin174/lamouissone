<?php
/*
Template Name: Page - Areas
*/
get_header();

$areas = new WP_Query( array(
	'post_type'      => 'area',
	'posts_per_page' => -1,
	'no_found_rows'  => true,
) );
?>

<div class="wrap">
	<?php get_template_part( 'templates/logo' ); ?>
	<h1 class="section-title">The Areas of La Mouissone</h1>
	<div class="card-grid">
		<?php
		while ( $areas->have_posts() ) :
			$areas->the_post();
			get_template_part( 'templates/card-area' );
		endwhile;
		wp_reset_postdata();
		?>
	</div>
</div>

<?php get_footer();
