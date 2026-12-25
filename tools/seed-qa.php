<?php
/**
 * QA fixture seeder for the local Docker preview. Run with WP-CLI:
 *   wp eval-file /tmp/seed-qa.php
 *
 * All created content is marked with _pepepet_demo = 1 so tools/remove-demo.php can delete it.
 * Never run this on production.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

define( 'PEPEPET_QA_DIR', '/tmp/qa/' );
$GLOBALS['pepepet_qa_attachments'] = array();

$admin       = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) );
$admin_id    = $admin ? (int) $admin[0] : 1;

/**
 * Import a QA photo into the media library.
 */
function pepepet_qa_import_image( $file, $alt, $admin_id ) {
	if ( isset( $GLOBALS['pepepet_qa_attachments'][ $file ] ) ) {
		return $GLOBALS['pepepet_qa_attachments'][ $file ];
	}
	$path = PEPEPET_QA_DIR . $file;
	if ( ! file_exists( $path ) ) {
		return 0;
	}
	$upload = wp_upload_bits( 'qa-' . $file, null, file_get_contents( $path ) );
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$attach_id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/jpeg',
			'post_title'     => pathinfo( $file, PATHINFO_FILENAME ),
			'post_content'   => '',
			'post_status'    => 'inherit',
			'post_author'    => $admin_id,
		),
		$upload['file']
	);
	if ( is_wp_error( $attach_id ) || ! $attach_id ) {
		return 0;
	}
	wp_update_attachment_metadata( $attach_id, wp_generate_attachment_metadata( $attach_id, $upload['file'] ) );
	update_post_meta( $attach_id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $attach_id, '_pepepet_demo_media', 1 );
	$GLOBALS['pepepet_qa_attachments'][ $file ] = (int) $attach_id;
	return (int) $attach_id;
}

$photos = array(
	'dog1'     => pepepet_qa_import_image( 'qa-dog1.jpg', 'سگ قهوه‌ای و سفید', $admin_id ),
	'cat1'     => pepepet_qa_import_image( 'qa-cat1.jpg', 'گربه‌ی راه‌راه', $admin_id ),
	'pair'     => pepepet_qa_import_image( 'qa-pair.jpg', 'سگ و گربه در کنار هم', $admin_id ),
	'dog2'     => pepepet_qa_import_image( 'qa-dog2.jpg', 'سگ آرام روی مبل', $admin_id ),
	'cat2'     => pepepet_qa_import_image( 'qa-cat2.jpg', 'گربه‌ی نارنجی در خواب', $admin_id ),
	'mission'  => pepepet_qa_import_image( 'qa-mission.jpg', 'سگ و گربه روی پتوی گرم', $admin_id ),
);

$city_slugs = array(
	'tehran'   => 'tehran-tehran',
	'karaj'    => 'karaj-alborz',
	'shiraz'   => 'shiraz-fars',
	'isfahan'  => 'isfahan-isfahan',
	'mashhad'  => 'mashhad-razavi-khorasan',
	'rasht'    => 'rasht-gilan',
	'tabriz'   => 'tabriz-east-azerbaijan',
	'qom'      => 'qom-qom',
);

