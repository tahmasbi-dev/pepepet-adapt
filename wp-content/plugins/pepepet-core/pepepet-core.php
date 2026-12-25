<?php
/**
 * Plugin Name: PepePet Core
 * Plugin URI: https://pepepet.ir
 * Description: Adoption content model for PepePet: pets, taxonomies, listing fields, moderation statuses, front-end listing submission and adoption enquiries. Kept separate from the theme so listings survive a theme change.
 * Version: 1.0.0
 * Requires at least: 6.7
 * Requires PHP: 8.1
 * Author: PepePet
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: pepepet-core
 *
 * @package PepePetCore
 */

defined( 'ABSPATH' ) || exit;

define( 'PEPEPET_CORE_VERSION', '1.0.0' );
define( 'PEPEPET_CORE_FILE', __FILE__ );
define( 'PEPEPET_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'PEPEPET_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once PEPEPET_CORE_DIR . 'includes/helpers.php';
require_once PEPEPET_CORE_DIR . 'includes/dates.php';
require_once PEPEPET_CORE_DIR . 'includes/cpt.php';
require_once PEPEPET_CORE_DIR . 'includes/taxonomies.php';
require_once PEPEPET_CORE_DIR . 'includes/statuses.php';
require_once PEPEPET_CORE_DIR . 'includes/meta.php';
require_once PEPEPET_CORE_DIR . 'includes/seed.php';
require_once PEPEPET_CORE_DIR . 'includes/query.php';
require_once PEPEPET_CORE_DIR . 'includes/render.php';
require_once PEPEPET_CORE_DIR . 'includes/home.php';
require_once PEPEPET_CORE_DIR . 'includes/enquiry.php';
require_once PEPEPET_CORE_DIR . 'includes/submission.php';
require_once PEPEPET_CORE_DIR . 'includes/admin.php';
require_once PEPEPET_CORE_DIR . 'includes/blocks.php';

/**
 * Activation: register domain objects, seed terms, flush rewrites.
 */
function pepepet_core_activate() {
	pepepet_core_register_post_types();
	pepepet_core_register_taxonomies();
	pepepet_core_register_statuses();
	pepepet_core_seed_terms();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'pepepet_core_activate' );

/**
 * Deactivation: flush rewrites only. Listings and enquiries are never deleted.
 */
function pepepet_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'pepepet_core_deactivate' );

/**
 * Translate strings on init.
 */
function pepepet_core_load_textdomain() {
	load_plugin_textdomain( 'pepepet-core', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'init', 'pepepet_core_load_textdomain', 1 );
