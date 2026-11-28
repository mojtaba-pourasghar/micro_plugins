<?php
/**
 * Micro Shop — licensed ("pro") features. THIS FILE IS SENT FOR PROTECTION (Rtl-Theme).
 *
 * It holds the RTL-Theme license check and the premium homepage / mega-menu helpers. The loader
 * (functions.php) is NOT protected; it only includes this file when the server can run protected files.
 *
 * @package MicroShop
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether an active RTL-Theme license unlocks the pro features.
 *
 * @return bool
 */
function microshop_pro_active() {
	static $active = null;
	if ( null !== $active ) {
		return $active;
	}
	$active = false;

// --------------------------------------------------------------------------------------------------- Start RTL License

$rtlLicenseClassName = 'RTL_License_4b8bfd99e03b418c';

if (
    class_exists($rtlLicenseClassName, false)
    && method_exists($rtlLicenseClassName, 'isActive')
) {
    try {
        $rtlLicenseReflection = new \ReflectionClass($rtlLicenseClassName);
        $rtlLicenseFilePath   = $rtlLicenseReflection->getFileName();

        if (is_string($rtlLicenseFilePath) && is_file($rtlLicenseFilePath)) {
            $rtlLicenseFileHash = @sha1_file($rtlLicenseFilePath);

            if (
                is_string($rtlLicenseFileHash)
                && hash_equals('560a025455538bf1717e7efd191aeefdf8cfb6d9', $rtlLicenseFileHash)
            ) {
                $rtlLicenseClass = new $rtlLicenseClassName();

                if ($rtlLicenseClass->{'isActive'}() === true) {
                    // لایسنس فعال است؛ کد امکانات لایسنس‌دار را اینجا قرار دهید.
                    $active = true;
                }
            }
        }
    } catch (\ReflectionException $e) {
        // بررسی لایسنس ناموفق بود.
    }
}

// ----------------------------------------------------------------------------------------------------- End RTL License

	return $active;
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
