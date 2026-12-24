<?php
/**
 * Title: Footer, compact
 * Slug: shaderbit/footer-compact
 * Categories: footer
 * Description: One line with the name of the site and the legal pages.
 * Block Types: core/template-part/footer
 * Viewport width: 1400
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"align":"full","className":"shaderbit-footer is-style-section-brand","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-footer is-style-section-brand"><!-- wp:group {"align":"wide","className":"shaderbit-footer__end","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide shaderbit-footer__end"><!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">©</p>
<!-- /wp:paragraph -->

<!-- wp:site-title {"level":0,"style":{"typography":{"fontWeight":"400","letterSpacing":"0"}},"fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayMenu":"never","style":{"spacing":{"blockGap":"1.5rem"}},"fontSize":"small","layout":{"type":"flex"},"ariaLabel":"<?php esc_attr_e( 'Legal', 'shaderbit' ); ?>"} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Legal notice', 'shaderbit' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Privacy policy', 'shaderbit' ); ?>","url":"#"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
