<?php
/**
 * Server-side archive filtering, sorting and pagination helpers.
 *
 * All filter state is URL-driven and applied to the main WordPress query,
 * so results work with or without JavaScript.
 *
 * @package PepePetCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read and validate active filters from the request.
 *
 * @return array{pet_type:string,pet_location:string,sex:string,age:string,q:string,sort:string}
 */
function pepepet_core_request_filters() {
	$filters = array(
		'pet_type'     => '',
		'pet_location' => '',
		'sex'          => '',
		'age'          => '',
		'q'            => '',
		'sort'         => 'newest',
	);

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only GET filters.
	if ( isset( $_GET['pet_type'] ) ) {
		$slug = sanitize_title( wp_unslash( $_GET['pet_type'] ) );
		if ( '' !== $slug && term_exists( $slug, 'pet_type' ) ) {
			$filters['pet_type'] = $slug;
		}
	}
	if ( isset( $_GET['pet_location'] ) ) {
		$slug = sanitize_title( wp_unslash( $_GET['pet_location'] ) );
		if ( '' !== $slug && term_exists( $slug, 'pet_location' ) ) {
			$filters['pet_location'] = $slug;
		}
	}
	if ( isset( $_GET['sex'] ) ) {
		$sex = sanitize_key( wp_unslash( $_GET['sex'] ) );
		if ( in_array( $sex, array( 'male', 'female' ), true ) ) {
			$filters['sex'] = $sex;
		}
	}
	if ( isset( $_GET['age'] ) ) {
		$age = sanitize_key( wp_unslash( $_GET['age'] ) );
		if ( isset( pepepet_core_age_ranges()[ $age ] ) ) {
			$filters['age'] = $age;
		}
	}
	if ( isset( $_GET['q'] ) ) {
		$filters['q'] = sanitize_text_field( wp_unslash( $_GET['q'] ) );
	}
	if ( isset( $_GET['sort'] ) && 'updated' === sanitize_key( wp_unslash( $_GET['sort'] ) ) ) {
		$filters['sort'] = 'updated';
	}
	// phpcs:enable WordPress.Security.NonceVerification.Recommended

	return $filters;
}

/**
 * Archive URL with a set of filters applied (or removed with an empty value).
 *
 * @param array<string,string|int> $changes Filter values to override. Empty string removes a filter.
 * @return string
 */
function pepepet_core_archive_url( $changes = array() ) {
	$archive = get_post_type_archive_link( 'pet' );
	if ( ! $archive ) {
		$archive = home_url( '/pets/' );
	}
	$filters = pepepet_core_request_filters();
	$paged   = 1;

	foreach ( $changes as $key => $value ) {
		if ( 'paged' === $key ) {
			$paged = max( 1, (int) $value );
			continue;
		}
		if ( array_key_exists( $key, $filters ) ) {
			$filters[ $key ] = '' === $value ? ( 'sort' === $key ? 'newest' : '' ) : (string) $value;
		}
	}

	$args = array();
	if ( '' !== $filters['pet_type'] ) {
		$args['pet_type'] = $filters['pet_type'];
	}
	if ( '' !== $filters['pet_location'] ) {
		$args['pet_location'] = $filters['pet_location'];
	}
	if ( '' !== $filters['sex'] ) {
		$args['sex'] = $filters['sex'];
	}
	if ( '' !== $filters['age'] ) {
		$args['age'] = $filters['age'];
	}
	if ( '' !== $filters['q'] ) {
		$args['q'] = $filters['q'];
	}
	if ( 'newest' !== $filters['sort'] ) {
		$args['sort'] = $filters['sort'];
	}
	if ( $paged > 1 ) {
		$args['paged'] = $paged;
	}

	return empty( $args ) ? $archive : add_query_arg( $args, $archive );
}

/**
 * Apply archive filters and sorting to the main pet archive query.
 *
 * @param WP_Query $query Query.
 */
