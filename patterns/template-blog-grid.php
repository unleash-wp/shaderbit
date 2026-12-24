<?php
/**
 * Title: Blog in three columns
 * Slug: shaderbit/template-blog-grid
 * Template Types: home, index
 * Inserter: no
 * Viewport width: 1440
 *
 * @package Shaderbit
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","align":"full","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<main class="wp-block-group alignfull"><!-- wp:pattern {"slug":"shaderbit/hidden-journal-opening"} /-->

<!-- wp:group {"align":"full","className":"shaderbit-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull shaderbit-section"><!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"shaderbit-news","layout":{"type":"grid","minimumColumnWidth":"20rem"}} -->
<!-- wp:post-featured-image {"aspectRatio":"3/2"} /-->

<!-- wp:post-title {"level":2,"isLink":true,"fontSize":"card"} /-->

<!-- wp:post-excerpt {"excerptLength":20} /-->

<!-- wp:group {"className":"shaderbit-meta","style":{"spacing":{"blockGap":{"top":"0.25rem","left":"1.5rem"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group shaderbit-meta"><!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/calendar","style":{"dimensions":{"width":"1.25rem"}}} /-->

<!-- wp:post-date {"isLink":true} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/scheduled","style":{"dimensions":{"width":"1.25rem"}}} /-->

<!-- wp:post-time-to-read /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"paginationArrow":"chevron","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:pattern {"slug":"shaderbit/hidden-no-results"} /-->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
