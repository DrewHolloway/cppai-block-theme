<?php
/**
 * One-off tool: Tools > Replace Getwid blocks.
 *
 * Finds Getwid Tabs and Accordion blocks in posts, pages, reusable blocks and
 * site-editor templates, shows what it found, and on request rewrites them as
 * cppai/tabs and cppai/accordion. The inner content blocks are kept exactly as
 * they are; only the wrappers change. WordPress keeps a revision of each page,
 * so a change can be rolled back from the page's Revisions screen.
 *
 * Safe to delete this file (and its require in functions.php) once no Getwid
 * blocks remain.
 *
 * @package cppai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Posts that still contain Getwid blocks.
 *
 * @return WP_Post[]
 */
function cppai_getwid_find_posts() {
	global $wpdb;
	$ids = $wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_content LIKE %s AND post_type NOT IN ('revision') AND post_status NOT IN ('trash','auto-draft','inherit') ORDER BY post_type, post_title",
			'%' . $wpdb->esc_like( '<!-- wp:getwid/' ) . '%'
		)
	);
	return array_filter( array_map( 'get_post', $ids ) );
}

/**
 * Plain-ish title from a Getwid item's saved HTML (keeps bold/italic).
 *
 * @param array  $item  Parsed Getwid item block.
 * @param string $class Class of the span holding the title.
 * @return string
 */
function cppai_getwid_item_title( $item, $class ) {
	$title = '';
	if ( preg_match( '#class="' . preg_quote( $class, '#' ) . '"[^>]*>(.*?)</span>#s', $item['innerHTML'], $m ) ) {
		$title = $m[1];
	} elseif ( ! empty( $item['attrs']['title'] ) && is_string( $item['attrs']['title'] ) ) {
		$title = $item['attrs']['title'];
	}
	$title = wp_kses(
		$title,
		array(
			'strong' => array(),
			'em'     => array(),
			'b'      => array(),
			'i'      => array(),
		)
	);
	$title = trim( preg_replace( '#^\s*<(strong|b)>(.*)</\1>\s*$#s', '$2', $title ) ); // Whole-title bold is just the old styling.
	return $title;
}

/**
 * A parsed-block array with inner blocks, in the shape serialize_blocks() expects.
 *
 * @param string $name   Block name.
 * @param array  $attrs  Attributes.
 * @param array  $inner  Inner blocks.
 * @return array
 */
function cppai_getwid_make_block( $name, $attrs, $inner ) {
	$content = array( "\n" );
	foreach ( array_values( $inner ) as $i => $unused ) {
		if ( $i > 0 ) {
			$content[] = "\n\n";
		}
		$content[] = null;
	}
	$content[] = "\n";
	return array(
		'blockName'    => $name,
		'attrs'        => $attrs,
		'innerBlocks'  => array_values( $inner ),
		'innerHTML'    => implode( '', array_filter( $content, 'is_string' ) ),
		'innerContent' => $content,
	);
}

/**
 * Content blocks of one Getwid item. Falls back to a Custom HTML block when the
 * item has no inner blocks (so nothing is lost).
 *
 * @param array  $item    Parsed Getwid item block.
 * @param string $wrapper Class of the content div.
 * @param array  $report  Collects notes.
 * @return array
 */
function cppai_getwid_item_content( $item, $wrapper, &$report ) {
	$inner = array_values(
		array_filter(
			cppai_getwid_convert_blocks( $item['innerBlocks'], $report ),
			static function ( $b ) {
				return ! empty( $b['blockName'] ) || '' !== trim( $b['innerHTML'] );
			}
		)
	);
	if ( $inner ) {
		return $inner;
	}
	if ( preg_match( '#class="' . preg_quote( $wrapper, '#' ) . '"[^>]*>(.*)</div>\s*</div>\s*$#s', $item['innerHTML'], $m ) && '' !== trim( $m[1] ) ) {
		$report[] = 'An item had no inner blocks; its HTML was kept in a Custom HTML block.';
		$html     = trim( $m[1] );
		return array(
			array(
				'blockName'    => 'core/html',
				'attrs'        => array(),
				'innerBlocks'  => array(),
				'innerHTML'    => $html,
				'innerContent' => array( $html ),
			),
		);
	}
	return array();
}

