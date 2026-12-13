<?php
/**
 * Title: Home hero
 * Slug: irovy/home-hero
 * Categories: irovy
 * Description: Large headline beside an arched picture with a small overlapping detail.
 */

$irovy_shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>
<!-- wp:group {"className": "ivs-hero", "layout": {"type": "default"}, "tagName": "section", "align": "full"} -->
<section class="wp-block-group alignfull ivs-hero"><!-- wp:group {"className": "ivs-hero__text", "layout": {"type": "default"}} -->
<div class="wp-block-group ivs-hero__text"><!-- wp:paragraph {"className":"ivs-kicker"} -->
<p class="ivs-kicker"><?php echo esc_html_x( 'Collection 01', 'home hero kicker', 'irovy' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"ivs-hero__title"} -->
<h2 class="wp-block-heading ivs-hero__title"><?php echo esc_html_x( 'Things that grow on you', 'home hero headline', 'irovy' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ivs-hero__lead"} -->
<p class="ivs-hero__lead"><?php echo esc_html_x( 'Small runs, honest materials, made to be used every day.', 'home hero text', 'irovy' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $irovy_shop_url ); ?>"><?php echo esc_html_x( 'Explore the shop', 'home hero button', 'irovy' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:group {"className": "ivs-hero__media", "layout": {"type": "default"}} -->
<div class="wp-block-group ivs-hero__media"><!-- wp:image {"className":"ivs-hero__arch","sizeSlug":"full"} -->
<figure class="wp-block-image size-full ivs-hero__arch"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/home-hero.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:image {"className":"ivs-hero__detail","sizeSlug":"full"} -->
<figure class="wp-block-image size-full ivs-hero__detail"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/home-detail.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
