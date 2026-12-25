<?php
/**
 * Seed default terms for pet types and locations (provinces + main cities).
 *
 * @package PepePetCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Seed terms. Idempotent: existing terms are kept.
 */
function pepepet_core_seed_terms() {
	foreach ( pepepet_core_default_pet_types() as $slug => $name ) {
		if ( ! term_exists( $slug, 'pet_type' ) ) {
			wp_insert_term( $name, 'pet_type', array( 'slug' => $slug ) );
		}
	}

	foreach ( pepepet_core_seed_locations() as $province_slug => $province ) {
		$parent = term_exists( $province_slug, 'pet_location' );
		if ( $parent ) {
			$parent_id = (int) ( is_array( $parent ) ? $parent['term_id'] : $parent );
		} else {
			$inserted  = wp_insert_term( $province['name'], 'pet_location', array( 'slug' => $province_slug ) );
			$parent_id = is_array( $inserted ) ? (int) $inserted['term_id'] : 0;
		}
		if ( ! $parent_id ) {
			continue;
		}
		foreach ( $province['cities'] as $city_slug => $city_name ) {
			$full_slug = $city_slug . '-' . $province_slug;
			if ( term_exists( $full_slug, 'pet_location' ) ) {
				continue;
			}
			wp_insert_term(
				$city_name,
				'pet_location',
				array(
					'slug'   => $full_slug,
					'parent' => $parent_id,
				)
			);
		}
	}
}
add_action( 'init', 'pepepet_core_seed_terms', 20 );

/**
 * Province => main cities seed data.
 * The location editor can add more cities later from the taxonomy screen.
 *
 * @return array<string,array{name:string,cities:array<string,string>}>
 */
