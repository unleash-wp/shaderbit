<?php
/**
 * Title: Opening of the blog
 * Slug: shaderbit/hidden-journal-opening
 * Inserter: no
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"align":"full","className":"shaderbit-intro","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-intro"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Journal', 'shaderbit' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:terms-query {"termQuery":{"perPage":6,"taxonomy":"category","order":"desc","orderBy":"count","include":[],"hideEmpty":true,"showNested":false,"inherit":false},"className":"shaderbit-topics shaderbit-topics--row"} -->
<div class="wp-block-terms-query shaderbit-topics shaderbit-topics--row"><!-- wp:term-template -->
<!-- wp:term-name {"isLink":true} /-->
<!-- /wp:term-template --></div>
<!-- /wp:terms-query --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