/**
 * Recursively swap Getwid tabs/accordion blocks for CPP.AI ones.
 *
 * @param array $blocks Parsed blocks.
 * @param array $report Collects a summary of what changed.
 * @return array
 */
function cppai_getwid_convert_blocks( $blocks, &$report ) {
	foreach ( $blocks as $key => $block ) {
		$name = isset( $block['blockName'] ) ? $block['blockName'] : '';

		if ( 'getwid/tabs' === $name ) {
			$html  = $block['innerHTML'] . ( isset( $block['attrs']['layout'] ) ? ' has-layout-' . $block['attrs']['layout'] : '' );
			$attrs = array();
			if ( false !== strpos( $html, 'has-layout-vertical' ) ) {
				$attrs['orientation'] = 'vertical';
			} elseif ( false !== strpos( $html, 'has-layout-horizontal-center' ) ) {
				$attrs['justify'] = 'center';
			}
			if ( ! empty( $block['attrs']['anchor'] ) ) {
				$attrs['anchor'] = $block['attrs']['anchor'];
			}
			$tabs   = array();
			$titles = array();
			foreach ( $block['innerBlocks'] as $item ) {
				$title    = cppai_getwid_item_title( $item, 'wp-block-getwid-tabs__title' );
				$titles[] = '' === $title ? '(no title)' : wp_strip_all_tags( $title );
				$tabs[]   = cppai_getwid_make_block(
					'cppai/tab',
					array( 'title' => $title ),
					cppai_getwid_item_content( $item, 'wp-block-getwid-tabs__tab-content', $report )
				);
			}
			$report[]       = sprintf( 'Tabs (%s): %s', isset( $attrs['orientation'] ) ? 'vertical' : ( isset( $attrs['justify'] ) ? 'horizontal, centred' : 'horizontal' ), implode( ' | ', $titles ) );
			$blocks[ $key ] = cppai_getwid_make_block( 'cppai/tabs', $attrs, $tabs );
			continue;
		}

		if ( 'getwid/accordion' === $name ) {
			$attrs = array();
			if ( ! empty( $block['attrs']['anchor'] ) ) {
				$attrs['anchor'] = $block['attrs']['anchor'];
			}
			$items  = array();
			$titles = array();
			foreach ( $block['innerBlocks'] as $item ) {
				$title    = cppai_getwid_item_title( $item, 'wp-block-getwid-accordion__header-title' );
				$titles[] = '' === $title ? '(no title)' : wp_strip_all_tags( $title );
				$items[]  = cppai_getwid_make_block(
					'cppai/accordion-item',
					array( 'title' => $title ),
					cppai_getwid_item_content( $item, 'wp-block-getwid-accordion__content', $report )
				);
			}
			$report[]       = sprintf( 'Accordion: %s', implode( ' | ', $titles ) );
			$blocks[ $key ] = cppai_getwid_make_block( 'cppai/accordion', $attrs, $items );
			continue;
		}

		if ( 0 === strpos( $name, 'getwid/' ) ) {
			$report[] = sprintf( 'Not converted: %s (no CPP.AI replacement yet).', $name );
		}

		if ( ! empty( $block['innerBlocks'] ) ) {
			$blocks[ $key ]['innerBlocks'] = cppai_getwid_convert_blocks( $block['innerBlocks'], $report );
		}
	}
	return $blocks;
}

/**
 * Convert a whole post_content string.
 *
 * @param string $content Post content.
 * @return array { content: string, report: string[] }
 */
