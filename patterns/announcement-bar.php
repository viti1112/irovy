<?php
/**
 * Title: Announcement bar
 * Slug: irovy/announcement-bar
 * Categories: irovy
 * Block Types: core/template-part/header
 * Description: One line of text for a sale or a delivery note. Insert it into the header.
 */
?>
<!-- wp:group {"align":"full","className":"ivs-promo","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ivs-promo"><!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php echo esc_html_x( 'Free delivery on orders over 50.', 'announcement bar', 'irovy' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
