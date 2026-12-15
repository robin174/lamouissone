<?php
/**
 * Flexible content: "Page Building Blocks - Main".
 * Field output allows HTML, as the content is entered with markup.
 */
while ( have_rows( 'new_page_content' ) ) :
	the_row();

	switch ( get_row_layout() ) :

		case 'block_subheading_h2':
			?>
			<h2 class="subheading"><?php the_sub_field( 'unit_subheading_h2' ); ?></h2>
			<?php
			break;

		case 'block_subheading_h3':
			?>
			<h3><?php the_sub_field( 'unit_subheading_h3' ); ?></h3>
			<?php
			break;

		case 'block_introduction':
			?>
			<p class="intro"><?php the_sub_field( 'unit_introduction' ); ?></p>
			<?php
			break;

		case 'block_paragraph':
			?>
			<div class="flow"><?php the_sub_field( 'unit_paragraph' ); ?></div>
			<?php
			break;

		case 'block_image':
			?>
			<figure class="figure wide">
				<?php echo lamouissone_sub_field_image( 'unit_image', 'full', array( 'sizes' => '(min-width: 70rem) 65rem, 92vw' ) ); ?>
				<?php if ( get_sub_field( 'unit_image_caption' ) ) : ?>
					<figcaption><?php the_sub_field( 'unit_image_caption' ); ?></figcaption>
				<?php endif; ?>
			</figure>
			<?php
			break;

		case 'block_box_ii':
		case 'block_box_iii':
			$columns = 'block_box_ii' === get_row_layout() ? 2 : 3;
			?>
			<div class="figure-grid figure-grid--<?php echo (int) $columns; ?> wide">
				<?php while ( have_rows( 'unit_box' ) ) : the_row(); ?>
					<figure class="figure">
						<?php echo lamouissone_sub_field_image( 'item_image', 'large', array( 'sizes' => '(min-width: 40rem) ' . ( 2 === $columns ? '32rem' : '21rem' ) . ', 92vw' ) ); ?>
						<?php if ( get_sub_field( 'item_caption' ) ) : ?>
							<figcaption><?php the_sub_field( 'item_caption' ); ?></figcaption>
						<?php endif; ?>
					</figure>
				<?php endwhile; ?>
			</div>
			<?php
			break;

		case 'block_page_break_new':
			$separators = array(
				'separator01' => 'hr-separator-01.png',
				'separator02' => 'hr-separator-02.png',
				'separator03' => 'hr-separator-03.png',
			);
			$separator  = $separators[ get_sub_field( 'unit_separator' ) ] ?? '';
			if ( $separator ) :
				?>
				<img class="separator" src="<?php echo esc_url( lamouissone_image_uri( $separator ) ); ?>" alt="" loading="lazy">
				<?php
			endif;
			break;

		case 'block_footnote':
			?>
			<p class="note"><?php the_sub_field( 'unit_note' ); ?></p>
			<?php
			break;

		case 'block_video':
			$is_vimeo = 'vimeo' === get_sub_field( 'unit_site' );
			$video_id = lamouissone_video_id( (string) get_sub_field( $is_vimeo ? 'unit_vimeo_link' : 'unit_youtube_link' ) );
			if ( $video_id ) :
				$video_url = ( $is_vimeo ? 'https://player.vimeo.com/video/' : 'https://www.youtube-nocookie.com/embed/' ) . rawurlencode( $video_id );
				?>
				<iframe class="video" src="<?php echo esc_url( $video_url ); ?>" title="<?php echo esc_attr( get_the_title() ); ?> &ndash; video" loading="lazy" allow="fullscreen; picture-in-picture" allowfullscreen></iframe>
				<?php
			endif;
			break;

		case 'block_template_part':
			// The editor types the file name of a template in /templates.
			$part = basename( (string) get_sub_field( 'unit_template_name' ) );
			if ( $part ) {
				get_template_part( 'templates/' . $part );
			}
			break;

		case 'block_bullet_list':
			?>
			<div class="flow">
				<?php if ( get_sub_field( 'unit_introduction_para' ) ) : ?>
					<p><?php the_sub_field( 'unit_introduction_para' ); ?></p>
				<?php endif; ?>
				<?php if ( have_rows( 'unit_bullet_point' ) ) : ?>
					<ul>
						<?php while ( have_rows( 'unit_bullet_point' ) ) : the_row(); ?>
							<li><?php the_sub_field( 'item_list' ); ?></li>
						<?php endwhile; ?>
					</ul>
				<?php endif; ?>
				<?php if ( get_sub_field( 'unit_conclusion_para' ) ) : ?>
					<p><?php the_sub_field( 'unit_conclusion_para' ); ?></p>
				<?php endif; ?>
			</div>
			<?php
			break;

		case 'block_contact_us':
			?>
			<section class="panel panel--contact">
				<img src="<?php echo esc_url( lamouissone_image_uri( 'lm-icon-bill-lemons-tree.png' ) ); ?>" alt="" loading="lazy">
				<div class="flow">
					<h3><?php the_sub_field( 'unit_contact_title' ); ?></h3>
					<div><?php the_sub_field( 'unit_contact_text' ); ?></div>
				</div>
			</section>
			<?php
			break;

	endswitch;
endwhile;
