<?php
/**
 * Title: Opening hours
 * Slug: shaderbit/hours
 * Categories: shaderbit-sections, contact
 * Description: A table with the hours of every day beside a short note.
 * Viewport width: 1400
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"align":"full","className":"shaderbit-section is-style-section-soft","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-section is-style-section-soft"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"41.66%"} -->
<div class="wp-block-column" style="flex-basis:41.66%"><!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'When we are here', 'shaderbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Call before you come on a Friday. We are often on site then.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:table {"hasFixedLayout":false} -->
<figure class="wp-block-table"><table><tbody><tr><th scope="row"><?php esc_html_e( 'Monday to Friday', 'shaderbit' ); ?></th><td><?php esc_html_e( '9 am to 5 pm', 'shaderbit' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Saturday and Sunday', 'shaderbit' ); ?></th><td><?php esc_html_e( 'Closed', 'shaderbit' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
