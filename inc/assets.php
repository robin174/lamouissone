<?php
/**
 * Styles, scripts and icons.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Version an asset by its modified time, so browsers pick up changes.
 */
function lamouissone_asset_version( string $path ): string {
	return (string) filemtime( get_theme_file_path( $path ) );
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'lamouissone',
		get_theme_file_uri( 'assets/css/main.css' ),
		array(),
		lamouissone_asset_version( 'assets/css/main.css' )
	);

	wp_enqueue_script(
		'lamouissone',
		get_theme_file_uri( 'assets/js/main.js' ),
		array(),
		lamouissone_asset_version( 'assets/js/main.js' ),
		array( 'strategy' => 'defer' )
	);
} );

add_action( 'wp_head', function () {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_theme_file_uri( 'assets/fonts/montserrat.woff2' ) )
	);

	// Fallback icons, used until a Site Icon is set in the Customizer.
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" type="image/png" href="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/images/favicon.png' ) ) );
		printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/images/apple-icon-touch.png' ) ) );
	}
}, 1 );
