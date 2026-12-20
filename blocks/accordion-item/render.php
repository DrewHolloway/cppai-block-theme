<?php
/**
 * cppai/accordion-item: the parent cppai/accordion block renders the details/summary,
 * so this only outputs the item's content.
 *
 * @package cppai
 * @var string $content Inner blocks.
 */
echo '<div class="wp-block-cppai-accordion-item__content">' . $content . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- rendered blocks.
