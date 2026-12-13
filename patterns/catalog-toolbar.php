<?php
/**
 * Title: Catalog toolbar
 * Slug: irovy/catalog-toolbar
 * Categories: irovy
 * Inserter: no
 */

// Add-ons can swap the sorting drop-down for their own toolbar by naming a pattern.
$irovy_toolbar = (string) apply_filters( 'irovy_catalog_toolbar_pattern', '' );

if ( preg_match( '#^[a-z0-9-]+/[a-z0-9-]+$#', $irovy_toolbar ) ) {
	printf( '<!-- wp:pattern {"slug":"%s"} /-->' . "\n", esc_attr( $irovy_toolbar ) );
} else {
	echo '<!-- wp:woocommerce/catalog-sorting {"align":"wide"} /-->';
}
