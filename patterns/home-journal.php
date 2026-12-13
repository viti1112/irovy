<?php
/**
 * Title: Home journal
 * Slug: irovy/home-journal
 * Categories: irovy
 * Description: The three newest articles as a simple numbered list.
 */
?>
<?php if ( wp_count_posts()->publish > 0 ) : ?>
<!-- wp:group {"className": "ivs-journal", "layout": {"type": "default"}, "tagName": "section", "align": "full"} -->
<section class="wp-block-group alignfull ivs-journal"><!-- wp:heading {"level":2,"className":"ivs-journal__heading"} -->
<h2 class="wp-block-heading ivs-journal__heading"><?php echo esc_html_x( 'Notes from the journal', 'home journal heading', 'irovy' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:query {"queryId": 11, "query": {"perPage": 3, "pages": 0, "offset": 0, "postType": "post", "order": "desc", "orderBy": "date", "inherit": false, "sticky": "exclude"}, "align": "wide", "className": "ivs-journal__list"} -->
<div class="wp-block-query alignwide ivs-journal__list"><!-- wp:post-template -->
<!-- wp:post-date {"className":"ivs-kicker"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"className":"ivs-journal__title"} /-->
<!-- wp:post-excerpt {"excerptLength":18} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
<?php endif; ?>
