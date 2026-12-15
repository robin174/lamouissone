<?php
/**
 * Google Analytics 4 and Search Console verification.
 */

defined( 'ABSPATH' ) || exit;

const LAMOUISSONE_GA_ID = 'G-YK81TK1EQC';

add_action( 'wp_head', function () {
	echo '<meta name="google-site-verification" content="wjiQ-YgykYrmIngk7X8pIRYb8b30X25A1qGtmou-kLA">' . "\n";

	// Local and staging visits stay out of the live stats.
	if ( 'production' !== wp_get_environment_type() ) {
		return;
	}
	?>
	<script async src="<?php echo esc_url( 'https://www.googletagmanager.com/gtag/js?id=' . LAMOUISSONE_GA_ID ); ?>"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', '<?php echo esc_js( LAMOUISSONE_GA_ID ); ?>');
	</script>
	<?php
} );
