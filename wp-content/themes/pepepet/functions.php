<?php
/**
 * PepePet Adoption theme functions.
 *
 * Keeps only theme setup, assets, pattern categories and presentation helpers.
 * Pet data, taxonomies, submissions and enquiries live in the pepepet-core plugin.
 *
 * @package PepePet
 */

defined( 'ABSPATH' ) || exit;

define( 'PEPEPET_THEME_VERSION', '1.0.0' );

require_once get_theme_file_path( 'inc/template-tags.php' );
require_once get_theme_file_path( 'inc/icons.php' );

/**
 * Theme supports.
 */
function pepepet_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_editor_style( 'assets/css/editor.css' );

	load_theme_textdomain( 'pepepet', get_theme_file_path( 'languages' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'pepepet' ),
		)
	);

	// Image sizes used by listing cards, hero and articles.
	add_image_size( 'pepepet-card', 720, 540, true );
	add_image_size( 'pepepet-gallery', 1200, 900, true );
}
add_action( 'after_setup_theme', 'pepepet_theme_setup' );

/**
 * Front-end assets.
 */
function pepepet_enqueue_assets() {
	$theme_dir = get_theme_file_path();
	$version   = PEPEPET_THEME_VERSION;

	$main_css = 'assets/css/main.css';
	if ( file_exists( $theme_dir . '/' . $main_css ) ) {
		$version = (string) filemtime( $theme_dir . '/' . $main_css );
		$deps    = wp_style_is( 'global-styles', 'registered' ) ? array( 'global-styles' ) : array();
		wp_enqueue_style( 'pepepet-main', get_theme_file_uri( $main_css ), $deps, $version );
	}

	$scripts = array(
		'navigation'  => array( 'assets/js/navigation.js', array() ),
		'filters'     => array( 'assets/js/filters.js', array() ),
		'gallery'     => array( 'assets/js/gallery.js', array() ),
		'pet-profile' => array( 'assets/js/pet-profile.js', array() ),
		'form-steps'  => array( 'assets/js/form-steps.js', array() ),
	);

	foreach ( $scripts as $handle => $script ) {
		$path = $theme_dir . '/' . $script[0];
		if ( ! file_exists( $path ) ) {
			continue;
		}
		wp_enqueue_script(
			'pepepet-' . $handle,
			get_theme_file_uri( $script[0] ),
			$script[1],
			(string) filemtime( $path ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'pepepet_enqueue_assets', 20 );

/**
 * Preload the primary font on the front end.
 */
function pepepet_preload_font() {
	$font = get_theme_file_path( 'assets/fonts/Vazirmatn-Variable.woff2' );
	if ( ! file_exists( $font ) ) {
		return;
	}
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_theme_file_uri( 'assets/fonts/Vazirmatn-Variable.woff2' ) )
	);
}
add_action( 'wp_head', 'pepepet_preload_font', 1 );

/**
 * Pattern categories.
 */
function pepepet_register_pattern_categories() {
	register_block_pattern_category(
		'pepepet-home',
		array( 'label' => __( 'PepePet: Homepage', 'pepepet' ) )
	);
	register_block_pattern_category(
		'pepepet-pets',
		array( 'label' => __( 'PepePet: Pet listings', 'pepepet' ) )
	);
	register_block_pattern_category(
		'pepepet-pages',
		array( 'label' => __( 'PepePet: Support pages', 'pepepet' ) )
	);
}
add_action( 'init', 'pepepet_register_pattern_categories' );

/**
 * Helpful body classes for styling.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function pepepet_body_classes( $classes ) {
	$classes[] = 'pepepet-site';
	if ( function_exists( 'pepepet_core_is_pet_post_type' ) && pepepet_core_is_pet_post_type() ) {
		$classes[] = 'pepepet-pet-context';
	}
	return $classes;
}
add_filter( 'body_class', 'pepepet_body_classes' );

/**
 * Excerpt more text.
 *
 * @return string
 */
function pepepet_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'pepepet_excerpt_more' );

add_action('wp_footer', function () {
    if (!is_front_page()) return;
    ?>
    <script>
    (function () {
      var header = document.querySelector('.pp-header');
      if (!header) return;

      var threshold = 8;   // px scrolled before the bg appears
      var ticking = false;

      function update() {
        header.classList.toggle('is-scrolled', window.scrollY > threshold);
        ticking = false;
      }

      window.addEventListener('scroll', function () {
        if (!ticking) {
          window.requestAnimationFrame(update);
          ticking = true;
        }
      }, { passive: true });

      update();   // in case the page loads already scrolled (anchor / refresh)
    })();
    </script>
    <?php
});