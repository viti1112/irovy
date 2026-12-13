<?php
/**
 * Translatable texts inside the HTML templates and template parts.
 *
 * Block templates are plain HTML, so their words cannot go through __(). Each such text block
 * is bound to the source "irovy/text" with a key, for example:
 *   <!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"irovy/text","args":{"key":"nothing-found"}}}}} -->
 * The English words stay in the template as a fallback; visitors see the translation.
 *
 * Search blocks in templates have their label, placeholder and button text translated the same way.
 *
 * @package Irovy
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Translated template text by key.
 *
 * @param string $key Text key used in the templates.
 * @return string|null Text, or null for an unknown key (the template's own text is shown).
 */
function irovy_shop_text( string $key ): ?string {
	$texts = array(
		'page-not-found'      => __( 'Page not found', 'irovy' ),
		'page-not-found-text' => __( 'This page does not exist or has been moved. Try searching, or head back to the homepage.', 'irovy' ),
		'back-home'           => __( 'Back to homepage', 'irovy' ),
		'home-url'            => home_url( '/' ),
		'nothing-found'       => __( 'Nothing found.', 'irovy' ),
		'articles'            => __( 'Articles', 'irovy' ),
		'no-articles'         => __( 'No articles yet.', 'irovy' ),
		'last-updated'        => __( 'Last updated', 'irovy' ),
		'footer-menu'         => _x( 'Menu', 'footer heading', 'irovy' ),
		'footer-categories'   => _x( 'Categories', 'footer heading', 'irovy' ),
		'footer-contact'      => _x( 'Contact', 'footer heading', 'irovy' ),
	);

	return $texts[ $key ] ?? null;
}

/**
 * Register the "irovy/text" binding source.
 */
function irovy_shop_register_text_source(): void {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}

	register_block_bindings_source(
		'irovy/text',
		array(
			'label'              => __( 'Theme text', 'irovy' ),
			'get_value_callback' => static function ( array $args ): ?string {
				return irovy_shop_text( (string) ( $args['key'] ?? '' ) );
			},
		)
	);
}
add_action( 'init', 'irovy_shop_register_text_source' );

/**
 * Translate the label, placeholder and button text of search blocks written in the templates.
 *
 * Only the theme's own English values are replaced; texts typed in the editor stay as they are.
 *
 * @param array<string, mixed> $block Parsed block.
 * @return array<string, mixed>
 */
function irovy_shop_translate_search_block( array $block ): array {
	if ( 'core/search' !== ( $block['blockName'] ?? '' ) ) {
		return $block;
	}

	$known = array(
		'Search'                     => __( 'Search', 'irovy' ),
		'Search…'                    => __( 'Search…', 'irovy' ),
		'Search products or brands'  => __( 'Search products or brands', 'irovy' ),
	);

	foreach ( array( 'label', 'placeholder', 'buttonText' ) as $attribute ) {
		$value = $block['attrs'][ $attribute ] ?? null;

		if ( is_string( $value ) && isset( $known[ $value ] ) ) {
			$block['attrs'][ $attribute ] = $known[ $value ];
		}
	}

	return $block;
}
add_filter( 'render_block_data', 'irovy_shop_translate_search_block' );

/**
 * Translate the labels WooCommerce's product page template stores as plain text ("Category:", "Tags:").
 *
 * They are block settings, not translatable strings, so translation plugins cannot reach them. The
 * WooCommerce translation of the same words is used.
 *
 * @param string               $html  Rendered Post Terms block.
 * @param array<string, mixed> $block Block data.
 */
function irovy_shop_translate_product_term_labels( string $html, array $block ): string {
	$term   = (string) ( $block['attrs']['term'] ?? '' );
	$prefix = (string) ( $block['attrs']['prefix'] ?? '' );
	$count  = substr_count( $html, 'rel="tag"' );

	if ( 'product_cat' === $term && 'Category:' === trim( $prefix ) ) {
		$label = _n( 'Category:', 'Categories:', max( 1, $count ), 'irovy' );
	} elseif ( 'product_tag' === $term && 'Tags:' === trim( $prefix ) ) {
		$label = _n( 'Tag:', 'Tags:', max( 1, $count ), 'irovy' );
	} else {
		return $html;
	}

	return (string) preg_replace_callback(
		'#(<span class="wp-block-post-terms__prefix">).*?(</span>)#s',
		static fn( array $m ): string => $m[1] . esc_html( $label ) . ' ' . $m[2],
		$html,
		1
	);
}
add_filter( 'render_block_core/post-terms', 'irovy_shop_translate_product_term_labels', 10, 2 );

/**
 * Translate the empty-cart sentence stored as plain text in the cart and mini-cart templates.
 *
 * @param string $html Rendered paragraph or heading.
 */
function irovy_shop_translate_empty_cart( string $html ): string {
	$english = 'Your cart is currently empty!';

	if ( ! str_contains( $html, $english ) ) {
		return $html;
	}

	return str_replace( $english, esc_html__( 'Your cart is currently empty!', 'irovy' ), $html );
}
add_filter( 'render_block_core/paragraph', 'irovy_shop_translate_empty_cart' );
add_filter( 'render_block_core/heading', 'irovy_shop_translate_empty_cart' );
