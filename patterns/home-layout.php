<?php
/**
 * Title: Home page sections
 * Slug: irovy/home-layout
 * Inserter: no
 */

// Add-ons can offer other layouts through this filter; the values are pattern names.
$irovy_sections = (array) apply_filters(
	'irovy_home_sections',
	array(
		'irovy/home-hero',
		'irovy/home-collections',
		'irovy/section-new-arrivals',
		'irovy/home-statement',
		'irovy/home-journal',
	)
);

foreach ( $irovy_sections as $irovy_section ) {
	if ( is_string( $irovy_section ) && preg_match( '#^[a-z0-9-]+/[a-z0-9-]+$#', $irovy_section ) ) {
		printf( '<!-- wp:pattern {"slug":"%s"} /-->' . "\n", esc_attr( $irovy_section ) );
	}
}
