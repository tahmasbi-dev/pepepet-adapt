<?php
/**
 * Remove QA fixtures created by tools/seed-qa.php.
 * Run with: wp eval-file /tmp/remove-demo.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$types = array( 'pet', 'post', 'page' );
$query = new WP_Query(
	array(
		'post_type'      => $types,
		'post_status'    => 'any',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'meta_key'       => '_pepepet_demo', // phpcs:ignore
		'meta_value'     => '1', // phpcs:ignore
	)
);
$removed = 0;
foreach ( $query->posts as $post_id ) {
	if ( wp_delete_post( (int) $post_id, true ) ) {
		++$removed;
	}
}

// 'any' skips custom statuses such as pepepet_adopted; catch those explicitly.
$custom = get_posts(
	array(
		'post_type'      => $types,
		'post_status'    => array( 'pepepet_adopted', 'pepepet_rejected', 'pepepet_needs_info' ),
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'meta_key'       => '_pepepet_demo', // phpcs:ignore
		'meta_value'     => '1', // phpcs:ignore
	)
);
foreach ( $custom as $post_id ) {
	if ( wp_delete_post( (int) $post_id, true ) ) {
		++$removed;
	}
}

$media = get_posts(
	array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'meta_key'       => '_pepepet_demo_media', // phpcs:ignore
		'meta_value'     => '1', // phpcs:ignore
	)
);
foreach ( $media as $media_id ) {
	wp_delete_attachment( (int) $media_id, true );
}

delete_option( 'pepepet_qa_seeded' );
WP_CLI::success( 'Removed ' . $removed . ' demo posts and ' . count( $media ) . ' demo media items.' );
