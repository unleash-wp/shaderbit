<?php
/**
 * Title: Pictures and words as tiles
 * Slug: shaderbit/materials
 * Categories: shaderbit-sections, gallery, about
 * Keywords: bento, mosaic, grid, materials
 * Description: Tiles of different sizes with pictures, a number and short texts.
 * Viewport width: 1400
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"align":"full","className":"shaderbit-section","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-section"><!-- wp:heading {"align":"wide","fontSize":"xx-large"} -->
<h2 class="wp-block-heading alignwide has-xx-large-font-size"><?php esc_html_e( 'What we like to build with', 'shaderbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","className":"shaderbit-tiles","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"14rem"}} -->
<div class="wp-block-group alignwide shaderbit-tiles"><!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/planks.webp' ) ); ?>","alt":"<?php esc_attr_e( 'Pale wooden boards with the shadow of a tree', 'shaderbit' ); ?>","minHeight":32,"minHeightUnit":"rem","gradient":"veil-foot","contentPosition":"bottom left","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}},"layout":{"columnSpan":2,"rowSpan":2}},"textColor":"on-accent-3","layout":{"type":"default"}} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-left has-on-accent-3-color has-text-color" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);min-height:32rem"><img class="wp-block-cover__image-background" alt="<?php esc_attr_e( 'Pale wooden boards with the shadow of a tree', 'shaderbit' ); ?>" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/planks.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-veil-foot-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":3,"fontSize":"card"} -->
<h3 class="wp-block-heading has-card-font-size"><?php esc_html_e( 'Oak, used twice', 'shaderbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Boards from old barns, planed and laid again.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"className":"is-style-section-light","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-section-light" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:icon {"icon":"core/home","style":{"dimensions":{"width":"2.5rem"}}} /-->

<!-- wp:heading {"level":3,"fontSize":"card"} -->
<h3 class="wp-block-heading has-card-font-size"><?php esc_html_e( 'Clay', 'shaderbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Keeps rooms cool in summer and quiet all year.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-section-accent","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-section-accent" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"className":"is-style-figure"} -->
<p class="is-style-figure"><?php esc_html_e( '82 %', 'shaderbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'of the material in our houses comes from less than an hour away.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/glass.webp' ) ); ?>","alt":"<?php esc_attr_e( 'Front of glass and narrow metal bars', 'shaderbit' ); ?>","minHeight":16,"minHeightUnit":"rem","gradient":"veil-foot","contentPosition":"bottom left","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}},"layout":{"columnSpan":2}},"textColor":"on-accent-3","layout":{"type":"default"}} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-left has-on-accent-3-color has-text-color" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);min-height:16rem"><img class="wp-block-cover__image-background" alt="<?php esc_attr_e( 'Front of glass and narrow metal bars', 'shaderbit' ); ?>" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/glass.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-veil-foot-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":3,"fontSize":"card"} -->
<h3 class="wp-block-heading has-card-font-size"><?php esc_html_e( 'Glass', 'shaderbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'In narrow frames, so that the light gets the room.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
