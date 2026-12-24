<?php
/**
 * Title: Projects with pictures
 * Slug: shaderbit/projects
 * Categories: shaderbit-sections, portfolio, gallery
 * Description: Four projects in two rows, with one wide and one narrow picture in each.
 * Viewport width: 1400
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"align":"full","className":"shaderbit-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-section"><!-- wp:heading {"align":"wide","fontSize":"xx-large"} -->
<h2 class="wp-block-heading alignwide has-xx-large-font-size"><?php esc_html_e( 'Recent projects', 'shaderbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","className":"shaderbit-projects","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","minimumColumnWidth":"20rem"}} -->
<div class="wp-block-group alignwide shaderbit-projects"><!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/spiral.webp' ) ); ?>" alt="<?php esc_attr_e( 'View up into a round stairwell with glowing steps and a glass roof', 'shaderbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"1rem"}}},"fontSize":"card"} -->
<h3 class="wp-block-heading has-card-font-size" style="margin-top:1rem"><?php esc_html_e( 'Open Rooms Library', 'shaderbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-quiet"} -->
<p class="is-style-quiet"><?php esc_html_e( 'Library, Leipzig, 2026', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/white-stairs.webp' ) ); ?>" alt="<?php esc_attr_e( 'Pale concrete stairs that turn around an open well', 'shaderbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"1rem"}}},"fontSize":"card"} -->
<h3 class="wp-block-heading has-card-font-size" style="margin-top:1rem"><?php esc_html_e( 'Stair House', 'shaderbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-quiet"} -->
<p class="is-style-quiet"><?php esc_html_e( 'Culture, Berlin, 2025', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/skylight.webp' ) ); ?>" alt="<?php esc_attr_e( 'Roof window with bright light falling on a white wall', 'shaderbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"1rem"}}},"fontSize":"card"} -->
<h3 class="wp-block-heading has-card-font-size" style="margin-top:1rem"><?php esc_html_e( 'Attic Studio', 'shaderbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-quiet"} -->
<p class="is-style-quiet"><?php esc_html_e( 'Studio, Rostock, 2025', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/glass.webp' ) ); ?>" alt="<?php esc_attr_e( 'Front of glass and narrow metal bars', 'shaderbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"1rem"}}},"fontSize":"card"} -->
<h3 class="wp-block-heading has-card-font-size" style="margin-top:1rem"><?php esc_html_e( 'Lattice School', 'shaderbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-quiet"} -->
<p class="is-style-quiet"><?php esc_html_e( 'School, Pirna, 2024', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:buttons {"align":"wide"} -->
<div class="wp-block-buttons alignwide"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'All projects', 'shaderbit' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
