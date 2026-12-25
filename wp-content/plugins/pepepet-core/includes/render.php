<?php
/**
 * Markup builders used by the plugin blocks and templates.
 *
 * @package PepePetCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Neutral placeholder when a pet has no photo.
 *
 * @param string $class Extra class.
 * @return string
 */
function pepepet_core_placeholder_html( $class = '' ) {
	return '<span class="pp-photo-placeholder ' . esc_attr( $class ) . '" role="img" aria-label="بدون تصویر">' . pepepet_core_icon( 'paw-print' ) . '</span>';
}

/**
 * Photo markup for a pet, with featured image, gallery fallback and placeholder.
 *
 * @param int     $post_id Post ID.
 * @param string  $size    Image size.
 * @param array   $attr    Extra image attributes.
 * @param boolean $eager   Load eagerly (LCP).
 * @return string
 */
function pepepet_core_pet_image_html( $post_id, $size = 'pepepet-card', $attr = array(), $eager = false ) {
	$post_id = (int) $post_id;
	$name    = get_the_title( $post_id );
	$default = array(
		'class'    => 'pp-pet-photo',
		'loading'  => $eager ? 'eager' : 'lazy',
		'decoding' => 'async',
		'alt'      => $name ? $name : 'حیوان خانگی',
	);
	if ( $eager ) {
		$default['fetchpriority'] = 'high';
	}
	$attr = array_merge( $default, $attr );

	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail( $post_id, $size, $attr );
	}
	$gallery = pepepet_core_gallery_ids( $post_id );
	if ( ! empty( $gallery[0] ) ) {
		$img = wp_get_attachment_image( $gallery[0], $size, false, $attr );
		if ( $img ) {
			return $img;
		}
	}
	return pepepet_core_placeholder_html();
}

/**
 * Gallery attachment IDs for a pet (falls back to featured image).
 *
 * @param int $post_id Post ID.
 * @return int[]
 */
function pepepet_core_gallery_ids( $post_id ) {
	$ids     = pepepet_core_get_meta( $post_id, 'gallery', array() );
	$ids     = is_array( $ids ) ? array_map( 'absint', $ids ) : array();
	$valid   = array();
	foreach ( $ids as $id ) {
		if ( $id && wp_get_attachment_image_url( $id, 'thumbnail' ) ) {
			$valid[] = $id;
		}
	}
	if ( empty( $valid ) && has_post_thumbnail( $post_id ) ) {
		$valid[] = (int) get_post_thumbnail_id( $post_id );
	}
	return array_values( array_unique( $valid ) );
}

/**
 * Status chip for a pet. Label + icon, never colour alone.
 *
 * @param int|WP_Post|null $post  Post.
 * @param string           $class Extra class.
 * @return string
 */
function pepepet_core_status_badge( $post = null, $class = '' ) {
	$status = pepepet_core_pet_status( $post );
	return '<span class="pp-chip pp-chip--' . esc_attr( $status['tone'] ) . ' ' . esc_attr( $class ) . '">'
		. pepepet_core_icon( $status['icon'] )
		. '<span>' . esc_html( $status['label'] ) . '</span></span>';
}

/**
 * Metadata row for a pet. Unknown values are omitted.
 *
 * @param int      $post_id Post ID.
 * @param string   $class   Extra class.
 * @param string[] $omit    Labels to leave out (e.g. type when it is already in the descriptor).
 * @return string
 */
function pepepet_core_meta_row( $post_id, $class = '', $omit = array() ) {
	$items = pepepet_core_pet_meta_items( $post_id );
	if ( ! empty( $omit ) ) {
		$items = array_values(
			array_filter(
				$items,
				function ( $item ) use ( $omit ) {
					return ! in_array( $item['label'], $omit, true );
				}
			)
		);
	}
	if ( empty( $items ) ) {
		return '';
	}
	$out = '<ul class="pp-meta-row ' . esc_attr( $class ) . '">';
	foreach ( $items as $item ) {
		$out .= '<li class="pp-meta-row__item">'
			. pepepet_core_icon( $item['icon'] )
			. '<span class="screen-reader-text">' . esc_html( $item['label'] ) . ': </span>'
			. '<span>' . esc_html( $item['text'] ) . '</span></li>';
	}
	return $out . '</ul>';
}

/**
 * Pet listing card markup.
 *
 * @param int|WP_Post|null $post    Post.
 * @param string           $variant Card variant: default (archive), feature, compact or latest.
 * @return string
 */
function pepepet_core_pet_card( $post = null, $variant = 'default' ) {
	$post = get_post( $post );
	if ( ! $post || 'pet' !== $post->post_type ) {
		return '';
	}
	$id         = (int) $post->ID;
	$name       = get_the_title( $post );
	$url        = get_permalink( $post );
	$type       = pepepet_core_pet_type_term( $id );
	$breed      = (string) pepepet_core_get_meta( $id, 'breed', '' );
	$descriptor = '' !== $breed ? $breed : ( $type ? $type->name : '' );

	if ( ! in_array( $variant, array( 'default', 'feature', 'compact', 'latest' ), true ) ) {
		$variant = 'default';
	}

	if ( 'default' === $variant ) {
		$out  = '<article class="pp-pet-card">';
		$out .= '<div class="pp-pet-card__media">';
		$out .= '<a class="pp-pet-card__media-link" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . pepepet_core_pet_image_html( $id ) . '</a>';
		$out .= pepepet_core_status_badge( $post, 'pp-pet-card__status' );
		$out .= '</div>';
		$out .= '<div class="pp-pet-card__body">';
		$out .= '<h3 class="pp-pet-card__title"><a href="' . esc_url( $url ) . '">' . esc_html( $name ) . '</a></h3>';
		if ( '' !== $descriptor ) {
			$out .= '<p class="pp-pet-card__descriptor">' . esc_html( $descriptor ) . '</p>';
		}
		$out .= pepepet_core_meta_row( $id, 'pp-pet-card__meta' );
		$out .= '<a class="pp-btn pp-btn--primary pp-pet-card__cta" href="' . esc_url( $url ) . '">مشاهده شرایط سرپرستی</a>';
		$out .= '</div></article>';

		return $out;
	}

	// Homepage variants: the descriptor already carries type and breed, so type is not repeated in the meta row.
	$type_name = $type ? $type->name : '';
	if ( '' !== $breed && '' !== $type_name ) {
		$descriptor = $type_name . '، ' . $breed;
	} elseif ( '' !== $type_name ) {
		$descriptor = $type_name;
	}

	$out  = '<article class="pp-pet-card pp-pet-card--v2 pp-pet-card--' . esc_attr( $variant ) . '">';
	$out .= '<div class="pp-pet-card__media">';
	$out .= '<a class="pp-pet-card__media-link" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . pepepet_core_pet_image_html( $id ) . '</a>';
	$out .= pepepet_core_status_badge( $post, 'pp-pet-card__status' );
	$out .= '</div>';
	$out .= '<div class="pp-pet-card__body">';
	$out .= '<h3 class="pp-pet-card__title"><a href="' . esc_url( $url ) . '">' . esc_html( $name ) . '</a></h3>';
	if ( '' !== $descriptor ) {
		$out .= '<p class="pp-pet-card__descriptor">' . esc_html( $descriptor ) . '</p>';
	}
	$out .= pepepet_core_meta_row( $id, 'pp-pet-card__meta', array( 'نوع حیوان' ) );
	if ( 'feature' === $variant ) {
		$out .= '<a class="pp-btn pp-btn--primary pp-pet-card__cta" href="' . esc_url( $url ) . '">مشاهده شرایط سرپرستی' . pepepet_core_icon( 'arrow-left' ) . '</a>';
	} else {
		$out .= '<a class="pp-pet-card__link" href="' . esc_url( $url ) . '"><span>مشاهده جزئیات</span>' . pepepet_core_icon( 'arrow-left' ) . '</a>';
	}
	$out .= '</div></article>';

	return $out;
}

