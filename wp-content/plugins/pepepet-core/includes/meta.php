<?php
/**
 * Pet meta registration and sanitising.
 *
 * @package PepePetCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta field definitions.
 *
 * @return array<string,array{type:string,sanitize:string,description:string}>
 */
function pepepet_core_meta_fields() {
	return array(
		'sex'           => array( 'type' => 'string', 'sanitize' => 'sex', 'description' => 'male or female' ),
		'age_months'    => array( 'type' => 'integer', 'sanitize' => 'age', 'description' => 'Approximate age in months' ),
		'age_approx'    => array( 'type' => 'boolean', 'sanitize' => 'bool', 'description' => 'Whether the age is approximate' ),
		'size'          => array( 'type' => 'string', 'sanitize' => 'size', 'description' => 'small, medium or large' ),
		'breed'         => array( 'type' => 'string', 'sanitize' => 'text', 'description' => 'Breed or mix, optional' ),
		'temperament'   => array( 'type' => 'string', 'sanitize' => 'textarea', 'description' => 'Temperament and behaviour' ),
		'needs'         => array( 'type' => 'string', 'sanitize' => 'textarea', 'description' => 'Care needs' ),
		'ideal_home'    => array( 'type' => 'string', 'sanitize' => 'textarea', 'description' => 'Ideal home' ),
		'reason'        => array( 'type' => 'string', 'sanitize' => 'textarea', 'description' => 'Reason for rehoming, optional' ),
		'health_notes'  => array( 'type' => 'string', 'sanitize' => 'textarea', 'description' => 'Health notes from the caretaker' ),
		'vaccinated'    => array( 'type' => 'string', 'sanitize' => 'yesno', 'description' => 'Caretaker-reported vaccination status' ),
		'neutered'      => array( 'type' => 'string', 'sanitize' => 'yesno', 'description' => 'Caretaker-reported neutering status' ),
		'caretaker_name' => array( 'type' => 'string', 'sanitize' => 'text', 'description' => 'Public display name of the caretaker' ),
		'contact_phone' => array( 'type' => 'string', 'sanitize' => 'phone', 'description' => 'Private contact phone, never public' ),
		'contact_email' => array( 'type' => 'string', 'sanitize' => 'email', 'description' => 'Private contact email, never public' ),
		'gallery'       => array( 'type' => 'array', 'sanitize' => 'ids', 'description' => 'Attachment IDs for the photo gallery' ),
	);
}

/**
 * Sanitise a meta value based on its field key.
 *
 * @param string $key   Field key.
 * @param mixed  $value Raw value.
 * @return mixed
 */
function pepepet_core_sanitize_meta_value( $key, $value ) {
	$fields = pepepet_core_meta_fields();
	$rule   = isset( $fields[ $key ] ) ? $fields[ $key ]['sanitize'] : 'text';

	switch ( $rule ) {
		case 'sex':
			return in_array( $value, array( 'male', 'female' ), true ) ? $value : '';
		case 'size':
			return in_array( $value, array( 'small', 'medium', 'large' ), true ) ? $value : '';
		case 'yesno':
			return in_array( $value, array( 'yes', 'no', 'unknown' ), true ) ? $value : '';
		case 'age':
			$value = (int) pepepet_core_en_digits( (string) $value );
			return max( 0, min( 480, $value ) );
		case 'bool':
			return ! empty( $value ) ? 1 : 0;
		case 'phone':
			return pepepet_core_normalize_phone( (string) $value );
		case 'email':
			return sanitize_email( (string) $value );
		case 'textarea':
			return sanitize_textarea_field( (string) $value );
		case 'ids':
			$ids = is_array( $value ) ? $value : explode( ',', (string) $value );
			$ids = array_map( 'absint', $ids );
			return array_values( array_unique( array_filter( $ids ) ) );
		case 'text':
		default:
			return sanitize_text_field( (string) $value );
	}
}

/**
 * Register post meta so REST and the block editor can read it.
 */
function pepepet_core_register_meta() {
	foreach ( pepepet_core_meta_fields() as $key => $field ) {
		$args = array(
			'type'              => $field['type'],
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => static function ( $value ) use ( $key ) {
				return pepepet_core_sanitize_meta_value( $key, $value );
			},
			'auth_callback'     => static function () {
				return current_user_can( 'edit_posts' );
			},
		);
		if ( 'array' === $field['type'] ) {
			$args['show_in_rest'] = array(
				'schema' => array(
					'type'  => 'array',
					'items' => array( 'type' => 'integer' ),
				),
			);
		}
		register_post_meta(
			'pet',
			'_pepepet_' . $key,
			$args
		);
	}
}
add_action( 'init', 'pepepet_core_register_meta', 8 );
