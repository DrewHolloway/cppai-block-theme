<?php
/**
 * Main navigation as a block menu (wp_navigation post).
 *
 * The header's Navigation block has no fixed menu reference, so WordPress uses the
 * most recent block menu. This creates "Main Navigation" once, matching the menu the
 * site had in Max Mega Menu, so Appearance > Editor > Navigation and the live header
 * are the same menu: edit it there and the site updates.
 *
 * @package cppai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build one navigation-link block for a page.
 *
 * @param int    $page_id Page ID.
 * @param string $label   Menu label.
 * @param string $path    Fallback path if the page no longer exists.
 * @return array{0:string,1:array} Block name and attributes.
 */
function cppai_nav_link_attrs( $page_id, $label, $path ) {
	$page = get_post( $page_id );
	if ( $page && 'page' === $page->post_type && 'publish' === $page->post_status ) {
		return array(
			'label' => $label,
			'type'  => 'page',
			'id'    => (int) $page_id,
			'url'   => get_permalink( $page_id ),
			'kind'  => 'post-type',
		);
	}
	return array(
		'label' => $label,
		'url'   => home_url( $path ),
		'kind'  => 'custom',
	);
}

/**
 * Serialised block markup for the main menu.
 *
 * @return string
 */
function cppai_main_navigation_markup() {
	$menu = array(
		array( 7, 'Home', '/', array() ),
		array(
			16,
			'About',
			'/about/',
			array(
				array( 16, 'About Us', '/about/' ),
				array( 457, 'Values', '/about/values/' ),
				array( 73, 'Security & Compliance', '/about/security-compliance/' ),
			),
		),
		array(
			75,
			'Solutions',
			'/services/',
			array(
				array( 75, 'Services', '/services/' ),
				array( 77, 'Industries', '/industries/' ),
			),
		),
		array(
			20,
			'Technology',
			'/software-products-tooling/',
			array(
				array( 20, 'Software Tooling', '/software-products-tooling/' ),
				array( 87, 'Tech Radar', '/tech-radar/' ),
			),
		),
		array( 24, 'Contact', '/contact/', array() ),
	);

	$blocks = array();
	foreach ( $menu as $item ) {
		list( $id, $label, $path, $children ) = $item;
		$attrs = cppai_nav_link_attrs( $id, $label, $path );
		if ( empty( $children ) ) {
			$blocks[] = array(
				'blockName'    => 'core/navigation-link',
				'attrs'        => $attrs,
				'innerBlocks'  => array(),
				'innerHTML'    => '',
				'innerContent' => array(),
			);
			continue;
		}
		$inner = array();
		foreach ( $children as $child ) {
			$inner[] = array(
				'blockName'    => 'core/navigation-link',
				'attrs'        => cppai_nav_link_attrs( $child[0], $child[1], $child[2] ),
				'innerBlocks'  => array(),
				'innerHTML'    => '',
				'innerContent' => array(),
			);
		}
		$blocks[] = array(
			'blockName'    => 'core/navigation-submenu',
			'attrs'        => $attrs,
			'innerBlocks'  => $inner,
			'innerHTML'    => '',
			'innerContent' => array_fill( 0, count( $inner ), null ),
		);
	}

	return serialize_blocks( $blocks );
}

/**
 * Create the "Main Navigation" block menu once.
 */
function cppai_seed_main_navigation() {
	if ( get_option( 'cppai_main_navigation_id' ) ) {
		return;
	}

	$existing = get_posts(
		array(
			'post_type'      => 'wp_navigation',
			'post_status'    => 'publish',
			'title'          => 'Main Navigation',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( $existing ) {
		update_option( 'cppai_main_navigation_id', (int) $existing[0], false );
		return;
	}

	$id = wp_insert_post(
		array(
			'post_type'    => 'wp_navigation',
			'post_status'  => 'publish',
			'post_title'   => 'Main Navigation',
			// wp_insert_post() unslashes its input, so slash it first or "\u0026" (&) loses its backslash.
			'post_content' => wp_slash( cppai_main_navigation_markup() ),
		),
		true
	);

	if ( ! is_wp_error( $id ) ) {
		update_option( 'cppai_main_navigation_id', (int) $id, false );
	}
}
add_action( 'init', 'cppai_seed_main_navigation', 20 );

/**
 * One-off repair: the first version saved "&" as "u0026" (backslash lost).
 */
function cppai_repair_main_navigation() {
	if ( get_option( 'cppai_main_navigation_repaired' ) ) {
		return;
	}
	$id = (int) get_option( 'cppai_main_navigation_id' );
	if ( $id ) {
		$post = get_post( $id );
		if ( $post && false !== strpos( $post->post_content, 'u0026' ) ) {
			$fixed = preg_replace( '/(?<!\\\\)u0026/', '\\\\u0026', $post->post_content );
			wp_update_post(
				array(
					'ID'           => $id,
					'post_content' => wp_slash( $fixed ),
				)
			);
		}
	}
	update_option( 'cppai_main_navigation_repaired', 1, false );
}
add_action( 'init', 'cppai_repair_main_navigation', 21 );

/**
 * Point any Navigation block that has no menu chosen at "Main Navigation", so the
 * header keeps using it even if other block menus are created later.
 *
 * @param array $block Parsed block.
 * @return array
 */
function cppai_default_navigation_ref( $block ) {
	if ( 'core/navigation' === $block['blockName'] && empty( $block['attrs']['ref'] ) && empty( $block['innerBlocks'] ) ) {
		$id = (int) get_option( 'cppai_main_navigation_id' );
		if ( $id && 'publish' === get_post_status( $id ) ) {
			$block['attrs']['ref'] = $id;
		}
	}
	return $block;
}
add_filter( 'render_block_data', 'cppai_default_navigation_ref' );
