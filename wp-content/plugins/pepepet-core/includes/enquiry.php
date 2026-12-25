<?php
/**
 * Adoption enquiries: private storage, notification email, front-end form.
 *
 * @package PepePetCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the private enquiry post type.
 */
function pepepet_core_register_enquiry_cpt() {
	register_post_type(
		'pepepet_enquiry',
		array(
			'labels'              => array(
				'name'          => 'درخواست‌های سرپرستی',
				'singular_name' => 'درخواست سرپرستی',
				'menu_name'     => 'درخواست‌های سرپرستی',
				'all_items'     => 'همه درخواست‌ها',
				'edit_item'     => 'مشاهده درخواست',
				'view_item'     => 'مشاهده درخواست',
				'search_items'  => 'جست‌وجوی درخواست‌ها',
				'not_found'     => 'درخواستی پیدا نشد.',
				'not_found_in_trash' => 'درخواستی در زباله‌دان نیست.',
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => 'edit.php?post_type=pet',
			'show_in_rest'        => false,
			'supports'            => array( 'title' ),
			'capabilities'        => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap'        => true,
			'menu_icon'           => 'dashicons-email-alt',
		)
	);
}
add_action( 'init', 'pepepet_core_register_enquiry_cpt', 6 );

/**
 * Handle an enquiry POST from the front-end form.
 */
function pepepet_core_handle_enquiry() {
	$pet_id = isset( $_POST['pepepet_pet_id'] ) ? absint( wp_unslash( $_POST['pepepet_pet_id'] ) ) : 0;
	$pet    = $pet_id ? get_post( $pet_id ) : null;

	if ( ! $pet || 'pet' !== $pet->post_type ) {
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}

	$base = get_permalink( $pet );
	$base = remove_query_arg( array( 'pepepet_enquiry', 'pepepet_reason' ), $base );

	$fail = static function ( $code ) use ( $base, $pet_id ) {
		// Keep typed values for one page load so a failed attempt does not clear the form.
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		set_transient(
			'pepepet_enq_old_' . md5( $ip . '|' . $pet_id ),
			array(
				'name'    => isset( $_POST['pepepet_enq_name'] ) ? sanitize_text_field( wp_unslash( $_POST['pepepet_enq_name'] ) ) : '',
				'phone'   => isset( $_POST['pepepet_enq_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['pepepet_enq_phone'] ) ) : '',
				'message' => isset( $_POST['pepepet_enq_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pepepet_enq_message'] ) ) : '',
				'consent' => ! empty( $_POST['pepepet_enq_consent'] ),
			),
			5 * MINUTE_IN_SECONDS
		);
		wp_safe_redirect( add_query_arg( array( 'pepepet_enquiry' => 'error', 'pepepet_reason' => $code ), $base ) . '#pet-enquiry' );
		exit;
	};

	if ( 'publish' !== $pet->post_status ) {
		$fail( 'invalid_pet' );
	}

	$nonce = isset( $_POST['pepepet_enquiry_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['pepepet_enquiry_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'pepepet_enquiry_' . $pet_id ) ) {
		$fail( 'security' );
	}

	// Honeypot: silently accept bot submissions without storing anything.
	if ( ! empty( $_POST['pepepet_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'pepepet_enquiry', 'success', $base ) . '#pet-enquiry' );
		exit;
	}

	$started = isset( $_POST['pepepet_form_time'] ) ? absint( wp_unslash( $_POST['pepepet_form_time'] ) ) : 0;
	if ( $started && ( time() - $started ) < 2 ) {
		$fail( 'too_fast' );
	}

	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'pepepet_enq_rl_' . md5( $ip );
	if ( (int) get_transient( $key ) >= 5 ) {
		$fail( 'rate_limit' );
	}

	$name    = isset( $_POST['pepepet_enq_name'] ) ? sanitize_text_field( wp_unslash( $_POST['pepepet_enq_name'] ) ) : '';
	$phone   = isset( $_POST['pepepet_enq_phone'] ) ? pepepet_core_normalize_phone( wp_unslash( $_POST['pepepet_enq_phone'] ) ) : '';
	$message = isset( $_POST['pepepet_enq_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pepepet_enq_message'] ) ) : '';
	$consent = ! empty( $_POST['pepepet_enq_consent'] );

	if ( mb_strlen( $name ) < 2 || mb_strlen( $name ) > 80 || mb_strlen( $message ) < 10 || mb_strlen( $message ) > 2000 ) {
		$fail( 'fields' );
	}
	if ( '' === $phone ) {
		$fail( 'phone' );
	}
	if ( ! $consent ) {
		$fail( 'consent' );
	}

	$enquiry_id = wp_insert_post(
		array(
			'post_type'    => 'pepepet_enquiry',
			'post_status'  => 'private',
			'post_title'   => 'درخواست سرپرستی ' . get_the_title( $pet ) . ' از ' . $name,
			'post_content' => $message,
			'post_author'  => 0,
		),
		true
	);
	if ( is_wp_error( $enquiry_id ) ) {
		$fail( 'server' );
	}

	$author_email = '';
	if ( $pet->post_author ) {
		$author_email = (string) get_the_author_meta( 'user_email', (int) $pet->post_author );
	}
	$enquirer_email = is_user_logged_in() ? (string) wp_get_current_user()->user_email : '';

	update_post_meta( $enquiry_id, '_pepepet_enquiry_pet', $pet_id );
	update_post_meta( $enquiry_id, '_pepepet_enquiry_name', $name );
	update_post_meta( $enquiry_id, '_pepepet_enquiry_phone', $phone );
	update_post_meta( $enquiry_id, '_pepepet_enquiry_email', $enquirer_email );
	update_post_meta( $enquiry_id, '_pepepet_enquiry_consent', time() );
	update_post_meta( $enquiry_id, '_pepepet_enquiry_sent', 0 );

	$recipient = is_email( $author_email ) ? $author_email : (string) get_option( 'admin_email' );
	$subject   = 'درخواست سرپرستی جدید برای ' . get_the_title( $pet );
	$body      = "سلام،\n\nیک درخواست سرپرستی جدید برای آگهی «" . get_the_title( $pet ) . "» ثبت شد.\n\n";
	$body     .= 'نام متقاضی: ' . $name . "\n";
	$body     .= 'شماره تماس: ' . pepepet_core_format_phone( $phone ) . "\n";
	if ( is_email( $enquirer_email ) ) {
		$body .= 'ایمیل متقاضی: ' . $enquirer_email . "\n";
	}
	$body .= "\nپیام:\n" . $message . "\n\n";
	$body .= 'مشاهده آگهی: ' . get_permalink( $pet ) . "\n";
	$body .= 'مشاهده درخواست‌ها در پیشخوان: ' . admin_url( 'edit.php?post_type=pepepet_enquiry' ) . "\n";

	$sent = wp_mail( $recipient, $subject, $body );
	update_post_meta( $enquiry_id, '_pepepet_enquiry_sent', $sent ? 1 : 0 );

	set_transient( $key, (int) get_transient( $key ) + 1, HOUR_IN_SECONDS );

	wp_safe_redirect( add_query_arg( 'pepepet_enquiry', 'success', $base ) . '#pet-enquiry' );
	exit;
}
add_action( 'admin_post_pepepet_enquiry', 'pepepet_core_handle_enquiry' );
add_action( 'admin_post_nopriv_pepepet_enquiry', 'pepepet_core_handle_enquiry' );

/**
 * Enquiry panel markup for a single pet.
 *
 * Compact intro with a disclosure button that reveals the existing form.
 * The form posts to the same admin-post handler with the same fields and security checks.
 *
 * @param int $post_id Pet ID.
 * @return string
 */
function pepepet_core_enquiry_html( $post_id ) {
	$post = get_post( $post_id );
	if ( ! $post || 'pet' !== $post->post_type ) {
		return '';
	}
	$uid = wp_unique_id( 'pp-enq-' );

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Display-only status flags after redirect.
	$state  = isset( $_GET['pepepet_enquiry'] ) ? sanitize_key( wp_unslash( $_GET['pepepet_enquiry'] ) ) : '';
	$reason = isset( $_GET['pepepet_reason'] ) ? sanitize_key( wp_unslash( $_GET['pepepet_reason'] ) ) : '';
	// phpcs:enable WordPress.Security.NonceVerification.Recommended

	$out = '<section class="pp-enquiry' . ( 'publish' === $post->post_status ? '' : ' pp-enquiry--closed' ) . '" id="pet-enquiry" aria-labelledby="' . esc_attr( $uid . '-title' ) . '">';

	if ( 'success' === $state ) {
		$out .= '<div class="pp-alert pp-alert--success" role="status">' . pepepet_core_icon( 'check' ) . '<p>درخواست شما ثبت شد. واگذارکننده به‌زودی با شما تماس می‌گیرد.</p></div>';
	} elseif ( 'error' === $state ) {
		$messages = array(
			'fields'      => 'لطفاً نام و پیام را کامل و درست وارد کنید.',
			'phone'       => 'شماره تماس معتبر وارد کنید؛ مثل ۰۹۱۲۱۲۳۴۵۶۷.',
			'consent'     => 'برای ارسال درخواست، موافقت خود را با اشتراک اطلاعات تماس با واگذارکننده علامت بزنید.',
			'rate_limit'  => 'تعداد درخواست‌ها زیاد بود. لطفاً کمی بعد دوباره تلاش کنید.',
			'invalid_pet' => 'این آگهی در حال حاضر برای درخواست سرپرستی فعال نیست.',
			'too_fast'    => 'ارسال بیش از حد سریع بود. لطفاً دوباره تلاش کنید.',
			'security'    => 'نشست شما منقضی شده است. صفحه را دوباره بارگذاری کنید و دوباره تلاش کنید.',
			'server'      => 'ثبت درخواست ممکن نشد. لطفاً دوباره تلاش کنید.',
		);
		$text     = isset( $messages[ $reason ] ) ? $messages[ $reason ] : $messages['server'];
		$out     .= '<div class="pp-alert pp-alert--danger" role="alert" tabindex="-1">' . pepepet_core_icon( 'triangle-alert' ) . '<p>' . esc_html( $text ) . '</p></div>';
	}

	$caretaker_name = trim( (string) pepepet_core_get_meta( $post_id, 'caretaker_name', '' ) );

	$out .= '<div class="pp-enquiry__intro">';
	$out .= '<div class="pp-enquiry__head">';
	$out .= '<h2 class="pp-enquiry__title" id="' . esc_attr( $uid . '-title' ) . '">' . pepepet_core_icon( 'message-circle' ) . '<span>درخواست سرپرستی</span></h2>';
	if ( '' !== $caretaker_name ) {
		$out .= '<p class="pp-enquiry__caretaker">واگذارکننده: <strong>' . esc_html( $caretaker_name ) . '</strong></p>';
	}
	$out .= '</div>';
	$out .= '<p class="pp-enquiry__lead">برای آشنایی بیشتر و درخواست سرپرستی با واگذارکننده در ارتباط باشید.</p>';
	$out .= '<p class="pp-enquiry__privacy">' . pepepet_core_icon( 'shield-check' ) . '<span>شماره تماس شما فقط در اختیار واگذارکننده قرار می‌گیرد و در سایت نمایش داده نمی‌شود.</span></p>';
	$out .= '</div>';

	if ( 'publish' !== $post->post_status ) {
		$out .= '<p class="pp-enquiry__closed">' . pepepet_core_icon( 'info' ) . '<span>این آگهی در حال حاضر برای درخواست سرپرستی فعال نیست.</span></p>';
		$out .= '</section>';
		return $out;
	}

	$old = array(
		'name'    => '',
		'phone'   => '',
		'message' => '',
		'consent' => false,
	);
	if ( 'error' === $state ) {
		$old_key = 'pepepet_enq_old_' . md5( ( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown' ) . '|' . $post_id );
		$saved   = get_transient( $old_key );
		if ( is_array( $saved ) ) {
			$old = array_merge( $old, $saved );
			delete_transient( $old_key );
		}
	}

	// Prefill only with a real public display name. A display name identical to the login name is never shown.
	$current_name = '';
	if ( is_user_logged_in() ) {
		$user    = wp_get_current_user();
		$display = trim( (string) $user->display_name );
		$login   = (string) $user->user_login;
		if ( '' !== $display && 0 !== strcasecmp( $display, $login ) ) {
			$current_name = $display;
		}
	}
	if ( '' !== $old['name'] ) {
		$current_name = $old['name'];
	}

	$out .= '<details class="pp-enquiry__disclosure" id="' . esc_attr( $uid . '-form' ) . '"' . ( 'error' === $state ? ' open' : '' ) . '>';
	$out .= '<summary class="pp-btn pp-btn--primary pp-enquiry__toggle"><span>درخواست سرپرستی</span>' . pepepet_core_icon( 'chevron-down' ) . '</summary>';
	$out .= '<form class="pp-form pp-enquiry__form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	$out .= '<input type="hidden" name="action" value="pepepet_enquiry">';
	$out .= '<input type="hidden" name="pepepet_pet_id" value="' . esc_attr( (string) $post_id ) . '">';
	$out .= '<input type="hidden" name="pepepet_enquiry_nonce" value="' . esc_attr( wp_create_nonce( 'pepepet_enquiry_' . $post_id ) ) . '">';
	$out .= '<input type="hidden" name="pepepet_form_time" value="' . esc_attr( (string) time() ) . '">';
	$out .= '<div class="pp-hp" aria-hidden="true"><label for="' . esc_attr( $uid . '-website' ) . '">وب‌سایت</label><input type="text" id="' . esc_attr( $uid . '-website' ) . '" name="pepepet_website" tabindex="-1" autocomplete="off"></div>';

	$out .= '<div class="pp-field"><label class="pp-label" for="' . esc_attr( $uid . '-name' ) . '">نام شما</label><input class="pp-input" type="text" id="' . esc_attr( $uid . '-name' ) . '" name="pepepet_enq_name" value="' . esc_attr( $current_name ) . '" autocomplete="name" required maxlength="80"></div>';
	$out .= '<div class="pp-field"><label class="pp-label" for="' . esc_attr( $uid . '-phone' ) . '">شماره تماس</label><input class="pp-input pp-input--ltr" type="tel" id="' . esc_attr( $uid . '-phone' ) . '" name="pepepet_enq_phone" inputmode="tel" dir="ltr" value="' . esc_attr( $old['phone'] ) . '" placeholder="09121234567" autocomplete="tel" required maxlength="16"><p class="pp-help">فقط واگذارکننده شماره شما را می‌بیند.</p></div>';
	$out .= '<div class="pp-field"><label class="pp-label" for="' . esc_attr( $uid . '-message' ) . '">پیام شما</label><textarea class="pp-textarea" id="' . esc_attr( $uid . '-message' ) . '" name="pepepet_enq_message" rows="4" required minlength="10" maxlength="2000" placeholder="درباره‌ی خود، خانه و تجربه‌ی نگهداری از حیوان بنویسید.">' . esc_textarea( $old['message'] ) . '</textarea></div>';
	$out .= '<label class="pp-check"><input type="checkbox" name="pepepet_enq_consent" value="1"' . checked( $old['consent'], true, false ) . ' required><span>موافقم اطلاعات تماس من با واگذارکننده به اشتراک گذاشته شود.</span></label>';
	$out .= '<button class="pp-btn pp-btn--primary pp-btn--block" type="submit">' . pepepet_core_icon( 'send' ) . '<span>ارسال درخواست سرپرستی</span></button>';
	$out .= '</form>';
	$out .= '</details>';
	$out .= '</section>';

	return $out;
}

/**
 * Enquiry admin meta box.
 */
function pepepet_core_enquiry_meta_box() {
	add_meta_box(
		'pepepet_enquiry_details',
		'جزئیات درخواست',
		'pepepet_core_render_enquiry_meta_box',
		'pepepet_enquiry',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'pepepet_core_enquiry_meta_box' );

/**
 * Render enquiry details (read only).
 *
 * @param WP_Post $post Enquiry post.
 */
function pepepet_core_render_enquiry_meta_box( $post ) {
	$pet_id = (int) get_post_meta( $post->ID, '_pepepet_enquiry_pet', true );
	$name   = (string) get_post_meta( $post->ID, '_pepepet_enquiry_name', true );
	$phone  = (string) get_post_meta( $post->ID, '_pepepet_enquiry_phone', true );
	$email  = (string) get_post_meta( $post->ID, '_pepepet_enquiry_email', true );
	$sent   = (int) get_post_meta( $post->ID, '_pepepet_enquiry_sent', true );
	$when   = (int) get_post_meta( $post->ID, '_pepepet_enquiry_consent', true );

	echo '<table class="form-table"><tbody>';
	echo '<tr><th scope="row">آگهی</th><td>';
	if ( $pet_id ) {
		printf( '<a href="%s">%s</a>', esc_url( get_edit_post_link( $pet_id ) ), esc_html( get_the_title( $pet_id ) ) );
	}
	echo '</td></tr>';
	echo '<tr><th scope="row">نام متقاضی</th><td>' . esc_html( $name ) . '</td></tr>';
	echo '<tr><th scope="row">شماره تماس</th><td dir="ltr">' . esc_html( pepepet_core_format_phone( $phone ) ) . '</td></tr>';
	if ( '' !== $email ) {
		echo '<tr><th scope="row">ایمیل</th><td>' . esc_html( $email ) . '</td></tr>';
	}
	echo '<tr><th scope="row">زمان ثبت</th><td>' . esc_html( $when ? pepepet_core_date( $when ) . ' — ' . wp_date( 'H:i', $when ) : '—' ) . '</td></tr>';
	echo '<tr><th scope="row">ایمیل اطلاع‌رسانی</th><td>' . esc_html( $sent ? 'ارسال شد' : 'ارسال نشد' ) . '</td></tr>';
	echo '<tr><th scope="row">پیام</th><td><div class="pepepet-enquiry-message">' . nl2br( esc_html( $post->post_content ) ) . '</div></td></tr>';
	echo '</tbody></table>';
}

/**
 * Enquiry list columns.
 *
 * @param array $columns Columns.
 * @return array
 */
function pepepet_core_enquiry_columns( $columns ) {
	return array(
		'cb'            => isset( $columns['cb'] ) ? $columns['cb'] : '',
		'title'         => 'درخواست',
		'pepepet_pet'   => 'آگهی',
		'pepepet_phone' => 'شماره تماس',
		'pepepet_sent'  => 'ایمیل',
		'date'          => isset( $columns['date'] ) ? $columns['date'] : 'تاریخ',
	);
}
add_filter( 'manage_pepepet_enquiry_posts_columns', 'pepepet_core_enquiry_columns' );

/**
 * Enquiry list column content.
 *
 * @param string $column  Column.
 * @param int    $post_id Post ID.
 */
function pepepet_core_enquiry_column_content( $column, $post_id ) {
	if ( 'pepepet_pet' === $column ) {
		$pet_id = (int) get_post_meta( $post_id, '_pepepet_enquiry_pet', true );
		echo $pet_id ? esc_html( get_the_title( $pet_id ) ) : '—';
	} elseif ( 'pepepet_phone' === $column ) {
		echo '<span dir="ltr">' . esc_html( pepepet_core_format_phone( (string) get_post_meta( $post_id, '_pepepet_enquiry_phone', true ) ) ) . '</span>';
	} elseif ( 'pepepet_sent' === $column ) {
		echo esc_html( (int) get_post_meta( $post_id, '_pepepet_enquiry_sent', true ) ? 'ارسال شد' : 'ارسال نشد' );
	}
}
add_action( 'manage_pepepet_enquiry_posts_custom_column', 'pepepet_core_enquiry_column_content', 10, 2 );
