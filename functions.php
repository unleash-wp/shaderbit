<?php
/**
 * Setup, styles and pattern categories of Shaderbit.
 *
 * @package Shaderbit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The stylesheets that every page needs, from general to specific.
 *
 * @return string[] Names of the files in assets/css.
 */
function shaderbit_base_styles() {
	return array( 'generic', 'elements', 'objects' );
}

/**
 * Loads the base stylesheets in the editor.
 */
function shaderbit_setup() {
	foreach ( shaderbit_base_styles() as $name ) {
		add_editor_style( "assets/css/$name.css" );
	}
}
add_action( 'after_setup_theme', 'shaderbit_setup' );

/**
 * Loads the base stylesheets on the website.
 */
function shaderbit_enqueue_styles() {
	$version = wp_get_theme( get_template() )->get( 'Version' );

	foreach ( shaderbit_base_styles() as $name ) {
		$handle = "shaderbit-$name";
		wp_enqueue_style( $handle, get_theme_file_uri( "assets/css/$name.css" ), array(), $version );
		wp_style_add_data( $handle, 'path', get_theme_file_path( "assets/css/$name.css" ) );
	}
}
add_action( 'wp_enqueue_scripts', 'shaderbit_enqueue_styles' );

/**
 * Loads the scripts for the movement of the page. Everything can be used without them.
 */
