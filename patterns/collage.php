<?php
/**
 * Title: Text with three pictures
 * Slug: shaderbit/collage
 * Categories: shaderbit-sections, about, gallery
 * Description: A title, three pictures that touch and a short text between them.
 * Viewport width: 1400
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"align":"full","className":"shaderbit-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-section"><!-- wp:group {"align":"wide","className":"shaderbit-collage","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide shaderbit-collage"><!-- wp:heading {"className":"shaderbit-collage__title","fontSize":"xx-large"} -->
<h2 class="wp-block-heading shaderbit-collage__title has-xx-large-font-size"><?php esc_html_e( 'One wooden stair joins two floors', 'shaderbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"shaderbit-collage__tall"} -->
<figure class="wp-block-image size-full shaderbit-collage__tall"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/white-stairs.webp' ) ); ?>" alt="<?php esc_attr_e( 'Pale concrete stairs that turn around an open well', 'shaderbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"shaderbit-collage__main"} -->
<figure class="wp-block-image size-full shaderbit-collage__main"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/stairs-hero.webp' ) ); ?>" alt="<?php esc_attr_e( 'Curved wooden stair seen from above', 'shaderbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"shaderbit-collage__small"} -->
<figure class="wp-block-image size-full shaderbit-collage__small"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/skylight.webp' ) ); ?>" alt="<?php esc_attr_e( 'Roof window with bright light falling on a white wall', 'shaderbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"shaderbit-collage__text","layout":{"type":"default"}} -->
<div class="wp-block-group shaderbit-collage__text"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Before, an elevator was the only way between the halls. Now a stair winds through the middle, wide enough to stop and look around.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'See the project', 'shaderbit' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
