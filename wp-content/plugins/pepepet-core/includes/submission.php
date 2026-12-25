<?php
/**
 * Front-end adoption listing submission (creates a pending pet for moderation).
 *
 * @package PepePetCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default form values.
 *
 * @return array<string,mixed>
 */
function pepepet_core_submission_defaults() {
	return array(
		'name'           => '',
		'type'           => '',
		'breed'          => '',
		'sex'            => '',
		'age'            => '',
		'size'           => '',
		'story'          => '',
		'temperament'    => '',
		'needs'          => '',
		'ideal_home'     => '',
		'reason'         => '',
		'health_notes'   => '',
		'vaccinated'     => 'unknown',
		'neutered'       => 'unknown',
		'location'       => '',
		'caretaker_name' => '',
		'phone'          => '',
		'email'          => '',
		'consent'        => '',
	);
}

/**
 * Validate and process the submission POST (runs on template_redirect).
 */
function pepepet_core_handle_submission() {
	if ( 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '' ) || empty( $_POST['pepepet_submit_listing'] ) ) {
		return;
	}

	$values = pepepet_core_submission_defaults();
	$errors = array();

	$post = static function ( $key ) {
		return isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitised per field below.
	};

	$values['name']           = sanitize_text_field( (string) $post( 'pp_name' ) );
	$values['breed']          = sanitize_text_field( (string) $post( 'pp_breed' ) );
	$values['story']          = sanitize_textarea_field( (string) $post( 'pp_story' ) );
	$values['temperament']    = sanitize_textarea_field( (string) $post( 'pp_temperament' ) );
	$values['needs']          = sanitize_textarea_field( (string) $post( 'pp_needs' ) );
	$values['ideal_home']     = sanitize_textarea_field( (string) $post( 'pp_ideal_home' ) );
	$values['reason']         = sanitize_textarea_field( (string) $post( 'pp_reason' ) );
	$values['health_notes']   = sanitize_textarea_field( (string) $post( 'pp_health_notes' ) );
	$values['caretaker_name'] = sanitize_text_field( (string) $post( 'pp_caretaker_name' ) );
	$values['phone']          = sanitize_text_field( (string) $post( 'pp_phone' ) );
	$values['email']          = sanitize_email( (string) $post( 'pp_email' ) );
	$values['type']           = absint( $post( 'pp_type' ) );
	$values['location']       = absint( $post( 'pp_location' ) );
	$values['sex']            = sanitize_key( (string) $post( 'pp_sex' ) );
	$values['age']            = sanitize_key( (string) $post( 'pp_age' ) );
	$values['size']           = sanitize_key( (string) $post( 'pp_size' ) );
	$values['vaccinated']     = sanitize_key( (string) $post( 'pp_vaccinated' ) );
	$values['neutered']       = sanitize_key( (string) $post( 'pp_neutered' ) );
	$values['consent']        = ! empty( $_POST['pp_consent'] ) ? '1' : '';

	$nonce = isset( $_POST['pepepet_submission_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['pepepet_submission_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'pepepet_submit_listing' ) ) {
		$errors['form'] = 'security';
	}

	if ( ! empty( $_POST['pepepet_website'] ) ) {
		$errors['form'] = 'spam';
	}
	$started = isset( $_POST['pepepet_form_time'] ) ? absint( wp_unslash( $_POST['pepepet_form_time'] ) ) : 0;
	if ( $started && ( time() - $started ) < 3 ) {
		$errors['form'] = 'too_fast';
	}

	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'pepepet_sub_rl_' . md5( $ip );
	if ( (int) get_transient( $key ) >= 5 ) {
		$errors['form'] = 'rate_limit';
	}

	if ( empty( $errors ) ) {
		if ( mb_strlen( $values['name'] ) < 2 || mb_strlen( $values['name'] ) > 80 ) {
			$errors['pp_name'] = 'نام حیوان را وارد کنید (۲ تا ۸۰ نویسه).';
		}
		$type_term = $values['type'] ? get_term( (int) $values['type'], 'pet_type' ) : null;
		if ( ! $type_term || is_wp_error( $type_term ) ) {
			$errors['pp_type'] = 'نوع حیوان را انتخاب کنید.';
		}
		$location_term = $values['location'] ? get_term( (int) $values['location'], 'pet_location' ) : null;
		if ( ! $location_term || is_wp_error( $location_term ) ) {
			$errors['pp_location'] = 'استان یا شهر را انتخاب کنید.';
		}
		if ( ! isset( pepepet_core_sex_labels()[ $values['sex'] ] ) ) {
			$errors['pp_sex'] = 'جنسیت حیوان را انتخاب کنید.';
		}
		if ( ! isset( pepepet_core_age_bucket_months()[ $values['age'] ] ) ) {
			$errors['pp_age'] = 'محدوده‌ی سنی را انتخاب کنید.';
		}
		if ( '' !== $values['size'] && ! isset( pepepet_core_size_labels()[ $values['size'] ] ) ) {
			$errors['pp_size'] = 'اندازه‌ی حیوان معتبر نیست.';
		}
		if ( mb_strlen( $values['story'] ) < 30 || mb_strlen( $values['story'] ) > 5000 ) {
			$errors['pp_story'] = 'داستان حیوان را بنویسید (دست‌کم ۳۰ نویسه).';
		}
		if ( ! isset( pepepet_core_yes_no_labels()[ $values['vaccinated'] ] ) ) {
			$errors['pp_vaccinated'] = 'وضعیت واکسیناسیون را انتخاب کنید.';
		}
		if ( ! isset( pepepet_core_yes_no_labels()[ $values['neutered'] ] ) ) {
			$errors['pp_neutered'] = 'وضعیت عقیم‌سازی را انتخاب کنید.';
		}
		if ( mb_strlen( $values['caretaker_name'] ) < 2 || mb_strlen( $values['caretaker_name'] ) > 80 ) {
			$errors['pp_caretaker_name'] = 'نام نمایشی خود را وارد کنید.';
		}
		if ( '' === pepepet_core_normalize_phone( $values['phone'] ) ) {
			$errors['pp_phone'] = 'شماره تماس معتبر وارد کنید؛ مثل ۰۹۱۲۱۲۳۴۵۶۷.';
		}
		if ( '' !== $values['email'] && ! is_email( $values['email'] ) ) {
			$errors['pp_email'] = 'ایمیل وارد‌شده معتبر نیست.';
		}
		if ( '1' !== $values['consent'] ) {
			$errors['pp_consent'] = 'برای ارسال، تأیید کنید که اطلاعات را درست وارد کرده‌اید و با انتشار عمومی آن موافقید.';
		}

		// Validate photos before creating anything.
		$files_error = pepepet_core_validate_submission_photos();
		if ( '' !== $files_error ) {
			$errors['pp_photos'] = $files_error;
		}
	}

	if ( ! empty( $errors ) ) {
		$GLOBALS['pepepet_submission'] = array(
			'errors' => $errors,
			'values' => $values,
		);
		return;
	}

	$pet_id = wp_insert_post(
		array(
			'post_type'    => 'pet',
			'post_status'  => 'pending',
			'post_title'   => $values['name'],
			'post_content' => $values['story'],
			'post_author'  => get_current_user_id(),
		),
		true
	);

	if ( is_wp_error( $pet_id ) ) {
		$GLOBALS['pepepet_submission'] = array(
			'errors' => array( 'form' => 'server' ),
			'values' => $values,
		);
		return;
	}

	wp_set_object_terms( $pet_id, array( (int) $values['type'] ), 'pet_type' );
	wp_set_object_terms( $pet_id, array( (int) $values['location'] ), 'pet_location' );

	$age_months = pepepet_core_age_bucket_months()[ $values['age'] ];
	$phone      = pepepet_core_normalize_phone( $values['phone'] );

	$meta = array(
		'sex'            => $values['sex'],
		'age_months'     => $age_months,
		'age_approx'     => 1,
		'size'           => $values['size'],
		'breed'          => $values['breed'],
		'temperament'    => $values['temperament'],
		'needs'          => $values['needs'],
		'ideal_home'     => $values['ideal_home'],
		'reason'         => $values['reason'],
		'health_notes'   => $values['health_notes'],
		'vaccinated'     => $values['vaccinated'],
		'neutered'       => $values['neutered'],
		'caretaker_name' => $values['caretaker_name'],
		'contact_phone'  => $phone,
		'contact_email'  => $values['email'],
	);
	foreach ( $meta as $meta_key => $meta_value ) {
		update_post_meta( $pet_id, '_pepepet_' . $meta_key, $meta_value );
	}

	$photo_ids = pepepet_core_handle_photo_uploads( $pet_id );
	if ( ! empty( $photo_ids ) ) {
		update_post_meta( $pet_id, '_pepepet_gallery', $photo_ids );
		set_post_thumbnail( $pet_id, $photo_ids[0] );
	}

	set_transient( $key, (int) get_transient( $key ) + 1, HOUR_IN_SECONDS );

	$page_id  = get_queried_object_id();
	$redirect = $page_id ? get_permalink( $page_id ) : home_url( '/' );
	$redirect = add_query_arg( 'pepepet_submitted', 'pending', $redirect ) . '#submit-result';
	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'template_redirect', 'pepepet_core_handle_submission' );

