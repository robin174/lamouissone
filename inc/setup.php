<?php
/**
 * Theme supports and menus.
 *
 * ACF field groups sync automatically to /acf-json when saved in the admin.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );

	// Same location name as the previous theme, so the menu assignment can carry over.
	register_nav_menus( array(
		'main-nav' => __( 'Main Menu', 'lamouissone' ),
	) );
} );

// Widest an embed in the content can be.
add_action( 'after_setup_theme', function () {
	$GLOBALS['content_width'] = 1040;
}, 0 );
