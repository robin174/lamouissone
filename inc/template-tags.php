<?php
/**
 * Helpers used in templates.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Responsive <img> for an ACF image sub field, whatever its return format.
 */
function lamouissone_sub_field_image( string $field, string $size = 'large', array $attr = array() ): string {
	return wp_get_attachment_image( (int) get_sub_field( $field, false ), $size, false, $attr );
}

/**
 * URL of an image that ships with the theme.
 */
function lamouissone_image_uri( string $file ): string {
	return get_theme_file_uri( 'assets/images/' . $file );
}

/**
 * Decorative inline icon.
 */
function lamouissone_icon( string $name ): string {
	$paths = array(
		'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 8 9 6 9-6"/>',
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
		'compass'   => '<circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5z"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return '<svg class="icon" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[ $name ] . '</svg>';
}

/**
 * Vimeo or YouTube ID from either a bare ID or a pasted URL.
 */
function lamouissone_video_id( string $value ): string {
	$path = (string) wp_parse_url( trim( $value ), PHP_URL_PATH );
	parse_str( (string) wp_parse_url( trim( $value ), PHP_URL_QUERY ), $query );

	return (string) ( $query['v'] ?? basename( $path ) );
}
