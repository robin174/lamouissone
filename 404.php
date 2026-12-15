<?php get_header(); ?>

<div class="wrap">
	<?php get_template_part( 'templates/logo' ); ?>
	<div class="text-center flow">
		<h1 class="section-title"><?php esc_html_e( 'Page not found', 'lamouissone' ); ?></h1>
		<p><?php esc_html_e( 'Sorry, we couldn’t find the page you were looking for.', 'lamouissone' ); ?></p>
		<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the homepage', 'lamouissone' ); ?></a></p>
	</div>
</div>

<?php get_footer();