function cppai_getwid_convert_content( $content ) {
	$report = array();
	$blocks = cppai_getwid_convert_blocks( parse_blocks( $content ), $report );
	return array(
		'content' => serialize_blocks( $blocks ),
		'report'  => $report,
	);
}

/**
 * Admin page.
 */
function cppai_getwid_admin_menu() {
	add_management_page(
		__( 'Replace Getwid blocks', 'cppai' ),
		__( 'Replace Getwid blocks', 'cppai' ),
		'manage_options',
		'cppai-getwid',
		'cppai_getwid_admin_page'
	);
}
add_action( 'admin_menu', 'cppai_getwid_admin_menu' );

/**
 * Render the admin page and handle the convert action.
 */
function cppai_getwid_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	echo '<div class="wrap"><h1>' . esc_html__( 'Replace Getwid blocks', 'cppai' ) . '</h1>';

	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked below.
	if ( isset( $_POST['cppai_getwid_ids'] ) ) {
		check_admin_referer( 'cppai_getwid_convert' );
		$ids = array_map( 'absint', (array) wp_unslash( $_POST['cppai_getwid_ids'] ) );
		echo '<div class="notice notice-success"><ul>';
		foreach ( $ids as $id ) {
			$post = get_post( $id );
			if ( ! $post || ! current_user_can( 'edit_post', $id ) ) {
				continue;
			}
			$result = cppai_getwid_convert_content( $post->post_content );
			if ( $result['content'] === $post->post_content ) {
				continue;
			}
			wp_save_post_revision( $id ); // Make sure the Getwid version is kept as a revision.
			$saved = wp_update_post(
				array(
					'ID'           => $id,
					'post_content' => wp_slash( $result['content'] ),
				),
				true
			);
			printf(
				'<li>%s: <strong>%s</strong></li>',
				esc_html( get_the_title( $id ) ),
				is_wp_error( $saved ) ? esc_html( $saved->get_error_message() ) : esc_html__( 'converted', 'cppai' )
			);
		}
		echo '</ul></div>';
	}

	$posts = cppai_getwid_find_posts();
	if ( ! $posts ) {
		echo '<p>' . esc_html__( 'No Getwid blocks left. You can deactivate and delete the Getwid plugin, and delete inc/getwid-migration.php from the theme.', 'cppai' ) . '</p></div>';
		return;
	}

	echo '<p>' . esc_html__( 'These items still use Getwid blocks. Check the preview of what will be created, then convert. Each page keeps a revision of its current version, so you can restore it from the Revisions screen.', 'cppai' ) . '</p>';
	echo '<form method="post">';
	wp_nonce_field( 'cppai_getwid_convert' );
	echo '<table class="widefat striped"><thead><tr><td class="check-column"></td><th>' . esc_html__( 'Item', 'cppai' ) . '</th><th>' . esc_html__( 'Type', 'cppai' ) . '</th><th>' . esc_html__( 'What will be created', 'cppai' ) . '</th></tr></thead><tbody>';
	foreach ( $posts as $post ) {
		$result = cppai_getwid_convert_content( $post->post_content );
		printf(
			'<tr><th class="check-column"><input type="checkbox" name="cppai_getwid_ids[]" value="%1$d" checked></th><td><a href="%2$s">%3$s</a> &middot; <a href="%4$s">%5$s</a></td><td>%6$s</td><td><ul style="margin:0">%7$s</ul></td></tr>',
			(int) $post->ID,
			esc_url( (string) get_edit_post_link( $post->ID ) ),
			esc_html( get_the_title( $post ) ? get_the_title( $post ) : '#' . $post->ID ),
			esc_url( (string) get_permalink( $post ) ),
			esc_html__( 'view', 'cppai' ),
			esc_html( $post->post_type ),
			implode( '', array_map( static function ( $line ) { return '<li>' . esc_html( $line ) . '</li>'; }, $result['report'] ) )
		);
	}
	echo '</tbody></table>';
	submit_button( __( 'Convert selected', 'cppai' ) );
	echo '</form></div>';
}
