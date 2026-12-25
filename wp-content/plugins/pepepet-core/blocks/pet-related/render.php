<?php
/**
 * PepePet related pets block.
 *
 * @package PepePetCore
 */

defined( 'ABSPATH' ) || exit;

echo pepepet_core_related_html( get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the renderer.
