<?php
/**
 * PepePet pet metadata block.
 *
 * @package PepePetCore
 */

defined( 'ABSPATH' ) || exit;

echo pepepet_core_profile_meta_html( get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the renderer.
