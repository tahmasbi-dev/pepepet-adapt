<?php
/**
 * Pet custom post type.
 *
 * @package PepePetCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the `pet` post type.
 */
function pepepet_core_register_post_types() {
	$labels = array(
		'name'                  => 'حیوانات آماده واگذاری',
		'singular_name'         => 'حیوان',
		'menu_name'             => 'آگهی‌های واگذاری',
		'name_admin_bar'        => 'آگهی واگذاری',
		'add_new'               => 'افزودن آگهی',
		'add_new_item'          => 'افزودن آگهی واگذاری',
		'new_item'              => 'آگهی واگذاری جدید',
		'edit_item'             => 'ویرایش آگهی واگذاری',
		'view_item'             => 'مشاهده آگهی',
		'all_items'             => 'همه آگهی‌ها',
		'search_items'          => 'جست‌وجوی آگهی‌ها',
		'not_found'             => 'آگهی‌ای پیدا نشد.',
		'not_found_in_trash'    => 'آگهی‌ای در زباله‌دان نیست.',
		'featured_image'        => 'تصویر اصلی',
		'set_featured_image'    => 'انتخاب تصویر اصلی',
		'remove_featured_image' => 'حذف تصویر اصلی',
		'use_featured_image'    => 'استفاده به‌عنوان تصویر اصلی',
		'archives'              => 'فهرست آگهی‌ها',
		'item_published'        => 'آگهی منتشر شد.',
		'item_updated'          => 'آگهی به‌روز شد.',
	);

	register_post_type(
		'pet',
		array(
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'has_archive'        => 'pets',
			'rewrite'            => array(
				'slug'       => 'pets',
				'with_front' => false,
			),
			'menu_icon'          => 'dashicons-heart',
			'menu_position'      => 5,
			'supports'           => array( 'title', 'editor', 'thumbnail', 'author', 'revisions' ),
			'taxonomies'         => array( 'pet_type', 'pet_location' ),
			'capability_type'    => 'post',
			'map_meta_cap'       => true,
			'hierarchical'       => false,
		)
	);
}
add_action( 'init', 'pepepet_core_register_post_types', 5 );

/**
 * Flush rewrites once after the plugin is updated.
 */
function pepepet_core_maybe_flush_rewrites() {
	if ( get_option( 'pepepet_core_rewrite_version' ) === PEPEPET_CORE_VERSION ) {
		return;
	}
	flush_rewrite_rules( false );
	update_option( 'pepepet_core_rewrite_version', PEPEPET_CORE_VERSION );
}
add_action( 'init', 'pepepet_core_maybe_flush_rewrites', 99 );
