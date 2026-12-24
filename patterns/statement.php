<?php
/**
 * Title: Text beside a picture
 * Slug: shaderbit/statement
 * Categories: shaderbit-sections, about
 * Description: A heading and two paragraphs with a picture on the right.
 * Viewport width: 1400
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"align":"full","className":"shaderbit-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-section"><!-- wp:media-text {"align":"wide","mediaPosition":"right","mediaType":"image","mediaWidth":51,"verticalAlignment":"center","imageFill":false} -->
<div class="wp-block-media-text alignwide has-media-on-the-right is-stacked-on-mobile is-vertically-aligned-center" style="grid-template-columns:auto 51%"><div class="wp-block-media-text__content"><!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Buildings that can be repaired', 'shaderbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The office began in a former bakery with one drawing table. The table is still there, and all six of us eat lunch at it.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We plan few buildings, and we visit them again after one, five and ten years. What we learn there goes into the next one.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/planks.webp' ) ); ?>" alt="<?php esc_attr_e( 'Pale wooden boards with the shadow of a tree', 'shaderbit' ); ?>"/></figure></div>
<!-- /wp:media-text --></div>
<!-- /wp:group -->
