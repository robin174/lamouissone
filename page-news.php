<?php
/*
Template Name: Page - News
*/
get_header();

$news = new WP_Query( array(
	'post_type'      => 'post',
	'posts_per_page' => -1,
	'no_found_rows'  => true,
) );
?>

<div class="wrap">
	<?php get_template_part( 'templates/logo' ); ?>
	<h1 class="section-title"><?php the_title(); ?></h1>
	<div class="card-grid">
		<?php
		while ( $news->have_posts() ) :
			$news->the_post();
			get_template_part( 'templates/card-news' );
		endwhile;
		wp_reset_postdata();
		?>
	</div>
</div>

<?php get_footer();
