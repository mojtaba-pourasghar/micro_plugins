<?php
/**
 * Customizer settings: contact info, hero text, social links, display options.
 *
 * @package MicroShop
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values, shared by the Customizer and templates.
 *
 * @return array<string,mixed>
 */
function microshop_defaults() {
	return array(
		'microshop_topbar_text'      => 'ارسال سریع به سراسر کشور؛ قیمت‌ها هر روز به‌روز می‌شوند',
		'microshop_phone'            => '',
		'microshop_accent'           => '#e0002a',
		'microshop_slide_1_title'    => 'قیمت امروز، موجودی واقعی',
		'microshop_slide_1_text'     => 'قیمت و موجودی همه کالاها به‌صورت خودکار با انبار هماهنگ می‌شود؛ همان چیزی را می‌بینید که واقعاً موجود است.',
		'microshop_slide_1_btn'      => 'مشاهده محصولات',
		'microshop_slide_2_title'    => 'جدیدترین‌های فروشگاه',
		'microshop_slide_2_text'     => 'تازه‌ترین کالاهای دیجیتال با گارانتی معتبر و ارسال سریع.',
		'microshop_slide_2_btn'      => 'دیدن تازه‌ها',
		'microshop_slide_3_title'    => 'خرید مطمئن، پرداخت امن',
		'microshop_slide_3_text'     => 'ضمانت اصالت کالا و بازگشت وجه تا ۷ روز.',
		'microshop_slide_3_btn'      => 'شروع خرید',
		'microshop_footer_text'      => 'فروشگاه آنلاین ما با تمرکز بر قیمت منصفانه، موجودی واقعی و پشتیبانی سریع ساخته شده است.',
		'microshop_instagram'        => '',
		'microshop_telegram'         => '',
		'microshop_whatsapp'         => '',
		'microshop_persian_digits'   => true,
		'microshop_show_updated'     => true,
		'microshop_show_low_stock'   => true,
		'microshop_low_stock_text'   => 'تنها %d عدد باقی مانده',
	);
}

/**
 * Get a theme mod with its default.
 *
 * @param string $key Key.
 * @return mixed
 */
function microshop_mod( $key ) {
	$defaults = microshop_defaults();
	return get_theme_mod( $key, $defaults[ $key ] ?? '' );
}