/**
 * Validate the uploaded photos array. Returns an error message or empty string.
 *
 * @return string
 */
function pepepet_core_validate_submission_photos() {
	if ( empty( $_FILES['pp_photos'] ) || ! isset( $_FILES['pp_photos']['name'] ) || ! is_array( $_FILES['pp_photos']['name'] ) ) {
		return '';
	}
	$files = $_FILES['pp_photos']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Validated below.
	$count = 0;
	$max   = 5 * 1024 * 1024;
	$exts  = array( 'jpg', 'jpeg', 'png', 'webp' );

	foreach ( $files['name'] as $index => $name ) {
		$error = isset( $files['error'][ $index ] ) ? (int) $files['error'][ $index ] : 0;
		if ( UPLOAD_ERR_NO_FILE === $error ) {
			continue;
		}
		++$count;
		if ( $count > 6 ) {
			return 'حداکثر ۶ عکس می‌توانید ارسال کنید.';
		}
		if ( UPLOAD_ERR_OK !== $error ) {
			return 'ارسال یکی از عکس‌ها ناموفق بود. لطفاً دوباره تلاش کنید.';
		}
		$size = isset( $files['size'][ $index ] ) ? (int) $files['size'][ $index ] : 0;
		if ( $size > $max ) {
			return 'حجم هر عکس باید حداکثر ۵ مگابایت باشد.';
		}
		$ext = strtolower( (string) pathinfo( (string) $name, PATHINFO_EXTENSION ) );
		if ( ! in_array( $ext, $exts, true ) ) {
			return 'فقط عکس‌های JPG، PNG یا WebP پذیرفته می‌شوند.';
		}
	}
	return '';
}