$pets = array(
	array(
		'title' => 'پنجول', 'type' => 'dog', 'city' => 'tehran', 'sex' => 'male', 'age' => 24, 'size' => 'medium', 'breed' => 'میکس تریر', 'status' => 'publish',
		'desc' => "پنجول سگی مهربان و بازیگوش است که با بچه‌ها و مهمان‌ها زود گرم می‌گیرد. عادت دارد کنار شما بنشیند و منتظر توجه بماند.\n\nاو به پیاده‌روی روزانه نیاز دارد و در خانه‌ای با حیاط کوچک یا پارک نزدیک، خوشحال‌تر خواهد بود.",
		'temperament' => 'مهربان، بازیگوش و وابسته به انسان.', 'needs' => 'پیاده‌روی روزانه و فعالیت بازی.', 'ideal_home' => 'خانه‌ای با حیاط یا نزدیک پارک، بدون گربه.', 'reason' => 'جابه‌جایی محل زندگی و نداشتن وقت کافی برای نگهداری.', 'health' => 'معاینه‌ی عمومی سالانه انجام شده و مدارک واکسیناسیون نزد واگذارکننده است.', 'vaccinated' => 'yes', 'neutered' => 'yes', 'caretaker' => 'سارا', 'img' => 'dog1', 'date' => '2024-12-22 10:00:00',
	),
	array(
		'title' => 'بادام', 'type' => 'cat', 'city' => 'tehran', 'sex' => 'female', 'age' => 18, 'size' => 'small', 'breed' => 'میکس', 'status' => 'publish',
		'desc' => "بادام گربه‌ای آرام و تمیز است. بیشتر وقت‌ها کنار پنجره می‌نشیند و آفتاب می‌گیرد و با آرامش کنار آدم‌ها می‌ماند.\n\nاو به فضای آرام نیاز دارد و کم‌کم با غریبه‌ها خو می‌گیرد.",
		'temperament' => 'آرام، مستقل و خوش‌رفتار.', 'needs' => 'ظرف آب تمیز، غذای باکیفیت و جای آرام.', 'ideal_home' => 'آپارتمان آرام یا خانه‌ای دور از خیابان شلوغ.', 'reason' => '', 'health' => 'واکسیناسیون سالانه طبق دفترچه‌ی واکسن.', 'vaccinated' => 'yes', 'neutered' => 'unknown', 'caretaker' => 'مریم', 'img' => 'cat1', 'date' => '2024-12-21 09:00:00',
	),
	array(
		'title' => 'ماهور', 'type' => 'cat', 'city' => 'shiraz', 'sex' => 'female', 'age' => 5, 'size' => 'small', 'breed' => '', 'status' => 'publish',
		'desc' => "ماهور بچه‌گربه‌ای کنجکاو و شیرین است که تازه دنیا را کشف می‌کند. با اسباب‌بازی‌های کوچک ساعت‌ها سرگرم می‌شود.\n\nبه خاطر سن کم، به توجه و مراقبت بیشتری نیاز دارد.",
		'temperament' => 'کنجکاو، پرانرژی و اجتماعی.', 'needs' => 'غذای مخصوص بچه‌گربه و فضای امن برای بازی.', 'ideal_home' => 'خانه‌ای که وقت کافی برای بازی و مراقبت داشته باشد.', 'reason' => 'تولد بچه‌گربه‌ها در خانه‌ی واگذارکننده.', 'health' => 'هنوز واکسیناسیون کامل نشده است؛ با دامپزشک هماهنگ کنید.', 'vaccinated' => 'no', 'neutered' => 'no', 'caretaker' => 'زهرا', 'img' => 'cat2', 'date' => '2024-12-20 11:00:00',
	),
	array(
		'title' => 'جوجو', 'type' => 'bird', 'city' => 'karaj', 'sex' => 'male', 'age' => 9, 'size' => 'small', 'breed' => 'مرغ عشق', 'status' => 'publish',
		'desc' => "جوجو پرنده‌ای شاد و آوازخوان است که به صدای بلند عادت ندارد و با آرامش روی دست می‌نشیند.\n\nاو باید در قفس مناسب و دور از بخارات آشپزخانه نگهداری شود.",
		'temperament' => 'شاد، اجتماعی و آوازخوان.', 'needs' => 'قفس مناسب، دانه‌ی تازه و آب تمیز روزانه.', 'ideal_home' => 'خانه‌ای آرام با نور طبیعی و دور از آشپزخانه.', 'reason' => '', 'health' => 'اطلاعاتی از وضعیت سلامت ثبت نشده است.', 'vaccinated' => 'unknown', 'neutered' => 'unknown', 'caretaker' => 'امیر', 'img' => 'pair', 'date' => '2024-12-19 12:00:00',
	),
	array(
		'title' => 'هویج', 'type' => 'rabbit', 'city' => 'isfahan', 'sex' => 'female', 'age' => 20, 'size' => 'small', 'breed' => 'لوپ‌سر', 'status' => 'publish',
		'desc' => "هویج خرگوشی آرام و کنجکاو است. با برگ سبز و هویج تازه زود دوست می‌شود و در فضای امن خانه می‌پرد.\n\nاو به جویدن علاقه دارد، پس به وسایل جویدنی نیاز دارد.",
		'temperament' => 'آرام، کنجکاو و حساس.', 'needs' => 'علوفه‌ی خشک، برگ سبز تازه و فضای امن برای دویدن.', 'ideal_home' => 'خانه‌ای بدون سگ و گربه‌ی شکارچی.', 'reason' => 'نداشتن فضای کافی در خانه‌ی واگذارکننده.', 'health' => '', 'vaccinated' => 'unknown', 'neutered' => 'no', 'caretaker' => 'نگار', 'img' => 'mission', 'date' => '2024-12-18 10:00:00',
	),
	array(
		'title' => 'کاکل', 'type' => 'other', 'city' => 'tehran', 'sex' => '', 'age' => 36, 'size' => 'small', 'breed' => '', 'status' => 'publish',
		'desc' => "کاکل خرگوشی آرام است که در گوشه‌ای ساکت دراز می‌کشد و با آرامش خود را نشان می‌دهد. با صدای بلند کمی می‌ترسد، پس به خانه‌ای آرام نیاز دارد.\n\nجزئیات بیشتر را از واگذارکننده بپرسید.",
		'temperament' => 'آرام و کم‌تحرک.', 'needs' => '', 'ideal_home' => 'خانه‌ای آرام و بدون هیجان زیاد.', 'reason' => '', 'health' => '', 'vaccinated' => 'unknown', 'neutered' => 'unknown', 'caretaker' => 'حسین', 'img' => 'dog2', 'date' => '2024-12-17 10:00:00',
	),
	array(
		'title' => 'آجی', 'type' => 'dog', 'city' => 'mashhad', 'sex' => 'female', 'age' => 48, 'size' => 'large', 'breed' => 'میکس', 'status' => 'publish',
		'desc' => "آجی سگی آرام و وفادار است که با همه‌ی اعضای خانه مهربان است. به قلاده و پیاده‌روی روزانه عادت دارد.\n\nاو در محیط شلوغ کمی مضطرب می‌شود و به زمان نیاز دارد تا اعتماد کند.",
		'temperament' => 'وفادار، آرام و کمی خجالتی.', 'needs' => 'پیاده‌روی منظم و غذای مخصوص نژاد بزرگ.', 'ideal_home' => 'خانه‌ای با فضای کافی و شرایط آرام.', 'reason' => 'بیماری و ناتوانی واگذارکننده در نگهداری.', 'health' => 'در زمان واگذاری، دامپزشک معاینه‌ی عمومی انجام داده است.', 'vaccinated' => 'yes', 'neutered' => 'yes', 'caretaker' => 'علی', 'img' => 'dog2', 'date' => '2024-12-16 10:00:00',
	),
	array(
		'title' => 'پشمک', 'type' => 'cat', 'city' => 'tehran', 'sex' => 'male', 'age' => 108, 'size' => 'medium', 'breed' => 'پرشین', 'status' => 'publish',
		'desc' => "پشمک گربه‌ای مسن و مهربان است که بیشتر وقت‌ها می‌خوابد و از نوازش لذت می‌برد. به غذای نرم و مراقبت بیشتری نیاز دارد.\n\nبه دلیل سن بالا، معاینه‌ی منظم دامپزشکی برای او مهم است.",
		'temperament' => 'آرام، مهربان و کم‌تحرک.', 'needs' => 'غذای نرم، جای گرم و معاینه‌ی منظم دامپزشکی.', 'ideal_home' => 'خانه‌ای آرام با مراقبت روزانه.', 'reason' => '', 'health' => 'نزدیک به دو سال است که تحت نظر دامپزشک است.', 'vaccinated' => 'yes', 'neutered' => 'yes', 'caretaker' => 'فرشته', 'img' => 'cat1', 'date' => '2024-12-15 10:00:00',
	),
	array(
		'title' => 'بلوط', 'type' => 'dog', 'city' => 'tehran', 'sex' => 'male', 'age' => 30, 'size' => 'medium', 'breed' => '', 'status' => 'publish',
		'desc' => "بلوط سگی باانرژی و مهربان است که عاشق دویدن و بازی است. با آموزش‌های ساده زود یاد می‌گیرد.\n\nعکس‌های بیشتری برای این آگهی ثبت نشده است؛ می‌توانید از واگذارکننده بخواهید.",
		'temperament' => 'پرانرژی، مهربان و آموزش‌پذیر.', 'needs' => '', 'ideal_home' => 'خانواده‌ای فعال که وقت بازی داشته باشد.', 'reason' => '', 'health' => '', 'vaccinated' => 'unknown', 'neutered' => 'unknown', 'caretaker' => 'پیمان', 'img' => '', 'date' => '2024-12-14 10:00:00',
	),
	array(
		'title' => 'زیتون', 'type' => 'bird', 'city' => 'rasht', 'sex' => 'female', 'age' => 14, 'size' => 'small', 'breed' => 'عروس هلندی', 'status' => 'publish',
		'desc' => "زیتون پرنده‌ای مهربان است که با صاحبانش بازی می‌کند و سر و صدای زیادی ندارد.\n\nبه قفس بزرگ و اسباب‌بازی‌های چوبی علاقه دارد.",
		'temperament' => 'مهربان و بازیگوش.', 'needs' => 'قفس بزرگ، آب تمیز و دانه‌ی مخصوص.', 'ideal_home' => 'خانه‌ای با نور کافی و بدون دود سیگار.', 'reason' => '', 'health' => 'واکسیناسیون برای پرندگان اعمال نمی‌شود؛ وضعیت سلامت توسط دامپزشک پرندگان بررسی نشده است.', 'vaccinated' => 'unknown', 'neutered' => 'unknown', 'caretaker' => 'مهسا', 'img' => 'pair', 'date' => '2024-12-13 10:00:00',
	),
	array(
		'title' => 'نارنج', 'type' => 'cat', 'city' => 'tabriz', 'sex' => 'female', 'age' => 50, 'size' => 'medium', 'breed' => 'نارنجی محلی', 'status' => 'publish',
		'desc' => "نارنج گربه‌ای آرام و اجتماعی است که با بچه‌ها خوب کنار می‌آید و به دامن انسان علاقه دارد.\n\nاو عادت دارد صبح‌ها بیدارتان کند تا صبحانه بخواهد.",
		'temperament' => 'اجتماعی، مهربان و آرام.', 'needs' => 'غذای باکیفیت و جای گرم برای خواب.', 'ideal_home' => 'خانه‌ای که با بچه‌ها مهربان باشد.', 'reason' => 'مهاجرت واگذارکننده.', 'health' => 'واکسیناسیون کامل؛ عقیم‌سازی نشده است.', 'vaccinated' => 'yes', 'neutered' => 'no', 'caretaker' => 'رضا', 'img' => 'cat2', 'date' => '2024-12-12 10:00:00',
	),
	array(
		'title' => 'کلوچه', 'type' => 'dog', 'city' => 'shiraz', 'sex' => 'female', 'age' => 8, 'size' => 'small', 'breed' => 'میکس', 'status' => 'publish',
		'desc' => "کلوچه توله‌سگی شاد و شیرین است که دنبال آدم‌ها می‌رود و با همه دوست می‌شود.\n\nدر حال یادگیری آموزش‌های اولیه است.",
		'temperament' => 'شاد، اجتماعی و وابسته.', 'needs' => 'آموزش اولیه و واکسیناسیون کامل.', 'ideal_home' => 'خانه‌ای با وقت کافی برای آموزش.', 'reason' => '', 'health' => 'واکسیناسیون طبق برنامه‌ی دامپزشک در حال انجام است.', 'vaccinated' => 'yes', 'neutered' => 'no', 'caretaker' => 'لیلا', 'img' => 'dog1', 'date' => '2024-12-11 10:00:00',
	),
	array(
		'title' => 'آلبالو', 'type' => 'rabbit', 'city' => 'tehran', 'sex' => 'male', 'age' => 10, 'size' => 'small', 'breed' => 'مینی‌لوپ', 'status' => 'publish',
		'desc' => "آلبالو خرگوشی کوچک و کنجکاو است که از بو کردن همه‌چیز لذت می‌برد.\n\nبه فضای امن برای دویدن و وسایل جویدنی نیاز دارد.",
		'temperament' => 'کنجکاو و فعال.', 'needs' => 'علوفه، آب تازه و وسایل جویدنی.', 'ideal_home' => 'خانه‌ای آرام و امن.', 'reason' => '', 'health' => '', 'vaccinated' => 'unknown', 'neutered' => 'unknown', 'caretaker' => 'ندا', 'img' => 'mission', 'date' => '2024-12-10 10:00:00',
	),
	// Pending moderation examples.
	array(
		'title' => 'مروارید', 'type' => 'cat', 'city' => 'tehran', 'sex' => 'male', 'age' => 18, 'size' => 'small', 'breed' => '', 'status' => 'pending',
		'desc' => 'مروارید گربه‌ای سفید و آرام است که در انتظار بررسی آگهی‌اش هستیم.',
		'temperament' => 'آرام.', 'needs' => '', 'ideal_home' => '', 'reason' => '', 'health' => '', 'vaccinated' => 'unknown', 'neutered' => 'unknown', 'caretaker' => 'مهدی', 'img' => 'cat1', 'date' => '2024-12-09 10:00:00',
	),
	array(
		'title' => 'شمعدانی', 'type' => 'dog', 'city' => 'qom', 'sex' => 'male', 'age' => 40, 'size' => 'large', 'breed' => '', 'status' => 'pending',
		'desc' => 'شمعدانی سگی آرام است و آگهی او در انتظار بررسی است.',
		'temperament' => 'آرام.', 'needs' => '', 'ideal_home' => '', 'reason' => '', 'health' => '', 'vaccinated' => 'unknown', 'neutered' => 'unknown', 'caretaker' => 'کاظم', 'img' => 'dog2', 'date' => '2024-12-08 10:00:00',
	),
	// Adopted example.
	array(
		'title' => 'سوسن', 'type' => 'dog', 'city' => 'karaj', 'sex' => 'female', 'age' => 50, 'size' => 'medium', 'breed' => 'میکس', 'status' => 'pepepet_adopted',
		'desc' => 'سوسن در سال گذشته سرپرست جدیدش را پیدا کرد و اکنون در خانه‌ی تازه‌اش زندگی می‌کند.',
		'temperament' => 'مهربان.', 'needs' => '', 'ideal_home' => '', 'reason' => '', 'health' => '', 'vaccinated' => 'yes', 'neutered' => 'yes', 'caretaker' => 'سمیرا', 'img' => 'dog1', 'date' => '2024-12-07 10:00:00',
	),
);

