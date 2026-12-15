<?php
/**
 * One item in an area list. Expects $args['layout'].
 */
switch ( $args['layout'] ) :

	case 'block_inspir':
		the_sub_field( 'item_inspiration' );
		break;

	case 'block_plant':
		if ( get_sub_field( 'item_plant_latin' ) ) :
			?>
			<strong><i lang="la"><?php the_sub_field( 'item_plant_latin' ); ?></i></strong>
			<?php
		endif;
		the_sub_field( 'item_plant_eng' );
		break;

	case 'block_read':
		?>
		<strong><?php the_sub_field( 'item_title' ); ?></strong><?php
		if ( get_sub_field( 'item_author' ) ) :
			?>, <?php the_sub_field( 'item_author' );
		endif;
		if ( get_sub_field( 'item_isbn' ) ) :
			?><br><?php the_sub_field( 'item_isbn' );
		endif;
		break;

	case 'block_sup':
		?>
		<strong><?php the_sub_field( 'item_name' ); ?></strong><?php
		if ( get_sub_field( 'item_location' ) ) :
			?>: <?php the_sub_field( 'item_location' );
		endif;
		if ( get_sub_field( 'item_url_clean' ) ) :
			?><br><a href="<?php echo esc_url( get_sub_field( 'item_url_full' ) ); ?>"><?php the_sub_field( 'item_url_clean' ); ?></a><?php
		endif;
		break;

endswitch;
