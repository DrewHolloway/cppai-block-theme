<?php
/**
 * cppai/tabs front end. Builds an accessible tablist from the child tabs' titles
 * and wraps each child in a tabpanel. Panels after the first start
 * hidden="until-found", so the browser's find-in-page can still reach them
 * (view.js then switches to that tab).
 *
 * @package cppai
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance.
 */

$cppai_tabs = array();
foreach ( $block->inner_blocks as $cppai_inner ) {
	if ( 'cppai/tab' === $cppai_inner->name ) {
		$cppai_tabs[] = $cppai_inner;
	}
}
if ( ! $cppai_tabs ) {
	return;
}

$cppai_id          = wp_unique_id( 'cppai-tabs-' );
$cppai_vertical    = isset( $attributes['orientation'] ) && 'vertical' === $attributes['orientation'];
$cppai_title_tags  = array(
	'strong' => array(),
	'em'     => array(),
	'b'      => array(),
	'i'      => array(),
	'span'   => array( 'class' => true ),
);
$cppai_wrapper     = get_block_wrapper_attributes(
	array(
		'class' => implode(
			' ',
			array(
				$cppai_vertical ? 'is-vertical' : 'is-horizontal',
				( isset( $attributes['justify'] ) && 'center' === $attributes['justify'] ) ? 'is-justify-center' : '',
			)
		),
	)
);
?>
<div <?php echo $cppai_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="wp-block-cppai-tabs__nav" role="tablist" aria-orientation="<?php echo $cppai_vertical ? 'vertical' : 'horizontal'; ?>">
		<?php foreach ( $cppai_tabs as $cppai_i => $cppai_tab ) : ?>
			<?php
			$cppai_title = isset( $cppai_tab->attributes['title'] ) ? trim( $cppai_tab->attributes['title'] ) : '';
			if ( '' === wp_strip_all_tags( $cppai_title ) ) {
				/* translators: %d: tab number. */
				$cppai_title = sprintf( __( 'Tab %d', 'cppai' ), $cppai_i + 1 );
			}
			?>
			<button type="button" role="tab" class="wp-block-cppai-tabs__tab" id="<?php echo esc_attr( "{$cppai_id}-tab-{$cppai_i}" ); ?>" aria-controls="<?php echo esc_attr( "{$cppai_id}-panel-{$cppai_i}" ); ?>" aria-selected="<?php echo 0 === $cppai_i ? 'true' : 'false'; ?>" tabindex="<?php echo 0 === $cppai_i ? '0' : '-1'; ?>"><?php echo wp_kses( $cppai_title, $cppai_title_tags ); ?></button>
		<?php endforeach; ?>
	</div>
	<div class="wp-block-cppai-tabs__panels">
		<?php foreach ( $cppai_tabs as $cppai_i => $cppai_tab ) : ?>
			<div class="wp-block-cppai-tabs__panel" role="tabpanel" tabindex="0" id="<?php echo esc_attr( "{$cppai_id}-panel-{$cppai_i}" ); ?>" aria-labelledby="<?php echo esc_attr( "{$cppai_id}-tab-{$cppai_i}" ); ?>"<?php echo 0 === $cppai_i ? '' : ' hidden="until-found"'; ?>>
				<?php echo $cppai_tab->render(); // phpcs:ignore WordPress.Security.EscapeOutput -- rendered blocks. ?>
			</div>
		<?php endforeach; ?>
	</div>
</div>