if ( 0 === (int) get_option( 'pepepet_qa_seeded' ) ) {
	foreach ( $pets as $pet ) {
		$post_id = wp_insert_post(
			array(
				'post_type'    => 'pet',
				'post_status'  => $pet['status'],
				'post_title'   => $pet['title'],
				'post_content' => $pet['desc'],
				'post_author'  => $admin_id,
				'post_date'    => $pet['date'],
				'post_date_gmt' => get_gmt_from_date( $pet['date'] ),
			)
		);
		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}
		$type_term = get_term_by( 'slug', $pet['type'], 'pet_type' );
		$city_term = get_term_by( 'slug', $city_slugs[ $pet['city'] ], 'pet_location' );
		if ( $type_term ) {
			wp_set_object_terms( $post_id, array( (int) $type_term->term_id ), 'pet_type' );
		}
		if ( $city_term ) {
			wp_set_object_terms( $post_id, array( (int) $city_term->term_id ), 'pet_location' );
		}
		$meta = array(
			'sex'            => $pet['sex'],
			'age_months'     => $pet['age'],
			'age_approx'     => 1,
			'size'           => $pet['size'],
			'breed'          => $pet['breed'],
			'temperament'    => $pet['temperament'],
			'needs'          => $pet['needs'],
			'ideal_home'     => $pet['ideal_home'],
			'reason'         => $pet['reason'],
			'health_notes'   => $pet['health'],
			'vaccinated'     => $pet['vaccinated'],
			'neutered'       => $pet['neutered'],
			'caretaker_name' => $pet['caretaker'],
			'contact_phone'  => '09121234567',
			'contact_email'  => 'caretaker@pepepet.test',
		);
		foreach ( $meta as $key => $value ) {
			update_post_meta( $post_id, '_pepepet_' . $key, $value );
		}
		$img_id = $pet['img'] && isset( $photos[ $pet['img'] ] ) ? $photos[ $pet['img'] ] : 0;
		if ( $img_id ) {
			set_post_thumbnail( $post_id, $img_id );
			update_post_meta( $post_id, '_pepepet_gallery', array( $img_id ) );
		}
		update_post_meta( $post_id, '_pepepet_demo', 1 );
	}

	// Demo articles.
	$cat_ids = array();
	$categories = array(
		array( 'نگهداری', 'care' ),
		array( 'رفتارشناسی', 'behavior' ),
		array( 'سرپرستی', 'adoption' ),
	);
	foreach ( $categories as $category ) {
		$existing = term_exists( $category[1], 'category' );
		if ( $existing ) {
			$cat_ids[] = (int) ( is_array( $existing ) ? $existing['term_id'] : $existing );
			continue;
		}
		$term = wp_insert_term( $category[0], 'category', array( 'slug' => $category[1] ) );
		if ( is_array( $term ) && isset( $term['term_id'] ) ) {
			$cat_ids[] = (int) $term['term_id'];
		}
	}

	$articles = array(
		array(
			'title'   => 'چگونه از گربه‌ی خود در زمستان مراقبت کنیم؟',
			'cat'     => 0,
			'img'     => 'cat1',
			'date'    => '2024-12-21 09:00:00',
			'content' => "گربه‌ها در زمستان به جای گرم و آرام نیاز بیشتری دارند. جای خواب او را دور از جریان باد و نزدیک نور خورشید قرار دهید.\n\n<h2>غذا و آب</h2>\nآب را مرتب عوض کنید و ظرف آن را از رادیاتور دور نگه دارید. غذای گربه در فصل سرد ممکن است کمی بیشتر شود، اما اندازه‌ی وعده‌ها را با دامپزشک هماهنگ کنید.\n\n<h2>مراقبت از پوست و مو</h2>\nهوای خشک داخل خانه می‌تواند پوست گربه را خشک کند. برس‌کشی منظم و تهویه‌ی ملایم اتاق کمک می‌کند.\n\n<h2>چه زمانی به دامپزشک مراجعه کنیم؟</h2>\nاگر گربه بی‌اشتهایی، عطسه‌ی مداوم یا تغییر رفتار ناگهانی داشت، به دامپزشک مراجعه کنید. این راهنما جای مشاوره‌ی پزشکی را نمی‌گیرد.",
		),
		array(
			'title'   => 'راهکارهایی برای تربیت سگ در خانه',
			'cat'     => 1,
			'img'     => 'dog1',
			'date'    => '2024-12-18 09:00:00',
			'content' => "آموزش سگ از روزهای اول شروع می‌شود و به صبر و تکرار نیاز دارد. جلسه‌های کوتاه چند دقیقه‌ای، نتیجه‌ی بهتری از تمرین‌های طولانی دارند.\n\n<h2>تشویق به جای تنبیه</h2>\nرفتار درست را با تشویق و خوراکی کوچک پاداش دهید. تنبیه فقط اعتماد سگ را کم می‌کند.\n\n<h2>روتین روزانه</h2>\nزمان مشخصی برای غذا، پیاده‌روی و بازی تعیین کنید تا سگ بداند چه انتظاری از او دارید.\n\n<h2>چه زمانی کمک بگیریم؟</h2>\nبرای رفتارهایی مثل پارس مداوم یا اضطراب جدایی، از مربی حرفه‌ای یا دامپزشک کمک بگیرید.",
		),
		array(
			'title'   => 'همه چیز درباره نگهداری از خرگوش',
			'cat'     => 0,
			'img'     => 'mission',
			'date'    => '2024-12-14 09:00:00',
			'content' => "خرگوش‌ها حیوانات حساس و کنجکاوی هستند. قفس یا فضای نگهداری باید بزرگ باشد و کف آن پوشیده از بستر نرم و تمیز باشد.\n\n<h2>غذای اصلی</h2>\nبیشتر غذای خرگوش باید علوفه‌ی خشک باشد. برگ سبز تازه مکمل خوبی است و هویج را در مقدار کم بدهید.\n\n<h2>فضای امن برای دویدن</h2>\nروزی چند بار، در فضایی امن و دربسته، اجازه دهید خرگوش بدود و بازی کند.\n\n<h2>مراجعه به دامپزشک</h2>\nبرای معاینه‌ی اولیه و راهنمایی درباره‌ی واکسیناسیون با دامپزشک مخصوص حیوانات خانگی مشورت کنید.",
		),
		array(
			'title'   => 'راهنمای سرپرستی مسئولانه: پیش از تصمیم چه بخوانیم؟',
			'cat'     => 2,
			'img'     => 'pair',
			'date'    => '2024-12-09 09:00:00',
			'content' => "سرپرستی یک حیوان تصمیمی چندساله است. پیش از انتخاب، شرایط زندگی، زمان و هزینه‌های نگهداری را بررسی کنید.\n\n<h2>شرایط خانه</h2>\nآیا فضای خانه و قوانین ساختمان اجازه‌ی نگهداری حیوان را می‌دهد؟ سایر اعضای خانه چه نظری دارند؟\n\n<h2>اطلاعات آگهی را بررسی کنید</h2>\nدرباره‌ی سن، رفتار، نیازها و سابقه‌ی سلامت حیوان سؤال بپرسید. در PepePet اطلاعات سلامت را واگذارکننده ثبت می‌کند و راستی‌آزمایی پزشکی انجام نمی‌شود.\n\n<h2>گفت‌وگوی صادقانه</h2>\nبا واگذارکننده درباره‌ی انتظارات دوطرفه صحبت کنید و اگر پرسشی دارید بپرسید. تصمیم آگاهانه، شروع بهتری برای زندگی مشترک است.",
		),
	);

	foreach ( $articles as $article ) {
		$post_id = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $article['title'],
				'post_content'  => $article['content'],
				'post_author'   => $admin_id,
				'post_date'     => $article['date'],
				'post_date_gmt' => get_gmt_from_date( $article['date'] ),
			)
		);
		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}
		if ( isset( $cat_ids[ $article['cat'] ] ) ) {
			wp_set_object_terms( $post_id, array( $cat_ids[ $article['cat'] ] ), 'category' );
		}
		$img_id = isset( $photos[ $article['img'] ] ) ? $photos[ $article['img'] ] : 0;
		if ( $img_id ) {
			set_post_thumbnail( $post_id, $img_id );
		}
		update_post_meta( $post_id, '_pepepet_demo', 1 );
	}

	// Remove WP starter content.
	foreach ( array( 1, 2, 3 ) as $starter_id ) {
		if ( in_array( get_post_type( $starter_id ), array( 'post', 'page' ), true ) ) {
			wp_delete_post( $starter_id, true );
		}
	}
	update_option( 'pepepet_qa_seeded', 1 );
}

WP_CLI::success( 'QA fixtures are ready.' );