function shaderbit_enqueue_scripts() {
	$version = wp_get_theme( get_template() )->get( 'Version' );

	foreach ( array( 'header', 'reveal', 'masonry', 'search', 'toc' ) as $name ) {
		wp_enqueue_script(
			"shaderbit-$name",
			get_theme_file_uri( "assets/js/$name.js" ),
			array(),
			$version,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}

	$words = array(
		'close' => __( 'Close search', 'shaderbit' ),
		'send'  => __( 'Search', 'shaderbit' ),
	);
	wp_add_inline_script( 'shaderbit-search', 'const shaderbitSearch = ' . wp_json_encode( $words ) . ';', 'before' );

	// The choice has to be known before the first paint, so this one is in the head.
	wp_enqueue_script( 'shaderbit-color-mode', get_theme_file_uri( 'assets/js/color-mode.js' ), array(), $version, array( 'in_footer' => false ) );
}
add_action( 'wp_enqueue_scripts', 'shaderbit_enqueue_scripts' );

/**
 * Loads each stylesheet only together with the block it belongs to.
 */
function shaderbit_block_styles() {
	$files = array(
		'core/accordion'            => array( 'blocks/core-accordion' ),
		'core/archives'             => array( 'blocks/core-lists' ),
		'core/audio'                => array( 'blocks/core-media' ),
		'core/avatar'               => array( 'blocks/core-author' ),
		'core/breadcrumbs'          => array( 'blocks/core-breadcrumbs' ),
		'core/button'               => array( 'blocks/core-button', 'components/color-mode' ),
		'core/calendar'             => array( 'blocks/core-calendar' ),
		'core/categories'           => array( 'blocks/core-lists' ),
		'core/code'                 => array( 'blocks/core-text' ),
		'core/comments'             => array( 'blocks/core-comments' ),
		'core/comments-pagination'  => array( 'blocks/core-query-pagination' ),
		'core/cover'                => array( 'blocks/core-cover', 'components/boxes' ),
		'core/details'              => array( 'blocks/core-details' ),
		'core/embed'                => array( 'blocks/core-media' ),
		'core/file'                 => array( 'blocks/core-file' ),
		'core/footnotes'            => array( 'blocks/core-footnotes' ),
		'core/gallery'              => array( 'blocks/core-gallery', 'blocks/core-media' ),
		'core/group'                => array( 'blocks/core-group', 'components/header', 'components/footer', 'components/intro', 'components/post', 'components/boxes', 'components/steps', 'components/projects', 'components/collage', 'components/sidebar', 'components/article' ),
		'core/heading'              => array( 'blocks/core-heading' ),
		'core/image'                => array( 'blocks/core-image', 'blocks/core-media' ),
		'core/latest-comments'      => array( 'blocks/core-lists' ),
		'core/latest-posts'         => array( 'blocks/core-lists' ),
		'core/list'                 => array( 'blocks/core-text' ),
		'core/loginout'             => array( 'blocks/core-loginout' ),
		'core/media-text'           => array( 'blocks/core-media-text' ),
		'core/navigation'           => array( 'blocks/core-navigation' ),
		'core/page-list'            => array( 'blocks/core-lists' ),
		'core/paragraph'            => array( 'blocks/core-text' ),
		'core/post-author'          => array( 'blocks/core-author' ),
		'core/post-comments-form'   => array( 'blocks/core-comments' ),
		'core/post-excerpt'         => array( 'blocks/core-post-excerpt' ),
		'core/post-navigation-link' => array( 'components/post' ),
		'core/post-template'        => array( 'blocks/core-post-template' ),
		'core/post-terms'           => array( 'components/post' ),
		'core/post-title'           => array( 'blocks/core-heading' ),
		'core/preformatted'         => array( 'blocks/core-text' ),
		'core/pullquote'            => array( 'blocks/core-text' ),
		'core/query-pagination'     => array( 'blocks/core-query-pagination' ),
		'core/query-title'          => array( 'blocks/core-heading' ),
		'core/quote'                => array( 'blocks/core-text' ),
		'core/read-more'            => array( 'blocks/core-post-excerpt' ),
		'core/rss'                  => array( 'blocks/core-lists' ),
		'core/search'               => array( 'blocks/core-search' ),
		'core/separator'            => array( 'blocks/core-separator' ),
		'core/site-title'           => array( 'blocks/core-site-title' ),
		'core/social-links'         => array( 'blocks/core-social-links' ),
		'core/table'                => array( 'blocks/core-media', 'blocks/core-table' ),
		'core/terms-query'          => array( 'components/topics' ),
		'core/tabs'                 => array( 'blocks/core-tabs' ),
		'core/tag-cloud'            => array( 'blocks/core-tag-cloud' ),
		'core/verse'                => array( 'blocks/core-text' ),
		'core/video'                => array( 'blocks/core-media' ),
	);

	foreach ( $files as $block => $names ) {
		foreach ( $names as $name ) {
			wp_enqueue_block_style(
				$block,
				array(
					'handle' => 'shaderbit-' . basename( $name ),
					'src'    => get_theme_file_uri( "assets/css/$name.css" ),
					'path'   => get_theme_file_path( "assets/css/$name.css" ),
				)
			);
		}
	}
}
add_action( 'init', 'shaderbit_block_styles' );

/**
 * Registers the block styles that need a stylesheet. The others are in styles/blocks.
 */
function shaderbit_register_block_styles() {
	$styles = array(
		'core/categories'    => array( 'row' => __( 'Row', 'shaderbit' ) ),
		'core/gallery'       => array(
			'mosaic' => __( 'Mosaic', 'shaderbit' ),
			'slider' => __( 'Slider', 'shaderbit' ),
		),
		'core/post-template' => array(
			'masonry'  => __( 'Masonry', 'shaderbit' ),
			'lead'     => __( 'First post large', 'shaderbit' ),
			'projects' => __( 'Projects', 'shaderbit' ),
			'rows'     => __( 'Rows', 'shaderbit' ),
		),
		'core/post-terms'    => array( 'tags' => __( 'Tags', 'shaderbit' ) ),
		'core/site-title'    => array( 'mark' => __( 'With a mark', 'shaderbit' ) ),
		'core/social-links'  => array( 'rings' => __( 'Rings', 'shaderbit' ) ),
	);

	foreach ( $styles as $block => $variations ) {
		foreach ( $variations as $name => $label ) {
			register_block_style(
				$block,
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
}
add_action( 'init', 'shaderbit_register_block_styles' );

/**
 * Registers the categories in which the patterns are listed.
 */
function shaderbit_pattern_categories() {
	register_block_pattern_category( 'shaderbit-pages', array( 'label' => __( 'Shaderbit pages', 'shaderbit' ) ) );
	register_block_pattern_category( 'shaderbit-sections', array( 'label' => __( 'Shaderbit sections', 'shaderbit' ) ) );
}
add_action( 'init', 'shaderbit_pattern_categories' );

/**
 * Names every search after its label. A page with two of them stays clear in a screen reader.
 *
 * @param string $content The rendered search block.
 * @param array  $block   The parsed block.
 * @return string
 */
function shaderbit_name_search( $content, $block ) {
	$form  = new WP_HTML_Tag_Processor( $content );
	$label = $block['attrs']['label'] ?? __( 'Search', 'shaderbit' );
	if ( '' === $label || ! $form->next_tag( 'form' ) || null !== $form->get_attribute( 'aria-label' ) ) {
		return $content;
	}
	// Labels are stored escaped, and the processor escapes again.
	$form->set_attribute( 'aria-label', html_entity_decode( wp_strip_all_tags( $label ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
	return $form->get_updated_html();
}
add_filter( 'render_block_core/search', 'shaderbit_name_search', 10, 2 );
