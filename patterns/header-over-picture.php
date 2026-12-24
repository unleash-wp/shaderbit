<?php
/**
 * Title: Header over a picture
 * Slug: shaderbit/header-over-picture
 * Categories: header
 * Description: Lies on the first picture of the page and gets a dark ground when the page moves.
 * Block Types: core/template-part/header
 * Viewport width: 1400
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"align":"full","className":"shaderbit-header shaderbit-header\u002d\u002dover is-style-section-brand","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-header shaderbit-header--over is-style-section-brand"><!-- wp:group {"align":"wide","className":"shaderbit-header__inner","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide shaderbit-header__inner"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":48} /-->

<!-- wp:site-title {"level":0,"className":"is-style-mark"} /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"icon":"menu","className":"shaderbit-header__nav","style":{"spacing":{"blockGap":"2.25rem"}},"layout":{"type":"flex","justifyContent":"left","flexWrap":"wrap"},"ariaLabel":"<?php esc_attr_e( 'Main menu', 'shaderbit' ); ?>"} /-->

<!-- wp:buttons {"className":"shaderbit-header__action"} -->
<div class="wp-block-buttons shaderbit-header__action"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Start a project', 'shaderbit' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
