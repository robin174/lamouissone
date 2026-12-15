<?php
/**
 * Flexible content: "Area Building Blocks - Additional".
 * Four list types, each a set of titled groups holding repeater items.
 */
if ( ! have_rows( 'add_area_c' ) ) {
	return;
}

$lists = array(
	'block_inspir' => array( 'icon' => 'lm-icon-bill-horse.png', 'groups' => 'u_bullet_inspir', 'title' => 'ut_insp_list', 'items' => 'u_bullet_insp' ),
	'block_plant'  => array( 'icon' => 'lm-icon-bill-basket.png', 'groups' => 'u_bullet_plant', 'title' => 'ut_pl_list', 'items' => 'u_bullet_pl' ),
	'block_read'   => array( 'icon' => 'lm-icon-bill-jugs.png', 'groups' => 'u_bullet_reading', 'title' => 'ut_read_list', 'items' => 'u_bullet_read' ),
	'block_sup'    => array( 'icon' => 'lm-icon-bill-lemons.png', 'groups' => 'u_bullet_supplier', 'title' => 'ut_sup_list', 'items' => 'u_bullet_sup' ),
);
?>
<div class="area-lists">
	<div class="wrap">
		<?php
		while ( have_rows( 'add_area_c' ) ) :
			the_row();
			$layout = get_row_layout();
			if ( ! isset( $lists[ $layout ] ) ) {
				continue;
			}
			$list = $lists[ $layout ];
			?>
			<section class="area-list">
				<div class="area-list__head">
					<h2><?php the_sub_field( 'u_title' ); ?></h2>
					<img src="<?php echo esc_url( lamouissone_image_uri( $list['icon'] ) ); ?>" alt="" loading="lazy">
				</div>
				<div>
					<?php while ( have_rows( $list['groups'] ) ) : the_row(); ?>
						<?php if ( get_sub_field( $list['title'] ) ) : ?>
							<h3><?php the_sub_field( $list['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( have_rows( $list['items'] ) ) : ?>
							<ul>
								<?php while ( have_rows( $list['items'] ) ) : the_row(); ?>
									<li><?php get_template_part( 'templates/area-list-item', null, array( 'layout' => $layout ) ); ?></li>
								<?php endwhile; ?>
							</ul>
						<?php endif; ?>
					<?php endwhile; ?>
				</div>
			</section>
		<?php endwhile; ?>
	</div>
</div>