/**
 * Register Customizer controls.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function microshop_customize_register( $wp_customize ) {
	$d = microshop_defaults();

	$wp_customize->add_panel(
		'microshop_panel',
		array(
			'title'    => __( 'تنظیمات میکرو شاپ', 'micro-shop' ),
			'priority' => 30,
		)
	);

	// --- Header / contact ---
	$wp_customize->add_section( 'microshop_header', array( 'title' => __( 'سربرگ و تماس', 'micro-shop' ), 'panel' => 'microshop_panel' ) );
	$texts = array(
		'microshop_topbar_text' => array( __( 'متن نوار بالا', 'micro-shop' ), 'text' ),
		'microshop_phone'       => array( __( 'شماره تماس', 'micro-shop' ), 'text' ),
	);
	foreach ( $texts as $id => $meta ) {
		$wp_customize->add_setting( $id, array( 'default' => $d[ $id ], 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'refresh' ) );
		$wp_customize->add_control( $id, array( 'label' => $meta[0], 'section' => 'microshop_header', 'type' => $meta[1] ) );
	}

	// --- Slider (3 slides) ---
	$wp_customize->add_section(
		'microshop_slider',
		array(
			'title'       => __( 'اسلایدر صفحه اصلی', 'micro-shop' ),
			'panel'       => 'microshop_panel',
			'description' => __( 'اگر برای یک اسلاید عکس بارگذاری نکنید، عکس یکی از محصولات ویژه یا جدید فروشگاه به‌طور خودکار نمایش داده می‌شود. اندازه پیشنهادی عکس: ۱۶۰۰×۵۶۰ پیکسل.', 'micro-shop' ),
		)
	);
	for ( $i = 1; $i <= 3; $i++ ) {
		$fields = array(
			'title' => array( sprintf( /* translators: %d: slide number */ __( 'اسلاید %d: عنوان', 'micro-shop' ), $i ), 'text' ),
			'text'  => array( sprintf( /* translators: %d: slide number */ __( 'اسلاید %d: توضیح', 'micro-shop' ), $i ), 'textarea' ),
			'btn'   => array( sprintf( /* translators: %d: slide number */ __( 'اسلاید %d: متن دکمه', 'micro-shop' ), $i ), 'text' ),
		);
		foreach ( $fields as $f => $meta ) {
			$id = 'microshop_slide_' . $i . '_' . $f;
			$wp_customize->add_setting( $id, array( 'default' => $d[ $id ], 'sanitize_callback' => 'textarea' === $meta[1] ? 'sanitize_textarea_field' : 'sanitize_text_field' ) );
			$wp_customize->add_control( $id, array( 'label' => $meta[0], 'section' => 'microshop_slider', 'type' => $meta[1] ) );
		}
		$wp_customize->add_setting( 'microshop_slide_' . $i . '_link', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( 'microshop_slide_' . $i . '_link', array( 'label' => sprintf( /* translators: %d: slide number */ __( 'اسلاید %d: پیوند', 'micro-shop' ), $i ), 'section' => 'microshop_slider', 'type' => 'url' ) );
		$wp_customize->add_setting( 'microshop_slide_' . $i . '_image', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'microshop_slide_' . $i . '_image',
				array(
					'label'     => sprintf( /* translators: %d: slide number */ __( 'اسلاید %d: عکس (اختیاری)', 'micro-shop' ), $i ),
					'section'   => 'microshop_slider',
					'mime_type' => 'image',
				)
			)
		);
	}

	// --- Colors ---
	$wp_customize->add_setting( 'microshop_accent', array( 'default' => $d['microshop_accent'], 'sanitize_callback' => 'sanitize_hex_color' ) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'microshop_accent', array( 'label' => __( 'رنگ اصلی (دکمه‌ها و برچسب‌ها)', 'micro-shop' ), 'section' => 'microshop_header' ) ) );

	// --- Footer & social ---
	$wp_customize->add_section( 'microshop_footer', array( 'title' => __( 'پاورقی و شبکه‌های اجتماعی', 'micro-shop' ), 'panel' => 'microshop_panel' ) );
	$wp_customize->add_setting( 'microshop_footer_text', array( 'default' => $d['microshop_footer_text'], 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'microshop_footer_text', array( 'label' => __( 'توضیح کوتاه فروشگاه', 'micro-shop' ), 'section' => 'microshop_footer', 'type' => 'textarea' ) );
	foreach ( array( 'microshop_instagram' => 'اینستاگرام', 'microshop_telegram' => 'تلگرام', 'microshop_whatsapp' => 'واتساپ' ) as $id => $label ) {
		$wp_customize->add_setting( $id, array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( $id, array( 'label' => sprintf( 'نشانی %s', $label ), 'section' => 'microshop_footer', 'type' => 'url' ) );
	}

	// --- Shop display ---
	$wp_customize->add_section( 'microshop_shop', array( 'title' => __( 'نمایش محصولات', 'micro-shop' ), 'panel' => 'microshop_panel', 'description' => __( 'این گزینه‌ها با قیمت و موجودی همگام‌شده توسط میکرو سینک پرو بسیار خوب کار می‌کنند.', 'micro-shop' ) ) );
	$wp_customize->add_setting( 'microshop_persian_digits', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
	$wp_customize->add_control( 'microshop_persian_digits', array( 'label' => __( 'نمایش ارقام فارسی (۱۲۳) در قیمت و سبد خرید', 'micro-shop' ), 'section' => 'microshop_shop', 'type' => 'checkbox' ) );
	$wp_customize->add_setting( 'microshop_show_updated', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
	$wp_customize->add_control( 'microshop_show_updated', array( 'label' => __( 'نمایش «آخرین به‌روزرسانی قیمت» در صفحه محصول', 'micro-shop' ), 'section' => 'microshop_shop', 'type' => 'checkbox' ) );
	$wp_customize->add_setting( 'microshop_show_low_stock', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
	$wp_customize->add_control( 'microshop_show_low_stock', array( 'label' => __( 'نمایش هشدار «موجودی کم» روی کارت محصول', 'micro-shop' ), 'section' => 'microshop_shop', 'type' => 'checkbox' ) );
	$wp_customize->add_setting( 'microshop_low_stock_text', array( 'default' => $d['microshop_low_stock_text'], 'sanitize_callback' => 'microshop_sanitize_low_stock_text' ) );
	/* translators: %d is a literal placeholder that the theme replaces with the stock quantity. */
	$wp_customize->add_control( 'microshop_low_stock_text', array( 'label' => __( 'متن هشدار موجودی کم (%d = تعداد)', 'micro-shop' ), 'section' => 'microshop_shop', 'type' => 'text' ) );
}
add_action( 'customize_register', 'microshop_customize_register' );

/**
 * The low-stock text is used with sprintf(): it must contain exactly one "%d" and no other
 * "%" character, otherwise fall back to the default.
 *
 * @param string $value Value.
 */
function microshop_sanitize_low_stock_text( $value ) {
	$value = sanitize_text_field( $value );
	if ( 1 !== substr_count( $value, '%d' ) || 1 !== substr_count( $value, '%' ) ) {
		return microshop_defaults()['microshop_low_stock_text'];
	}
	return $value;
}
