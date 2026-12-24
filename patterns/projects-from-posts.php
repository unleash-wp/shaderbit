<?php
/**
 * Title: Projects from your posts
 * Slug: shaderbit/projects-from-posts
 * Categories: shaderbit-sections, posts, portfolio
 * Description: The four latest posts with their featured images. Choose a category in the settings of the query.
 * Block Types: core/query
 * Viewport width: 1400
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"align":"full","className":"shaderbit-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-section"><!-- wp:query {"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Recent projects', 'shaderbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:post-template {"className":"is-style-projects","layout":{"type":"default"}} -->
<!-- wp:post-featured-image /-->

<!-- wp:post-title {"level":3,"isLink":true,"style":{"spacing":{"margin":{"top":"1rem"}}},"fontSize":"card"} /-->

<!-- wp:post-terms {"term":"category","className":"is-style-quiet"} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'There are no posts yet.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
