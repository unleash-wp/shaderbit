<?php
/**
 * Title: Picture with a card
 * Slug: shaderbit/picture-card
 * Categories: shaderbit-sections, featured, call-to-action
 * Keywords: cover, image, overlay, card
 * Description: A wide picture. A card with text and a button lies in its lower corner.
 * Viewport width: 1400
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"align":"full","className":"shaderbit-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-section"><!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/hall.webp' ) ); ?>","alt":"<?php esc_attr_e( 'High hall with a ceiling of warm wood', 'shaderbit' ); ?>","dimRatio":0,"minHeight":44,"minHeightUnit":"rem","contentPosition":"bottom right","align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-cover alignwide has-custom-content-position is-position-bottom-right" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);min-height:44rem"><img class="wp-block-cover__image-background" alt="<?php esc_attr_e( 'High hall with a ceiling of warm wood', 'shaderbit' ); ?>" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hall.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"is-style-section-soft","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"1.5rem"}},"layout":{"type":"constrained","contentSize":"28rem","justifyContent":"left"}} -->
<div class="wp-block-group is-style-section-soft" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Open house on Saturday', 'shaderbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The new hall is finished. Come and see it before the first concert, from 10 am to 4 pm. The coffee is on us.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'How to get there', 'shaderbit' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->