function pepepet_core_pre_get_posts( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( ! $query->is_post_type_archive( 'pet' ) ) {
		return;
	}

	$filters = pepepet_core_request_filters();
	$query->set( 'posts_per_page', 12 );
	$query->set( 'ignore_sticky_posts', true );
	// Archive shows available listings only; adopted listings stay viewable at their own URL.
	$query->set( 'post_status', array( 'publish' ) );

	$tax_query = array();
	if ( '' !== $filters['pet_type'] ) {
		$tax_query[] = array(
			'taxonomy' => 'pet_type',
			'field'    => 'slug',
			'terms'    => $filters['pet_type'],
		);
	}
	if ( '' !== $filters['pet_location'] ) {
		$tax_query[] = array(
			'taxonomy'         => 'pet_location',
			'field'            => 'slug',
			'terms'            => $filters['pet_location'],
			'include_children' => true,
		);
	}
	if ( ! empty( $tax_query ) ) {
		$query->set( 'tax_query', $tax_query ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Required for archive filters.
	}

	$meta_query = array( 'relation' => 'AND' );
	if ( '' !== $filters['sex'] ) {
		$meta_query[] = array(
			'key'   => '_pepepet_sex',
			'value' => $filters['sex'],
		);
	}
	if ( '' !== $filters['age'] ) {
		$range        = pepepet_core_age_ranges()[ $filters['age'] ];
		$meta_query[] = array(
			'key'     => '_pepepet_age_months',
			'value'   => array( $range['min'], $range['max'] ),
			'compare' => 'BETWEEN',
			'type'    => 'NUMERIC',
		);
	}
	if ( count( $meta_query ) > 1 ) {
		$query->set( 'meta_query', $meta_query ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Required for archive filters.
	}

	if ( 'updated' === $filters['sort'] ) {
		$query->set( 'orderby', 'modified' );
		$query->set( 'order', 'DESC' );
	} else {
		$query->set( 'orderby', 'date' );
		$query->set( 'order', 'DESC' );
	}

	if ( '' !== $filters['q'] ) {
		// Custom search covers pet name, breed and story (see pepepet_core_search_where).
		$query->set( 'pepepet_q', $filters['q'] );
	}
}
add_action( 'pre_get_posts', 'pepepet_core_pre_get_posts' );

/**
 * Search pet listings by name, breed (meta) and story text.
 *
 * @param string   $search Search SQL clause.
 * @param WP_Query $query  Query.
 * @return string
 */
function pepepet_core_search_where( $search, $query ) {
	$term = $query->get( 'pepepet_q' );
	if ( '' === $term || null === $term || is_admin() ) {
		return $search;
	}
	global $wpdb;
	$like = '%' . $wpdb->esc_like( (string) $term ) . '%';
	return $wpdb->prepare(
		" AND ( ({$wpdb->posts}.post_title LIKE %s) OR ({$wpdb->posts}.post_content LIKE %s) OR EXISTS (SELECT 1 FROM {$wpdb->postmeta} pp_breed WHERE pp_breed.post_id = {$wpdb->posts}.ID AND pp_breed.meta_key = '_pepepet_breed' AND pp_breed.meta_value LIKE %s) ) ",
		$like,
		$like,
		$like
	);
}
add_filter( 'posts_search', 'pepepet_core_search_where', 10, 2 );

/**
 * Query helper for pet listings.
 *
 * @param array<string,mixed> $args WP_Query args.
 * @return WP_Query
 */
function pepepet_core_query_pets( $args = array() ) {
	$defaults = array(
		'post_type'           => 'pet',
		'post_status'         => array( 'publish' ),
		'posts_per_page'      => 4,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	return new WP_Query( array_merge( $defaults, $args ) );
}

/**
 * Active filter chips with removal URLs.
 *
 * @return array<int,array{label:string,remove:string}>
 */
function pepepet_core_active_filter_chips() {
	$filters = pepepet_core_request_filters();
	$chips   = array();

	if ( '' !== $filters['pet_type'] ) {
		$term = get_term_by( 'slug', $filters['pet_type'], 'pet_type' );
		if ( $term ) {
			$chips[] = array(
				'label'  => 'نوع حیوان: ' . $term->name,
				'remove' => pepepet_core_archive_url( array( 'pet_type' => '' ) ),
			);
		}
	}
	if ( '' !== $filters['pet_location'] ) {
		$term = get_term_by( 'slug', $filters['pet_location'], 'pet_location' );
		if ( $term ) {
			$chips[] = array(
				'label'  => 'موقعیت: ' . $term->name,
				'remove' => pepepet_core_archive_url( array( 'pet_location' => '' ) ),
			);
		}
	}
	if ( '' !== $filters['sex'] ) {
		$labels  = pepepet_core_sex_labels();
		$chips[] = array(
			'label'  => 'جنسیت: ' . $labels[ $filters['sex'] ],
			'remove' => pepepet_core_archive_url( array( 'sex' => '' ) ),
		);
	}
	if ( '' !== $filters['age'] ) {
		$ranges  = pepepet_core_age_ranges();
		$chips[] = array(
			'label'  => 'سن: ' . $ranges[ $filters['age'] ]['label'],
			'remove' => pepepet_core_archive_url( array( 'age' => '' ) ),
		);
	}
	if ( '' !== $filters['q'] ) {
		$chips[] = array(
			'label'  => 'جست‌وجو: ' . $filters['q'],
			'remove' => pepepet_core_archive_url( array( 'q' => '' ) ),
		);
	}
	return $chips;
}

/**
 * Accessible pagination markup (manual, so numbers use Persian digits and RTL arrows).
 *
 * @param WP_Query $query Query with max_num_pages.
 * @return string
 */
function pepepet_core_pagination( $query ) {
	$total   = (int) $query->max_num_pages;
	$current = max( 1, (int) $query->get( 'paged' ), (int) get_query_var( 'paged' ) );
	if ( $total < 2 ) {
		return '';
	}
	$current = min( $current, $total );

	$out  = '<nav class="pp-pagination" aria-label="صفحه‌بندی آگهی‌ها"><ul class="pp-pagination__list">';
	if ( $current > 1 ) {
		$out .= '<li><a class="pp-page-link" href="' . esc_url( pepepet_core_archive_url( array( 'paged' => $current - 1 ) ) ) . '" rel="prev">' . pepepet_core_icon( 'chevron-right' ) . '<span>قبلی</span></a></li>';
	}

	$start = max( 1, $current - 2 );
	$end   = min( $total, $current + 2 );
	if ( $start > 1 ) {
		$out .= '<li><a class="pp-page-num" href="' . esc_url( pepepet_core_archive_url( array( 'paged' => 1 ) ) ) . '" aria-label="صفحه ۱">' . esc_html( pepepet_core_fa_digits( 1 ) ) . '</a></li>';
		if ( $start > 2 ) {
			$out .= '<li class="pp-page-gap" aria-hidden="true">…</li>';
		}
	}
	for ( $page = $start; $page <= $end; $page++ ) {
		if ( $page === $current ) {
			$out .= '<li><span class="pp-page-num is-current" aria-current="page">' . esc_html( pepepet_core_fa_digits( $page ) ) . '</span></li>';
		} else {
			/* translators: %s: page number */
			$label = sprintf( __( 'صفحه %s', 'pepepet-core' ), pepepet_core_fa_digits( $page ) );
			$out  .= '<li><a class="pp-page-num" href="' . esc_url( pepepet_core_archive_url( array( 'paged' => $page ) ) ) . '" aria-label="' . esc_attr( $label ) . '">' . esc_html( pepepet_core_fa_digits( $page ) ) . '</a></li>';
		}
	}
	if ( $end < $total ) {
		if ( $end < $total - 1 ) {
			$out .= '<li class="pp-page-gap" aria-hidden="true">…</li>';
		}
		$out .= '<li><a class="pp-page-num" href="' . esc_url( pepepet_core_archive_url( array( 'paged' => $total ) ) ) . '" aria-label="' . esc_attr( 'صفحه ' . pepepet_core_fa_digits( $total ) ) . '">' . esc_html( pepepet_core_fa_digits( $total ) ) . '</a></li>';
	}
	if ( $current < $total ) {
		$out .= '<li><a class="pp-page-link" href="' . esc_url( pepepet_core_archive_url( array( 'paged' => $current + 1 ) ) ) . '" rel="next"><span>بعدی</span>' . pepepet_core_icon( 'chevron-left' ) . '</a></li>';
	}
	$out .= '</ul></nav>';
	return $out;
}
