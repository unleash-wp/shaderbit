<?php
/**
 * Title: Opening with a large picture
 * Slug: shaderbit/hero-picture
 * Categories: shaderbit-sections, banner, featured
 * Description: A picture over the full width with a title, a sentence and two buttons.
 * Viewport width: 1400
 *
 * @package Shaderbit
 */

?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/stairs-hero.webp' ) ); ?>","minHeight":68,"minHeightUnit":"vh","gradient":"veil-start","align":"full","className":"shaderbit-hero","style":{"spacing":{"padding":{"top":"8rem","bottom":"4rem"}}},"textColor":"on-accent-3","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull shaderbit-hero has-on-accent-3-color has-text-color" style="padding-top:8rem;padding-bottom:4rem;min-height:68vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/stairs-hero.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-veil-start-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"44rem","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Spaces made of wood and light', 'shaderbit' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"shaderbit-hero__text"} -->
<p class="shaderbit-hero__text"><?php esc_html_e( 'We plan homes, schools and libraries and stay with you from the first sketch to the day you move in.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Start a project', 'shaderbit' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'See our projects', 'shaderbit' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
