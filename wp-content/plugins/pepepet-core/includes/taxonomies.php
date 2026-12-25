<?php
/**
 * Taxonomies: animal type and location (province > city).
 *
 * @package PepePetCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register taxonomies.
 */
function pepepet_core_register_taxonomies() {
	register_taxonomy(
		'pet_type',
		array( 'pet' ),
		array(
			'labels'            => array(
				'name'          => 'نوع حیوان',
				'singular_name' => 'نوع حیوان',
				'menu_name'     => 'نوع حیوان',
				'all_items'     => 'همه نوع‌ها',
				'edit_item'     => 'ویرایش نوع حیوان',
				'update_item'   => 'به‌روزرسانی نوع حیوان',
				'add_new_item'  => 'افزودن نوع حیوان',
				'new_item_name' => 'نام نوع حیوان جدید',
				'search_items'  => 'جست‌وجوی نوع حیوان',
			),
			'public'            => false,
			'publicly_queryable' => false,
			'show_ui'           => true,
			'show_in_menu'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'hierarchical'      => true,
			'rewrite'           => false,
			'query_var'         => false,
		)
	);

	register_taxonomy(
		'pet_location',
		array( 'pet' ),
		array(
			'labels'            => array(
				'name'          => 'استان و شهر',
				'singular_name' => 'موقعیت',
				'menu_name'     => 'استان و شهر',
				'all_items'     => 'همه موقعیت‌ها',
				'edit_item'     => 'ویرایش موقعیت',
				'update_item'   => 'به‌روزرسانی موقعیت',
				'add_new_item'  => 'افزودن شهر یا استان',
				'new_item_name' => 'نام موقعیت جدید',
				'parent_item'   => 'استان',
				'search_items'  => 'جست‌وجوی موقعیت',
			),
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'show_admin_column'  => true,
			'hierarchical'       => true,
			'meta_box_cb'        => false,
			'rewrite'            => false,
			'query_var'          => false,
		)
	);
}
add_action( 'init', 'pepepet_core_register_taxonomies', 6 );
