<?php
/**
 * CPP.AI block theme functions.
 *
 * Most settings live in theme.json. This file only handles what theme.json
 * cannot: the extra stylesheet, the scroll-reveal script, the classic menu
 * location used by Max Mega Menu, the copyright-year shortcode and SVG uploads.
 *
 * @package cppai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme setup.
 */
function cppai_setup() {
	// Load the same stylesheet inside the block editor so editing matches the front end.
	add_editor_style( 'style.css' );

	// Kept so Max Mega Menu (which hooks a classic menu location) still has a location to attach to.
	register_nav_menus(
		array(
			'main-menu' => __( 'Main Menu', 'cppai' ),
		)
	);
}
add_action( 'after_setup_theme', 'cppai_setup' );

/**
 * Button sizes. Standard size comes from theme.json (styles.elements.button);
 * "Large" is a block style for hero and closing calls to action (CSS in style.css).
 */
function cppai_block_styles() {
	register_block_style(
		'core/button',
		array(
			'name'  => 'large',
			'label' => __( 'Large', 'cppai' ),
		)
	);
	register_block_style(
		'core/columns',
		array(
			'name'  => 'cards',
			'label' => __( 'Cards', 'cppai' ),
		)
	);
	register_block_style(
		'core/columns',
		array(
			'name'  => 'testimonials',
			'label' => __( 'Testimonials', 'cppai' ),
		)
	);
	register_block_style(
		'core/paragraph',
		array(
			'name'  => 'eyebrow',
			'label' => __( 'Eyebrow label', 'cppai' ),
		)
	);
}
add_action( 'init', 'cppai_block_styles' );

/**
 * Front-end assets.
 */
function cppai_enqueue_assets() {
	$theme_version = wp_get_theme()->get( 'Version' );
	$style_path    = get_template_directory() . '/style.css';
	$script_path   = get_template_directory() . '/assets/js/reveal.js';

	wp_enqueue_style(
		'cppai-style',
		get_stylesheet_uri(),
		array(),
		file_exists( $style_path ) ? (string) filemtime( $style_path ) : $theme_version
	);

	$header_js = get_template_directory() . '/assets/js/header.js';
	wp_enqueue_script(
		'cppai-header',
		get_template_directory_uri() . '/assets/js/header.js',
		array(),
		file_exists( $header_js ) ? (string) filemtime( $header_js ) : $theme_version,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_enqueue_script(
		'cppai-reveal',
		get_template_directory_uri() . '/assets/js/reveal.js',
		array(),
		file_exists( $script_path ) ? (string) filemtime( $script_path ) : $theme_version,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'cppai_enqueue_assets' );

/**
 * Tiny inline script in <head>: only hides reveal targets when JS, IntersectionObserver
 * and motion are all available, so nothing stays invisible if the main script fails.
 */
function cppai_reveal_flag() {
	echo "<script>(function(d){if('IntersectionObserver' in window&&!window.matchMedia('(prefers-reduced-motion: reduce)').matches){d.documentElement.classList.add('js-reveal');setTimeout(function(){d.documentElement.classList.add('reveal-done');},4000);}})(document);</script>\n";
}
add_action( 'wp_head', 'cppai_reveal_flag', 1 );

/**
 * [cppai_year] shortcode: block templates are static HTML, so the footer
 * copyright year comes from this. Template parts run do_shortcode().
 */
function cppai_year_shortcode() {
	return esc_html( wp_date( 'Y' ) );
}
add_shortcode( 'cppai_year', 'cppai_year_shortcode' );

/**
 * SVG uploads: previously open to every user with no sanitising.
 * Now limited to administrators. For proper sanitising install the "Safe SVG" plugin
 * and delete this function.
 *
 * @param array $mimes Allowed mime types.
 * @return array
 */
function cppai_svg_uploads( $mimes ) {
	if ( current_user_can( 'manage_options' ) ) {
		$mimes['svg'] = 'image/svg+xml';
	}
	return $mimes;
}
add_filter( 'upload_mimes', 'cppai_svg_uploads' );

/**
 * Our own blocks (Tabs, Accordion) that replace Getwid, plus the one-off
 * Tools > Replace Getwid blocks page that converts existing content.
 */
require_once get_template_directory() . '/inc/blocks.php';
require_once get_template_directory() . '/inc/getwid-migration.php';

/**
 * Main menu as a block menu, editable in Appearance > Editor > Navigation.
 */
require_once get_template_directory() . '/inc/navigation.php';
