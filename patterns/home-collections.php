<?php
/**
 * Title: Home collections
 * Slug: irovy/home-collections
 * Categories: irovy
 * Description: Three staggered picture tiles with numbered captions.
 */

$irovy_shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>
<!-- wp:group {"className": "ivs-collections", "layout": {"type": "default"}, "tagName": "section", "align": "full"} -->
<section class="wp-block-group alignfull ivs-collections"><!-- wp:heading {"level":2,"className":"ivs-collections__title"} -->
<h2 class="wp-block-heading ivs-collections__title"><?php echo esc_html_x( 'Three ways in', 'home collections heading', 'irovy' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className": "ivs-tiles", "layout": {"type": "default"}, "align": "wide"} -->
<div class="wp-block-group alignwide ivs-tiles"><!-- wp:group {"className": "ivs-tile", "layout": {"type": "default"}} -->
<div class="wp-block-group ivs-tile"><!-- wp:image {"className":"ivs-tile__image","sizeSlug":"full"} -->
<figure class="wp-block-image size-full ivs-tile__image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/home-tile-1.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"className":"ivs-tile__title"} -->
<h3 class="wp-block-heading ivs-tile__title"><span>01</span> <a href="<?php echo esc_url( $irovy_shop_url ); ?>"><?php echo esc_html_x( 'For the table', 'home collection name', 'irovy' ); ?></a></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className": "ivs-tile", "layout": {"type": "default"}} -->
<div class="wp-block-group ivs-tile"><!-- wp:image {"className":"ivs-tile__image","sizeSlug":"full"} -->
<figure class="wp-block-image size-full ivs-tile__image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/home-tile-2.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"className":"ivs-tile__title"} -->
<h3 class="wp-block-heading ivs-tile__title"><span>02</span> <a href="<?php echo esc_url( $irovy_shop_url ); ?>"><?php echo esc_html_x( 'For the shelf', 'home collection name', 'irovy' ); ?></a></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className": "ivs-tile", "layout": {"type": "default"}} -->
<div class="wp-block-group ivs-tile"><!-- wp:image {"className":"ivs-tile__image","sizeSlug":"full"} -->
<figure class="wp-block-image size-full ivs-tile__image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/home-tile-3.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"className":"ivs-tile__title"} -->
<h3 class="wp-block-heading ivs-tile__title"><span>03</span> <a href="<?php echo esc_url( $irovy_shop_url ); ?>"><?php echo esc_html_x( 'For giving', 'home collection name', 'irovy' ); ?></a></h3>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
