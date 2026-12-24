<?php
/**
 * Title: Header with menu and button
 * Slug: shaderbit/header
 * Categories: header
 * Description: Name of the site, the menu in the middle and a button.
 * Block Types: core/template-part/header
 * Viewport width: 1400
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"align":"full","className":"shaderbit-header","backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-header has-base-background-color has-background"><!-- wp:group {"align":"wide","className":"shaderbit-header__inner","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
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
