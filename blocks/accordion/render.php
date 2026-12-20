<?php
/**
 * cppai/accordion front end. Each item is a native <details>/<summary>, so it
 * opens and closes without JavaScript, works with the keyboard and with
 * find-in-page. "One open at a time" uses the details name attribute
 * (view.js covers older browsers).
 *
 * @package cppai
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance.
 */

$cppai_items = array();
foreach ( $block->inner_blocks as $cppai_inner ) {
	if ( 'cppai/accordion-item' === $cppai_inner->name ) {
		$cppai_items[] = $cppai_inner;
	}
}
if ( ! $cppai_items ) {
	return;
}

$cppai_single     = ! isset( $attributes['singleOpen'] ) || $attributes['singleOpen'];
$cppai_name       = wp_unique_id( 'cppai-accordion-' );
$cppai_title_tags = array(
	'strong' => array(),
	'em'     => array(),
	'b'      => array(),
	'i'      => array(),
	'span'   => array( 'class' => true ),
);
$cppai_extra      = array();
if ( $cppai_single ) {
	$cppai_extra['data-single'] = 'true';
}
?>
<div <?php echo get_block_wrapper_attributes( $cppai_extra ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php foreach ( $cppai_items as $cppai_i => $cppai_item ) : ?>
		<?php
		$cppai_title = isset( $cppai_item->attributes['title'] ) ? trim( $cppai_item->attributes['title'] ) : '';
		if ( '' === wp_strip_all_tags( $cppai_title ) ) {
			/* translators: %d: item number. */
			$cppai_title = sprintf( __( 'Item %d', 'cppai' ), $cppai_i + 1 );
		}
		$cppai_open = ! empty( $cppai_item->attributes['open'] );
		?>
		<details class="wp-block-cppai-accordion-item"<?php echo $cppai_single ? ' name="' . esc_attr( $cppai_name ) . '"' : ''; ?><?php echo $cppai_open ? ' open' : ''; ?>>
			<summary class="wp-block-cppai-accordion-item__title"><span class="wp-block-cppai-accordion-item__label"><?php echo wp_kses( $cppai_title, $cppai_title_tags ); ?></span><span class="wp-block-cppai-accordion-item__icon" aria-hidden="true"></span></summary>
			<?php echo $cppai_item->render(); // phpcs:ignore WordPress.Security.EscapeOutput -- rendered blocks. ?>
		</details>
	<?php endforeach; ?>
</div>
