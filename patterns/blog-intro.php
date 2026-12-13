<?php
/**
 * Title: Blog heading
 * Slug: irovy/blog-intro
 * Categories: irovy
 * Inserter: no
 * Description: H1 and introduction of the blog index, taken from the page set as "Posts page".
 */

$irovy_blog_page = (int) get_option( 'page_for_posts' );
$irovy_title     = $irovy_blog_page ? get_the_title( $irovy_blog_page ) : __( 'Journal', 'irovy' );
$irovy_intro     = $irovy_blog_page ? (string) get_post_field( 'post_excerpt', $irovy_blog_page ) : '';
?>
<!-- wp:group {"align":"wide","className":"ivs-blog-head","layout":{"type":"constrained","contentSize":"760px","justifyContent":"left"},"style":{"spacing":{"blockGap":"0.875rem","margin":{"bottom":"var:preset|spacing|60"}}}} -->
<div class="wp-block-group alignwide ivs-blog-head"><!-- wp:paragraph {"className":"ivs-eyebrow"} -->
<p class="ivs-eyebrow"><?php echo esc_html_x( 'Journal', 'blog eyebrow', 'irovy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html( $irovy_title ); ?></h1>
<!-- /wp:heading -->
<?php if ( '' !== trim( $irovy_intro ) ) : ?>

<!-- wp:paragraph {"className":"ivs-blog-head__intro"} -->
<p class="ivs-blog-head__intro"><?php echo esc_html( $irovy_intro ); ?></p>
<!-- /wp:paragraph -->
<?php endif; ?>
</div>
<!-- /wp:group -->
