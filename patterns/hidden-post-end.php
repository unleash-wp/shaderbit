<?php
/**
 * Title: Tags and neighbours of a post
 * Slug: shaderbit/hidden-post-end
 * Inserter: no
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"align":"full","className":"shaderbit-after","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-after"><!-- wp:post-terms {"term":"post_tag","className":"is-style-tags"} /-->

<!-- wp:group {"tagName":"nav","className":"shaderbit-neighbours","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"},"ariaLabel":"<?php esc_attr_e( 'More posts', 'shaderbit' ); ?>"} -->
<nav aria-label="<?php esc_attr_e( 'More posts', 'shaderbit' ); ?>" class="wp-block-group shaderbit-neighbours"><!-- wp:post-navigation-link {"type":"previous","arrow":"chevron","label":"<?php esc_attr_e( 'Earlier', 'shaderbit' ); ?>","showTitle":true} /-->

<!-- wp:post-navigation-link {"arrow":"chevron","label":"<?php esc_attr_e( 'Later', 'shaderbit' ); ?>","showTitle":true} /--></nav>
<!-- /wp:group --></div>
<!-- /wp:group -->
