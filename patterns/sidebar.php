<?php
/**
 * Title: Sidebar
 * Slug: shaderbit/sidebar
 * Categories: posts
 * Block Types: core/template-part/uncategorized
 * Description: Search, latest posts, topics, tags, comments and archive.
 * Viewport width: 400
 *
 * @package Shaderbit
 */

?>
<!-- wp:group {"tagName":"aside","className":"shaderbit-sidebar","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"},"ariaLabel":"<?php esc_attr_e( 'Sidebar', 'shaderbit' ); ?>"} -->
<aside aria-label="<?php esc_attr_e( 'Sidebar', 'shaderbit' ); ?>" class="wp-block-group shaderbit-sidebar"><!-- wp:group {"className":"shaderbit-sidebar__part","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group shaderbit-sidebar__part"><!-- wp:search {"label":"<?php esc_attr_e( 'Search the journal', 'shaderbit' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search the journal', 'shaderbit' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'shaderbit' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"shaderbit-sidebar__part","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group shaderbit-sidebar__part"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/scheduled","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Latest posts', 'shaderbit' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:latest-posts {"postsToShow":4,"displayPostDate":true,"displayFeaturedImage":true,"featuredImageAlign":"left","featuredImageSizeSlug":"thumbnail","featuredImageSizeWidth":72,"featuredImageSizeHeight":72,"addLinkToFeaturedImage":false} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"shaderbit-sidebar__part","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group shaderbit-sidebar__part"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/folder","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Topics', 'shaderbit' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:terms-query {"termQuery":{"perPage":6,"taxonomy":"category","order":"desc","orderBy":"count","include":[],"hideEmpty":true,"showNested":false,"inherit":false},"className":"shaderbit-topics"} -->
<div class="wp-block-terms-query shaderbit-topics"><!-- wp:term-template -->
<!-- wp:term-name {"isLink":true} /-->

<!-- wp:term-count {"bracketType":"none"} /-->
<!-- /wp:term-template --></div>
<!-- /wp:terms-query --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"shaderbit-sidebar__part","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group shaderbit-sidebar__part"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/tag","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Tags', 'shaderbit' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:tag-cloud {"numberOfTags":12,"smallestFontSize":"1rem","largestFontSize":"1rem","className":"is-style-outline"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"blockVisibility":{"viewport":{"mobile":false}}},"className":"shaderbit-sidebar__part","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group shaderbit-sidebar__part"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/comment","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Latest comments', 'shaderbit' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:latest-comments {"commentsToShow":3,"displayAvatar":false,"displayExcerpt":false} /--></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"blockVisibility":{"viewport":{"mobile":false}}},"className":"shaderbit-sidebar__part","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group shaderbit-sidebar__part"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/calendar","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Archive', 'shaderbit' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:archives /--></div>
<!-- /wp:group --></aside>
<!-- /wp:group -->
