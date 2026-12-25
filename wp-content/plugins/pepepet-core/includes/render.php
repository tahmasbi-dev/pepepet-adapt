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
 * @param int    $post_id Post ID.
 * @param string $class   Extra class.
 * @return string
 */
function pepepet_core_meta_row( $post_id, $class = '' ) {
	$items = pepepet_core_pet_meta_items( $post_id );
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
 * @param int|WP_Post|null $post Post.
 * @return string
 */
function pepepet_core_pet_card( $post = null ) {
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
	$out .= '<div class="pp-input-with-icon">' . pepepet_core_icon( 'search' ) . '<input class="pp-input" type="search" id="' . esc_attr( $uid . '-q' ) . '" name="q" value="' . esc_attr( $filters['q'] ) . '" placeholder="نام یا نژاد حیوان"></div>';
	$out .= '</div>';
	$out .= '<div class="pp-field">';
	$out .= '<label class="pp-label" for="' . esc_attr( $uid . '-type' ) . '">نوع حیوان</label>';
	$out .= '<select class="pp-select" id="' . esc_attr( $uid . '-type' ) . '" name="pet_type">' . pepepet_core_type_options( $filters['pet_type'] ) . '</select>';
	$out .= '</div>';
	$out .= '<div class="pp-field">';
	$out .= '<label class="pp-label" for="' . esc_attr( $uid . '-loc' ) . '">استان و شهر</label>';
	$out .= '<select class="pp-select" id="' . esc_attr( $uid . '-loc' ) . '" name="pet_location">' . pepepet_core_location_options( $filters['pet_location'] ) . '</select>';
	$out .= '</div>';
	$out .= '<button class="pp-btn pp-btn--primary pp-search-panel__submit" type="submit">' . pepepet_core_icon( 'search' ) . '<span>جست‌وجو</span></button>';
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

	$out = '<div class="pp-category-grid">';
	foreach ( $terms as $term ) {
		$url  = add_query_arg( 'pet_type', $term->slug, $archive );
		$out .= '<a class="pp-category-tile" href="' . esc_url( $url ) . '">'
			. '<span class="pp-category-tile__icon">' . pepepet_core_icon( pepepet_core_type_icon( $term->slug ) ) . '</span>'
			. '<span class="pp-category-tile__label">' . esc_html( $term->name ) . '</span>'
			. '</a>';
	}
	return $out . '</div>';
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
 * Accessible photo gallery for the single pet template.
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
	$uid  = wp_unique_id( 'pp-gallery-' );

	if ( empty( $ids ) ) {
		return '<div class="pp-gallery pp-gallery--empty">' . pepepet_core_placeholder_html( 'pp-gallery__placeholder' ) . '</div>';
	}

	$count = count( $ids );
	$out   = '<div class="pp-gallery" data-pp-gallery role="region" aria-label="' . esc_attr( 'تصاویر ' . $name ) . '">';
	$out  .= '<ul class="pp-gallery__track" id="' . esc_attr( $uid . '-track' ) . '" tabindex="0">';
	foreach ( $ids as $index => $id ) {
		$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
		if ( '' === $alt ) {
			$alt = 'تصویر ' . pepepet_core_fa_digits( $index + 1 ) . ' از ' . $name;
		}
		$attrs = array(
			'class'    => 'pp-gallery__img',
			'loading'  => 0 === $index ? 'eager' : 'lazy',
			'decoding' => 'async',
			'alt'      => $alt,
		);
		if ( 0 === $index ) {
			$attrs['fetchpriority'] = 'high';
		}
		$out .= '<li class="pp-gallery__slide" id="' . esc_attr( $uid . '-slide-' . ( $index + 1 ) ) . '">' . wp_get_attachment_image( $id, 'pepepet-gallery', false, $attrs ) . '</li>';
	}
	$out .= '</ul>';

	if ( $count > 1 ) {
		$out .= '<div class="pp-gallery__controls">';
		$out .= '<button class="pp-gallery__btn" type="button" data-pp-gallery-prev aria-label="تصویر قبلی" aria-controls="' . esc_attr( $uid . '-track' ) . '">' . pepepet_core_icon( 'chevron-right' ) . '</button>';
		$out .= '<p class="pp-gallery__counter" data-pp-gallery-counter aria-live="polite">' . esc_html( pepepet_core_fa_digits( 1 ) . ' از ' . pepepet_core_fa_digits( $count ) ) . '</p>';
		$out .= '<button class="pp-gallery__btn" type="button" data-pp-gallery-next aria-label="تصویر بعدی" aria-controls="' . esc_attr( $uid . '-track' ) . '">' . pepepet_core_icon( 'chevron-left' ) . '</button>';
		$out .= '</div>';
	}
	return $out . '</div>';
}

/**
 * Story details for a pet (needs, temperament, ideal home, caretaker health info).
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
		'needs'       => array(
			'title' => 'نیازهای مراقبتی',
			'icon'  => 'info',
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

	$out = '';
	foreach ( $sections as $key => $meta ) {
		$value = (string) pepepet_core_get_meta( $post_id, $key, '' );
		if ( '' === trim( $value ) ) {
			continue;
		}
		$out .= '<section class="pp-detail">';
		$out .= '<h2 class="pp-detail__title">' . pepepet_core_icon( $meta['icon'] ) . '<span>' . esc_html( $meta['title'] ) . '</span></h2>';
		$out .= '<p class="pp-detail__text">' . nl2br( esc_html( $value ) ) . '</p>';
		$out .= '</section>';
	}

	$vaccinated  = (string) pepepet_core_get_meta( $post_id, 'vaccinated', '' );
	$neutered    = (string) pepepet_core_get_meta( $post_id, 'neutered', '' );
	$health_note = (string) pepepet_core_get_meta( $post_id, 'health_notes', '' );
	$yes_no      = pepepet_core_yes_no_labels();

	if ( '' !== $vaccinated || '' !== $neutered || '' !== trim( $health_note ) ) {
		$out .= '<section class="pp-detail pp-detail--health">';
		$out .= '<h2 class="pp-detail__title">' . pepepet_core_icon( 'shield-check' ) . '<span>سلامت</span></h2>';
		$out .= '<p class="pp-detail__source">' . pepepet_core_icon( 'info' ) . '<span>اطلاعات این بخش توسط واگذارکننده ارائه شده و توسط PepePet راستی‌آزمایی نشده است.</span></p>';
		$out .= '<dl class="pp-health-list">';
		if ( '' !== $vaccinated && isset( $yes_no[ $vaccinated ] ) ) {
			$out .= '<div class="pp-health-list__row"><dt>وضعیت واکسیناسیون</dt><dd>' . esc_html( $yes_no[ $vaccinated ] ) . '</dd></div>';
		}
		if ( '' !== $neutered && isset( $yes_no[ $neutered ] ) ) {
			$out .= '<div class="pp-health-list__row"><dt>عقیم‌سازی</dt><dd>' . esc_html( $yes_no[ $neutered ] ) . '</dd></div>';
		}
		$out .= '</dl>';
		if ( '' !== trim( $health_note ) ) {
			$out .= '<p class="pp-detail__text">' . nl2br( esc_html( $health_note ) ) . '</p>';
		}
		$out .= '</section>';
	}

	if ( '' === $out ) {
		return '';
	}
	return '<div class="pp-details">' . $out . '</div>';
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
 * @param int $post_id Current pet ID.
 * @return string
 */
function pepepet_core_related_html( $post_id ) {
	$post_id = (int) $post_id;
	if ( ! $post_id || 'pet' !== get_post_type( $post_id ) ) {
		return '';
	}
	$type = pepepet_core_pet_type_term( $post_id );
	$args = array(
		'post__not_in'   => array( $post_id ),
		'posts_per_page' => 3,
	);
	if ( $type ) {
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Related listings by type.
			array(
				'taxonomy' => 'pet_type',
				'field'    => 'term_id',
				'terms'    => $type->term_id,
			),
		);
	}
	$query = pepepet_core_query_pets( $args );
	if ( ! $query->have_posts() && $type ) {
		unset( $args['tax_query'] );
		$query = pepepet_core_query_pets( $args );
	}
	if ( ! $query->have_posts() ) {
		return '';
	}

	$archive = get_post_type_archive_link( 'pet' );
	$out     = '<section class="pp-related" aria-labelledby="pp-related-title">';
	$out    .= '<div class="pp-section-head"><h2 class="pp-section-head__title" id="pp-related-title">حیوانات دیگری که منتظر خانه هستند</h2><a class="pp-link-more" href="' . esc_url( $archive ) . '"><span>مشاهده همه آگهی‌ها</span>' . pepepet_core_icon( 'arrow-left' ) . '</a></div>';
	$out    .= '<div class="pp-pet-grid">';
	while ( $query->have_posts() ) {
		$query->the_post();
		$out .= pepepet_core_pet_card( get_post() );
	}
	wp_reset_postdata();
	$out .= '</div></section>';
	return $out;
}