/**
 * Option markup for animal types.
 *
 * @param string $selected Selected slug.
 * @return string
 */
function pepepet_core_type_options( $selected = '' ) {
	$terms = get_terms(
		array(
			'taxonomy'   => 'pet_type',
			'hide_empty' => false,
			'orderby'    => 'term_id',
			'order'      => 'ASC',
		)
	);
	$out   = '<option value="">همه نوع‌ها</option>';
	if ( is_wp_error( $terms ) ) {
		return $out;
	}
	foreach ( $terms as $term ) {
		$out .= '<option value="' . esc_attr( $term->slug ) . '"' . selected( $selected, $term->slug, false ) . '>' . esc_html( $term->name ) . '</option>';
	}
	return $out;
}

/**
 * Option markup for locations grouped by province.
 *
 * @param string $selected Selected term slug.
 * @return string
 */
function pepepet_core_location_options( $selected = '' ) {
	$provinces = get_terms(
		array(
			'taxonomy'   => 'pet_location',
			'hide_empty' => false,
			'parent'     => 0,
			'orderby'    => 'term_id',
			'order'      => 'ASC',
		)
	);
	$out       = '<option value="">همه شهرها</option>';
	if ( is_wp_error( $provinces ) ) {
		return $out;
	}
	foreach ( $provinces as $province ) {
		$out       .= '<optgroup label="' . esc_attr( $province->name ) . '">';
		$out       .= '<option value="' . esc_attr( $province->slug ) . '"' . selected( $selected, $province->slug, false ) . '>همه شهرهای ' . esc_html( $province->name ) . '</option>';
		$cities     = get_terms(
			array(
				'taxonomy'   => 'pet_location',
				'hide_empty' => false,
				'parent'     => $province->term_id,
				'orderby'    => 'term_id',
				'order'      => 'ASC',
			)
		);
		if ( ! is_wp_error( $cities ) ) {
			foreach ( $cities as $city ) {
				$out .= '<option value="' . esc_attr( $city->slug ) . '"' . selected( $selected, $city->slug, false ) . '>' . esc_html( $city->name ) . '</option>';
			}
		}
		$out .= '</optgroup>';
	}
	return $out;
}

/**
 * Homepage search panel (GET form to the pet archive). Works without JS.
 *
 * @return string
 */
function pepepet_core_search_form() {
	$filters = pepepet_core_request_filters();
	$uid     = wp_unique_id( 'pp-search-' );
	$archive = get_post_type_archive_link( 'pet' );
	$archive = $archive ? $archive : home_url( '/pets/' );

	$out  = '<form class="pp-search-panel" role="search" method="get" action="' . esc_url( $archive ) . '" aria-label="جست‌وجوی آگهی‌های واگذاری">';
	$out .= '<div class="pp-field pp-field--grow">';
	$out .= '<label class="pp-label" for="' . esc_attr( $uid . '-q' ) . '">جست‌وجو</label>';
	$out .= '<div class="pp-input-with-icon">' . pepepet_core_icon( 'search' ) . '<input class="pp-input" type="search" id="' . esc_attr( $uid . '-q' ) . '" name="q" value="' . esc_attr( $filters['q'] ) . '" placeholder="نام، نژاد یا کلمه‌ی کلیدی"></div>';
	$out .= '</div>';
	$out .= '<div class="pp-field pp-field--filter pp-field--type">';
	$out .= '<label class="pp-label" for="' . esc_attr( $uid . '-type' ) . '">نوع حیوان</label>';
	$out .= '<span class="pp-filter-trigger" aria-hidden="true">' . pepepet_core_icon( 'paw-print' ) . '</span>';
	$out .= '<select class="pp-select" id="' . esc_attr( $uid . '-type' ) . '" name="pet_type">' . pepepet_core_type_options( $filters['pet_type'] ) . '</select>';
	$out .= '</div>';
	$out .= '<div class="pp-field pp-field--filter pp-field--loc">';
	$out .= '<label class="pp-label" for="' . esc_attr( $uid . '-loc' ) . '">استان و شهر</label>';
	$out .= '<span class="pp-filter-trigger" aria-hidden="true">' . pepepet_core_icon( 'map-pin' ) . '</span>';
	$out .= '<select class="pp-select" id="' . esc_attr( $uid . '-loc' ) . '" name="pet_location">' . pepepet_core_location_options( $filters['pet_location'] ) . '</select>';
	$out .= '</div>';
	$out .= '<button class="pp-btn pp-btn--primary pp-search-panel__submit" type="submit" aria-label="جست‌وجو">' . pepepet_core_icon( 'search' ) . '<span>جست‌وجو</span></button>';
	$out .= '</form>';
	return $out;
}

/**
 * Animal category tiles linked to the filtered archive.
 *
 * @return string
 */
