<?php
/**
 * Dynamic blocks provided by the plugin.
 *
 * @package PepePetCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Block list: folder name => editor metadata.
 *
 * @return array<string,array{title:string,icon:string,description:string}>
 */
function pepepet_core_block_definitions() {
	return array(
		'pet-search'     => array( 'title' => 'PepePet: Search panel', 'icon' => 'search', 'description' => 'Search form for the pet archive (keyword, type, location). Works without JavaScript.' ),
		'pet-categories' => array( 'title' => 'PepePet: Animal categories', 'icon' => 'grid-view', 'description' => 'Animal type tiles linked to the filtered archive.' ),
		'pet-card'       => array( 'title' => 'PepePet: Pet card', 'icon' => 'heart', 'description' => 'Listing card for one pet. Place inside a Query Loop.' ),
		'featured-pets'  => array( 'title' => 'PepePet: Featured pets', 'icon' => 'star-filled', 'description' => 'Homepage spotlight: one featured pet plus up to four supporting cards from the latest published listings.' ),
		'latest-pets'    => array( 'title' => 'PepePet: Latest pets', 'icon' => 'list-view', 'description' => 'Recent published listings, excluding pets already shown in the featured section where others exist.' ),
		'pet-archive'    => array( 'title' => 'PepePet: Pet archive', 'icon' => 'list-view', 'description' => 'Full archive: heading, count, filters, results, pagination and empty state.' ),
		'pet-gallery'    => array( 'title' => 'PepePet: Pet gallery', 'icon' => 'format-gallery', 'description' => 'Editorial photo gallery for the current pet: large photo, thumbnails and a lightbox.' ),
		'pet-meta'       => array( 'title' => 'PepePet: Pet metadata', 'icon' => 'info', 'description' => 'Species, breed, city, age and sex for the current pet. Unknown values are omitted.' ),
		'pet-about'      => array( 'title' => 'PepePet: Pet about', 'icon' => 'editor-paragraph', 'description' => 'About heading and caretaker description for the current pet, with a neutral empty state.' ),
		'pet-details'    => array( 'title' => 'PepePet: Pet details', 'icon' => 'list-view', 'description' => 'Temperament, ideal home and rehoming reason for the current pet.' ),
		'pet-facts'      => array( 'title' => 'PepePet: Pet facts', 'icon' => 'editor-ul', 'description' => 'Specifications grid for the current pet. Only attributes that exist are shown.' ),
		'pet-health'     => array( 'title' => 'PepePet: Pet health and care', 'icon' => 'heart', 'description' => 'Caretaker-reported health fields and care needs. Missing values are shown as unknown.' ),
		'pet-enquiry'    => array( 'title' => 'PepePet: Enquiry panel', 'icon' => 'email-alt', 'description' => 'Adoption enquiry panel for the current pet. Phone numbers stay private.' ),
		'pet-sticky-cta' => array( 'title' => 'PepePet: Pet sticky CTA', 'icon' => 'smartphone', 'description' => 'Mobile sticky adoption CTA that jumps to the enquiry panel.' ),
		'pet-related'    => array( 'title' => 'PepePet: Related pets', 'icon' => 'grid-view', 'description' => 'Available pets nearby or of the same type, below the current pet.' ),
		'pet-status'     => array( 'title' => 'PepePet: Status chip', 'icon' => 'yes', 'description' => 'Status label for the current pet (ready, pending, adopted, rejected).' ),
		'breadcrumbs'    => array( 'title' => 'PepePet: Breadcrumbs', 'icon' => 'arrow-left', 'description' => 'Accessible breadcrumb trail for the current page.' ),
		'related-posts'  => array( 'title' => 'PepePet: Related posts', 'icon' => 'admin-post', 'description' => 'Three articles from the same category as the current post.' ),
		'submit-listing' => array( 'title' => 'PepePet: Submit listing form', 'icon' => 'feedback', 'description' => 'Multi-step adoption listing form. Submissions go to pending review.' ),
	);
}

/**
 * Register a block category for PepePet blocks.
 *
 * @param array $categories Categories.
 * @return array
 */
function pepepet_core_block_category( $categories ) {
	return array_merge(
		array(
			array(
				'slug'  => 'pepepet',
				'title' => 'PepePet',
			),
		),
		$categories
	);
}
add_filter( 'block_categories_all', 'pepepet_core_block_category' );

/**
 * Register the shared editor script and all plugin blocks.
 */
function pepepet_core_register_blocks() {
	wp_register_script(
		'pepepet-core-blocks-editor',
		PEPEPET_CORE_URL . 'assets/blocks-editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-i18n' ),
		PEPEPET_CORE_VERSION,
		true
	);

	$localized = array();
	foreach ( pepepet_core_block_definitions() as $folder => $meta ) {
		$localized[] = array(
			'name'        => 'pepepet/' . $folder,
			'title'       => $meta['title'],
			'icon'        => $meta['icon'],
			'description' => $meta['description'],
		);
	}
	wp_localize_script( 'pepepet-core-blocks-editor', 'pepepetBlocks', $localized );

	foreach ( array_keys( pepepet_core_block_definitions() ) as $folder ) {
		$dir = PEPEPET_CORE_DIR . 'blocks/' . $folder;
		if ( file_exists( $dir . '/block.json' ) ) {
			register_block_type( $dir );
		}
	}
}
add_action( 'init', 'pepepet_core_register_blocks', 15 );

/**
 * Editor style for block placeholders.
 */
function pepepet_core_editor_styles() {
	wp_add_inline_style(
		'wp-edit-blocks',
		'.pp-block-placeholder{padding:16px;border:1px dashed #b8c4bf;border-radius:10px;background:#f6f4ee;color:#1d2e2b;font-family:system-ui,sans-serif}.pp-block-placeholder strong{display:block;margin-bottom:4px}.pp-block-placeholder p{margin:0;font-size:12px;color:#687570}'
	);
}
add_action( 'enqueue_block_editor_assets', 'pepepet_core_editor_styles' );
