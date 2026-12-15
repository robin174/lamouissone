<?php $image = wp_get_attachment_image( (int) get_field( 'unit_header_image', false, false ), 'full', false, array(
	'class'         => 'page-header__image',
	'sizes'         => '100vw',
	'alt'           => '',
	'loading'       => 'eager',
	'fetchpriority' => 'high',
) ); ?>
<header class="page-header<?php echo $image ? '' : ' page-header--plain'; ?>">
	<?php echo $image; ?>
	<h1 class="page-header__title"><?php the_title(); ?></h1>
</header>
