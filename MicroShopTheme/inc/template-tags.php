<?php
/**
 * Template helpers.
 *
 * @package MicroShop
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether WooCommerce is active and usable.
 */
function microshop_has_wc() {
	return class_exists( 'WooCommerce' ) && function_exists( 'wc_get_product' );
}

/**
 * Cart count badge markup. Wrapped in a stable class so the WooCommerce
 * cart-fragments script can replace it after an AJAX add-to-cart.
 */
function microshop_cart_count_html() {
	$count = ( microshop_has_wc() && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
	return '<span class="count header-cart-count" aria-hidden="true">' . esc_html( microshop_digits( (string) $count ) ) . '</span>';
}

/**
 * Convert Latin digits to Persian digits when the Customizer option is on.
 *
 * @param string $text Text.
 */
function microshop_digits( $text ) {
	if ( ! get_theme_mod( 'microshop_persian_digits', true ) ) {
		return $text;
	}
	return strtr(
		(string) $text,
		array(
			'0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
			'5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
		)
	);
}

/**
 * Menu fallback when no menu is assigned: shop, top-level categories, blog, contact.
 */
function microshop_fallback_menu() {
	echo '<ul id="primary-menu" class="menu">';
	printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( home_url( '/' ) ), esc_html__( 'خانه', 'micro-shop' ) );
	if ( microshop_has_wc() ) {
		printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( wc_get_page_permalink( 'shop' ) ), esc_html__( 'فروشگاه', 'micro-shop' ) );
		$cats = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => 0,
				'hide_empty' => true,
				'number'     => 5,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			)
		);
		if ( ! is_wp_error( $cats ) ) {
			foreach ( $cats as $cat ) {
				printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( get_term_link( $cat ) ), esc_html( $cat->name ) );
			}
		}
	}
	$blog = (int) get_option( 'page_for_posts' );
	if ( $blog ) {
		printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( get_permalink( $blog ) ), esc_html__( 'وبلاگ', 'micro-shop' ) );
	}
	echo '</ul>';
}

/**
 * Posted-on line for blog posts.
 */
function microshop_posted_on() {
	printf(
		'<time class="entry-date" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);
}

/**
 * "Updated N ago" text for a product (used with price/stock synced by Micro Sync Pro).
 *
 * @param WC_Product $product Product.
 */
function microshop_updated_ago( $product ) {
	$modified = $product->get_date_modified();
	if ( ! $modified ) {
		return '';
	}
	$ts = $modified->getTimestamp();
	if ( $ts <= 0 ) {
		return '';
	}
	/* translators: %s: human readable time difference. */
	return sprintf( __( '%s پیش', 'micro-shop' ), human_time_diff( $ts, time() ) );
}

/**
 * Paginate archive links.
 */
function microshop_pagination() {
	the_posts_pagination(
		array(
			'mid_size'  => 1,
			'prev_text' => '&rarr;',
			'next_text' => '&larr;',
		)
	);
}

/**
 * Breadcrumb for non-WooCommerce pages.
 */
function microshop_breadcrumb() {
	if ( is_front_page() ) {
		return;
	}
	echo '<nav class="microshop-breadcrumb" aria-label="' . esc_attr__( 'مسیر صفحه', 'micro-shop' ) . '">';
	echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'خانه', 'micro-shop' ) . '</a>';
	echo ' <span class="crumb-sep" aria-hidden="true">/</span> ';
	if ( is_singular() ) {
		echo '<span>' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_search() ) {
		echo '<span>' . esc_html__( 'نتایج جستجو', 'micro-shop' ) . '</span>';
	} elseif ( is_archive() ) {
		echo '<span>' . esc_html( wp_strip_all_tags( get_the_archive_title() ) ) . '</span>';
	} elseif ( is_404() ) {
		echo '<span>' . esc_html__( 'صفحه پیدا نشد', 'micro-shop' ) . '</span>';
	}
	echo '</nav>';
}
