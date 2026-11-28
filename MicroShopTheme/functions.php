<?php
/**
 * Micro Shop theme bootstrap.
 *
 * @package MicroShop
 */

defined( 'ABSPATH' ) || exit;

define( 'MICROSHOP_VERSION', '1.0.0' );
define( 'MICROSHOP_DIR', get_template_directory() );
define( 'MICROSHOP_URI', get_template_directory_uri() );

/**
 * Theme setup: supports, menus, image sizes.
 */
function microshop_setup() {
	load_theme_textdomain( 'micro-shop', MICROSHOP_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// WooCommerce.
	add_theme_support( 'woocommerce' );
	add_theme_support(
		'wc-product-gallery-zoom'
	);
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	add_image_size( 'microshop-product-thumb', 480, 480, true );
	add_image_size( 'microshop-card', 600, 450, true );

	register_nav_menus(
		array(
			'primary' => __( 'منوی اصلی', 'micro-shop' ),
			'footer'  => __( 'منوی پاورقی', 'micro-shop' ),
		)
	);
}
add_action( 'after_setup_theme', 'microshop_setup' );

/**
 * Admin notice: this theme is designed for an RTL (Persian) site language.
 */
function microshop_rtl_notice() {
	if ( is_rtl() || ! current_user_can( 'switch_themes' ) ) {
		return;
	}
	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		esc_html__( 'قالب میکرو شاپ برای زبان فارسی و راست‌چین طراحی شده است. برای نمایش صحیح، زبان سایت را از تنظیمات ← عمومی به «فارسی» تغییر دهید.', 'micro-shop' )
	);
}
add_action( 'admin_notices', 'microshop_rtl_notice' );

/**
 * Register widget areas.
 */
