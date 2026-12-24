<?php
/**
 * Title: Page opening: Services
 * Slug: shaderbit/intro-services
 * Categories: shaderbit-sections
 * Description: Path, title and a short introduction for the top of a page. With a wide picture.
 * Viewport width: 1400
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"align":"full","className":"shaderbit-intro","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-intro"><!-- wp:breadcrumbs {"separator":"›","align":"wide"} /-->

<!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-bottom"><!-- wp:column {"verticalAlignment":"bottom","width":"58.33%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:58.33%"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Services', 'shaderbit' ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom"} -->
<div class="wp-block-column is-vertically-aligned-bottom"><!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'We take on eight buildings a year and no more. That is how we can stay with every one of them until the keys are handed over.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","align":"wide","className":"shaderbit-intro__picture"} -->
<figure class="wp-block-image alignwide size-full shaderbit-intro__picture"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/facade.webp' ) ); ?>" alt="<?php esc_attr_e( 'Two concrete towers beside a building with narrow white columns', 'shaderbit' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
