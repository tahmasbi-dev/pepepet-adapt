<?php
/**
 * Presentation helpers for the PepePet theme.
 *
 * @package PepePet
 */

defined( 'ABSPATH' ) || exit;

/**
 * Destination of the main PepePet shop, used for supplies handoff links.
 *
 * Override with the `pepepet_shop_url` filter or edit pattern links in the Site Editor.
 *
 * @return string
 */
function pepepet_shop_url() {
	return (string) apply_filters( 'pepepet_shop_url', 'https://pepepet.ir' );
}

/**
 * Return an icon SVG markup from the local Lucide set.
 *
 * @param string $name  Icon file name without extension.
 * @param string $class Extra CSS classes.
 * @param string $label Optional accessible label. When empty the icon is decorative.
 * @return string
 */
function pepepet_icon( $name, $class = '', $label = '' ) {
	$name = sanitize_file_name( $name );
	if ( ! preg_match( '/^[a-z0-9-]+$/', $name ) ) {
		return '';
	}
	$file = get_theme_file_path( 'assets/icons/' . $name . '.svg' );
	if ( ! file_exists( $file ) ) {
		return '';
	}
	$svg = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme asset.

	$svg = preg_replace( '/<!--.*?-->/s', '', $svg );
	$svg = preg_replace( '/\sclass="[^"]*"/', '', (string) $svg );
	$svg = preg_replace( '/\swidth="[^"]*"/', '', (string) $svg );
	$svg = preg_replace( '/\sheight="[^"]*"/', '', (string) $svg );

	$extra = trim( 'pepepet-icon ' . $class );
	if ( '' !== $label ) {
		$aria  = ' role="img" aria-label="' . esc_attr( $label ) . '"';
	} else {
		$aria  = ' aria-hidden="true" focusable="false"';
	}

	$svg = preg_replace(
		'/<svg\b/',
		'<svg class="' . esc_attr( $extra ) . '" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"' . $aria,
		(string) $svg,
		1
	);

	return (string) $svg;
}

/**
 * Echo an icon.
 *
 * @param string $name  Icon name.
 * @param string $class CSS classes.
 * @param string $label Accessible label.
 */
function pepepet_the_icon( $name, $class = '', $label = '' ) {
	echo pepepet_icon( $name, $class, $label ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup is built from validated local SVG files.
}

/**
 * Print the shop link with an external indicator.
 */
function pepepet_shop_link() {
	printf(
		'<a class="pp-shop-link" href="%1$s" rel="noopener">%2$s<span>%3$s</span></a>',
		esc_url( pepepet_shop_url() ),
		pepepet_icon( 'store' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		esc_html__( 'فروشگاه PepePet', 'pepepet' )
	);
}
