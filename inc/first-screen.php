<?php
/**
 * What the visitor sees first.
 *
 * - Catalog: the first product photos (visible without scrolling) load right away instead of lazily,
 *   and optimizer plugins (EWWW, LiteSpeed) leave them alone. The very first one is the page's
 *   largest element on phones, so the browser fetches it first.
 * - Home page: the store name in the header is the page's one H1 (the home page has no other).
 *
 * @package Irovy
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * How many catalog photos load right away: two rows of two on phones, one row on wide screens.
 *
 * Change with: add_filter( 'irovy_shop_eager_product_images', fn() => 6 );
 */
function irovy_shop_eager_product_image_count(): int {
	return max( 0, (int) apply_filters( 'irovy_shop_eager_product_images', 4 ) );
}

/**
 * Load the first product photos of a catalog page right away.
 *
 * @param string $html  Rendered Product Image block.
 * @return string
 */
function irovy_shop_eager_first_product_images( string $html ): string {
	static $done = 0;

	$is_catalog = function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() );

	if ( ! $is_catalog || $done >= irovy_shop_eager_product_image_count() ) {
		return $html;
	}

	$tags = new WP_HTML_Tag_Processor( $html );

	if ( ! $tags->next_tag( 'img' ) ) {
		return $html;
	}

	++$done;

	$tags->set_attribute( 'loading', 'eager' );
	// "skip-lazy" keeps EWWW / LiteSpeed from swapping the photo for a placeholder that waits for their script.
	$tags->add_class( 'skip-lazy' );

	if ( 1 === $done ) {
		$tags->set_attribute( 'fetchpriority', 'high' );
	}

	// Measured photo widths in the catalog grid: 147 px at 320, 106 px at 375, 122 px at 600,
	// 173 px at 768 and at most 252 px on wide screens. Without the right "sizes" the browser
	// would download the 600 px file for a 106 px photo.
	if ( null !== $tags->get_attribute( 'srcset' ) ) {
		$tags->set_attribute( 'sizes', '(max-width: 359px) 46vw, (max-width: 781px) 30vw, 260px' );
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block_woocommerce/product-image', 'irovy_shop_eager_first_product_images' );

/**
 * On the home page the header store name is printed as the H1.
 *
 * Only the header logo (class "ivs-header__logo") is changed; its look stays the same.
 *
 * @param string               $html  Rendered Site Title block.
 * @param array<string, mixed> $block Block data.
 * @return string
 */
function irovy_shop_home_h1( string $html, array $block ): string {
	$class = (string) ( $block['attrs']['className'] ?? '' );

	if ( ! is_front_page() || ! str_contains( $class, 'ivs-header__logo' ) ) {
		return $html;
	}

	$html = preg_replace( '/^(\s*)<p\b/', '$1<h1', $html, 1 );
	$html = preg_replace( '#</p>(\s*)$#', '</h1>$1', (string) $html, 1 );

	return (string) $html;
}
add_filter( 'render_block_core/site-title', 'irovy_shop_home_h1', 10, 2 );
