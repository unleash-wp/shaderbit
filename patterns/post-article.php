<?php
/**
 * Title: Long article
 * Slug: shaderbit/post-article
 * Categories: shaderbit-pages, posts
 * Description: Facts, pictures, quote, gallery, table, steps, questions and an invitation.
 * Block Types: core/post-content
 * Post Types: post
 * Viewport width: 1000
 *
 * @package Shaderbit
 */

?>
<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'The old village school stood empty for eleven years. Today three families live in it, and the way upstairs is the best room of the house.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"shaderbit-facts-line","style":{"spacing":{"blockGap":{"top":"0.75rem","left":"2rem"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group shaderbit-facts-line"><!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/map-marker","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Riverside', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/calendar","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'March to November', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/people","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Three homes', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/home","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph -->
<p><?php esc_html_e( '410 square meters', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:heading -->
<h2 class="wp-block-heading" id="what-we-found"><?php esc_html_e( 'What we found', 'shaderbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The first visit took a whole day. We opened floors, knocked on walls and drew every crack. The brick was dry and sound. The stair was not: two beams had given way, and nobody had walked on it for years.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'A new stair in the same place would have been the cheap answer. It would also have kept the dark hall that every pupil remembered.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"lightbox":{"enabled":true},"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/steps.webp' ) ); ?>" alt="<?php esc_attr_e( 'Close view of stone steps in side light', 'shaderbit' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/><figcaption class="wp-element-caption"><?php esc_html_e( 'The stone steps at the entrance stayed. We only cleaned them.', 'shaderbit' ); ?></figcaption></figure>
<!-- /wp:image -->

<!-- wp:heading -->
<h2 class="wp-block-heading" id="light-from-above"><?php esc_html_e( 'Light from above', 'shaderbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We moved the stair by two meters and cut an opening into the roof above it. Daylight now reaches the ground floor, even in December.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:media-text {"mediaType":"image","className":"shaderbit-aside-picture"} -->
<div class="wp-block-media-text is-stacked-on-mobile shaderbit-aside-picture"><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/planks.webp' ) ); ?>" alt="<?php esc_attr_e( 'Wooden boards with a visible grain', 'shaderbit' ); ?>"/></figure><div class="wp-block-media-text__content"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Boards from the old gym', 'shaderbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The floor of the gym was too worn for a second life as a floor. Sawn into narrow strips, it became the treads and the handrail.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:media-text -->

<!-- wp:quote {"className":"is-style-statement"} -->
<blockquote class="wp-block-quote is-style-statement"><!-- wp:paragraph -->
<p><?php esc_html_e( 'You come home and look up first. That was not in the plan, it simply happened.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'One of the new residents', 'shaderbit' ); ?></cite></blockquote>
<!-- /wp:quote -->

<!-- wp:gallery {"linkTo":"none","sizeSlug":"full"} -->
<figure class="wp-block-gallery has-nested-images columns-default is-cropped"><!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/spiral.webp' ) ); ?>" alt="<?php esc_attr_e( 'Spiral stair seen from below', 'shaderbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/white-stairs.webp' ) ); ?>" alt="<?php esc_attr_e( 'Pale concrete stairs that turn around an open well', 'shaderbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/skylight.webp' ) ); ?>" alt="<?php esc_attr_e( 'Roof window with bright light falling on a white wall', 'shaderbit' ); ?>"/></figure>
<!-- /wp:image --></figure>
<!-- /wp:gallery -->

<!-- wp:heading -->
<h2 class="wp-block-heading" id="costs-and-time"><?php esc_html_e( 'Costs and time', 'shaderbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The numbers below include the work of all trades, but not the garden.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:table {"hasFixedLayout":false} -->
<figure class="wp-block-table"><table><thead><tr><th><?php esc_html_e( 'Part', 'shaderbit' ); ?></th><th><?php esc_html_e( 'Weeks', 'shaderbit' ); ?></th><th><?php esc_html_e( 'Share of the costs', 'shaderbit' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Roof and opening', 'shaderbit' ); ?></td><td><?php esc_html_e( '9', 'shaderbit' ); ?></td><td><?php esc_html_e( '31 %', 'shaderbit' ); ?></td></tr><tr><td><?php esc_html_e( 'Stair and floors', 'shaderbit' ); ?></td><td><?php esc_html_e( '12', 'shaderbit' ); ?></td><td><?php esc_html_e( '27 %', 'shaderbit' ); ?></td></tr><tr><td><?php esc_html_e( 'Windows', 'shaderbit' ); ?></td><td><?php esc_html_e( '5', 'shaderbit' ); ?></td><td><?php esc_html_e( '18 %', 'shaderbit' ); ?></td></tr><tr><td><?php esc_html_e( 'Pipes, cables, heating', 'shaderbit' ); ?></td><td><?php esc_html_e( '10', 'shaderbit' ); ?></td><td><?php esc_html_e( '24 %', 'shaderbit' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:heading -->
<h2 class="wp-block-heading" id="how-to-start-with-an-old-house"><?php esc_html_e( 'How to start with an old house', 'shaderbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Many owners ask us what they should do first. This order has worked well:', 'shaderbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"ordered":true} -->
<ol class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Look for water damage before you think about rooms.', 'shaderbit' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Have the beams checked by an engineer.', 'shaderbit' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Decide which three things must stay.', 'shaderbit' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Plan the light, then the walls.', 'shaderbit' ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading" id="questions-we-often-hear"><?php esc_html_e( 'Questions we often hear', 'shaderbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:accordion -->
<div role="group" class="wp-block-accordion"><!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'Did the building have to stay as it was?', 'shaderbit' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Only the front facing the street is protected. Inside we were free to change the rooms.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'How warm is the house in winter?', 'shaderbit' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:paragraph -->
<p><?php esc_html_e( 'The roof and the cellar ceiling are insulated. The brick walls were left open on purpose.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'Can I visit the stair?', 'shaderbit' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes, once a year on open house day. Write to us, and we tell you the date.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item --></div>
<!-- /wp:accordion -->

<!-- wp:group {"className":"shaderbit-call is-style-section-light","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group shaderbit-call is-style-section-light"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'You own an old building?', 'shaderbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Send us a few photos and the address. We tell you what we would look at first.', 'shaderbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Write to us', 'shaderbit' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
