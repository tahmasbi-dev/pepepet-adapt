<?php
/**
 * Listing moderation statuses for the pet post type.
 *
 * @package PepePetCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register custom post statuses.
 */
function pepepet_core_register_statuses() {
	register_post_status(
		'pepepet_adopted',
		array(
			'label'                     => 'واگذار شد',
			'public'                    => true,
			'internal'                  => false,
			'exclude_from_search'       => true,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			/* translators: %s: count */
			'label_count'               => _n_noop( 'واگذار شد <span class="count">(%s)</span>', 'واگذار شد <span class="count">(%s)</span>', 'pepepet-core' ),
		)
	);

	register_post_status(
		'pepepet_rejected',
		array(
			'label'                     => 'رد شده',
			'public'                    => false,
			'internal'                  => false,
			'exclude_from_search'       => true,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			/* translators: %s: count */
			'label_count'               => _n_noop( 'رد شده <span class="count">(%s)</span>', 'رد شده <span class="count">(%s)</span>', 'pepepet-core' ),
		)
	);

	register_post_status(
		'pepepet_needs_info',
		array(
			'label'                     => 'نیازمند تکمیل اطلاعات',
			'public'                    => false,
			'internal'                  => false,
			'exclude_from_search'       => true,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			/* translators: %s: count */
			'label_count'               => _n_noop( 'نیازمند تکمیل اطلاعات <span class="count">(%s)</span>', 'نیازمند تکمیل اطلاعات <span class="count">(%s)</span>', 'pepepet-core' ),
		)
	);
}
add_action( 'init', 'pepepet_core_register_statuses', 7 );

/**
 * Statuses that can be chosen in the admin status control.
 *
 * @return array<string,string>
 */
function pepepet_core_editable_statuses() {
	return array(
		'publish'            => 'آماده واگذاری',
		'pending'            => 'در انتظار بررسی',
		'pepepet_needs_info' => 'نیازمند تکمیل اطلاعات',
		'pepepet_adopted'    => 'واگذار شد',
		'pepepet_rejected'   => 'رد شده',
	);
}