function pepepet_core_categories_html() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'pet_type',
			'hide_empty' => false,
			'orderby'    => 'term_id',
			'order'      => 'ASC',
		)
	);
	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return '';
	}
	$archive = get_post_type_archive_link( 'pet' );
	$archive = $archive ? $archive : home_url( '/pets/' );

	$out   = '<nav class="pp-category-rail" aria-label="دسته‌بندی حیوانات"><div class="pp-category-grid">';
	$index = 0;
	foreach ( $terms as $term ) {
		$index++;
		$url   = add_query_arg( 'pet_type', $term->slug, $archive );
		$count = (int) $term->count;
		$out  .= '<a class="pp-category-tile" href="' . esc_url( $url ) . '">'
			. '<span class="pp-category-tile__top">'
			. '<span class="pp-category-tile__icon" aria-hidden="true">' . pepepet_core_icon( pepepet_core_type_icon( $term->slug ) ) . '</span>'
			. '<span class="pp-category-tile__num" aria-hidden="true">' . esc_html( pepepet_core_fa_digits( sprintf( '%02d', $index ) ) ) . '</span>'
			. '</span>'
			. '<span class="pp-category-tile__label">' . esc_html( $term->name ) . '</span>'
			. '<span class="pp-category-tile__meta">'
			. '<span class="pp-category-tile__count">' . esc_html( pepepet_core_fa_digits( $count ) . ' آگهی' ) . '</span>'
			. '<span class="pp-category-tile__arrow" aria-hidden="true">' . pepepet_core_icon( 'arrow-left' ) . '</span>'
			. '</span>'
			. '</a>';
	}
	return $out . '</div></nav>';
}

/**
 * Filters form used in the archive sidebar and mobile sheet.
 *
 * @param array  $filters Active filters.
 * @param string $uid     ID prefix.
 * @return string
 */
