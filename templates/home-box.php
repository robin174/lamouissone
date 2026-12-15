<?php $colour = sanitize_hex_color( (string) get_sub_field( 'box_bgcolor' ) ); ?>
<article class="home-box"<?php echo $colour ? ' style="--box-colour:' . esc_attr( $colour ) . '"' : ''; ?>>
	<?php echo lamouissone_sub_field_image( 'box_image', 'large', array( 'class' => 'home-box__image', 'sizes' => '(min-width: 64rem) 18rem, 46vw' ) ); ?>
	<div class="home-box__text">
		<p class="home-box__head"><?php the_sub_field( 'box_text_head' ); ?></p>
		<h2 class="home-box__title"><a href="<?php echo esc_url( (string) get_sub_field( 'box_link' ) ); ?>"><?php the_sub_field( 'box_text_main' ); ?></a></h2>
		<p class="home-box__cta"><?php the_sub_field( 'box_text_cta' ); ?></p>
	</div>
</article>
