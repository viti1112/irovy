<?php
/**
 * Front-end performance tweaks that are safe for any site.
 *
 * - Preloads the two fonts used above the fold.
 * - Lets browsers cache theme assets for as long as the file does not change
 *   (assets are versioned with filemtime in functions.php).
 *
 * Each tweak can be switched off with a filter, e.g.
 *   add_filter( 'irovy_shop_preload_fonts', '__return_false' );
 *
 * @package Irovy
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Print <link rel="preload"> for the first-paint fonts.
 */
function irovy_shop_preload_fonts(): void {
	if ( ! (bool) apply_filters( 'irovy_shop_preload_fonts', true ) || is_admin() ) {
		return;
	}

	$fonts = array(
		'assets/fonts/Manrope-latin.woff2',
		'assets/fonts/EBGaramond-latin.woff2',
	);

	foreach ( $fonts as $font ) {
		if ( ! file_exists( get_theme_file_path( $font ) ) ) {
			continue;
		}

		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( $font ) )
		);
	}
}
add_action( 'wp_head', 'irovy_shop_preload_fonts', 1 );
