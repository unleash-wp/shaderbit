<?php
/**
 * Title: Services in boxes
 * Slug: shaderbit/boxes
 * Categories: shaderbit-sections, services
 * Description: Five boxes of different size with pictures and colors. The whole box is a link.
 * Viewport width: 1400
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"align":"full","className":"shaderbit-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-section"><!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-bottom"><!-- wp:column {"verticalAlignment":"bottom","width":"66.66%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:66.66%"><!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'What we build', 'shaderbit' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":"33.33%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:33.33%"><!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'Five kinds of work, one small team. Whichever you choose, the people who draw your house are also the ones on site.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","className":"shaderbit-boxes","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"grid","minimumColumnWidth":"18rem"}} -->
<div class="wp-block-group alignwide shaderbit-boxes"><!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/facade.webp' ) ); ?>","gradient":"veil-ends","className":"shaderbit-box","textColor":"on-accent-3","layout":{"type":"default"}} -->
<div class="wp-block-cover shaderbit-box has-on-accent-3-color has-text-color"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/facade.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-veil-ends-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":3,"fontSize":"card"} -->
<h3 class="wp-block-heading has-card-font-size"><a href="#"><?php esc_html_e( 'New buildings', 'shaderbit' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'From the plot to the finished house, with one contact for permits, costs and the building site.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"className":"shaderbit-box is-style-section-accent","layout":{"type":"default"}} -->
<div class="wp-block-group shaderbit-box is-style-section-accent"><!-- wp:icon {"icon":"core/block-table","style":{"dimensions":{"width":"2.5rem"}}} /-->

<!-- wp:heading {"level":3,"fontSize":"card"} -->
<h3 class="wp-block-heading has-card-font-size"><a href="#"><?php esc_html_e( 'Conversions', 'shaderbit' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We keep what still works and open up what stands in the way.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"shaderbit-box is-style-section-light","layout":{"type":"default"}} -->
<div class="wp-block-group shaderbit-box is-style-section-light"><!-- wp:icon {"icon":"core/tip","style":{"dimensions":{"width":"2.5rem"}}} /-->

<!-- wp:heading {"level":3,"fontSize":"card"} -->
<h3 class="wp-block-heading has-card-font-size"><a href="#"><?php esc_html_e( 'Interiors', 'shaderbit' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Stairs, built-in shelves and light, drawn for the people who use them every day.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"shaderbit-box is-style-section-light","layout":{"type":"default"}} -->
<div class="wp-block-group shaderbit-box is-style-section-light"><!-- wp:icon {"icon":"core/map-marker","style":{"dimensions":{"width":"2.5rem"}}} /-->

<!-- wp:heading {"level":3,"fontSize":"card"} -->
<h3 class="wp-block-heading has-card-font-size"><a href="#"><?php esc_html_e( 'Studies', 'shaderbit' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Find out what your plot allows before you buy it.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/spiral.webp' ) ); ?>","gradient":"veil-ends","className":"shaderbit-box","textColor":"on-accent-3","layout":{"type":"default"}} -->
<div class="wp-block-cover shaderbit-box has-on-accent-3-color has-text-color"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/spiral.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-veil-ends-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":3,"fontSize":"card"} -->
<h3 class="wp-block-heading has-card-font-size"><a href="#"><?php esc_html_e( 'Public buildings', 'shaderbit' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Libraries and schools, tested as a wooden model before anyone builds.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
