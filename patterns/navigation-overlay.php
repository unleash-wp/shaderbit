<?php
/**
 * Title: Menu on small screens
 * Slug: shaderbit/navigation-overlay
 * Categories: navigation
 * Description: Name of the site, the menu, the switch for dark colors and two buttons on a sheet at the side.
 * Block Types: core/template-part/navigation-overlay
 * Viewport width: 420
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"className":"shaderbit-overlay","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"backgroundColor":"base","textColor":"contrast","layout":{"type":"default"}} -->
<div class="wp-block-group shaderbit-overlay has-contrast-color has-base-background-color has-text-color has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"className":"is-style-mark"} /-->

<!-- wp:navigation-overlay-close /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"},"ariaLabel":"<?php esc_attr_e( 'Main menu', 'shaderbit' ); ?>"} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Start a project', 'shaderbit' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"tagName":"button","className":"shaderbit-color-mode"} -->
<div class="wp-block-button shaderbit-color-mode"><button type="button" class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Dark colors', 'shaderbit' ); ?></button></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
