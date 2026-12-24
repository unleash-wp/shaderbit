<?php
/**
 * Title: Before and after
 * Slug: shaderbit/before-after
 * Categories: shaderbit-sections, portfolio, gallery
 * Keywords: renovation, comparison, project
 * Description: A small picture of the old state and a large one of the new, with a short text below.
 * Viewport width: 1400
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"align":"full","className":"shaderbit-section","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-section"><!-- wp:heading {"align":"wide","fontSize":"xx-large"} -->
<h2 class="wp-block-heading alignwide has-xx-large-font-size"><?php esc_html_e( 'Old boards, new stairs', 'shaderbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/planks.webp' ) ); ?>" alt="<?php esc_attr_e( 'Worn wooden boards with screws, outdoors', 'shaderbit' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Before: the old boards in the yard', 'shaderbit' ); ?></figcaption></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'The boards had been outside for sixty years. We cleaned them by hand, turned them over and used them again.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet"} -->
<p class="is-style-quiet"><?php esc_html_e( 'What was too short for a step became a shelf in the library.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/stairs-hero.webp' ) ); ?>" alt="<?php esc_attr_e( 'Curved wooden stairs in a bright hall', 'shaderbit' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/><figcaption class="wp-element-caption"><?php esc_html_e( 'After: the new stairs, made from the old boards', 'shaderbit' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
