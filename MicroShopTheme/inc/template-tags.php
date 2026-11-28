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
		printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( add_query_arg( 'on_sale', '1', wc_get_page_permalink( 'shop' ) ) ), esc_html__( 'پیشنهاد شگفت‌انگیز', 'micro-shop' ) );
		printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( wc_get_page_permalink( 'myaccount' ) ), esc_html__( 'حساب کاربری', 'micro-shop' ) );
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

/**
 * Top-level product categories with their children, for the mega menu.
 *
 * @param int $max_parents  Max top-level categories.
 * @param int $max_children Max children per category.
 * @return array<int,array{term:WP_Term,children:WP_Term[]}>
 */
function microshop_category_tree( $max_parents = 10, $max_children = 8 ) {
	if ( ! microshop_has_wc() ) {
		return array();
	}
	$parents = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'number'     => $max_parents,
			'orderby'    => 'count',
			'order'      => 'DESC',
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	if ( is_wp_error( $parents ) ) {
		return array();
	}
	$tree = array();
	foreach ( $parents as $p ) {
		$kids = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => $p->term_id,
				'hide_empty' => true,
				'number'     => $max_children,
				'orderby'    => 'count',
				'order'      => 'DESC',
			)
		);
		$tree[] = array(
			'term'     => $p,
			'children' => is_wp_error( $kids ) ? array() : $kids,
		);
	}
	return $tree;
}

/**
 * Image URL for a product category: its own thumbnail, else the photo of its newest product.
 *
 * @param WP_Term $term Category.
 * @param string  $size Image size.
 * @return string
 */
function microshop_category_image_url( $term, $size = 'woocommerce_thumbnail' ) {
	$id = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
	if ( ! $id && microshop_has_wc() ) {
		$first = wc_get_products( array( 'category' => array( $term->slug ), 'limit' => 1, 'status' => 'publish', 'return' => 'objects' ) );
		if ( ! empty( $first ) ) {
			$id = (int) $first[0]->get_image_id();
		}
	}
	if ( ! $id ) {
		return '';
	}
	$src = wp_get_attachment_image_url( $id, $size );
	return $src ? $src : '';
}

/**
 * Products shown as hero spotlights: featured first, then newest in stock. Only products that
 * have a photo qualify, so the slider never shows an empty picture.
 *
 * @param int $count How many.
 * @return WC_Product[]
 */
function microshop_spotlight_products( $count = 3 ) {
	if ( ! microshop_has_wc() ) {
		return array();
	}
	$featured = wc_get_products( array( 'limit' => 12, 'status' => 'publish', 'featured' => true, 'stock_status' => 'instock' ) );
	$recent   = wc_get_products( array( 'limit' => 24, 'status' => 'publish', 'stock_status' => 'instock', 'orderby' => 'date', 'order' => 'DESC' ) );
	$out      = array();
	foreach ( array_merge( $featured, $recent ) as $p ) {
		if ( $p->get_image_id() > 0 && ! isset( $out[ $p->get_id() ] ) ) {
			$out[ $p->get_id() ] = $p;
		}
		if ( count( $out ) >= $count ) {
			break;
		}
	}
	return array_values( $out );
}

/**
 * Nearest sale end timestamp among products on sale (0 when none has an end date).
 * The countdown is only shown for real end dates, never as fake urgency.
 */
function microshop_nearest_sale_end() {
	if ( ! microshop_has_wc() ) {
		return 0;
	}
	$ids = wc_get_product_ids_on_sale();
	if ( empty( $ids ) ) {
		return 0;
	}
	$now  = time();
	$best = 0;
	foreach ( array_slice( $ids, 0, 60 ) as $id ) {
		$p  = wc_get_product( $id );
		$to = $p ? $p->get_date_on_sale_to() : null;
		if ( $to ) {
			$ts = $to->getTimestamp();
			if ( $ts > $now && ( 0 === $best || $ts < $best ) ) {
				$best = $ts;
			}
		}
	}
	return $best;
}

/**
 * Discount percentage of a simple product on sale (0 otherwise).
 *
 * @param WC_Product $product Product.
 */
function microshop_discount_percent( $product ) {
	if ( ! $product->is_on_sale() || ! $product->is_type( 'simple' ) ) {
		return 0;
	}
	$regular = (float) $product->get_regular_price();
	$sale    = (float) $product->get_sale_price();
	return ( $regular > 0 && $sale > 0 && $sale < $regular ) ? (int) round( ( $regular - $sale ) / $regular * 100 ) : 0;
}
