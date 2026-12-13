<?php
/**
 * Title: Footer copyright
 * Slug: irovy/footer-copyright
 * Inserter: no
 * Description: Copyright line with the current year and the site name, plus links to the shop's policy pages
 *              (refund and returns, terms, privacy) as set in WooCommerce and Settings > Privacy.
 */

$irovy_policy_ids = array_unique(
	array_filter(
		array(
			(int) get_option( 'woocommerce_refund_returns_page_id' ),
			(int) get_option( 'woocommerce_terms_page_id' ),
			(int) get_option( 'wp_page_for_privacy_policy' ),
		)
	)
);
?>
<!-- wp:group {"align":"wide","className":"ivs-footer-bottom","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.75rem 2rem"}}} -->
<div class="wp-block-group alignwide ivs-footer-bottom"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">
<?php
printf(
	/* translators: 1: current year, 2: site name. */
	esc_html__( '© %1$s %2$s. All rights reserved.', 'irovy' ),
	esc_html( gmdate( 'Y' ) ),
	esc_html( get_bloginfo( 'name' ) )
);
?>
</p>
<!-- /wp:paragraph -->
<?php if ( $irovy_policy_ids ) : ?>

<!-- wp:html -->
<ul class="ivs-footer-legal" aria-label="<?php esc_attr_e( 'Shop policies', 'irovy' ); ?>">
	<?php foreach ( $irovy_policy_ids as $irovy_policy_id ) : ?>
		<?php if ( 'publish' === get_post_status( $irovy_policy_id ) ) : ?>
			<li><a href="<?php echo esc_url( get_permalink( $irovy_policy_id ) ); ?>"><?php echo esc_html( get_the_title( $irovy_policy_id ) ); ?></a></li>
		<?php endif; ?>
	<?php endforeach; ?>
</ul>
<!-- /wp:html -->
<?php endif; ?>
</div>
<!-- /wp:group -->
