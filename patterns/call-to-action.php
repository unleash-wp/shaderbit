<?php
/**
 * Title: Call to action
 * Slug: shaderbit/call-to-action
 * Categories: shaderbit-sections, call-to-action
 * Description: A large sentence with a text and two buttons on the accent color.
 * Viewport width: 1400
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"align":"full","className":"shaderbit-section is-style-section-accent","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-section is-style-section-accent"><!-- wp:heading {"align":"wide","fontSize":"display"} -->
<h2 class="wp-block-heading alignwide has-display-font-size"><?php esc_html_e( 'Tell us about your plot', 'shaderbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"verticalAlignment":"bottom","align":"wide"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-bottom"><!-- wp:column {"verticalAlignment":"bottom","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:50%"><!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'The first meeting takes an hour and costs nothing. Bring a photo of the place.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom"} -->
<div class="wp-block-column is-vertically-aligned-bottom"><!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Start a project', 'shaderbit' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="tel:+15550148"><?php esc_html_e( 'Call the office', 'shaderbit' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