function microshop_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'نوار کناری فروشگاه', 'micro-shop' ),
			'id'            => 'shop-sidebar',
			'description'   => __( 'در صفحه آرشیو محصولات نمایش داده می‌شود.', 'micro-shop' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
	register_sidebar(
		array(
			'name'          => __( 'نوار کناری نوشته‌ها', 'micro-shop' ),
			'id'            => 'blog-sidebar',
			'description'   => __( 'در صفحه وبلاگ و نوشته‌ها نمایش داده می‌شود.', 'micro-shop' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
	foreach ( array( 1, 2, 3, 4 ) as $i ) {
		register_sidebar(
			array(
				/* translators: %d: footer column number */
				'name'          => sprintf( __( 'ستون پاورقی %d', 'micro-shop' ), $i ),
				'id'            => 'footer-' . $i,
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h3 class="widget-title">',
				'after_title'   => '</h3>',
			)
		);
	}
}
add_action( 'widgets_init', 'microshop_widgets_init' );

/**
 * Enqueue styles and scripts.
 */
function microshop_assets() {
	// Self-hosted Vazirmatn (variable-weight family split into static files for broad support).
	wp_enqueue_style( 'microshop-fonts', MICROSHOP_URI . '/fonts/vazirmatn.css', array(), MICROSHOP_VERSION );

	// Dashicons power the star-rating glyphs and a few inline icons on the front end.
	wp_enqueue_style( 'dashicons' );

	wp_enqueue_style( 'microshop-variables', MICROSHOP_URI . '/css/variables.css', array(), MICROSHOP_VERSION );
	wp_enqueue_style( 'microshop-base', MICROSHOP_URI . '/css/base.css', array( 'microshop-variables' ), MICROSHOP_VERSION );
	wp_enqueue_style( 'microshop-layout', MICROSHOP_URI . '/css/layout.css', array( 'microshop-base' ), MICROSHOP_VERSION );
	wp_enqueue_style( 'microshop-components', MICROSHOP_URI . '/css/components.css', array( 'microshop-layout' ), MICROSHOP_VERSION );
	if ( is_front_page() ) {
		wp_enqueue_style( 'microshop-home', MICROSHOP_URI . '/css/home.css', array( 'microshop-components' ), MICROSHOP_VERSION );
	}
	wp_enqueue_style( 'microshop-style', get_stylesheet_uri(), array( 'microshop-components' ), MICROSHOP_VERSION );

	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style( 'microshop-woocommerce', MICROSHOP_URI . '/css/woocommerce.css', array( 'microshop-components' ), MICROSHOP_VERSION );
	}

	// Accent color from the Customizer, with derived hover/light shades.
	$accent = sanitize_hex_color( (string) get_theme_mod( 'microshop_accent', '#e0002a' ) );
	if ( $accent && '#e0002a' !== strtolower( $accent ) ) {
		if ( 4 === strlen( $accent ) ) {
			$accent = '#' . $accent[1] . $accent[1] . $accent[2] . $accent[2] . $accent[3] . $accent[3];
		}
		$rgb  = sscanf( $accent, '#%02x%02x%02x' );
		$dark = sprintf( '#%02x%02x%02x', (int) ( $rgb[0] * 0.78 ), (int) ( $rgb[1] * 0.78 ), (int) ( $rgb[2] * 0.78 ) );
		$lite = sprintf( '#%02x%02x%02x', min( 255, (int) ( $rgb[0] + ( 255 - $rgb[0] ) * 0.25 ) ), min( 255, (int) ( $rgb[1] + ( 255 - $rgb[1] ) * 0.25 ) ), min( 255, (int) ( $rgb[2] + ( 255 - $rgb[2] ) * 0.25 ) ) );
		wp_add_inline_style( 'microshop-variables', ':root{--ms-red:' . $accent . ';--ms-red-dark:' . $dark . ';--ms-red-light:' . $lite . ';}' );
	}

	wp_enqueue_script( 'microshop-main', MICROSHOP_URI . '/js/main.js', array(), MICROSHOP_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'microshop_assets' );

/**
 * WooCommerce layout: declare support hooks instead of letting WooCommerce
 * inject its own wrappers blindly — we define wrappers in woocommerce.php.
 */
function microshop_wc_setup() {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	add_action( 'woocommerce_before_main_content', 'microshop_wc_wrapper_start', 10 );
	add_action( 'woocommerce_after_main_content', 'microshop_wc_wrapper_end', 10 );

	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	add_action( 'woocommerce_sidebar', 'microshop_wc_sidebar', 10 );
	add_action( 'woocommerce_sidebar', 'microshop_wc_layout_end', 20 );

	add_filter( 'woocommerce_breadcrumb_defaults', 'microshop_breadcrumb_defaults' );
	add_filter( 'loop_shop_per_page', 'microshop_products_per_page' );
}
add_action( 'init', 'microshop_wc_setup' );

/**
 * Whether the current WooCommerce screen shows the filter sidebar.
 */
function microshop_shop_has_sidebar() {
	return is_active_sidebar( 'shop-sidebar' ) && ! is_product();
}

/**
 * Open the layout grid and <main> for WooCommerce pages. WooCommerce prints the sidebar after
 * "woocommerce_after_main_content", so the grid is closed later, on "woocommerce_sidebar".
 */
function microshop_wc_wrapper_start() {
	echo '<div class="microshop-shop-layout container' . ( microshop_shop_has_sidebar() ? '' : ' no-sidebar' ) . '">';
	echo '<main id="primary" class="site-main shop-main">';
}

/**
 * Close <main> for WooCommerce pages.
 */
function microshop_wc_wrapper_end() {
	echo '</main>';
}

/**
 * Sidebar markup for shop pages.
 */
function microshop_wc_sidebar() {
	if ( ! microshop_shop_has_sidebar() ) {
		return;
	}
	echo '<aside id="secondary" class="shop-sidebar" aria-label="' . esc_attr__( 'فیلتر و نوار کناری فروشگاه', 'micro-shop' ) . '">';
	dynamic_sidebar( 'shop-sidebar' );
	echo '</aside>';
}

/**
 * Close the layout grid after the sidebar.
 */
function microshop_wc_layout_end() {
	echo '</div>';
}

/**
 * Breadcrumb style tweaks.
 *
 * @param array $defaults Defaults.
 */
function microshop_breadcrumb_defaults( $defaults ) {
	$defaults['delimiter'] = ' <span class="crumb-sep" aria-hidden="true">/</span> ';
	$defaults['home']      = __( 'خانه', 'micro-shop' );
	return $defaults;
}

/**
 * Products per shop page.
 */
function microshop_products_per_page() {
	return 12;
}

/**
 * Number of related products.
 *
 * @param array $args Arguments.
 */
function microshop_related_products_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'microshop_related_products_args' );

/**
 * Products shown per row in the shop loop (used by our own template, kept for
 * compatibility with code relying on this legacy filter).
 */
function microshop_loop_columns() {
	return 4;
}
add_filter( 'loop_shop_columns', 'microshop_loop_columns' );

require MICROSHOP_DIR . '/inc/license-env.php';
require MICROSHOP_DIR . '/inc/template-tags.php';
require MICROSHOP_DIR . '/inc/customizer.php';
require MICROSHOP_DIR . '/inc/woocommerce-hooks.php';

// ------------------------------------------------------------------------------------------------
// RTL-Theme license loader. THIS FILE (the loader) IS NOT SENT FOR PROTECTION.
// Encoded files are included only when this server can run them (ionCube Loader present and a PHP
// version the encoder targeted); otherwise the theme runs in basic mode and shows an admin notice.
// ------------------------------------------------------------------------------------------------
microshop_license_state(
	microshop_license_check(
		array(
			MICROSHOP_DIR . '/RTL_License_4b8bfd99e03b418c.php',
			MICROSHOP_DIR . '/inc/pro.php',
			MICROSHOP_DIR . '/template-parts/pro-home.php',
		)
	)
);

if ( '' === microshop_license_state()['code'] ) {
	$rtlLicenseFilePath = __DIR__ . DIRECTORY_SEPARATOR . 'RTL_License_4b8bfd99e03b418c.php'; // phpcs:ignore WordPress.NamingConventions.ValidVariableName

	if ( is_file( $rtlLicenseFilePath ) ) { // phpcs:ignore WordPress.NamingConventions.ValidVariableName
		require_once $rtlLicenseFilePath; // phpcs:ignore WordPress.NamingConventions.ValidVariableName
	}

	// Licensed features and the license check (protected file).
	require_once __DIR__ . '/inc/pro.php';
}

if ( ! function_exists( 'microshop_pro_active' ) ) {
	/**
	 * Basic mode: the protected file was not loaded, so no license can be active.
	 *
	 * @return bool
	 */
	function microshop_pro_active() {
		return false;
	}
}

/**
 * Pingback header.
 */
function microshop_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">' . "\n", esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'microshop_pingback_header' );

/**
 * Register block pattern category & editor styles for the block editor (titles/colors stay consistent
 * even for users who add blocks inside pages).
 */
function microshop_editor_assets() {
	add_editor_style( array( 'fonts/vazirmatn.css', 'css/variables.css', 'css/editor-style.css' ) );
}
add_action( 'after_setup_theme', 'microshop_editor_assets' );

/**
 * Placeholder for products without a photo: the theme's own image, so cards never show a broken
 * picture (for example right after importing products from a CSV file without images).
 *
 * @return string
 */
function microshop_placeholder_image() {
	return MICROSHOP_URI . '/images/placeholder.svg';
}
add_filter( 'woocommerce_placeholder_img_src', 'microshop_placeholder_image' );
