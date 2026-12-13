<?php
/**
 * Irovy — block theme for WooCommerce shops.
 *
 * Blocks and shop functions live in the Irovy Tools plugin.
 *
 * Feature files (each one can be removed by deleting its line below):
 *   inc/assets.php      - base styles on every page, block styles only where used
 *   inc/performance.php - font preload, removes unused head scripts
 *   inc/first-screen.php - first catalog photos load at once; store name is the H1 on the home page
 *   inc/i18n.php        - translatable texts inside the HTML templates (block bindings) and search boxes
 *
 * @package Irovy
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_stylesheet_directory() . '/inc/assets.php';
require_once get_stylesheet_directory() . '/inc/performance.php';
require_once get_stylesheet_directory() . '/inc/first-screen.php';
require_once get_stylesheet_directory() . '/inc/i18n.php';

/**
 * Load translations and editor styles.
 */
function irovy_shop_setup(): void {
	load_theme_textdomain( 'irovy', get_stylesheet_directory() . '/languages' );
	add_editor_style( array( 'assets/css/defaults.css', 'assets/css/base.css', 'assets/css/home.css' ) );
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'irovy_shop_setup' );

/**
 * Pattern category for the theme's own patterns.
 */
function irovy_shop_register_pattern_category(): void {
	register_block_pattern_category(
		'irovy',
		array(
			'label'       => __( 'Irovy', 'irovy' ),
			'description' => __( 'Sections for the Irovy storefront.', 'irovy' ),
		)
	);
}
add_action( 'init', 'irovy_shop_register_pattern_category' );
