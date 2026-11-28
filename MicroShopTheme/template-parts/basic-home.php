<?php
/**
 * Basic homepage (used until the theme license is active): newest products and discounted products.
 *
 * @package MicroShop
 */

defined( 'ABSPATH' ) || exit;

$render = static function ( array $args ) {
	$q = new WP_Query(
		array_merge(
			array(
				'post_type'           => 'product',
				'post_status'         => 'publish',
				'posts_per_page'      => 8,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			),
			$args
		)
	);
	if ( ! $q->have_posts() ) {
		return false;
	}
	echo '<ul class="products columns-4">';
	while ( $q->have_posts() ) {
		$q->the_post();
		wc_get_template_part( 'content', 'product' );
	}
	echo '</ul>';
	wp_reset_postdata();
	return true;
};
?>
<section class="section" aria-labelledby="basic-new-title">
	<div class="section-head">
		<h2 id="basic-new-title"><?php esc_html_e( 'جدیدترین محصولات', 'micro-shop' ); ?></h2>
		<a class="section-link" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'مشاهده همه', 'micro-shop' ); ?> &larr;</a>
	</div>
	<?php
	if ( ! $render( array( 'orderby' => 'date', 'order' => 'DESC' ) ) ) {
		echo '<div class="content-card"><p>' . esc_html__( 'هنوز محصولی اضافه نشده است.', 'micro-shop' ) . '</p></div>';
	}
	?>
</section>

<?php $sale_ids = wc_get_product_ids_on_sale(); ?>
<?php if ( ! empty( $sale_ids ) ) : ?>
	<section class="section" aria-labelledby="basic-sale-title">
		<div class="section-head">
			<h2 id="basic-sale-title"><?php esc_html_e( 'تخفیف‌های ویژه', 'micro-shop' ); ?></h2>
			<a class="section-link" href="<?php echo esc_url( add_query_arg( 'on_sale', '1', wc_get_page_permalink( 'shop' ) ) ); ?>"><?php esc_html_e( 'مشاهده همه', 'micro-shop' ); ?> &larr;</a>
		</div>
		<?php $render( array( 'post__in' => $sale_ids, 'posts_per_page' => 4, 'orderby' => 'rand' ) ); ?>
	</section>
<?php endif; ?>
