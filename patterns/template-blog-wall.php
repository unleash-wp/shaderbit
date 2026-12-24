<?php
/**
 * Title: Blog as a wall of pictures
 * Slug: shaderbit/template-blog-wall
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
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"is-style-masonry shaderbit-lead","layout":{"type":"default"}} -->
<!-- wp:post-featured-image /-->

<!-- wp:group {"className":"shaderbit-card","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group shaderbit-card"><!-- wp:post-terms {"term":"category","className":"shaderbit-card__topic"} /-->

<!-- wp:post-title {"level":2,"isLink":true} /-->

<!-- wp:post-date {"isLink":true} /--></div>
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
