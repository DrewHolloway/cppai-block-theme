<?php
/**
 * cppai/tab: the parent cppai/tabs block renders each tab's label and panel wrapper,
 * so this only outputs the tab's content.
 *
 * @package cppai
 * @var string $content Inner blocks.
 */
echo '<div class="wp-block-cppai-tab">' . $content . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- rendered blocks.
