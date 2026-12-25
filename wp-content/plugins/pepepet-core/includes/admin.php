<?php
/**
 * Admin meta boxes, saving and list columns for pets.
 *
 * @package PepePetCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register meta boxes for the pet post type.
 */
function pepepet_core_add_meta_boxes() {
	add_meta_box( 'pepepet_pet_fields', 'اطلاعات حیوان', 'pepepet_core_render_pet_fields_box', 'pet', 'normal', 'high' );
	add_meta_box( 'pepepet_pet_media', 'گالری تصاویر', 'pepepet_core_render_gallery_box', 'pet', 'side', 'default' );
	add_meta_box( 'pepepet_pet_status', 'وضعیت آگهی', 'pepepet_core_render_status_box', 'pet', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'pepepet_core_add_meta_boxes' );

/**
 * Render the pet fields meta box.
 *
 * @param WP_Post $post Post.
 */
function pepepet_core_render_pet_fields_box( $post ) {
	wp_nonce_field( 'pepepet_save_pet_meta', 'pepepet_pet_meta_nonce' );

	$sex      = (string) pepepet_core_get_meta( $post->ID, 'sex', '' );
	$size     = (string) pepepet_core_get_meta( $post->ID, 'size', '' );
	$age      = (int) pepepet_core_get_meta( $post->ID, 'age_months', 0 );
	$approx   = (int) pepepet_core_get_meta( $post->ID, 'age_approx', 0 );
	$breed    = (string) pepepet_core_get_meta( $post->ID, 'breed', '' );
	$vacc     = (string) pepepet_core_get_meta( $post->ID, 'vaccinated', 'unknown' );
	$neut     = (string) pepepet_core_get_meta( $post->ID, 'neutered', 'unknown' );
	$text     = array(
		'caretaker_name' => 'نام نمایشی واگذارکننده (عمومی)',
		'contact_phone'  => 'شماره تماس (خصوصی، هرگز عمومی نمی‌شود)',
		'contact_email'  => 'ایمیل تماس (خصوصی)',
		'breed'          => 'نژاد (اختیاری)',
	);
	$areas    = array(
		'temperament'  => 'رفتار و خوی',
		'needs'        => 'نیازهای مراقبتی',
		'ideal_home'   => 'خانه‌ی مناسب',
		'reason'       => 'دلیل واگذاری (عمومی)',
		'health_notes' => 'توضیحات سلامت (ارائه‌شده توسط واگذارکننده)',
	);

	echo '<div class="pp-admin">';
	echo '<div class="pp-admin__grid">';

	echo '<div class="pp-admin__field"><label for="pepepet_sex">جنسیت</label><select id="pepepet_sex" name="pepepet_sex"><option value="">نامشخص</option>';
	foreach ( pepepet_core_sex_labels() as $key => $label ) {
		echo '<option value="' . esc_attr( $key ) . '"' . selected( $sex, $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select></div>';

	echo '<div class="pp-admin__field"><label for="pepepet_size">اندازه</label><select id="pepepet_size" name="pepepet_size"><option value="">نامشخص</option>';
	foreach ( pepepet_core_size_labels() as $key => $label ) {
		echo '<option value="' . esc_attr( $key ) . '"' . selected( $size, $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select></div>';

	echo '<div class="pp-admin__field"><label for="pepepet_age_months">سن (ماه)</label><input id="pepepet_age_months" name="pepepet_age_months" type="number" min="0" max="480" step="1" value="' . esc_attr( (string) $age ) . '" class="small-text"> <label class="pp-admin__inline"><input type="checkbox" name="pepepet_age_approx" value="1"' . checked( 1, $approx, false ) . '> تقریبی است</label></div>';

	echo '<div class="pp-admin__field"><label for="pepepet_breed">نژاد (اختیاری)</label><input id="pepepet_breed" name="pepepet_breed" type="text" value="' . esc_attr( $breed ) . '" class="regular-text"></div>';

	echo '<div class="pp-admin__field"><label for="pepepet_vaccinated">واکسیناسیون (طبق گفته واگذارکننده)</label><select id="pepepet_vaccinated" name="pepepet_vaccinated">';
	foreach ( pepepet_core_yes_no_labels() as $key => $label ) {
		echo '<option value="' . esc_attr( $key ) . '"' . selected( $vacc, $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select></div>';

	echo '<div class="pp-admin__field"><label for="pepepet_neutered">عقیم‌سازی (طبق گفته واگذارکننده)</label><select id="pepepet_neutered" name="pepepet_neutered">';
	foreach ( pepepet_core_yes_no_labels() as $key => $label ) {
		echo '<option value="' . esc_attr( $key ) . '"' . selected( $neut, $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select></div>';

	echo '</div>'; // grid.

	echo '<h3 class="pp-admin__heading">واگذارنده</h3><div class="pp-admin__grid">';
	foreach ( array( 'caretaker_name', 'contact_phone', 'contact_email' ) as $key ) {
		$value = (string) pepepet_core_get_meta( $post->ID, $key, '' );
		$type  = 'contact_email' === $key ? 'email' : ( 'contact_phone' === $key ? 'tel' : 'text' );
		echo '<div class="pp-admin__field"><label for="pepepet_' . esc_attr( $key ) . '">' . esc_html( $text[ $key ] ) . '</label><input id="pepepet_' . esc_attr( $key ) . '" name="pepepet_' . esc_attr( $key ) . '" type="' . esc_attr( $type ) . '" value="' . esc_attr( $value ) . '"' . ( 'contact_phone' === $key ? ' dir="ltr"' : '' ) . ' class="regular-text"></div>';
	}
	echo '</div>';

	echo '<h3 class="pp-admin__heading">داستان و نیازها</h3>';
	foreach ( $areas as $key => $label ) {
		$value = (string) pepepet_core_get_meta( $post->ID, $key, '' );
		echo '<div class="pp-admin__field pp-admin__field--full"><label for="pepepet_' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label><textarea id="pepepet_' . esc_attr( $key ) . '" name="pepepet_' . esc_attr( $key ) . '" rows="3" class="large-text">' . esc_textarea( $value ) . '</textarea></div>';
	}
	echo '<p class="description">داستان اصلی حیوان در ویرایشگر محتوا (متن اصلی نوشته) قرار می‌گیرد.</p>';
	echo '</div>';
}

/**
 * Render the status meta box.
 *
 * @param WP_Post $post Post.
 */
function pepepet_core_render_status_box( $post ) {
	$can_publish = current_user_can( 'publish_posts' );
	$status      = $post->post_status;
	echo '<label class="screen-reader-text" for="pepepet_status">وضعیت آگهی</label>';
	echo '<select id="pepepet_status" name="pepepet_status" class="pp-admin__status">';
	if ( ! $can_publish ) {
		echo '<option value="pending"' . selected( $status, 'pending', false ) . '>در انتظار بررسی</option>';
	} else {
		foreach ( pepepet_core_editable_statuses() as $key => $label ) {
			echo '<option value="' . esc_attr( $key ) . '"' . selected( $status, $key, false ) . '>' . esc_html( $label ) . '</option>';
		}
	}
	echo '</select>';
	echo '<p class="description">تغییر وضعیت هنگام ذخیره‌ی آگهی اعمال می‌شود. فقط «آماده واگذاری» در سایت عمومی نمایش داده می‌شود.</p>';
}

/**
 * Render the gallery meta box.
 *
 * @param WP_Post $post Post.
 */
function pepepet_core_render_gallery_box( $post ) {
	$ids = pepepet_core_get_meta( $post->ID, 'gallery', array() );
	$ids = is_array( $ids ) ? array_map( 'absint', $ids ) : array();
	echo '<div data-pp-gallery-box>';
	echo '<input type="hidden" name="pepepet_gallery" value="' . esc_attr( implode( ',', $ids ) ) . '" data-pp-gallery-input>';
	echo '<ul class="pp-gallery-admin" data-pp-gallery-list>';
	foreach ( $ids as $id ) {
		$thumb = wp_get_attachment_image_url( $id, 'thumbnail' );
		if ( ! $thumb ) {
			continue;
		}
		echo '<li class="pp-gallery-admin__item" data-id="' . esc_attr( (string) $id ) . '" data-thumb="' . esc_url( $thumb ) . '"><img src="' . esc_url( $thumb ) . '" alt=""><button type="button" class="pp-gallery-admin__remove" aria-label="حذف تصویر">×</button></li>';
	}
	echo '</ul>';
	echo '<button type="button" class="button" data-pp-gallery-add>افزودن تصاویر</button>';
	echo '<p class="description">عکس اول گالری را می‌توانید به‌عنوان تصویر اصلی (تصویر شاخص) هم تنظیم کنید. بدون تصویر، جای‌نگهدار نمایش داده می‌شود.</p>';
	echo '</div>';
}

/**
 * Save pet meta and status.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post.
 */
function pepepet_core_save_pet_meta( $post_id, $post ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || 'pet' !== $post->post_type ) {
		return;
	}
	if ( ! isset( $_POST['pepepet_pet_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pepepet_pet_meta_nonce'] ) ), 'pepepet_save_pet_meta' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( pepepet_core_meta_fields() as $key => $field ) {
		if ( 'gallery' === $key ) {
			$raw = isset( $_POST['pepepet_gallery'] ) ? sanitize_text_field( wp_unslash( $_POST['pepepet_gallery'] ) ) : '';
			update_post_meta( $post_id, '_pepepet_gallery', pepepet_core_sanitize_meta_value( 'gallery', $raw ) );
			continue;
		}
		$name = 'pepepet_' . $key;
		if ( isset( $_POST[ $name ] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitised per field by pepepet_core_sanitize_meta_value().
			$raw   = wp_unslash( $_POST[ $name ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$value = pepepet_core_sanitize_meta_value( $key, $raw );
			update_post_meta( $post_id, '_pepepet_' . $key, $value );
		} elseif ( 'age_approx' === $key ) {
			update_post_meta( $post_id, '_pepepet_age_approx', 0 );
		}
	}

	if ( isset( $_POST['pepepet_status'] ) ) {
		$new = sanitize_key( wp_unslash( $_POST['pepepet_status'] ) );
		$allowed = current_user_can( 'publish_posts' ) ? pepepet_core_editable_statuses() : array( 'pending' => 'در انتظار بررسی' );
		if ( isset( $allowed[ $new ] ) && $new !== $post->post_status ) {
			remove_action( 'save_post_pet', 'pepepet_core_save_pet_meta', 10 );
			wp_update_post(
				array(
					'ID'          => $post_id,
					'post_status' => $new,
				)
			);
			add_action( 'save_post_pet', 'pepepet_core_save_pet_meta', 10, 2 );
		}
	}
}
add_action( 'save_post_pet', 'pepepet_core_save_pet_meta', 10, 2 );

/**
 * Admin assets on pet screens.
 *
 * @param string $hook Admin page hook.
 */
function pepepet_core_admin_assets( $hook ) {
	$screen = get_current_screen();
	if ( ! $screen || 'pet' !== $screen->post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'pepepet-core-admin', PEPEPET_CORE_URL . 'assets/admin.css', array(), PEPEPET_CORE_VERSION );
	wp_enqueue_script( 'pepepet-core-admin', PEPEPET_CORE_URL . 'assets/admin.js', array( 'media-editor' ), PEPEPET_CORE_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'pepepet_core_admin_assets' );

/**
 * Pet list columns.
 *
 * @param array $columns Columns.
 * @return array
 */
function pepepet_core_pet_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		if ( 'title' === $key ) {
			$new['pepepet_photo'] = 'تصویر';
		}
		if ( 'date' === $key ) {
			$new['pepepet_meta'] = 'مشخصات';
		}
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['pepepet_details'] = 'وضعیت و موقعیت';
		}
	}
	return $new;
}
add_filter( 'manage_pet_posts_columns', 'pepepet_core_pet_columns' );

/**
 * Pet list column content.
 *
 * @param string $column  Column.
 * @param int    $post_id Post ID.
 */
function pepepet_core_pet_column_content( $column, $post_id ) {
	if ( 'pepepet_photo' === $column ) {
		if ( has_post_thumbnail( $post_id ) ) {
			echo get_the_post_thumbnail( $post_id, array( 56, 56 ), array( 'style' => 'width:56px;height:56px;object-fit:cover;border-radius:8px;' ) );
		} else {
			echo '<span class="pp-admin__noimg">—</span>';
		}
	} elseif ( 'pepepet_details' === $column ) {
		$status = pepepet_core_pet_status( $post_id );
		echo '<strong>' . esc_html( $status['label'] ) . '</strong><br>';
		$location = pepepet_core_pet_location_name( $post_id );
		$type     = pepepet_core_pet_type_term( $post_id );
		$parts    = array_filter( array( $type ? $type->name : '', $location ) );
		echo esc_html( implode( ' — ', $parts ) );
	} elseif ( 'pepepet_meta' === $column ) {
		$items = pepepet_core_pet_meta_items( $post_id );
		$texts = array();
		foreach ( $items as $item ) {
			if ( in_array( $item['icon'], array( 'clock', 'info' ), true ) ) {
				$texts[] = $item['text'];
			}
		}
		echo esc_html( implode( ' — ', $texts ) );
	}
}
add_action( 'manage_pet_posts_custom_column', 'pepepet_core_pet_column_content', 10, 2 );
