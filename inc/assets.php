<?php
/**
 * Styles: a small base file for every page, everything else only where the block is used.
 *
 * - assets/css/base.css            always loaded (tokens, header, footer, section heads)
 * - assets/css/blocks/<name>.css   loaded only on pages that contain the matching block
 *                                  (small files are printed inline: no extra request)
 * - blocks/<block>/style.css       styles of the theme's own blocks (see block.json)
 *
 * To style another block, add a file to assets/css/blocks/ and list it in
 * irovy_shop_block_style_map().
 *
 * @package Irovy
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Which stylesheet belongs to which block.
 *
 * @return array<string,string> Block name => file name (without .css) in assets/css/blocks/.
 */
function irovy_shop_block_style_map(): array {
	return array(
		'core/navigation'                => 'navigation',
		'core/post-template'             => 'blog-cards',
		'core/post-content'              => 'article',
		'core/search'                    => 'search',
		'core/query-pagination'          => 'query-pagination',
		'woocommerce/mini-cart'          => 'mini-cart',
		'woocommerce/product-collection' => 'product-cards',
		'woocommerce/related-products'   => 'product-cards',
		'woocommerce/checkout'           => 'checkout',
		'woocommerce/cart'               => 'checkout',
		'woocommerce/add-to-cart-form'   => 'add-to-cart',
	);
}

/**
 * Version string for a theme file: changes when the file changes, so browsers can cache it for long.
 *
 * @param string $relative_path Path inside the theme.
 * @return string
 */
function irovy_shop_asset_version( string $relative_path ): string {
	$path = get_theme_file_path( $relative_path );

	return file_exists( $path ) ? (string) filemtime( $path ) : (string) wp_get_theme()->get( 'Version' );
}

/**
 * Load base.css on every page.
 */
function irovy_shop_enqueue_base_styles(): void {
	wp_enqueue_style(
		'irovy-defaults',
		get_theme_file_uri( 'assets/css/defaults.css' ),
		array(),
		irovy_shop_asset_version( 'assets/css/defaults.css' )
	);
	wp_enqueue_style(
		'irovy-base',
		get_theme_file_uri( 'assets/css/base.css' ),
		array( 'irovy-defaults' ),
		irovy_shop_asset_version( 'assets/css/base.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'irovy_shop_enqueue_base_styles' );

/**
 * Attach each block stylesheet to its block.
 */
function irovy_shop_register_block_styles(): void {
	foreach ( irovy_shop_block_style_map() as $block_name => $file ) {
		$relative = 'assets/css/blocks/' . $file . '.css';

		if ( ! file_exists( get_theme_file_path( $relative ) ) ) {
			continue;
		}

		wp_enqueue_block_style(
			$block_name,
			array(
				'handle' => 'irovy-' . $file,
				'src'    => get_theme_file_uri( $relative ),
				'path'   => get_theme_file_path( $relative ),
				'ver'    => irovy_shop_asset_version( $relative ),
			)
		);
	}
}
add_action( 'init', 'irovy_shop_register_block_styles' );

/**
 * Product page styles: only on a single product page.
 */
function irovy_shop_enqueue_product_page_styles(): void {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}

	wp_enqueue_style(
		'irovy-product-page',
		get_theme_file_uri( 'assets/css/blocks/product-page.css' ),
		array( 'irovy-base' ),
		irovy_shop_asset_version( 'assets/css/blocks/product-page.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'irovy_shop_enqueue_product_page_styles' );

/**
 * Home page sections: only on the front page.
 */
function irovy_shop_enqueue_home_styles(): void {
	if ( ! is_front_page() ) {
		return;
	}

	wp_enqueue_style(
		'irovy-home',
		get_theme_file_uri( 'assets/css/home.css' ),
		array( 'irovy-base' ),
		irovy_shop_asset_version( 'assets/css/home.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'irovy_shop_enqueue_home_styles' );
