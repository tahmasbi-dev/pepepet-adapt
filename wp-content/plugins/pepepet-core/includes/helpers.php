<?php
/**
 * Shared domain helpers: labels, numbers, icons, dates.
 *
 * @package PepePetCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Shop URL for supplies handoff links.
 *
 * @return string
 */
function pepepet_core_shop_url() {
	return (string) apply_filters( 'pepepet_shop_url', 'https://pepepet.ir' );
}

/**
 * Convert Latin digits to Persian digits.
 *
 * @param string|int|float $value Value.
 * @return string
 */
function pepepet_core_fa_digits( $value ) {
	$map = array(
		'0' => '۰',
		'1' => '۱',
		'2' => '۲',
		'3' => '۳',
		'4' => '۴',
		'5' => '۵',
		'6' => '۶',
		'7' => '۷',
		'8' => '۸',
		'9' => '۹',
	);
	return strtr( (string) $value, $map );
}

/**
 * Convert Persian/Arabic-Indic digits to Latin digits (for sanitising input).
 *
 * @param string $value Value.
 * @return string
 */
function pepepet_core_en_digits( $value ) {
	$map = array(
		'۰' => '0',
		'۱' => '1',
		'۲' => '2',
		'۳' => '3',
		'۴' => '4',
		'۵' => '5',
		'۶' => '6',
		'۷' => '7',
		'۸' => '8',
		'۹' => '9',
		'٠' => '0',
		'١' => '1',
		'٢' => '2',
		'٣' => '3',
		'٤' => '4',
		'٥' => '5',
		'٦' => '6',
		'٧' => '7',
		'٨' => '8',
		'٩' => '9',
	);
	return strtr( (string) $value, $map );
}

/**
 * Persian number for display.
 *
 * @param int|float $number Number.
 * @return string
 */
function pepepet_core_num( $number ) {
	return pepepet_core_fa_digits( number_format_i18n( (float) $number ) );
}

/**
 * Inline Lucide icon from the plugin's local SVG folder.
 *
 * @param string $name  Icon file name.
 * @param string $class Extra classes.
 * @param string $label Optional accessible label.
 * @return string
 */
function pepepet_core_icon( $name, $class = '', $label = '' ) {
	$name = sanitize_file_name( $name );
	if ( ! preg_match( '/^[a-z0-9-]+$/', $name ) ) {
		return '';
	}
	$file = PEPEPET_CORE_DIR . 'assets/icons/' . $name . '.svg';
	if ( ! file_exists( $file ) ) {
		return '';
	}
	$svg = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local plugin asset.
	$svg = preg_replace( '/<!--.*?-->/s', '', $svg );
	$svg = preg_replace( '/\sclass="[^"]*"/', '', (string) $svg );
	$svg = preg_replace( '/\swidth="[^"]*"/', '', (string) $svg );
	$svg = preg_replace( '/\sheight="[^"]*"/', '', (string) $svg );

	$extra = trim( 'pp-icon ' . $class );
	$aria  = '' !== $label
		? ' role="img" aria-label="' . esc_attr( $label ) . '"'
		: ' aria-hidden="true" focusable="false"';

	$svg = preg_replace(
		'/<svg\b/',
		'<svg class="' . esc_attr( $extra ) . '" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"' . $aria,
		(string) $svg,
		1
	);
	return (string) $svg;
}

/**
 * Default animal types keyed by slug => Persian label.
 *
 * @return array<string,string>
 */
function pepepet_core_default_pet_types() {
	return array(
		'dog'    => 'سگ',
		'cat'    => 'گربه',
		'bird'   => 'پرنده',
		'rabbit' => 'خرگوش',
		'other'  => 'سایر حیوانات',
	);
}

/**
 * Icon name for an animal type slug or term.
 *
 * @param string $slug Term slug.
 * @return string
 */