/**
 * Move uploaded photos into the media library and attach them to the pet.
 *
 * @param int $post_id Pet ID.
 * @return int[] Attachment IDs.
 */
function pepepet_core_handle_photo_uploads( $post_id ) {
	if ( empty( $_FILES['pp_photos'] ) || ! isset( $_FILES['pp_photos']['name'] ) || ! is_array( $_FILES['pp_photos']['name'] ) ) {
		return array();
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$files = $_FILES['pp_photos']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Validated in pepepet_core_validate_submission_photos().
	$ids   = array();
	$count = min( count( $files['name'] ), 6 );

	for ( $index = 0; $index < $count; $index++ ) {
		$error = isset( $files['error'][ $index ] ) ? (int) $files['error'][ $index ] : 0;
		if ( UPLOAD_ERR_NO_FILE === $error ) {
			continue;
		}
		$single = array(
			'name'     => sanitize_file_name( (string) $files['name'][ $index ] ),
			'type'     => (string) $files['type'][ $index ],
			'tmp_name' => (string) $files['tmp_name'][ $index ],
			'error'    => $error,
			'size'     => (int) $files['size'][ $index ],
		);
		$upload = wp_handle_upload(
			$single,
			array(
				'test_form' => false,
				'mimes'     => array(
					'jpg|jpeg|jpe' => 'image/jpeg',
					'png'          => 'image/png',
					'webp'         => 'image/webp',
				),
			)
		);
		if ( ! is_array( $upload ) || isset( $upload['error'] ) || empty( $upload['file'] ) ) {
			continue;
		}
		$attachment_id = wp_insert_attachment(
			array(
				'post_mime_type' => isset( $upload['type'] ) ? $upload['type'] : 'image/jpeg',
				'post_title'     => sanitize_file_name( pathinfo( $upload['file'], PATHINFO_FILENAME ) ),
				'post_content'   => '',
				'post_status'    => 'inherit',
			),
			$upload['file'],
			$post_id
		);
		if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
			continue;
		}
		$metadata = wp_generate_attachment_metadata( $attachment_id, $upload['file'] );
		if ( is_array( $metadata ) ) {
			wp_update_attachment_metadata( $attachment_id, $metadata );
		}
		$ids[] = (int) $attachment_id;
	}
	return $ids;
}

/**
 * Reusable field error markup.
 *
 * @param array  $errors Errors keyed by field id.
 * @param string $id     Field id.
 * @return string
 */
