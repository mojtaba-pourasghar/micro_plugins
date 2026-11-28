<?php
/**
 * Product card used in shop loops, related products, and shortcodes.
 *
 * This overrides woocommerce/templates/content-product.php. It deliberately keeps
 * WooCommerce's own add-to-cart button (AJAX, variable "select options", etc.).
 *
 * @package MicroShop
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, 'WC_Product' ) || ! $product->is_visible() ) {
	return;
}

$permalink  = $product->get_permalink();
$in_stock   = $product->is_in_stock();
$is_sale    = $product->is_on_sale();
$is_new     = ( $product->get_date_created() && $product->get_date_created()->getTimestamp() > strtotime( '-14 days' ) );
$first_cat  = '';
$terms      = get_the_terms( $product->get_id(), 'product_cat' );
if ( is_array( $terms ) && ! empty( $terms ) ) {
	$first_cat = $terms[0]->name;
}

// Sale percentage (simple products only; variable products show "تخفیف").
$sale_label = '';
if ( $is_sale ) {
	$regular = (float) $product->get_regular_price();
	$sale    = (float) $product->get_sale_price();
	if ( $product->is_type( 'simple' ) && $regular > 0 && $sale > 0 && $sale < $regular ) {
		$sale_label = microshop_digits( (string) round( ( $regular - $sale ) / $regular * 100 ) ) . '٪';
	} else {
		$sale_label = __( 'تخفیف', 'micro-shop' );
	}
}

// Low-stock warning (uses the live stock quantity, e.g. as written by Micro Sync Pro).
$low_text = '';
if ( $in_stock && microshop_mod( 'microshop_show_low_stock' ) && $product->managing_stock() ) {
	$qty = (int) $product->get_stock_quantity();
	if ( $qty > 0 && $qty <= (int) wc_get_low_stock_amount( $product ) ) {
		$low_text = sprintf( (string) microshop_mod( 'microshop_low_stock_text' ), $qty );
		$low_text = microshop_digits( $low_text );
	}
}
?>
<li <?php wc_product_class( 'product-card-item', $product ); ?>>
	<article class="product-card">
		<div class="product-card-media">
			<div class="product-card-ribbons">
				<?php if ( ! $in_stock ) : ?>
					<span class="ribbon ribbon-out"><?php esc_html_e( 'ناموجود', 'micro-shop' ); ?></span>
				<?php elseif ( $sale_label ) : ?>
					<span class="ribbon ribbon-sale"><?php echo esc_html( $sale_label ); ?></span>
				<?php endif; ?>
				<?php if ( $is_new && $in_stock ) : ?>
					<span class="ribbon ribbon-new"><?php esc_html_e( 'جدید', 'micro-shop' ); ?></span>
				<?php endif; ?>
			</div>
			<a href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( $product->get_name() ); ?>" tabindex="-1">
				<?php
				if ( has_post_thumbnail( $product->get_id() ) ) {
					echo get_the_post_thumbnail( $product->get_id(), 'woocommerce_thumbnail', array( 'loading' => 'lazy', 'alt' => $product->get_name() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				} else {
					echo wc_placeholder_img( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</a>
		</div>
		<div class="product-card-body">
			<?php if ( '' !== $first_cat ) : ?>
				<span class="product-card-cat"><?php echo esc_html( $first_cat ); ?></span>
			<?php endif; ?>
			<h3 class="product-card-title"><a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>

			<?php if ( wc_review_ratings_enabled() && $product->get_average_rating() > 0 ) : ?>
				<div class="product-card-rating">
					<?php echo wc_get_rating_html( $product->get_average_rating() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>(<?php echo esc_html( microshop_digits( (string) $product->get_review_count() ) ); ?>)</span>
				</div>
			<?php endif; ?>

			<?php if ( '' !== $low_text ) : ?>
				<span class="badge badge-warning"><span class="badge-dot"></span><?php echo esc_html( $low_text ); ?></span>
			<?php endif; ?>

			<div class="product-card-foot">
				<div class="product-card-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
				<?php if ( $in_stock ) : ?>
					<?php woocommerce_template_loop_add_to_cart(); ?>
				<?php else : ?>
					<span class="badge badge-danger"><?php esc_html_e( 'ناموجود', 'micro-shop' ); ?></span>
				<?php endif; ?>
			</div>
		</div>
	</article>
</li>