function pepepet_core_type_icon( $slug ) {
	$map = array(
		'dog'    => 'dog',
		'cat'    => 'cat',
		'bird'   => 'bird',
		'rabbit' => 'rabbit',
		'other'  => 'paw-print',
	);
	$slug = sanitize_title( (string) $slug );
	return isset( $map[ $slug ] ) ? $map[ $slug ] : 'paw-print';
}

/**
 * Sex labels.
 *
 * @return array<string,string>
 */
function pepepet_core_sex_labels() {
	return array(
		'male'   => 'نر',
		'female' => 'ماده',
	);
}

/**
 * Size labels.
 *
 * @return array<string,string>
 */
function pepepet_core_size_labels() {
	return array(
		'small'  => 'کوچک',
		'medium' => 'متوسط',
		'large'  => 'بزرگ',
	);
}

/**
 * Yes/no/unknown labels (used for caretaker-provided health fields).
 *
 * @return array<string,string>
 */
function pepepet_core_yes_no_labels() {
	return array(
		'yes'     => 'بله',
		'no'      => 'خیر',
		'unknown' => 'نامشخص',
	);
}

/**
 * Age filter buckets.
 *
 * @return array<string,array{label:string,min:int,max:int}>
 */
function pepepet_core_age_ranges() {
	return array(
		'under-6' => array( 'label' => 'کمتر از ۶ ماه', 'min' => 0, 'max' => 5 ),
		'6-12'    => array( 'label' => '۶ ماه تا ۱ سال', 'min' => 6, 'max' => 11 ),
		'1-3'     => array( 'label' => '۱ تا ۳ سال', 'min' => 12, 'max' => 35 ),
		'3-8'     => array( 'label' => '۳ تا ۸ سال', 'min' => 36, 'max' => 95 ),
		'over-8'  => array( 'label' => 'بیش از ۸ سال', 'min' => 96, 'max' => 9999 ),
	);
}

/**
 * Representative months for each age bucket (used by the submission form).
 *
 * @return array<string,int>
 */
function pepepet_core_age_bucket_months() {
	return array(
		'under-6' => 3,
		'6-12'    => 9,
		'1-3'     => 24,
		'3-8'     => 60,
		'over-8'  => 120,
	);
}

/**
 * Human-readable Persian age.
 *
 * @param int  $months Age in months.
 * @param bool $approx Whether the value is approximate.
 * @return string
 */
function pepepet_core_age_label( $months, $approx = false ) {
	$months = (int) $months;
	if ( $months <= 0 ) {
		return '';
	}
	$prefix = $approx ? 'حدود ' : '';
	if ( $months < 12 ) {
		return $prefix . pepepet_core_fa_digits( $months ) . ' ماه';
	}
	$years = intdiv( $months, 12 );
	$rest  = $months % 12;
	$out   = pepepet_core_fa_digits( $years ) . ' سال';
	if ( $rest > 0 && ! $approx ) {
		$out .= ' و ' . pepepet_core_fa_digits( $rest ) . ' ماه';
	}
	return $prefix . $out;
}

/**
 * Normalise an Iranian mobile number to 09xxxxxxxxx.
 *
 * @param string $phone Raw phone.
 * @return string Normalised number or empty string when invalid.
 */
function pepepet_core_normalize_phone( $phone ) {
	$phone = pepepet_core_en_digits( (string) $phone );
	$phone = preg_replace( '/[^\d+]/', '', $phone );
	if ( ! is_string( $phone ) || '' === $phone ) {
		return '';
	}
	if ( 0 === strpos( $phone, '+98' ) ) {
		$phone = '0' . substr( $phone, 3 );
	} elseif ( 0 === strpos( $phone, '0098' ) ) {
		$phone = '0' . substr( $phone, 4 );
	} elseif ( 0 === strpos( $phone, '98' ) && 12 === strlen( $phone ) ) {
		$phone = '0' . substr( $phone, 2 );
	} elseif ( 0 === strpos( $phone, '9' ) && 10 === strlen( $phone ) ) {
		$phone = '0' . $phone;
	}
	if ( preg_match( '/^09\d{9}$/', $phone ) ) {
		return $phone;
	}
	return '';
}

