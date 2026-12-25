<?php
/**
 * PepePet pet card block.
 *
 * @package PepePetCore
 */

defined( 'ABSPATH' ) || exit;

echo pepepet_core_pet_card( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the renderer.
