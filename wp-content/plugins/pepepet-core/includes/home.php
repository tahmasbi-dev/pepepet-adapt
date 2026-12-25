<?php
/**
 * Homepage listing selectors (featured spotlight and latest grid).
 *
 * @package PepePetCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * IDs of the latest published pets used by the featured section.
 *
 * @param int $limit Number of IDs.
 * @return int[]
 */
function pepepet_core_home_featured_ids( $limit = 5 ) {
	$query = new WP_Query(
		array(
			'post_type'           => 'pet',
			'post_status'         => array( 'publish' ),
			'posts_per_page'      => max( 1, (int) $limit ),
			'orderby'             => 'date',
			'order'               => 'DESC',
			'fields'              => 'ids',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	return array_map( 'intval', (array) $query->posts );
}

/**
 * Shared empty state for homepage listing sections.
 *
 * @param string $title     Title.
 * @param string $text      Supporting text.
 * @param string $url       Link URL.
 * @param string $label     Link label.
 * @return string
 */
function pepepet_core_home_empty_html( $title, $text, $url, $label ) {
	$out  = '<div class="pp-home-empty">';
	$out .= '<div class="pp-home-empty__icon">' . pepepet_core_icon( 'paw-print' ) . '</div>';
	$out .= '<h3 class="pp-home-empty__title">' . esc_html( $title ) . '</h3>';
	$out .= '<p class="pp-home-empty__text">' . esc_html( $text ) . '</p>';
	$out .= '<a class="pp-btn pp-btn--primary" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
	return $out . '</div>';
}

/**
 * Featured pets: one prominent listing plus up to four supporting cards.
 *
 * Uses the five latest published pets. Missing photos and metadata are handled by the card renderer.
 *
 * @return string
 */
function pepepet_core_home_featured_html() {
	$ids = pepepet_core_home_featured_ids( 5 );
	if ( empty( $ids ) ) {
		return pepepet_core_home_empty_html(
			'هنوز آگهی‌ای منتشر نشده است',
			'اگر برای حیوانی دنبال خانه‌ی امن هستید، اولین آگهی واگذاری را ثبت کنید.',
			home_url( '/submit-listing/' ),
			'ثبت آگهی واگذاری'
		);
	}

	$feature_id = array_shift( $ids );
	$out        = '<div class="pp-featured">';
	$out       .= pepepet_core_pet_card( $feature_id, 'feature' );
	if ( ! empty( $ids ) ) {
		$out .= '<div class="pp-featured__side">';
		foreach ( $ids as $id ) {
			$out .= pepepet_core_pet_card( $id, 'compact' );
		}
		$out .= '</div>';
	}
	return $out . '</div>';
}

/**
 * Latest pets grid, excluding pets already shown in the featured section where others exist.
 *
 * @return string
 */
function pepepet_core_home_latest_html() {
	$exclude = pepepet_core_home_featured_ids( 5 );
	$query   = new WP_Query(
		array(
			'post_type'           => 'pet',
			'post_status'         => array( 'publish' ),
			'posts_per_page'      => 4,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'post__not_in'        => $exclude,
		)
	);

	if ( ! $query->have_posts() ) {
		return pepepet_core_home_empty_html(
			'فعلاً آگهی تازه‌ای برای نمایش نیست',
			'همه‌ی آگهی‌های منتشرشده را در صفحه‌ی آگهی‌ها ببینید یا اولین آگهی واگذاری را ثبت کنید.',
			home_url( '/pets/' ),
			'مشاهده همه آگهی‌ها'
		);
	}

	$out = '<div class="pp-latest-grid">';
	foreach ( $query->posts as $pet_post ) {
		$out .= pepepet_core_pet_card( $pet_post, 'latest' );
	}
	return $out . '</div>';
}