/**
 * Display a phone number with Persian digits, grouped for readability.
 *
 * @param string $phone Normalised phone.
 * @return string
 */
function pepepet_core_format_phone( $phone ) {
	$phone = pepepet_core_normalize_phone( $phone );
	if ( '' === $phone ) {
		return '';
	}
	return pepepet_core_fa_digits( substr( $phone, 0, 4 ) . ' ' . substr( $phone, 4, 3 ) . ' ' . substr( $phone, 7 ) );
}

/**
 * Convert a Gregorian date to Jalali (algorithm from the public jdf library).
 *
 * @param int $gy Gregorian year.
 * @param int $gm Gregorian month.
 * @param int $gd Gregorian day.
 * @return array{0:int,1:int,2:int} [year, month, day]
 */
function pepepet_core_gregorian_to_jalali( $gy, $gm, $gd ) {
	$gy     = (int) $gy;
	$gm     = (int) $gm;
	$gd     = (int) $gd;
	$g_d_m  = array( 0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334 );
	$gy2    = ( $gm > 2 ) ? ( $gy + 1 ) : $gy;
	$days   = 355666 + ( 365 * $gy ) + intdiv( $gy2 + 3, 4 ) - intdiv( $gy2 + 99, 100 ) + intdiv( $gy2 + 399, 400 ) + $gd + $g_d_m[ $gm - 1 ];
	$jy     = -1595 + ( 33 * intdiv( $days, 12053 ) );
	$days  %= 12053;
	$jy    += 4 * intdiv( $days, 1461 );
	$days  %= 1461;
	if ( $days > 365 ) {
		$jy   += intdiv( $days - 1, 365 );
		$days  = ( $days - 1 ) % 365;
	}
	if ( $days < 186 ) {
		$jm = 1 + intdiv( $days, 31 );
		$jd = 1 + ( $days % 31 );
	} else {
		$jm = 7 + intdiv( $days - 186, 30 );
		$jd = 1 + ( ( $days - 186 ) % 30 );
	}
	return array( $jy, $jm, $jd );
}

/**
 * Central date formatter for Persian UI. Uses Jalali dates and Persian digits.
 *
 * Templates must call this helper instead of converting dates themselves.
 *
 * @param int|null $timestamp Unix timestamp (UTC). Defaults to now.
 * @param string   $style     'long' => ۱۴ آذر ۱۴۰۴, 'short' => ۱۴۰۴/۰۹/۱۴.
 * @return string
 */
function pepepet_core_date( $timestamp = null, $style = 'long' ) {
	$timestamp = null === $timestamp ? time() : (int) $timestamp;
	$gy        = (int) wp_date( 'Y', $timestamp );
	$gm        = (int) wp_date( 'n', $timestamp );
	$gd        = (int) wp_date( 'j', $timestamp );
	list( $jy, $jm, $jd ) = pepepet_core_gregorian_to_jalali( $gy, $gm, $gd );
	$months = array( 'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند' );
	if ( 'short' === $style ) {
		$out = $jy . '/' . str_pad( (string) $jm, 2, '0', STR_PAD_LEFT ) . '/' . str_pad( (string) $jd, 2, '0', STR_PAD_LEFT );
	} else {
		$out = $jd . ' ' . $months[ $jm - 1 ] . ' ' . $jy;
	}
	return (string) apply_filters( 'pepepet_core_date', pepepet_core_fa_digits( $out ), $timestamp, $style );
}

/**
 * Get a pet meta value.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Key without the _pepepet_ prefix.
 * @param mixed  $default Default.
 * @return mixed
 */
