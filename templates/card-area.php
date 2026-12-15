<article class="card card--area">
	<?php the_post_thumbnail( 'large', array( 'class' => 'card__image', 'sizes' => '(min-width: 40rem) 24rem, 92vw' ) ); ?>
	<h3 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
</article>
