<?php
/**
 * Title: Latest posts
 * Slug: shaderbit/journal
 * Categories: shaderbit-sections, posts
 * Description: The latest post is large, two more stand beside it.
 * Block Types: core/query
 * Viewport width: 1400
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"align":"full","className":"shaderbit-section is-style-section-light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-section is-style-section-light"><!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'From the journal', 'shaderbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:post-template {"className":"is-style-lead","layout":{"type":"default"}} -->
<!-- wp:post-featured-image /-->

<!-- wp:post-date /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"card"} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'There are no posts yet.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
