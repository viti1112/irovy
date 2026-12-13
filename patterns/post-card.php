<?php
/**
 * Title: Article card
 * Slug: irovy/post-card
 * Categories: irovy
 * Inserter: no
 * Description: One article in a list: image, category, title (H2), excerpt and date. Used inside the blog, archive and author templates.
 */
?>
<!-- wp:group {"tagName":"article","className":"ivs-post-card","style":{"spacing":{"blockGap":"0.625rem"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<article class="wp-block-group ivs-post-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","sizeSlug":"medium_large","className":"ivs-post-card__image"} /-->

<!-- wp:post-terms {"term":"category","className":"ivs-post-card__cat"} /-->

<!-- wp:post-title {"level":2,"isLink":true,"className":"ivs-post-card__title"} /-->

<!-- wp:post-excerpt {"excerptLength":22,"className":"ivs-post-card__excerpt"} /-->

<!-- wp:post-date {"className":"ivs-post-card__date"} /--></article>
<!-- /wp:group -->