function pepepet_core_field_error( $errors, $id ) {
	if ( empty( $errors[ $id ] ) ) {
		return '';
	}
	return '<p class="pp-error" id="' . esc_attr( $id ) . '-error">' . pepepet_core_icon( 'triangle-alert' ) . '<span>' . esc_html( $errors[ $id ] ) . '</span></p>';
}

/**
 * Field attributes for error state.
 *
 * @param array  $errors Errors.
 * @param string $id     Field id.
 * @return string
 */
function pepepet_core_field_aria( $errors, $id ) {
	return empty( $errors[ $id ] ) ? '' : ' aria-invalid="true" aria-describedby="' . esc_attr( $id ) . '-error"';
}

/**
 * Submission form / success state markup.
 *
 * @return string
 */
function pepepet_core_submission_html() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Display-only success flag.
	$submitted = isset( $_GET['pepepet_submitted'] ) ? sanitize_key( wp_unslash( $_GET['pepepet_submitted'] ) ) : '';
	// phpcs:enable WordPress.Security.NonceVerification.Recommended

	if ( 'pending' === $submitted ) {
		$archive = get_post_type_archive_link( 'pet' );
		$out     = '<div class="pp-alert pp-alert--success pp-submit-success" id="submit-result" role="status" tabindex="-1">' . pepepet_core_icon( 'check' );
		$out    .= '<div><h2>آگهی شما ثبت شد و در انتظار بررسی است</h2><p>پس از بررسی، آگهی در فهرست آگهی‌های واگذاری نمایش داده می‌شود. اگر اطلاعات بیشتری لازم باشد، با شما تماس می‌گیریم.</p></div></div>';
		$out    .= '<p class="pp-submit-success__actions"><a class="pp-btn pp-btn--primary" href="' . esc_url( $archive ) . '">مشاهده آگهی‌ها</a><a class="pp-btn pp-btn--secondary" href="' . esc_url( home_url( '/' ) ) . '">بازگشت به خانه</a></p>';
		return $out;
	}

	$state  = isset( $GLOBALS['pepepet_submission'] ) && is_array( $GLOBALS['pepepet_submission'] ) ? $GLOBALS['pepepet_submission'] : array();
	$errors = isset( $state['errors'] ) ? $state['errors'] : array();
	$values = isset( $state['values'] ) ? array_merge( pepepet_core_submission_defaults(), $state['values'] ) : pepepet_core_submission_defaults();

	if ( ! empty( $errors ) ) {
		$form_messages = array(
			'security'   => 'نشست شما منقضی شده است. صفحه را دوباره بارگذاری کنید و دوباره تلاش کنید.',
			'spam'       => 'ارسال خودکار تشخیص داده شد. لطفاً دوباره تلاش کنید.',
			'too_fast'   => 'ارسال بیش از حد سریع بود. لطفاً فرم را با دقت پر کنید و دوباره بفرستید.',
			'rate_limit' => 'تعداد ارسال‌ها زیاد بود. لطفاً کمی بعد دوباره تلاش کنید.',
			'server'     => 'ثبت آگهی ممکن نشد. لطفاً دوباره تلاش کنید.',
		);
		$summary = array();
		if ( ! empty( $errors['form'] ) ) {
			$summary[] = array(
				'href' => '',
				'text' => isset( $form_messages[ $errors['form'] ] ) ? $form_messages[ $errors['form'] ] : $form_messages['server'],
			);
		}
		$fields = array(
			'pp_name'           => 'pp-name',
			'pp_type'           => 'pp-type',
			'pp_sex'            => 'pp-sex',
			'pp_age'            => 'pp-age',
			'pp_size'           => 'pp-size',
			'pp_story'          => 'pp-story',
			'pp_vaccinated'     => 'pp-vaccinated',
			'pp_neutered'       => 'pp-neutered',
			'pp_photos'         => 'pp-photos',
			'pp_location'       => 'pp-location',
			'pp_caretaker_name' => 'pp-caretaker-name',
			'pp_phone'          => 'pp-phone',
			'pp_email'          => 'pp-email',
			'pp_consent'        => 'pp-consent',
		);
		foreach ( $fields as $key => $dom_id ) {
			if ( ! empty( $errors[ $key ] ) ) {
				$summary[] = array(
					'href' => '#' . $dom_id,
					'text' => $errors[ $key ],
				);
			}
		}
	}

	$current_user   = wp_get_current_user();
	$default_name   = $values['caretaker_name'];
	$default_phone  = $values['phone'];
	$default_email  = $values['email'];
	if ( is_user_logged_in() && ! $state ) {
		$default_name  = $default_name ? $default_name : $current_user->display_name;
		$default_email = $default_email ? $default_email : $current_user->user_email;
	}

	$type_options = '';
	$types        = get_terms(
		array(
			'taxonomy'   => 'pet_type',
			'hide_empty' => false,
			'orderby'    => 'term_id',
			'order'      => 'ASC',
		)
	);
	if ( ! is_wp_error( $types ) ) {
		foreach ( $types as $term ) {
			$type_options .= '<option value="' . esc_attr( (string) $term->term_id ) . '"' . selected( (int) $values['type'], (int) $term->term_id, false ) . '>' . esc_html( $term->name ) . '</option>';
		}
	}

	$location_options = '<option value="">انتخاب کنید</option>';
	$provinces        = get_terms(
		array(
			'taxonomy'   => 'pet_location',
			'hide_empty' => false,
			'parent'     => 0,
			'orderby'    => 'term_id',
			'order'      => 'ASC',
		)
	);
	if ( ! is_wp_error( $provinces ) ) {
		foreach ( $provinces as $province ) {
			$location_options .= '<optgroup label="' . esc_attr( $province->name ) . '">';
			$location_options .= '<option value="' . esc_attr( (string) $province->term_id ) . '"' . selected( (int) $values['location'], (int) $province->term_id, false ) . '>' . esc_html( 'همه شهرهای ' . $province->name ) . '</option>';
			$cities            = get_terms(
				array(
					'taxonomy'   => 'pet_location',
					'hide_empty' => false,
					'parent'     => $province->term_id,
					'orderby'    => 'term_id',
					'order'      => 'ASC',
				)
			);
			if ( ! is_wp_error( $cities ) ) {
				foreach ( $cities as $city ) {
					$location_options .= '<option value="' . esc_attr( (string) $city->term_id ) . '"' . selected( (int) $values['location'], (int) $city->term_id, false ) . '>' . esc_html( $city->name ) . '</option>';
				}
			}
			$location_options .= '</optgroup>';
		}
	}

	$sex_options = '<option value="">انتخاب کنید</option>';
	foreach ( pepepet_core_sex_labels() as $key => $label ) {
		$sex_options .= '<option value="' . esc_attr( $key ) . '"' . selected( $values['sex'], $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$age_options = '<option value="">انتخاب کنید</option>';
	foreach ( pepepet_core_age_ranges() as $key => $range ) {
		$age_options .= '<option value="' . esc_attr( $key ) . '"' . selected( $values['age'], $key, false ) . '>' . esc_html( $range['label'] ) . '</option>';
	}
	$size_options = '<option value="">مهم نیست / نمی‌دانم</option>';
	foreach ( pepepet_core_size_labels() as $key => $label ) {
		$size_options .= '<option value="' . esc_attr( $key ) . '"' . selected( $values['size'], $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$yesno_options = '';
	foreach ( pepepet_core_yes_no_labels() as $key => $label ) {
		$yesno_options .= '<option value="' . esc_attr( $key ) . '"' . selected( $values['vaccinated'], $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$yesno_options_2 = '';
	foreach ( pepepet_core_yes_no_labels() as $key => $label ) {
		$yesno_options_2 .= '<option value="' . esc_attr( $key ) . '"' . selected( $values['neutered'], $key, false ) . '>' . esc_html( $label ) . '</option>';
	}

	$out = '<div class="pp-submit">';
	if ( ! empty( $summary ) ) {
		$out .= '<div class="pp-alert pp-alert--danger pp-form-summary" role="alert" tabindex="-1">' . pepepet_core_icon( 'triangle-alert' );
		$out .= '<div><h2>لطفاً خطاهای زیر را برطرف کنید:</h2><ul>';
		foreach ( $summary as $item ) {
			if ( '' !== $item['href'] ) {
				$out .= '<li><a href="' . esc_url( $item['href'] ) . '">' . esc_html( $item['text'] ) . '</a></li>';
			} else {
				$out .= '<li>' . esc_html( $item['text'] ) . '</li>';
			}
		}
		$out .= '</ul></div></div>';
	}

	$out .= '<form class="pp-form pp-submit-form" method="post" enctype="multipart/form-data" action="" data-pp-steps novalidate>';
	$out .= '<input type="hidden" name="pepepet_submit_listing" value="1">';
	$out .= '<input type="hidden" name="pepepet_submission_nonce" value="' . esc_attr( wp_create_nonce( 'pepepet_submit_listing' ) ) . '">';
	$out .= '<input type="hidden" name="pepepet_form_time" value="' . esc_attr( (string) time() ) . '">';
	$out .= '<div class="pp-hp" aria-hidden="true"><label for="pp-website">وب‌سایت</label><input type="text" id="pp-website" name="pepepet_website" tabindex="-1" autocomplete="off"></div>';

	// Progress indicator (enhanced by JS).
	$out .= '<ol class="pp-steps" data-pp-progress aria-label="مراحل ثبت آگهی">';
	$out .= '<li class="pp-steps__item" data-pp-progress-item="1"><span class="pp-steps__num">' . esc_html( pepepet_core_fa_digits( 1 ) ) . '</span><span>اطلاعات حیوان</span></li>';
	$out .= '<li class="pp-steps__item" data-pp-progress-item="2"><span class="pp-steps__num">' . esc_html( pepepet_core_fa_digits( 2 ) ) . '</span><span>عکس‌ها و داستان</span></li>';
	$out .= '<li class="pp-steps__item" data-pp-progress-item="3"><span class="pp-steps__num">' . esc_html( pepepet_core_fa_digits( 3 ) ) . '</span><span>موقعیت و تماس</span></li>';
	$out .= '<li class="pp-steps__item" data-pp-progress-item="4"><span class="pp-steps__num">' . esc_html( pepepet_core_fa_digits( 4 ) ) . '</span><span>بازبینی و ارسال</span></li>';
	$out .= '</ol>';

	// Step 1.
	$out .= '<fieldset class="pp-step" data-pp-step="1"><legend class="pp-step__legend">' . esc_html( 'مرحله ۱: اطلاعات حیوان' ) . '</legend>';
	$out .= '<div class="pp-field"><label class="pp-label" for="pp-name">نام حیوان</label><input class="pp-input" type="text" id="pp-name" name="pp_name" value="' . esc_attr( $values['name'] ) . '" required maxlength="80"' . pepepet_core_field_aria( $errors, 'pp_name' ) . '>' . pepepet_core_field_error( $errors, 'pp_name' ) . '</div>';
	$out .= '<div class="pp-form-grid">';
	$out .= '<div class="pp-field"><label class="pp-label" for="pp-type">نوع حیوان</label><select class="pp-select" id="pp-type" name="pp_type" required' . pepepet_core_field_aria( $errors, 'pp_type' ) . '><option value="">انتخاب کنید</option>' . $type_options . '</select>' . pepepet_core_field_error( $errors, 'pp_type' ) . '</div>';
	$out .= '<div class="pp-field"><label class="pp-label" for="pp-breed">نژاد (اختیاری)</label><input class="pp-input" type="text" id="pp-breed" name="pp_breed" value="' . esc_attr( $values['breed'] ) . '" maxlength="80"></div>';
	$out .= '<div class="pp-field"><label class="pp-label" for="pp-sex">جنسیت</label><select class="pp-select" id="pp-sex" name="pp_sex" required' . pepepet_core_field_aria( $errors, 'pp_sex' ) . '>' . $sex_options . '</select>' . pepepet_core_field_error( $errors, 'pp_sex' ) . '</div>';
	$out .= '<div class="pp-field"><label class="pp-label" for="pp-age">سن تقریبی</label><select class="pp-select" id="pp-age" name="pp_age" required' . pepepet_core_field_aria( $errors, 'pp_age' ) . '>' . $age_options . '</select>' . pepepet_core_field_error( $errors, 'pp_age' ) . '</div>';
	$out .= '<div class="pp-field"><label class="pp-label" for="pp-size">اندازه (اختیاری)</label><select class="pp-select" id="pp-size" name="pp_size"' . pepepet_core_field_aria( $errors, 'pp_size' ) . '>' . $size_options . '</select>' . pepepet_core_field_error( $errors, 'pp_size' ) . '</div>';
	$out .= '<div class="pp-field"><label class="pp-label" for="pp-vaccinated">واکسیناسیون</label><select class="pp-select" id="pp-vaccinated" name="pp_vaccinated" required' . pepepet_core_field_aria( $errors, 'pp_vaccinated' ) . '>' . $yesno_options . '</select>' . pepepet_core_field_error( $errors, 'pp_vaccinated' ) . '</div>';
	$out .= '<div class="pp-field"><label class="pp-label" for="pp-neutered">عقیم‌سازی</label><select class="pp-select" id="pp-neutered" name="pp_neutered" required' . pepepet_core_field_aria( $errors, 'pp_neutered' ) . '>' . $yesno_options_2 . '</select>' . pepepet_core_field_error( $errors, 'pp_neutered' ) . '</div>';
	$out .= '</div>';
	$out .= '<p class="pp-help">' . pepepet_core_icon( 'info' ) . '<span>اطلاعات سلامت به‌صورت «اطلاعات ارائه‌شده توسط واگذارکننده» و بدون راستی‌آزمایی PepePet منتشر می‌شود.</span></p>';
	$out .= '<div class="pp-form-nav"><button class="pp-btn pp-btn--primary" type="button" data-pp-step-next>مرحله بعد</button></div>';
	$out .= '</fieldset>';

	// Step 2.
	$out .= '<fieldset class="pp-step" data-pp-step="2"><legend class="pp-step__legend">' . esc_html( 'مرحله ۲: عکس‌ها و داستان' ) . '</legend>';
	$out .= '<div class="pp-field"><label class="pp-label" for="pp-story">داستان حیوان</label><textarea class="pp-textarea" id="pp-story" name="pp_story" rows="5" required minlength="30" maxlength="5000"' . pepepet_core_field_aria( $errors, 'pp_story' ) . ' placeholder="حيوان را معرفی کنید: از کجا آمده، چه ویژگی‌هایی دارد و چه چیزی برای شما عزیز است.">' . esc_textarea( $values['story'] ) . '</textarea>' . pepepet_core_field_error( $errors, 'pp_story' ) . '</div>';
	$out .= '<div class="pp-field"><label class="pp-label" for="pp-temperament">رفتار و خوی (اختیاری)</label><textarea class="pp-textarea" id="pp-temperament" name="pp_temperament" rows="3" maxlength="1000">' . esc_textarea( $values['temperament'] ) . '</textarea></div>';
	$out .= '<div class="pp-field"><label class="pp-label" for="pp-needs">نیازهای مراقبتی (اختیاری)</label><textarea class="pp-textarea" id="pp-needs" name="pp_needs" rows="3" maxlength="1000">' . esc_textarea( $values['needs'] ) . '</textarea></div>';
	$out .= '<div class="pp-field"><label class="pp-label" for="pp-ideal-home">خانه‌ی مناسب (اختیاری)</label><textarea class="pp-textarea" id="pp-ideal-home" name="pp_ideal_home" rows="3" maxlength="1000">' . esc_textarea( $values['ideal_home'] ) . '</textarea></div>';
	$out .= '<div class="pp-field"><label class="pp-label" for="pp-reason">دلیل واگذاری (اختیاری، عمومی)</label><textarea class="pp-textarea" id="pp-reason" name="pp_reason" rows="2" maxlength="1000">' . esc_textarea( $values['reason'] ) . '</textarea></div>';
	$out .= '<div class="pp-field"><label class="pp-label" for="pp-health-notes">توضیحات سلامت (اختیاری)</label><textarea class="pp-textarea" id="pp-health-notes" name="pp_health_notes" rows="2" maxlength="1000">' . esc_textarea( $values['health_notes'] ) . '</textarea></div>';
	$out .= '<div class="pp-field"><label class="pp-label" for="pp-photos">عکس‌ها (تا ۶ عکس)</label><input class="pp-input pp-input--file" type="file" id="pp-photos" name="pp_photos[]" accept="image/jpeg,image/png,image/webp" multiple' . pepepet_core_field_aria( $errors, 'pp_photos' ) . '><p class="pp-help">' . pepepet_core_icon( 'info' ) . '<span>فرمت JPG، PNG یا WebP؛ حداکثر ۵ مگابایت برای هر عکس. عکس اول تصویر اصلی آگهی می‌شود.</span></p>' . pepepet_core_field_error( $errors, 'pp_photos' ) . '</div>';
	$out .= '<div class="pp-form-nav"><button class="pp-btn pp-btn--secondary" type="button" data-pp-step-prev>مرحله قبل</button><button class="pp-btn pp-btn--primary" type="button" data-pp-step-next>مرحله بعد</button></div>';
	$out .= '</fieldset>';

	// Step 3.
	$out .= '<fieldset class="pp-step" data-pp-step="3"><legend class="pp-step__legend">' . esc_html( 'مرحله ۳: موقعیت و تماس' ) . '</legend>';
	$out .= '<div class="pp-field"><label class="pp-label" for="pp-location">استان و شهر</label><select class="pp-select" id="pp-location" name="pp_location" required' . pepepet_core_field_aria( $errors, 'pp_location' ) . '>' . $location_options . '</select>' . pepepet_core_field_error( $errors, 'pp_location' ) . '</div>';
	$out .= '<div class="pp-field"><label class="pp-label" for="pp-caretaker-name">نام نمایشی شما (عمومی)</label><input class="pp-input" type="text" id="pp-caretaker-name" name="pp_caretaker_name" value="' . esc_attr( $default_name ) . '" required maxlength="80" autocomplete="name"' . pepepet_core_field_aria( $errors, 'pp_caretaker_name' ) . '>' . pepepet_core_field_error( $errors, 'pp_caretaker_name' ) . '</div>';
	$out .= '<div class="pp-field"><label class="pp-label" for="pp-phone">شماره تماس (خصوصی)</label><input class="pp-input pp-input--ltr" type="tel" id="pp-phone" name="pp_phone" value="' . esc_attr( $default_phone ) . '" inputmode="tel" dir="ltr" placeholder="09121234567" required maxlength="16" autocomplete="tel"' . pepepet_core_field_aria( $errors, 'pp_phone' ) . '><p class="pp-help">' . pepepet_core_icon( 'shield-check' ) . '<span>شماره تماس شما عمومی نمی‌شود و فقط از طریق فرم درخواست سرپرستی در اختیار متقاضیان قرار می‌گیرد.</span></p>' . pepepet_core_field_error( $errors, 'pp_phone' ) . '</div>';
	$out .= '<div class="pp-field"><label class="pp-label" for="pp-email">ایمیل (اختیاری، خصوصی)</label><input class="pp-input pp-input--ltr" type="email" id="pp-email" name="pp_email" value="' . esc_attr( $default_email ) . '" dir="ltr" autocomplete="email"' . pepepet_core_field_aria( $errors, 'pp_email' ) . '>' . pepepet_core_field_error( $errors, 'pp_email' ) . '</div>';
	$out .= '<div class="pp-notice">' . pepepet_core_icon( 'info' ) . '<p><strong>چه اطلاعاتی عمومی می‌شود؟</strong> نام حیوان، داستان، عکس‌ها، شهر یا استان، نوع حیوان، سن، جنسیت، اطلاعات سلامت و نام نمایشی شما. شماره تماس و ایمیل شما هرگز به‌صورت عمومی نمایش داده نمی‌شود.</p></div>';
	$out .= '<div class="pp-form-nav"><button class="pp-btn pp-btn--secondary" type="button" data-pp-step-prev>مرحله قبل</button><button class="pp-btn pp-btn--primary" type="button" data-pp-step-next>مرحله بعد</button></div>';
	$out .= '</fieldset>';

	// Step 4.
	$out .= '<fieldset class="pp-step" data-pp-step="4"><legend class="pp-step__legend">' . esc_html( 'مرحله ۴: بازبینی و ارسال' ) . '</legend>';
	$out .= '<div class="pp-preview" data-pp-preview><p class="pp-help">' . pepepet_core_icon( 'info' ) . '<span>پیش‌نمایش اطلاعات در این بخش نمایش داده می‌شود. پیش از ارسال، یک بار اطلاعات را مرور کنید.</span></p></div>';
	$out .= '<label class="pp-check"><input type="checkbox" id="pp-consent" name="pp_consent" value="1"' . checked( '1', $values['consent'], false ) . ' required' . pepepet_core_field_aria( $errors, 'pp_consent' ) . '><span>تأیید می‌کنم اطلاعات را درست وارد کرده‌ام و با انتشار عمومی اطلاعاتی که در مرحله‌ی قبل توضیح داده شد موافقم.</span></label>' . pepepet_core_field_error( $errors, 'pp_consent' );
	$out .= '<div class="pp-form-nav"><button class="pp-btn pp-btn--secondary" type="button" data-pp-step-prev>مرحله قبل</button><button class="pp-btn pp-btn--primary pp-submit-form__submit" type="submit">' . pepepet_core_icon( 'send' ) . '<span>ارسال برای بررسی</span></button></div>';
	$out .= '</fieldset>';

	$out .= '</form>';
	$out .= '<p class="pp-help pp-submit__note">' . pepepet_core_icon( 'info' ) . '<span>آگهی پس از ارسال در وضعیت «در انتظار بررسی» قرار می‌گیرد و پس از تأیید، عمومی می‌شود. PepePet درباره‌ی سلامت حیوان راستی‌آزمایی پزشکی انجام نمی‌دهد.</span></p>';
	$out .= '</div>';

	return $out;
}