function pepepet_core_get_meta( $post_id, $key, $default = '' ) {
	$value = get_post_meta( (int) $post_id, '_pepepet_' . $key, true );
	if ( '' === $value || null === $value || array() === $value ) {
		return $default;
	}
	return $value;
}

/**
 * Whether the current request is a pet context.
 *
 * @return bool
 */
function pepepet_core_is_pet_post_type() {
	return is_singular( 'pet' ) || is_post_type_archive( 'pet' );
}

/**
 * Listing status descriptor for a pet post.
 *
 * @param int|WP_Post|null $post Post.
 * @return array{key:string,label:string,tone:string,icon:string}
 */
function pepepet_core_pet_status( $post = null ) {
	$post = get_post( $post );
	$key  = $post ? $post->post_status : 'pending';
	$map  = array(
		'publish'            => array( 'label' => 'آماده واگذاری', 'tone' => 'success', 'icon' => 'check' ),
		'pending'            => array( 'label' => 'در انتظار بررسی', 'tone' => 'warning', 'icon' => 'clock' ),
		'pepepet_adopted'    => array( 'label' => 'واگذار شد', 'tone' => 'neutral', 'icon' => 'heart' ),
		'pepepet_rejected'   => array( 'label' => 'رد شده', 'tone' => 'danger', 'icon' => 'x' ),
		'pepepet_needs_info' => array( 'label' => 'نیازمند تکمیل اطلاعات', 'tone' => 'warning', 'icon' => 'info' ),
	);
	$data = isset( $map[ $key ] ) ? $map[ $key ] : array( 'label' => 'پیشنویس', 'tone' => 'neutral', 'icon' => 'info' );
	return array_merge( array( 'key' => $key ), $data );
}

/**
 * Public location label for a pet: city if set, otherwise province.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function pepepet_core_pet_location_name( $post_id ) {
	$terms = get_the_terms( $post_id, 'pet_location' );
	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return '';
	}
	$city = null;
	foreach ( $terms as $term ) {
		if ( $term->parent ) {
			$city = $term;
			break;
		}
	}
	if ( $city ) {
		return $city->name;
	}
	return $terms[0]->name;
}

/**
 * Animal type term for a pet (first term).
 *
 * @param int $post_id Post ID.
 * @return WP_Term|null
 */
function pepepet_core_pet_type_term( $post_id ) {
	$terms = get_the_terms( $post_id, 'pet_type' );
	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return null;
	}
	return $terms[0];
}

/**
 * Build meta items for a pet card/detail. Unknown values are omitted.
 *
 * @param int $post_id Post ID.
 * @return array<int,array{icon:string,label:string,text:string}>
 */
function pepepet_core_pet_meta_items( $post_id ) {
	$items = array();
	$type  = pepepet_core_pet_type_term( $post_id );
	if ( $type ) {
		$items[] = array(
			'icon'  => pepepet_core_type_icon( $type->slug ),
			'label' => 'نوع حیوان',
			'text'  => $type->name,
		);
	}
	$location = pepepet_core_pet_location_name( $post_id );
	if ( '' !== $location ) {
		$items[] = array(
			'icon'  => 'map-pin',
			'label' => 'شهر',
			'text'  => $location,
		);
	}
	$age = (int) pepepet_core_get_meta( $post_id, 'age_months', 0 );
	if ( $age > 0 ) {
		$items[] = array(
			'icon'  => 'clock',
			'label' => 'سن',
			'text'  => pepepet_core_age_label( $age, (bool) pepepet_core_get_meta( $post_id, 'age_approx', 0 ) ),
		);
	}
	$sex_labels = pepepet_core_sex_labels();
	$sex        = (string) pepepet_core_get_meta( $post_id, 'sex', '' );
	if ( isset( $sex_labels[ $sex ] ) ) {
		$items[] = array(
			'icon'  => 'info',
			'label' => 'جنسیت',
			'text'  => $sex_labels[ $sex ],
		);
	}
	return $items;
}
