<?php
/*
Template Name: Page - Home
*/
get_header(); ?>

<div class="wrap wrap--page">
	<?php get_template_part( 'templates/logo' ); ?>

	<?php if ( get_field( 'unit_homepage_strapline' ) ) : ?>
		<h1 class="strapline"><?php the_field( 'unit_homepage_strapline' ); ?></h1>
	<?php endif; ?>

	<?php if ( get_field( 'unit_homepage_advert' ) ) : ?>
		<a class="advert" href="<?php echo esc_url( get_field( 'unit_homepage_advert_link' ) ); ?>">
			<?php echo wp_get_attachment_image( (int) get_field( 'unit_homepage_advert_image', false, false ), 'full', false, array( 'alt' => __( 'Latest from La Mouissone', 'lamouissone' ) ) ); ?>
		</a>
	<?php endif; ?>

	<div class="home-boxes">
		<?php
		foreach ( array( 'two_boxes_row01', 'two_boxes_row02' ) as $row ) :
			while ( have_rows( $row ) ) :
				the_row();
				get_template_part( 'templates/home-box' );
			endwhile;
		endforeach;
		?>
	</div>

	<?php
	$areas      = new WP_Query( array(
		'post_type'      => 'area',
		'posts_per_page' => 3,
		'no_found_rows'  => true,
	) );
	$areas_page = get_page_by_path( 'areas' );

	if ( $areas->have_posts() ) :
		?>
		<section>
			<h2 class="section-title"><?php the_field( 'unit_areas_title' ); ?></h2>
			<div class="card-grid">
				<?php
				while ( $areas->have_posts() ) :
					$areas->the_post();
					get_template_part( 'templates/card-area' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php if ( $areas_page ) : ?>
				<p class="see-all"><a href="<?php echo esc_url( get_permalink( $areas_page ) ); ?>"><?php esc_html_e( 'See all areas', 'lamouissone' ); ?></a></p>
			<?php endif; ?>
		</section>
	<?php endif; ?>
</div>

<?php get_footer();
