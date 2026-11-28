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
		'microshop_hero_eyebrow'     => 'قیمت‌های به‌روز، موجودی واقعی',
		'microshop_hero_title'       => 'هر چه می‌خواهید، با قیمت امروز',
		'microshop_hero_text'        => 'موجودی و قیمت محصولات ما به‌صورت خودکار با انبار و تأمین‌کننده هماهنگ می‌شود؛ پس همیشه همان چیزی را می‌بینید که واقعاً موجود است.',
		'microshop_hero_btn_text'    => 'مشاهده محصولات',
		'microshop_hero_btn2_text'   => 'تخفیف‌ها',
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

	// --- Hero ---
	$wp_customize->add_section( 'microshop_hero', array( 'title' => __( 'بنر صفحه اصلی', 'micro-shop' ), 'panel' => 'microshop_panel' ) );
	$hero = array(
		'microshop_hero_eyebrow'   => array( __( 'برچسب کوچک بالای عنوان', 'micro-shop' ), 'text' ),
		'microshop_hero_title'     => array( __( 'عنوان', 'micro-shop' ), 'text' ),
		'microshop_hero_text'      => array( __( 'توضیح', 'micro-shop' ), 'textarea' ),
		'microshop_hero_btn_text'  => array( __( 'متن دکمه اصلی', 'micro-shop' ), 'text' ),
		'microshop_hero_btn2_text' => array( __( 'متن دکمه دوم', 'micro-shop' ), 'text' ),
	);
	foreach ( $hero as $id => $meta ) {
		$wp_customize->add_setting( $id, array( 'default' => $d[ $id ], 'sanitize_callback' => 'textarea' === $meta[1] ? 'sanitize_textarea_field' : 'sanitize_text_field' ) );
		$wp_customize->add_control( $id, array( 'label' => $meta[0], 'section' => 'microshop_hero', 'type' => $meta[1] ) );
	}
	$wp_customize->add_setting( 'microshop_hero_image', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'microshop_hero_image',
			array(
				'label'     => __( 'تصویر بنر', 'micro-shop' ),
				'section'   => 'microshop_hero',
				'mime_type' => 'image',
			)
		)
	);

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
