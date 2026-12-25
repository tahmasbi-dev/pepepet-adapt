<?php
/**
 * Central date formatting filter for WordPress date output on the front end.
 * Templates and core date blocks both go through pepepet_core_date().
 *
 * @package PepePetCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Check if a date format is a machine format (ISO, timestamp, etc.).
 * Machine formats must stay untouched: core blocks use them for datetime
 * attributes and block bindings.
 *
 * @param string $format PHP date format.
 * @return bool
 */
function pepepet_core_is_machine_date_format( $format ) {
	$format = (string) $format;
	if ( '' === $format ) {
		return false;
	}
	if ( in_array( $format, array( 'timestamp', 'mysql' ), true ) ) {
		return true;
	}
	// Timezone and ISO tokens never appear in a human Persian date format.
	return (bool) preg_match( '/[cUOTP]/', $format );
}

/**
 * Format post dates as Jalali dates with Persian digits on the front end.
 *
 * @param string      $the_date Formatted date.
 * @param string      $format   PHP date format.
 * @param WP_Post|int $post     Post.
 * @return string
 */
function pepepet_core_filter_the_date( $the_date, $format, $post ) {
	if ( is_admin() || pepepet_core_is_machine_date_format( $format ) ) {
		return $the_date;
	}
	$post = get_post( $post );
	if ( ! $post ) {
		return $the_date;
	}
	$timestamp = get_post_timestamp( $post );
	return false === $timestamp ? $the_date : pepepet_core_date( (int) $timestamp );
}
add_filter( 'get_the_date', 'pepepet_core_filter_the_date', 10, 3 );

/**
 * Same as above for modified dates.
 *
 * @param string      $the_date Formatted date.
 * @param string      $format   PHP date format.
 * @param WP_Post|int $post     Post.
 * @return string
 */
function pepepet_core_filter_modified_date( $the_date, $format, $post ) {
	if ( is_admin() || pepepet_core_is_machine_date_format( $format ) ) {
		return $the_date;
	}
	$post = get_post( $post );
	if ( ! $post ) {
		return $the_date;
	}
	$timestamp = get_post_timestamp( $post, 'modified' );
	return false === $timestamp ? $the_date : pepepet_core_date( (int) $timestamp );
}
add_filter( 'get_the_modified_date', 'pepepet_core_filter_modified_date', 10, 3 );

/**
 * The core/post-date block formats with wp_date() directly in WordPress 7.2,
 * so the get_the_date filter does not reach it. Replace the visible date text
 * with the Jalali date while keeping the machine datetime attribute intact.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 * @return string
 */
function pepepet_core_filter_post_date_block( $block_content, $block ) {
	if ( is_admin() || empty( $block_content ) ) {
		return $block_content;
	}
	if ( ! preg_match( '/<time[^>]*datetime="([^"]+)"[^>]*>/', $block_content, $match ) ) {
		return $block_content;
	}
	$timestamp = strtotime( $match[1] );
	if ( ! $timestamp ) {
		return $block_content;
	}
	$jalali = pepepet_core_date( (int) $timestamp );
	$count  = 0;
	$result = preg_replace_callback(
		'/(<time[^>]*>)(.*?)(<\/time>)/s',
		static function ( $parts ) use ( $jalali ) {
			return $parts[1] . esc_html( $jalali ) . $parts[3];
		},
		$block_content,
		1,
		$count
	);
	return $result ? $result : $block_content;
}
add_filter( 'render_block_core/post-date', 'pepepet_core_filter_post_date_block', 10, 2 );
