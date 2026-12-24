<?php
/**
 * Title: Footer with a drawing
 * Slug: shaderbit/footer
 * Categories: footer
 * Description: A large sentence beside a drawn house, two menus, the contact details and a last line.
 * Block Types: core/template-part/footer
 * Viewport width: 1400
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"align":"full","className":"shaderbit-footer is-style-section-brand","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-footer is-style-section-brand"><!-- wp:group {"align":"wide","className":"shaderbit-footer__call","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide shaderbit-footer__call"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"display"} -->
<h2 class="wp-block-heading has-display-font-size"><?php esc_html_e( 'Every house starts with a line', 'shaderbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Start a project', 'shaderbit' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="tel:+15550148"><?php esc_html_e( 'Call the office', 'shaderbit' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"shaderbit-drawing"} -->
<figure class="wp-block-image size-full shaderbit-drawing"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/house.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"shaderbit-footer__cells","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull shaderbit-footer__cells"><!-- wp:group {"className":"shaderbit-footer__cell","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group shaderbit-footer__cell"><!-- wp:site-title {"level":0,"className":"is-style-mark"} /-->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Drawn with care, built to be repaired.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"className":"is-style-rings","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<ul class="wp-block-social-links is-style-rings" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram"} /-->

<!-- wp:social-link {"url":"https://www.linkedin.com/","service":"linkedin"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"shaderbit-footer__cell","style":{"spacing":{"blockGap":"1.25rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group shaderbit-footer__cell"><!-- wp:heading {"level":3,"className":"shaderbit-footer__label","fontSize":"small"} -->
<h3 class="wp-block-heading shaderbit-footer__label has-small-font-size"><?php esc_html_e( 'Office', 'shaderbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:navigation {"overlayMenu":"never","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","orientation":"vertical"},"ariaLabel":"<?php esc_attr_e( 'Office', 'shaderbit' ); ?>"} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Projects', 'shaderbit' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'The office', 'shaderbit' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Journal', 'shaderbit' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Contact', 'shaderbit' ); ?>","url":"#"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"shaderbit-footer__cell","style":{"spacing":{"blockGap":"1.25rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group shaderbit-footer__cell"><!-- wp:heading {"level":3,"className":"shaderbit-footer__label","fontSize":"small"} -->
<h3 class="wp-block-heading shaderbit-footer__label has-small-font-size"><?php esc_html_e( 'Services', 'shaderbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:navigation {"overlayMenu":"never","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","orientation":"vertical"},"ariaLabel":"<?php esc_attr_e( 'Services', 'shaderbit' ); ?>"} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'New buildings', 'shaderbit' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Conversions', 'shaderbit' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Interiors', 'shaderbit' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Studies', 'shaderbit' ); ?>","url":"#"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"shaderbit-footer__cell","style":{"spacing":{"blockGap":"1.25rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group shaderbit-footer__cell"><!-- wp:heading {"level":3,"className":"shaderbit-footer__label","fontSize":"small"} -->
<h3 class="wp-block-heading shaderbit-footer__label has-small-font-size"><?php esc_html_e( 'Contact', 'shaderbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/map-marker","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph -->
<p><?php esc_html_e( '12 Bridge Street', 'shaderbit' ); ?><br><?php esc_html_e( 'Riverside', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/mobile","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph -->
<p><a href="tel:+15550148"><?php esc_html_e( '+1 555 0148', 'shaderbit' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/envelope","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph -->
<p><a href="mailto:hello@example.com"><?php esc_html_e( 'hello@example.com', 'shaderbit' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/scheduled","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Monday to Friday, 9 am to 5 pm', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"shaderbit-footer__end","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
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
