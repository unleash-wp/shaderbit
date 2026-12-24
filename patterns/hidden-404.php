<?php
/**
 * Title: Page not found
 * Slug: shaderbit/hidden-404
 * Inserter: no
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"tagName":"main","align":"full","className":"shaderbit-section","layout":{"type":"constrained"}} -->
<main class="wp-block-group alignfull shaderbit-section"><!-- wp:heading {"level":1,"align":"wide"} -->
<h1 class="wp-block-heading alignwide"><?php esc_html_e( 'This page is not here', 'shaderbit' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","layout":{"type":"constrained","justifyContent":"left","contentSize":"36rem"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'It may have moved, or the address has a typing error. Search for it or start again on the home page.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php esc_attr_e( 'Search this site', 'shaderbit' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search this site', 'shaderbit' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'shaderbit' ); ?>"} /-->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'To the home page', 'shaderbit' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></main>
<!-- /wp:group -->