function pepepet_core_filters_form( $filters, $uid = 'pp-filters' ) {
	$archive     = get_post_type_archive_link( 'pet' );
	$archive     = $archive ? $archive : home_url( '/pets/' );
	$has_filters = ( '' !== $filters['pet_type'] || '' !== $filters['pet_location'] || '' !== $filters['sex'] || '' !== $filters['age'] || '' !== $filters['q'] );

	$out  = '<form class="pp-filter-form" method="get" action="' . esc_url( $archive ) . '">';
	$out .= '<div class="pp-field"><label class="pp-label" for="' . esc_attr( $uid . '-keyword' ) . '">جست‌وجو</label><input class="pp-input" type="search" id="' . esc_attr( $uid . '-keyword' ) . '" name="q" value="' . esc_attr( $filters['q'] ) . '" placeholder="نام یا نژاد حیوان"></div>';
	$out .= '<div class="pp-field"><label class="pp-label" for="' . esc_attr( $uid . '-type' ) . '">نوع حیوان</label><select class="pp-select" id="' . esc_attr( $uid . '-type' ) . '" name="pet_type">' . pepepet_core_type_options( $filters['pet_type'] ) . '</select></div>';

	$sex_labels = pepepet_core_sex_labels();
	$out       .= '<div class="pp-field"><label class="pp-label" for="' . esc_attr( $uid . '-location' ) . '">استان و شهر</label><select class="pp-select" id="' . esc_attr( $uid . '-location' ) . '" name="pet_location">' . pepepet_core_location_options( $filters['pet_location'] ) . '</select></div>';
	$out       .= '<div class="pp-field"><label class="pp-label" for="' . esc_attr( $uid . '-sex' ) . '">جنسیت</label><select class="pp-select" id="' . esc_attr( $uid . '-sex' ) . '" name="sex"><option value="">همه</option>';
	foreach ( $sex_labels as $value => $label ) {
		$out .= '<option value="' . esc_attr( $value ) . '"' . selected( $filters['sex'], $value, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$out .= '</select></div>';

	$out .= '<div class="pp-field"><label class="pp-label" for="' . esc_attr( $uid . '-age' ) . '">سن</label><select class="pp-select" id="' . esc_attr( $uid . '-age' ) . '" name="age"><option value="">همه سن‌ها</option>';
	foreach ( pepepet_core_age_ranges() as $value => $range ) {
		$out .= '<option value="' . esc_attr( $value ) . '"' . selected( $filters['age'], $value, false ) . '>' . esc_html( $range['label'] ) . '</option>';
	}
	$out .= '</select></div>';

	if ( 'newest' !== $filters['sort'] ) {
		$out .= '<input type="hidden" name="sort" value="' . esc_attr( $filters['sort'] ) . '">';
	}
	$out .= '<div class="pp-filter-form__actions">';
	$out .= '<button class="pp-btn pp-btn--primary" type="submit">' . pepepet_core_icon( 'filter' ) . '<span>اعمال فیلترها</span></button>';
	if ( $has_filters ) {
		$out .= '<a class="pp-btn pp-btn--ghost" href="' . esc_url( pepepet_core_archive_url( array( 'pet_type' => '', 'pet_location' => '', 'sex' => '', 'age' => '', 'q' => '', 'paged' => 1 ) ) ) . '">حذف فیلترها</a>';
	}
	$out .= '</div></form>';
	return $out;
}

/**
 * Sort form preserving active filters.
 *
 * @param array  $filters Active filters.
 * @param string $uid     ID prefix.
 * @return string
 */
function pepepet_core_sort_form( $filters, $uid = 'pp-sort' ) {
	$archive = get_post_type_archive_link( 'pet' );
	$archive = $archive ? $archive : home_url( '/pets/' );

	$out  = '<form class="pp-sort" method="get" action="' . esc_url( $archive ) . '" data-pp-autosubmit>';
	foreach ( array( 'pet_type', 'pet_location', 'sex', 'age', 'q' ) as $key ) {
		if ( '' !== $filters[ $key ] ) {
			$out .= '<input type="hidden" name="' . esc_attr( $key ) . '" value="' . esc_attr( $filters[ $key ] ) . '">';
		}
	}
	$out .= '<label class="pp-label" for="' . esc_attr( $uid ) . '">مرتب‌سازی</label>';
	$out .= '<select class="pp-select pp-select--compact" id="' . esc_attr( $uid ) . '" name="sort">';
	$out .= '<option value="newest"' . selected( $filters['sort'], 'newest', false ) . '>تازه‌ترین</option>';
	$out .= '<option value="updated"' . selected( $filters['sort'], 'updated', false ) . '>آخرین به‌روزرسانی</option>';
	$out .= '</select>';
	$out .= '<button class="pp-btn pp-btn--secondary pp-sort__submit" type="submit">اعمال</button>';
	$out .= '</form>';
	return $out;
}

/**
 * Pet archive listing (header, filters, results, pagination, empty state).
 *
 * Used inside the main query on the pet archive template.
 *
 * @return string
 */
function pepepet_core_archive_html() {
	global $wp_query;
	$query   = $wp_query;
	$filters = pepepet_core_request_filters();
	$archive = get_post_type_archive_link( 'pet' );
	$archive = $archive ? $archive : home_url( '/pets/' );
	$total   = (int) $query->found_posts;
	$chips   = pepepet_core_active_filter_chips();
	$uid     = wp_unique_id( 'pp-' );

	$out  = '<div class="pp-archive" data-pp-archive>';
	$out .= '<div class="pp-archive__header">';
	$out .= '<h1 class="pp-archive__title">آگهی‌های واگذاری</h1>';
	$out .= '<p class="pp-archive__count" role="status">' . esc_html( pepepet_core_fa_digits( $total ) . ' آگهی واگذاری' ) . '</p>';
	if ( ! empty( $chips ) ) {
		$out .= '<div class="pp-chips" aria-label="فیلترهای فعال">';
		foreach ( $chips as $chip ) {
			$out .= '<a class="pp-chip pp-chip--active" href="' . esc_url( $chip['remove'] ) . '"><span>' . esc_html( $chip['label'] ) . '</span>' . pepepet_core_icon( 'x', '', 'حذف فیلتر' ) . '</a>';
		}
		$out .= '<a class="pp-chips__clear" href="' . esc_url( pepepet_core_archive_url( array( 'pet_type' => '', 'pet_location' => '', 'sex' => '', 'age' => '', 'q' => '', 'paged' => 1 ) ) ) . '">پاک کردن همه</a>';
		$out .= '</div>';
	}
	$out .= '</div>';

	$out .= '<div class="pp-archive__layout">';

	// Filter panel: sidebar on desktop, sheet on mobile (JS dialog behaviours with :target fallback).
	$out .= '<section id="pet-filters" class="pp-filter-panel" aria-labelledby="' . esc_attr( $uid . '-filters-title' ) . '" tabindex="-1">';
	$out .= '<div class="pp-filter-panel__head"><h2 class="pp-filter-panel__title" id="' . esc_attr( $uid . '-filters-title' ) . '">' . pepepet_core_icon( 'filter' ) . '<span>فیلترها</span></h2>';
	$out .= '<a class="pp-filter-panel__close" href="' . esc_url( pepepet_core_archive_url() ) . '" data-pp-filter-close>' . pepepet_core_icon( 'x', '', 'بستن فیلترها' ) . '</a></div>';
	$out .= pepepet_core_filters_form( $filters, $uid . '-panel' );
	$out .= '</section>';
	$out .= '<div class="pp-filter-backdrop" data-pp-filter-backdrop hidden></div>';

	$out .= '<div class="pp-archive__results">';
	$out .= '<div class="pp-archive__toolbar">';
	$out .= '<a class="pp-btn pp-btn--secondary pp-filter-open" href="#pet-filters" data-pp-filter-open aria-controls="pet-filters" aria-expanded="false">' . pepepet_core_icon( 'filter' ) . '<span>فیلترها</span>' . ( ! empty( $chips ) ? '<span class="pp-filter-badge">' . esc_html( pepepet_core_fa_digits( count( $chips ) ) ) . '</span>' : '' ) . '</a>';
	$out .= pepepet_core_sort_form( $filters, $uid . '-sort' );
	$out .= '</div>';

	if ( $query->have_posts() ) {
		$out .= '<div class="pp-pet-grid">';
		while ( $query->have_posts() ) {
			$query->the_post();
			$out .= pepepet_core_pet_card( get_post() );
		}
		wp_reset_postdata();
		$out .= '</div>';
		$out .= pepepet_core_pagination( $query );
	} else {
		$out .= '<div class="pp-empty">';
		$out .= '<div class="pp-empty__icon">' . pepepet_core_icon( 'search' ) . '</div>';
		$out .= '<h2 class="pp-empty__title">آگهی‌ای با این مشخصات پیدا نشد</h2>';
		$out .= '<p class="pp-empty__text">می‌توانید فیلترها را تغییر دهید یا همه آگهی‌های واگذاری را ببینید.</p>';
		$out .= '<a class="pp-btn pp-btn--primary" href="' . esc_url( $archive ) . '">حذف فیلترها و مشاهده همه آگهی‌ها</a>';
		$out .= '</div>';
	}
	$out .= '</div>'; // results.
	$out .= '</div>'; // layout.
	$out .= '</div>'; // archive.

	return $out;
}

/**
 * Breadcrumbs markup.
 *
 * @return string
 */
function pepepet_core_breadcrumbs_html() {
	$items = array(
		array(
			'label' => 'خانه',
			'url'   => home_url( '/' ),
		),
	);

	if ( is_post_type_archive( 'pet' ) ) {
		$items[] = array(
			'label' => 'آگهی‌ها',
			'current' => true,
		);
	} elseif ( is_singular( 'pet' ) ) {
		$items[] = array(
			'label' => 'آگهی‌ها',
			'url'   => get_post_type_archive_link( 'pet' ),
		);
		$items[] = array(
			'label'   => get_the_title(),
			'current' => true,
		);
	} elseif ( is_singular( 'post' ) ) {
		$blog_id = (int) get_option( 'page_for_posts' );
		if ( $blog_id ) {
			$items[] = array(
				'label' => get_the_title( $blog_id ),
				'url'   => get_permalink( $blog_id ),
			);
		}
		$items[] = array(
			'label'   => get_the_title(),
			'current' => true,
		);
	} elseif ( is_page() ) {
		$items[] = array(
			'label'   => get_the_title(),
			'current' => true,
		);
	} elseif ( is_search() ) {
		$items[] = array(
			'label'   => 'نتایج جست‌وجو',
			'current' => true,
		);
	} elseif ( is_archive() ) {
		$items[] = array(
			'label'   => wp_strip_all_tags( get_the_archive_title() ),
			'current' => true,
		);
	} else {
		return '';
	}

	$out = '<nav class="pp-breadcrumbs" aria-label="مسیر صفحه"><ol class="pp-breadcrumbs__list">';
	$last = count( $items ) - 1;
	foreach ( $items as $index => $item ) {
		$out .= '<li class="pp-breadcrumbs__item">';
		if ( ! empty( $item['current'] ) || $index === $last ) {
			$out .= '<span aria-current="page">' . esc_html( $item['label'] ) . '</span>';
		} else {
			$out .= '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a>';
			$out .= pepepet_core_icon( 'chevron-left', 'pp-breadcrumbs__sep' );
		}
		$out .= '</li>';
	}
	return $out . '</ol></nav>';
}

/**
 * Whether a text looks like development/test placeholder content.
 *
 * Keeps obvious test strings (for example repeated characters) out of public listing pages.
 * Real descriptions are never truncated or rewritten.
 *
 * @param string $text Raw text or HTML.
 * @return bool
 */
function pepepet_core_is_placeholder_text( $text ) {
	$plain = html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES, 'UTF-8' );
	$plain = trim( (string) preg_replace( '/[\s\x{200c}\x{200f}\x{200e}]+/u', ' ', $plain ) );
	if ( '' === $plain ) {
		return true;
	}
	$compact = (string) preg_replace( '/[\s\p{P}\p{S}]+/u', '', $plain );
	if ( '' === $compact || ! preg_match( '/[\p{L}\p{N}]/u', $compact ) ) {
		return true;
	}
	// One or two characters repeated many times (for example "سسسسسس" or "ababababab").
	if ( preg_match( '/^(.{1,2})\1{5,}$/u', $compact ) ) {
		return true;
	}
	$lower = mb_strtolower( $compact, 'UTF-8' );
	$tests = array( 'test', 'testing', 'asdf', 'qwerty', 'demo', 'sample', 'placeholder', 'تست', 'تستی', 'آزمایشی', 'لورم' );
	if ( in_array( $lower, $tests, true ) ) {
		return true;
	}
	if ( 0 === mb_strpos( $lower, 'لورمایپسوم', 0, 'UTF-8' ) || 0 === mb_strpos( $lower, 'loremipsum', 0, 'UTF-8' ) ) {
		return true;
	}
	return false;
}

/**
 * Main profile identity line: species and breed plus city, age and sex.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function pepepet_core_profile_meta_html( $post_id ) {
	$post_id = (int) $post_id;
	if ( ! $post_id || 'pet' !== get_post_type( $post_id ) ) {
		return '';
	}
	$type  = pepepet_core_pet_type_term( $post_id );
	$breed = trim( (string) pepepet_core_get_meta( $post_id, 'breed', '' ) );

	$parts = array();
	if ( $type ) {
		$parts[] = $type->name;
	}
	if ( '' !== $breed ) {
		$parts[] = $breed;
	}
	$descriptor = implode( '، ', $parts );

	$items = pepepet_core_pet_meta_items( $post_id );
	$items = array_values(
		array_filter(
			$items,
			static function ( $item ) {
				return 'نوع حیوان' !== $item['label'];
			}
		)
	);

	$out = '';
	if ( '' !== $descriptor ) {
		$out .= '<p class="pp-pet-profile__descriptor">' . esc_html( $descriptor ) . '</p>';
	}
	if ( ! empty( $items ) ) {
		$out .= '<ul class="pp-pet-profile__meta">';
		foreach ( $items as $item ) {
			$out .= '<li class="pp-pet-profile__meta-item">'
				. pepepet_core_icon( $item['icon'] )
				. '<span class="screen-reader-text">' . esc_html( $item['label'] ) . ': </span>'
				. '<span>' . esc_html( $item['text'] ) . '</span></li>';
		}
		$out .= '</ul>';
	}

	if ( '' === $out ) {
		return '';
	}
	return '<div class="pp-pet-profile">' . $out . '</div>';
}

/**
 * Accessible single-pet photo gallery: one large photo, thumbnails and a lightbox dialog.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function pepepet_core_gallery_html( $post_id ) {
	$post_id = (int) $post_id;
	if ( ! $post_id || 'pet' !== get_post_type( $post_id ) ) {
		return '';
	}
	$ids  = pepepet_core_gallery_ids( $post_id );
	$name = get_the_title( $post_id );

	if ( empty( $ids ) ) {
		return '<div class="pp-gallery pp-gallery--empty" role="img" aria-label="' . esc_attr( 'تصویری برای ' . $name . ' ثبت نشده است' ) . '">'
			. '<span class="pp-gallery__empty-art" aria-hidden="true">' . pepepet_core_icon( 'paw-print' ) . '</span>'
			. '<span class="pp-gallery__empty-text">تصویری برای این آگهی ثبت نشده است</span>'
			. '</div>';
	}

	$count = count( $ids );

	$alt_for = static function ( $index ) use ( $ids, $name, $count ) {
		$alt = trim( (string) get_post_meta( $ids[ $index ], '_wp_attachment_image_alt', true ) );
		if ( '' !== $alt ) {
			return $alt;
		}
		return 'تصویر ' . pepepet_core_fa_digits( $index + 1 ) . ' از ' . pepepet_core_fa_digits( $count ) . ' — ' . $name;
	};

	$first_id  = $ids[0];
	$full_url  = (string) wp_get_attachment_image_url( $first_id, 'full' );
	$first_alt = $alt_for( 0 );
	$main_attr = array(
		'class'         => 'pp-gallery__main',
		'loading'       => 'eager',
		'decoding'      => 'async',
		'alt'           => $first_alt,
		'fetchpriority' => 'high',
	);

	$out  = '<div class="pp-gallery" data-pp-gallery>';
	$out .= '<figure class="pp-gallery__stage">';
	$out .= '<a class="pp-gallery__zoom" href="' . esc_url( $full_url ) . '" data-pp-lightbox-open aria-label="' . esc_attr( 'نمایش تصویر بزرگ ' . $name ) . '">';
	$out .= wp_get_attachment_image( $first_id, 'pepepet-gallery', false, $main_attr );
	$out .= '<span class="pp-gallery__hint" aria-hidden="true">' . pepepet_core_icon( 'search' ) . '<span>بزرگ‌نمایی</span></span>';
	$out .= '</a>';
	if ( $count > 1 ) {
		$out .= '<button class="pp-gallery__nav pp-gallery__nav--prev" type="button" data-pp-gallery-prev aria-label="تصویر قبلی">' . pepepet_core_icon( 'chevron-right' ) . '</button>';
		$out .= '<button class="pp-gallery__nav pp-gallery__nav--next" type="button" data-pp-gallery-next aria-label="تصویر بعدی">' . pepepet_core_icon( 'chevron-left' ) . '</button>';
		$out .= '<p class="pp-gallery__counter" data-pp-gallery-counter aria-live="polite">' . esc_html( pepepet_core_fa_digits( 1 ) . ' از ' . pepepet_core_fa_digits( $count ) ) . '</p>';
	}
	$out .= '</figure>';

	if ( $count > 1 ) {
		$out .= '<ul class="pp-gallery__thumbs" aria-label="' . esc_attr( 'تصاویر ' . $name ) . '">';
		foreach ( $ids as $index => $id ) {
			$full   = (string) wp_get_attachment_image_url( $id, 'full' );
			$src    = wp_get_attachment_image_src( $id, 'pepepet-gallery' );
			$src    = is_array( $src ) ? $src : array( '', 0, 0 );
			$srcset = (string) wp_get_attachment_image_srcset( $id, 'pepepet-gallery' );
			$attrs  = array(
				'class'    => 'pp-gallery__thumb-img',
				'alt'      => '',
				'loading'  => 'lazy',
				'decoding' => 'async',
			);
			$out   .= '<li><button type="button" class="pp-gallery__thumb' . ( 0 === $index ? ' is-active' : '' ) . '" data-pp-gallery-thumb'
				. ' data-full="' . esc_url( $full ) . '"'
				. ' data-src="' . esc_url( (string) $src[0] ) . '"'
				. ( '' !== $srcset ? ' data-srcset="' . esc_attr( $srcset ) . '"' : '' )
				. ( ! empty( $src[1] ) ? ' data-width="' . esc_attr( (string) $src[1] ) . '" data-height="' . esc_attr( (string) $src[2] ) . '"' : '' )
				. ' data-alt="' . esc_attr( $alt_for( $index ) ) . '"'
				. ' aria-label="' . esc_attr( 'نمایش تصویر ' . pepepet_core_fa_digits( $index + 1 ) . ' از ' . pepepet_core_fa_digits( $count ) ) . '"'
				. ' aria-pressed="' . ( 0 === $index ? 'true' : 'false' ) . '">'
				. wp_get_attachment_image( $id, 'medium', false, $attrs )
				. '</button></li>';
		}
		$out .= '</ul>';
	}

	$out .= '<dialog class="pp-lightbox" data-pp-lightbox aria-label="' . esc_attr( 'نمایش تصویر بزرگ ' . $name ) . '">';
	$out .= '<div class="pp-lightbox__bar"><p class="pp-lightbox__counter" data-pp-lightbox-counter></p><button type="button" class="pp-lightbox__close" data-pp-lightbox-close aria-label="بستن نمایش تصویر">' . pepepet_core_icon( 'x' ) . '</button></div>';
	$out .= '<figure class="pp-lightbox__stage">';
	$out .= '<button type="button" class="pp-lightbox__nav pp-lightbox__nav--prev" data-pp-lightbox-prev aria-label="تصویر قبلی">' . pepepet_core_icon( 'chevron-right' ) . '</button>';
	$out .= '<img class="pp-lightbox__img" data-pp-lightbox-img src="' . esc_url( $full_url ) . '" alt="' . esc_attr( $first_alt ) . '" decoding="async">';
	$out .= '<button type="button" class="pp-lightbox__nav pp-lightbox__nav--next" data-pp-lightbox-next aria-label="تصویر بعدی">' . pepepet_core_icon( 'chevron-left' ) . '</button>';
	$out .= '</figure></dialog>';
	$out .= '</div>';

	return $out;
}

/**
 * About section: heading with the animal name and the caretaker description.
 *
 * Obvious test/placeholder content and empty descriptions render a neutral note instead.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function pepepet_core_pet_about_html( $post_id ) {
	$post = get_post( $post_id );
	if ( ! $post || 'pet' !== $post->post_type ) {
		return '';
	}
	$name = get_the_title( $post );
	$out  = '<section class="pp-pet-section pp-pet-about" aria-labelledby="pp-pet-about-title">';
	$out .= '<h2 class="pp-pet-section__title" id="pp-pet-about-title">درباره ' . esc_html( $name ) . '</h2>';

	if ( pepepet_core_is_placeholder_text( $post->post_content ) ) {
		$out .= '<p class="pp-pet-about__empty">' . pepepet_core_icon( 'info' ) . '<span>توضیحی برای این آگهی ثبت نشده است.</span></p>';
	} else {
		$out .= '<div class="pp-pet-about__content">' . apply_filters( 'the_content', $post->post_content ) . '</div>'; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- Core content filter.
	}

	return $out . '</section>';
}

/**
 * Specifications grid for a pet. Only attributes that exist are listed.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function pepepet_core_pet_facts_html( $post_id ) {
	$post_id = (int) $post_id;
	if ( ! $post_id || 'pet' !== get_post_type( $post_id ) ) {
		return '';
	}
	$name  = get_the_title( $post_id );
	$rows  = array();
	$type  = pepepet_core_pet_type_term( $post_id );
	$breed = trim( (string) pepepet_core_get_meta( $post_id, 'breed', '' ) );
	if ( $type ) {
		$rows[] = array( 'نوع حیوان', $type->name );
	}
	if ( '' !== $breed ) {
		$rows[] = array( 'نژاد', $breed );
	}
	$age_months = (int) pepepet_core_get_meta( $post_id, 'age_months', 0 );
	if ( $age_months > 0 ) {
		$rows[] = array( 'سن', pepepet_core_age_label( $age_months, (bool) pepepet_core_get_meta( $post_id, 'age_approx', 0 ) ) );
	}
	$sex_labels = pepepet_core_sex_labels();
	$sex        = (string) pepepet_core_get_meta( $post_id, 'sex', '' );
	if ( isset( $sex_labels[ $sex ] ) ) {
		$rows[] = array( 'جنسیت', $sex_labels[ $sex ] );
	}
	$location = pepepet_core_pet_location_name( $post_id );
	if ( '' !== $location ) {
		$rows[] = array( 'شهر', $location );
	}
	$size_labels = pepepet_core_size_labels();
	$size        = (string) pepepet_core_get_meta( $post_id, 'size', '' );
	if ( isset( $size_labels[ $size ] ) ) {
		$rows[] = array( 'اندازه', $size_labels[ $size ] );
	}

	if ( empty( $rows ) ) {
		return '';
	}

	$out  = '<section class="pp-pet-section pp-pet-facts-section" aria-labelledby="pp-pet-facts-title">';
	$out .= '<h2 class="pp-pet-section__title" id="pp-pet-facts-title">مشخصات ' . esc_html( $name ) . '</h2>';
	$out .= '<dl class="pp-facts">';
	foreach ( $rows as $row ) {
		$out .= '<div class="pp-facts__item"><dt class="pp-facts__label">' . esc_html( $row[0] ) . '</dt><dd class="pp-facts__value">' . esc_html( $row[1] ) . '</dd></div>';
	}
	$out .= '</dl></section>';

	return $out;
}

/**
 * Health and care section. Missing values are labelled as unknown, never as a positive claim.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function pepepet_core_pet_health_html( $post_id ) {
	$post_id = (int) $post_id;
	if ( ! $post_id || 'pet' !== get_post_type( $post_id ) ) {
		return '';
	}
	$yes_no      = pepepet_core_yes_no_labels();
	$vaccinated  = (string) pepepet_core_get_meta( $post_id, 'vaccinated', '' );
	$neutered    = (string) pepepet_core_get_meta( $post_id, 'neutered', '' );
	$health_note = trim( (string) pepepet_core_get_meta( $post_id, 'health_notes', '' ) );
	$needs       = trim( (string) pepepet_core_get_meta( $post_id, 'needs', '' ) );

	$status = static function ( $value ) use ( $yes_no ) {
		if ( isset( $yes_no[ $value ] ) ) {
			return array(
				'text'  => $yes_no[ $value ],
				'known' => 'unknown' !== $value,
			);
		}
		return array(
			'text'  => 'نامشخص',
			'known' => false,
		);
	};

	$rows = array(
		array( 'وضعیت واکسیناسیون', $status( $vaccinated ) ),
		array( 'وضعیت عقیم‌سازی', $status( $neutered ) ),
	);
	$note = '' !== $health_note && ! pepepet_core_is_placeholder_text( $health_note )
		? array(
			'text'  => nl2br( esc_html( $health_note ) ),
			'known' => true,
			'html'  => true,
		)
		: array(
			'text'  => 'ثبت نشده است',
			'known' => false,
			'html'  => false,
		);

	$out  = '<section class="pp-pet-section pp-pet-health-section" aria-labelledby="pp-pet-health-title">';
	$out .= '<h2 class="pp-pet-section__title" id="pp-pet-health-title">' . pepepet_core_icon( 'shield-check' ) . '<span>سلامت و مراقبت</span></h2>';
	$out .= '<dl class="pp-health">';
	foreach ( $rows as $row ) {
		$out .= '<div class="pp-health__row"><dt class="pp-health__label">' . esc_html( $row[0] ) . '</dt><dd class="pp-health__value' . ( $row[1]['known'] ? '' : ' is-unknown' ) . '">' . esc_html( $row[1]['text'] ) . '</dd></div>';
	}
	$out .= '<div class="pp-health__row pp-health__row--note"><dt class="pp-health__label">سوابق درمانی و توضیحات سلامت</dt><dd class="pp-health__value' . ( $note['known'] ? '' : ' is-unknown' ) . '">' . ( $note['html'] ? $note['text'] : esc_html( $note['text'] ) ) . '</dd></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
	$out .= '</dl>';

	if ( '' !== $needs && ! pepepet_core_is_placeholder_text( $needs ) ) {
		$out .= '<div class="pp-health__needs">';
		$out .= '<h3 class="pp-health__needs-title">' . pepepet_core_icon( 'heart' ) . '<span>نیازهای مراقبتی</span></h3>';
		$out .= '<p class="pp-health__needs-text">' . nl2br( esc_html( $needs ) ) . '</p>';
		$out .= '</div>';
	}

	$out .= '<p class="pp-pet-health__source">' . pepepet_core_icon( 'info' ) . '<span>اطلاعات سلامت را واگذارکننده ثبت کرده است و PepePet آن را راستی‌آزمایی پزشکی نکرده است.</span></p>';
	$out .= '</section>';

	return $out;
}

/**
 * Life with the animal: temperament, ideal home and rehoming reason.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function pepepet_core_details_html( $post_id ) {
	$post_id = (int) $post_id;
	if ( ! $post_id || 'pet' !== get_post_type( $post_id ) ) {
		return '';
	}

	$sections = array(
		'temperament' => array(
			'title' => 'رفتار و خوی',
			'icon'  => 'heart',
		),
		'ideal_home'  => array(
			'title' => 'خانه‌ی مناسب',
			'icon'  => 'house',
		),
		'reason'      => array(
			'title' => 'دلیل واگذاری',
			'icon'  => 'message-circle',
		),
	);

	$items = '';
	foreach ( $sections as $key => $meta ) {
		$value = trim( (string) pepepet_core_get_meta( $post_id, $key, '' ) );
		if ( '' === $value || pepepet_core_is_placeholder_text( $value ) ) {
			continue;
		}
		$items .= '<div class="pp-life__item">';
		$items .= '<dt class="pp-life__label">' . pepepet_core_icon( $meta['icon'] ) . '<span>' . esc_html( $meta['title'] ) . '</span></dt>';
		$items .= '<dd class="pp-life__text">' . nl2br( esc_html( $value ) ) . '</dd>';
		$items .= '</div>';
	}

	if ( '' === $items ) {
		return '';
	}

	$name = get_the_title( $post_id );
	$out  = '<section class="pp-pet-section pp-pet-life" aria-labelledby="pp-pet-life-title">';
	$out .= '<h2 class="pp-pet-section__title" id="pp-pet-life-title">زندگی با ' . esc_html( $name ) . '</h2>';
	$out .= '<dl class="pp-life">' . $items . '</dl>';
	$out .= '</section>';

	return $out;
}

/**
 * Article card markup used by the related posts block.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function pepepet_core_article_card( $post_id ) {
	$post_id = (int) $post_id;
	$title   = get_the_title( $post_id );
	$url     = get_permalink( $post_id );
	$cats    = get_the_category( $post_id );
	$date    = pepepet_core_date( (int) get_post_time( 'U', false, $post_id ) );

	$out  = '<article class="pp-article-card">';
	$out .= '<figure class="pp-article-card__media"><a href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">';
	if ( has_post_thumbnail( $post_id ) ) {
		$out .= get_the_post_thumbnail( $post_id, 'medium_large', array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => $title ) );
	}
	$out .= '</a></figure>';
	$out .= '<div class="pp-article-card__meta">';
	if ( ! empty( $cats ) ) {
		$out .= '<a href="' . esc_url( get_category_link( $cats[0] ) ) . '">' . esc_html( $cats[0]->name ) . '</a>';
	}
	$out .= '<span>' . esc_html( $date ) . '</span></div>';
	$out .= '<h3 class="pp-article-card__title"><a href="' . esc_url( $url ) . '">' . esc_html( $title ) . '</a></h3>';
	$excerpt = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $post_id ) ), 22, '…' );
	if ( '' !== $excerpt ) {
		$out .= '<p class="pp-article-card__excerpt">' . esc_html( $excerpt ) . '</p>';
	}
	$out .= '</article>';
	return $out;
}

/**
 * Related posts for a single article.
 *
 * @param int $post_id Current post ID.
 * @return string
 */
function pepepet_core_related_posts_html( $post_id ) {
	$post_id = (int) $post_id;
	if ( ! $post_id || 'post' !== get_post_type( $post_id ) ) {
		return '';
	}
	$cats      = wp_get_post_categories( $post_id );
	$base_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'post__not_in'        => array( $post_id ),
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	$args      = $base_args;
	if ( ! empty( $cats ) ) {
		$args['category__in'] = array_map( 'absint', $cats );
	}
	$query = new WP_Query( $args );
	if ( ! $query->have_posts() && ! empty( $cats ) ) {
		$query = new WP_Query( $base_args );
	}
	if ( ! $query->have_posts() ) {
		return '';
	}
	$blog_id = (int) get_option( 'page_for_posts' );
	$blog    = $blog_id ? get_permalink( $blog_id ) : home_url( '/' );

	$out  = '<section class="pp-related pp-related-posts" aria-labelledby="pp-related-posts-title">';
	$out .= '<div class="pp-section-head"><h2 class="pp-section-head__title" id="pp-related-posts-title">مقالات مرتبط</h2><a class="pp-link-more" href="' . esc_url( $blog ) . '"><span>همه مقالات</span>' . pepepet_core_icon( 'arrow-left' ) . '</a></div>';
	$out .= '<div class="pp-article-grid">';
	while ( $query->have_posts() ) {
		$query->the_post();
		$out .= pepepet_core_article_card( get_the_ID() );
	}
	wp_reset_postdata();
	$out .= '</div></section>';
	return $out;
}

/**
 * Related pets for a single pet.
 *
 * Prefers available listings of the same species and the same city, then fills with other available pets.
 * Excludes the current pet and hides the section when nothing matches.
 *
 * @param int $post_id Current pet ID.
 * @return string
 */
function pepepet_core_related_html( $post_id ) {
	$post_id = (int) $post_id;
	if ( ! $post_id || 'pet' !== get_post_type( $post_id ) ) {
		return '';
	}

	$type     = pepepet_core_pet_type_term( $post_id );
	$location = null;
	$terms    = get_the_terms( $post_id, 'pet_location' );
	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			if ( $term->parent ) {
				$location = $term;
				break;
			}
		}
		if ( ! $location ) {
			$location = $terms[0];
		}
	}

	$ids     = array();
	$collect = static function ( $args ) use ( &$ids, $post_id ) {
		if ( count( $ids ) >= 4 ) {
			return;
		}
		$args['post__not_in']   = array_values( array_unique( array_merge( array( $post_id ), $ids ) ) );
		$args['posts_per_page'] = 4 - count( $ids );
		$args['post_status']    = array( 'publish' );
		$args['fields']         = 'ids';
		$query                  = pepepet_core_query_pets( $args );
		foreach ( (array) $query->posts as $found_id ) {
			$ids[] = (int) $found_id;
		}
	};

	$type_tax = $type ? array( array( 'taxonomy' => 'pet_type', 'field' => 'term_id', 'terms' => $type->term_id ) ) : null;
	$loc_tax  = $location ? array( array( 'taxonomy' => 'pet_location', 'field' => 'term_id', 'terms' => $location->term_id ) ) : null;

	if ( $type_tax && $loc_tax ) {
		$collect( array( 'tax_query' => array_merge( $type_tax, $loc_tax ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Small related listing query.
	}
	if ( $type_tax ) {
		$collect( array( 'tax_query' => $type_tax ) ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Small related listing query.
	}
	if ( $loc_tax ) {
		$collect( array( 'tax_query' => $loc_tax ) ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Small related listing query.
	}
	$collect( array() );

	$ids = array_slice( array_values( array_unique( array_filter( $ids ) ) ), 0, 4 );
	if ( empty( $ids ) ) {
		return '';
	}

	$archive = get_post_type_archive_link( 'pet' );
	$archive = $archive ? $archive : home_url( '/pets/' );

	$out  = '<section class="pp-related pp-pet-related" aria-labelledby="pp-related-title">';
	$out .= '<div class="pp-section-head"><h2 class="pp-section-head__title" id="pp-related-title">حیوانات دیگری که منتظر خانه هستند</h2><a class="pp-link-more" href="' . esc_url( $archive ) . '"><span>مشاهده همه آگهی‌ها</span>' . pepepet_core_icon( 'arrow-left' ) . '</a></div>';
	$out .= '<div class="pp-pet-grid pp-pet-related__grid">';
	foreach ( $ids as $related_id ) {
		$out .= pepepet_core_pet_card( $related_id, 'latest' );
	}
	$out .= '</div></section>';

	return $out;
}

/**
 * Mobile sticky adoption CTA for an available pet.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function pepepet_core_sticky_cta_html( $post_id ) {
	$post = get_post( $post_id );
	if ( ! $post || 'pet' !== $post->post_type || 'publish' !== $post->post_status ) {
		return '';
	}
	return '<a class="pp-sticky-cta" href="#pet-enquiry" data-pp-sticky-cta>' . pepepet_core_icon( 'message-circle' ) . '<span>درخواست سرپرستی</span></a>';
}
