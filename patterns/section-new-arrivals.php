<?php
/**
 * Title: New arrivals
 * Slug: irovy/section-new-arrivals
 * Categories: irovy
 * Description: Newest WooCommerce products: image on warm tile, brand, title, price, add to cart.
 */

// Without WooCommerce there are no products, so no heading either.
if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}
?>
<!-- wp:group {"tagName":"section","className":"ivs-section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull ivs-section" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","className":"ivs-section-head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"},"style":{"spacing":{"blockGap":"0.75rem 1.5rem","margin":{"bottom":"2rem"}}}} -->
<div class="wp-block-group alignwide ivs-section-head" style="margin-bottom:2rem"><!-- wp:group {"style":{"spacing":{"blockGap":"0.875rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php echo esc_html_x( 'New arrivals', 'new arrivals heading', 'irovy' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"ivs-seeall","fontSize":"small"} -->
<p class="ivs-seeall has-small-font-size"><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php echo esc_html_x( 'View all →', 'link to all new products', 'irovy' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection {"queryId":0,"query":{"perPage":5,"pages":0,"offset":0,"postType":"product","order":"desc","orderBy":"date","search":"","exclude":[],"inherit":false,"taxQuery":[],"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","outofstock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true}},"tagName":"div","displayLayout":{"type":"flex","columns":5,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"align":"wide","className":"ivs-products"} -->
<div class="wp-block-woocommerce-product-collection alignwide ivs-products"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"className":"ivs-card","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group ivs-card"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"thumbnail","isDescendentOfQueryLoop":true,"className":"ivs-card-image","style":{"dimensions":{"aspectRatio":"3/4"}}} /-->

<!-- wp:group {"className":"ivs-card-body","style":{"spacing":{"blockGap":"0.375rem","padding":{"top":"1rem","left":"0.25rem","right":"0.25rem"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group ivs-card-body" style="padding-top:1rem;padding-right:0.25rem;padding-left:0.25rem"><!-- wp:post-terms {"term":"product_brand","className":"ivs-brand-label"} /-->

<!-- wp:post-title {"isLink":true,"fontSize":"large","className":"ivs-card-title","__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->

<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"fontSize":"medium","style":{"typography":{"fontWeight":"500"}}} /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-button {"isDescendentOfQueryLoop":true,"textAlign":"center","width":100,"fontSize":"small","className":"ivs-buy"} /--></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection --></section>
<!-- /wp:group -->
