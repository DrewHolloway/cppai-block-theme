<?php
/**
 * CPP.AI custom blocks (replacing Getwid): Tabs and Accordion.
 *
 * Each block lives in blocks/<name>/ with its block.json, render.php and CSS.
 * The editor script is one plain JS file (no build step).
 *
 * @package cppai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the shared scripts, then the blocks that use them.
 */
function cppai_register_blocks() {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	$ver = static function ( $rel ) use ( $dir ) {
		$path = $dir . '/' . $rel;
		return file_exists( $path ) ? (string) filemtime( $path ) : wp_get_theme()->get( 'Version' );
	};

	wp_register_script(
		'cppai-blocks-editor',
		$uri . '/assets/js/blocks-editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
		$ver( 'assets/js/blocks-editor.js' ),
		true
	);
	wp_set_script_translations( 'cppai-blocks-editor', 'cppai' );

	wp_register_script(
		'cppai-tabs-view',
		$uri . '/blocks/tabs/view.js',
		array(),
		$ver( 'blocks/tabs/view.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_register_script(
		'cppai-accordion-view',
		$uri . '/blocks/accordion/view.js',
		array(),
		$ver( 'blocks/accordion/view.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	foreach ( array( 'tabs', 'tab', 'accordion', 'accordion-item' ) as $block ) {
		register_block_type( $dir . '/blocks/' . $block );
	}
}
add_action( 'init', 'cppai_register_blocks' );
