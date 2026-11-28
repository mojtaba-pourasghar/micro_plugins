<?php
/**
 * WooCommerce integration hooks.
 *
 * @package MicroShop
 */

defined( 'ABSPATH' ) || exit;

/**
 * Keep the header cart badge in sync after AJAX add-to-cart (WooCommerce cart fragments).
 * The array key is a CSS selector; WooCommerce replaces matching elements with the value.
 *
 * @param array<string,string> $fragments Fragments.
 * @return array<string,string>
 */
function microshop_cart_fragments( $fragments ) {
	$fragments['span.header-cart-count'] = microshop_cart_count_html();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'microshop_cart_fragments' );

/**
 * Persian digits in prices (only the numeric string, never markup or URLs).
 *
 * @param string $formatted Formatted number.
 * @return string
 */
function microshop_price_digits( $formatted ) {
	return microshop_digits( $formatted );
}
add_filter( 'formatted_woocommerce_price', 'microshop_price_digits' );

/**
 * Shop toolbar: wrap the result count and the ordering dropdown in one flex row.
 */
function microshop_toolbar_open() {
	echo '<div class="shop-toolbar">';
}
function microshop_toolbar_close() {
	echo '</div>';
}
add_action( 'woocommerce_before_shop_loop', 'microshop_toolbar_open', 15 );
add_action( 'woocommerce_before_shop_loop', 'microshop_toolbar_close', 35 );

/**
 * Remove the default loop sale flash and stock/rating hooks: content-product.php draws its own.
 */
function microshop_loop_cleanup() {
	remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
}
add_action( 'init', 'microshop_loop_cleanup' );

/**
 * Single product: show the "last price update" line under the price (Customizer toggle).
 */
function microshop_single_updated_line() {
	if ( ! microshop_mod( 'microshop_show_updated' ) ) {
		return;
	}
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$ago = microshop_updated_ago( $product );
	if ( '' === $ago ) {
		return;
	}
	echo '<p class="sync-badge" title="' . esc_attr__( 'قیمت و موجودی به‌صورت خودکار به‌روز نگه داشته می‌شود', 'micro-shop' ) . '">';
	echo '<span class="dashicons dashicons-update" aria-hidden="true"></span> ';
	echo esc_html( sprintf( /* translators: %s: time since last update */ __( 'آخرین به‌روزرسانی قیمت و موجودی: %s', 'micro-shop' ), microshop_digits( $ago ) ) );
	echo '</p>';
}
add_action( 'woocommerce_single_product_summary', 'microshop_single_updated_line', 11 );

/**
 * Empty-cart return link goes to the shop.
 */
function microshop_return_to_shop_url() {
	return wc_get_page_permalink( 'shop' );
}
add_filter( 'woocommerce_return_to_shop_redirect', 'microshop_return_to_shop_url' );

/**
 * Warn administrators when WooCommerce is missing.
 */
function microshop_wc_missing_notice() {
	if ( microshop_has_wc() || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>' . esc_html__( 'قالب میکرو شاپ برای ووکامرس طراحی شده است. برای نمایش فروشگاه، افزونه ووکامرس را نصب و فعال کنید.', 'micro-shop' ) . '</p></div>';
}
add_action( 'admin_notices', 'microshop_wc_missing_notice' );

/**
 * Shop filter used by the "تخفیف‌ها" links: ?on_sale=1 limits the product query to products on sale.
 * Read-only public filter, so no nonce is needed; the value is compared strictly.
 *
 * @param WP_Query $query Product query.
 */
function microshop_on_sale_filter( $query ) {
	if ( isset( $_GET['on_sale'] ) && '1' === $_GET['on_sale'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$ids = wc_get_product_ids_on_sale();
		$query->set( 'post__in', empty( $ids ) ? array( 0 ) : $ids );
	}
}
add_action( 'woocommerce_product_query', 'microshop_on_sale_filter' );

/**
 * This theme styles every WooCommerce screen itself (css/woocommerce.css). WooCommerce's own
 * layout/general/smallscreen stylesheets float and size "ul.products li.product" and would fight
 * the theme's grid, so they are not loaded. WooCommerce scripts are untouched.
 *
 * @param array<string,array> $styles Registered WooCommerce styles.
 * @return array<string,array>
 */
function microshop_disable_wc_styles( $styles ) {
	return array();
}
add_filter( 'woocommerce_enqueue_styles', 'microshop_disable_wc_styles' );