function pepepet_core_seed_locations() {
	return array(
		'tehran'             => array( 'name' => 'تهران', 'cities' => array( 'tehran' => 'تهران', 'eslamshahr' => 'اسلامشهر', 'shahriar' => 'شهریار', 'varamin' => 'ورامین', 'pardis' => 'پردیس' ) ),
		'alborz'             => array( 'name' => 'البرز', 'cities' => array( 'karaj' => 'کرج', 'fardis' => 'فردیس', 'hashtgerd' => 'هشتگرد', 'nazarabad' => 'نظرآباد' ) ),
		'isfahan'            => array( 'name' => 'اصفهان', 'cities' => array( 'isfahan' => 'اصفهان', 'kashan' => 'کاشان', 'khomeynishahr' => 'خمینی‌شهر', 'najafabad' => 'نجف‌آباد', 'shahinshahr' => 'شاهین‌شهر' ) ),
		'fars'               => array( 'name' => 'فارس', 'cities' => array( 'shiraz' => 'شیراز', 'marvdasht' => 'مرودشت', 'kazerun' => 'کازرون', 'jahrom' => 'جهرم' ) ),
		'razavi-khorasan'    => array( 'name' => 'خراسان رضوی', 'cities' => array( 'mashhad' => 'مشهد', 'neyshabur' => 'نیشابور', 'sabzevar' => 'سبزوار', 'torbat-heydariyeh' => 'تربت‌حیدریه' ) ),
		'east-azerbaijan'    => array( 'name' => 'آذربایجان شرقی', 'cities' => array( 'tabriz' => 'تبریز', 'maragheh' => 'مراغه', 'marand' => 'مرند', 'ahar' => 'اهر' ) ),
		'west-azerbaijan'    => array( 'name' => 'آذربایجان غربی', 'cities' => array( 'urmia' => 'ارومیه', 'khoy' => 'خوی', 'miandoab' => 'میاندوآب' ) ),
		'khuzestan'          => array( 'name' => 'خوزستان', 'cities' => array( 'ahvaz' => 'اهواز', 'abadan' => 'آبادان', 'dezful' => 'دزفول', 'mahshahr' => 'ماهشهر' ) ),
		'mazandaran'         => array( 'name' => 'مازندران', 'cities' => array( 'sari' => 'ساری', 'babol' => 'بابل', 'amol' => 'آمل', 'nowshahr' => 'نوشهر' ) ),
		'gilan'              => array( 'name' => 'گیلان', 'cities' => array( 'rasht' => 'رشت', 'bandar-anzali' => 'بندر انزلی', 'lahijan' => 'لاهیجان', 'langarud' => 'لنگرود' ) ),
		'qom'                => array( 'name' => 'قم', 'cities' => array( 'qom' => 'قم' ) ),
		'kerman'             => array( 'name' => 'کرمان', 'cities' => array( 'kerman' => 'کرمان', 'sirjan' => 'سیرجان', 'bam' => 'بم', 'rafsanjan' => 'رفسنجان' ) ),
		'hamadan'            => array( 'name' => 'همدان', 'cities' => array( 'hamadan' => 'همدان', 'malayer' => 'ملایر', 'nahavand' => 'نهاوند' ) ),
		'kermanshah'         => array( 'name' => 'کرمانشاه', 'cities' => array( 'kermanshah' => 'کرمانشاه', 'eslamabad-gharb' => 'اسلام‌آباد غرب' ) ),
		'yazd'               => array( 'name' => 'یزد', 'cities' => array( 'yazd' => 'یزد', 'meybod' => 'میبد', 'ardakan' => 'اردکان' ) ),
		'qazvin'             => array( 'name' => 'قزوین', 'cities' => array( 'qazvin' => 'قزوین', 'takestan' => 'تاکستان' ) ),
		'markazi'            => array( 'name' => 'مرکزی', 'cities' => array( 'arak' => 'اراک', 'saveh' => 'ساوه' ) ),
		'bushehr'            => array( 'name' => 'بوشهر', 'cities' => array( 'bushehr' => 'بوشهر', 'borazjan' => 'برازجان' ) ),
		'hormozgan'          => array( 'name' => 'هرمزگان', 'cities' => array( 'bandar-abbas' => 'بندرعباس', 'qeshm' => 'قشم', 'kish' => 'کیش' ) ),
		'golestan'           => array( 'name' => 'گلستان', 'cities' => array( 'gorgan' => 'گرگان', 'gonbad-kavus' => 'گنبد کاووس' ) ),
		'ardabil'            => array( 'name' => 'اردبیل', 'cities' => array( 'ardabil' => 'اردبیل', 'meshginshahr' => 'مشگین‌شهر' ) ),
		'zanjan'             => array( 'name' => 'زنجان', 'cities' => array( 'zanjan' => 'زنجان', 'abhar' => 'ابهر' ) ),
		'semnan'             => array( 'name' => 'سمنان', 'cities' => array( 'semnan' => 'سمنان', 'shahroud' => 'شاهرود', 'damghan' => 'دامغان' ) ),
		'kurdistan'          => array( 'name' => 'کردستان', 'cities' => array( 'sanandaj' => 'سنندج', 'saqqez' => 'سقز' ) ),
		'lorestan'           => array( 'name' => 'لرستان', 'cities' => array( 'khorramabad' => 'خرم‌آباد', 'borujerd' => 'بروجرد' ) ),
		'ilam'               => array( 'name' => 'ایلام', 'cities' => array( 'ilam' => 'ایلام' ) ),
		'kohgiluyeh-boyer'   => array( 'name' => 'کهگیلویه و بویراحمد', 'cities' => array( 'yasuj' => 'یاسوج' ) ),
		'chaharmahal-bakhti' => array( 'name' => 'چهارمحال و بختیاری', 'cities' => array( 'shahrekord' => 'شهرکرد' ) ),
		'north-khorasan'     => array( 'name' => 'خراسان شمالی', 'cities' => array( 'bojnord' => 'بجنورد' ) ),
		'south-khorasan'     => array( 'name' => 'خراسان جنوبی', 'cities' => array( 'birjand' => 'بیرجند' ) ),
		'sistan-baluchestan' => array( 'name' => 'سیستان و بلوچستان', 'cities' => array( 'zahedan' => 'زاهدان', 'zabol' => 'زابل', 'chabahar' => 'چابهار' ) ),
	);
}
