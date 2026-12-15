<?php
/**
 * News card. Posts in the "year" category show only their illustrated year marker.
 */
if ( in_category( array( 'year', 'annee' ) ) ) :
	?>
	<div class="card card--year">
		<?php echo wp_get_attachment_image( (int) get_field( 'year_marker', false, false ), 'large', false, array( 'alt' => get_the_title() ) ); ?>
	</div>
	<?php
	return;
endif;

$heading = is_singular() && ! is_page() ? 'h1' : 'h2';
?>
<article class="card card--news">
	<?php the_post_thumbnail( 'large', array( 'class' => 'card__image', 'sizes' => '(min-width: 40rem) 24rem, 92vw' ) ); ?>
	<div class="card__body flow">
		<time class="card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'F Y' ) ); ?></time>
		<<?php echo $heading; ?> class="card__heading"><?php the_title(); ?></<?php echo $heading; ?>>
		<?php the_field( 'post_description' ); ?>
	</div>
</article>
