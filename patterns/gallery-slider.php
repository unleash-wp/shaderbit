<?php
/**
 * Title: Gallery in a row
 * Slug: shaderbit/gallery-slider
 * Categories: shaderbit-sections, gallery
 * Description: Pictures in one row that can be moved sideways.
 * Viewport width: 1400
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"align":"full","className":"shaderbit-section is-style-section-light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-section is-style-section-light"><!-- wp:heading {"align":"wide","fontSize":"xx-large"} -->
<h2 class="wp-block-heading alignwide has-xx-large-font-size"><?php esc_html_e( 'A walk through the house', 'shaderbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:gallery {"linkTo":"none","sizeSlug":"full","align":"wide","className":"is-style-slider"} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-default is-cropped is-style-slider"><!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/spiral.webp' ) ); ?>" alt="<?php esc_attr_e( 'View up into a round stairwell with glowing steps and a glass roof', 'shaderbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/white-stairs.webp' ) ); ?>" alt="<?php esc_attr_e( 'Pale concrete stairs that turn around an open well', 'shaderbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/skylight.webp' ) ); ?>" alt="<?php esc_attr_e( 'Roof window with bright light falling on a white wall', 'shaderbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/glass.webp' ) ); ?>" alt="<?php esc_attr_e( 'Front of glass and narrow metal bars', 'shaderbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/stairs-hero.webp' ) ); ?>" alt="<?php esc_attr_e( 'Curved wooden stair seen from above', 'shaderbit' ); ?>"/></figure>
<!-- /wp:image --></figure>
<!-- /wp:gallery --></div>
<!-- /wp:group -->
