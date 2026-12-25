<?php
/**
 * PepePet pet gallery block.
 *
 * @package PepePetCore
 */

defined( 'ABSPATH' ) || exit;

echo pepepet_core_gallery_html( get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the renderer.
