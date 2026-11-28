<?php
/**
 * Front page: hero with live price board, trust strip, categories, product rows.
 *
 * @package MicroShop
 */

defined( 'ABSPATH' ) || exit;

get_header();

$has_wc = microshop_has_wc();
$hero_img = (int) get_theme_mod( 'microshop_hero_image', 0 );

/**
 * Render a product row using the theme's product card.
 *
 * @param array<string,mixed> $args WP_Query args.
 * @return bool Whether any product was rendered.
 */
$microshop_row = static function ( array $args ) {
	$q = new WP_Query(
		array_merge(
			array(
				'post_type'           => 'product',
				'post_status'         => 'publish',
				'posts_per_page'      => 4,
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

<main id="primary" class="site-main front-page">
	<div class="container">

		<?php if ( ! $has_wc ) : ?>
			<div class="content-card" style="margin-top:32px">
				<h1><?php esc_html_e( 'فروشگاه آماده راه‌اندازی است', 'micro-shop' ); ?></h1>
				<p><?php esc_html_e( 'برای نمایش محصولات، افزونه ووکامرس را نصب و فعال کنید.', 'micro-shop' ); ?></p>
			</div>
		<?php else : ?>

		<section class="hero" aria-labelledby="hero-title">
			<div class="hero-inner">
				<div class="hero-copy">
					<span class="hero-eyebrow"><span class="dashicons dashicons-update" aria-hidden="true"></span> <?php echo esc_html( microshop_mod( 'microshop_hero_eyebrow' ) ); ?></span>
					<h1 id="hero-title"><?php echo esc_html( microshop_mod( 'microshop_hero_title' ) ); ?></h1>
					<p><?php echo esc_html( microshop_mod( 'microshop_hero_text' ) ); ?></p>
					<div class="hero-actions">
						<a class="btn btn-primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php echo esc_html( microshop_mod( 'microshop_hero_btn_text' ) ); ?></a>
						<?php if ( '' !== microshop_mod( 'microshop_hero_btn2_text' ) ) : ?>
							<a class="btn btn-ghost-light" href="<?php echo esc_url( add_query_arg( 'on_sale', '1', wc_get_page_permalink( 'shop' ) ) ); ?>"><?php echo esc_html( microshop_mod( 'microshop_hero_btn2_text' ) ); ?></a>
						<?php endif; ?>
					</div>
				</div>

				<div class="hero-media">
					<?php if ( $hero_img && wp_get_attachment_image( $hero_img, 'large' ) ) : ?>
						<?php echo wp_get_attachment_image( $hero_img, 'large', false, array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
					<?php else : ?>
						<?php
						$live = wc_get_products(
							array(
								'limit'        => 4,
								'status'       => 'publish',
								'stock_status' => 'instock',
								'orderby'      => 'modified',
								'order'        => 'DESC',
							)
						);
						?>
						<?php if ( ! empty( $live ) ) : ?>
							<div class="live-board" role="region" aria-label="<?php esc_attr_e( 'قیمت‌های امروز', 'micro-shop' ); ?>">
								<div class="live-board-head">
									<strong><?php esc_html_e( 'قیمت‌های امروز', 'micro-shop' ); ?></strong>
									<span class="live-dot"><?php esc_html_e( 'به‌روز', 'micro-shop' ); ?></span>
								</div>
								<ul>
									<?php foreach ( $live as $p ) : ?>
										<li>
											<a href="<?php echo esc_url( $p->get_permalink() ); ?>">
												<span class="live-thumb"><?php echo wp_kses_post( $p->get_image( 'thumbnail' ) ); ?></span>
												<span class="live-name"><?php echo esc_html( $p->get_name() ); ?></span>
												<span class="live-price"><?php echo wp_kses_post( $p->get_price_html() ); ?></span>
											</a>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<section class="trust-strip" aria-label="<?php esc_attr_e( 'مزایای خرید', 'micro-shop' ); ?>">
			<div class="trust-item">
				<span class="icon-wrap"><span class="dashicons dashicons-update" aria-hidden="true"></span></span>
				<div><h4><?php esc_html_e( 'قیمت و موجودی زنده', 'micro-shop' ); ?></h4><p><?php esc_html_e( 'هماهنگ با انبار و تأمین‌کننده', 'micro-shop' ); ?></p></div>
			</div>
			<div class="trust-item">
				<span class="icon-wrap"><span class="dashicons dashicons-car" aria-hidden="true"></span></span>
				<div><h4><?php esc_html_e( 'ارسال سریع', 'micro-shop' ); ?></h4><p><?php esc_html_e( 'به سراسر کشور', 'micro-shop' ); ?></p></div>
			</div>
			<div class="trust-item">
				<span class="icon-wrap"><span class="dashicons dashicons-shield" aria-hidden="true"></span></span>
				<div><h4><?php esc_html_e( 'پرداخت امن', 'micro-shop' ); ?></h4><p><?php esc_html_e( 'درگاه معتبر بانکی', 'micro-shop' ); ?></p></div>
			</div>
			<div class="trust-item">
				<span class="icon-wrap"><span class="dashicons dashicons-undo" aria-hidden="true"></span></span>
				<div><h4><?php esc_html_e( 'ضمانت بازگشت', 'micro-shop' ); ?></h4><p><?php esc_html_e( 'تعویض و بازگشت کالا', 'micro-shop' ); ?></p></div>
			</div>
		</section>

		<?php
		$cats = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => 0,
				'hide_empty' => true,
				'number'     => 6,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
				'orderby'    => 'count',
				'order'      => 'DESC',
			)
		);
		if ( ! is_wp_error( $cats ) && ! empty( $cats ) ) :
			?>
			<section class="section" aria-labelledby="cats-title">
				<div class="section-head">
					<div><span class="section-eyebrow"><?php esc_html_e( 'دسته‌بندی‌ها', 'micro-shop' ); ?></span><h2 id="cats-title"><?php esc_html_e( 'بر اساس نیازتان بخرید', 'micro-shop' ); ?></h2></div>
				</div>
				<div class="grid grid-3">
					<?php foreach ( $cats as $cat ) : ?>
						<?php
						$thumb_id = (int) get_term_meta( $cat->term_id, 'thumbnail_id', true );
						if ( ! $thumb_id ) {
							// No category image: borrow the photo of the first product in the category.
							$first = wc_get_products( array( 'category' => array( $cat->slug ), 'limit' => 1, 'status' => 'publish', 'return' => 'objects' ) );
							if ( ! empty( $first ) ) {
								$thumb_id = (int) $first[0]->get_image_id();
							}
						}
						?>
						<a class="category-tile" href="<?php echo esc_url( get_term_link( $cat ) ); ?>">
							<?php
							if ( $thumb_id ) {
								echo wp_get_attachment_image( $thumb_id, 'woocommerce_thumbnail', false, array( 'loading' => 'lazy', 'alt' => '' ) );
							}
							?>
							<span class="tile-overlay">
								<h3><?php echo esc_html( $cat->name ); ?></h3>
								<span><?php echo esc_html( microshop_digits( (string) $cat->count ) ); ?> <?php esc_html_e( 'محصول', 'micro-shop' ); ?></span>
							</span>
						</a>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<section class="section" aria-labelledby="new-title">
			<div class="section-head">
				<div><span class="section-eyebrow"><?php esc_html_e( 'تازه‌ها', 'micro-shop' ); ?></span><h2 id="new-title"><?php esc_html_e( 'جدیدترین محصولات', 'micro-shop' ); ?></h2></div>
				<a class="section-link" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'مشاهده همه', 'micro-shop' ); ?> &larr;</a>
			</div>
			<?php
			if ( ! $microshop_row( array( 'posts_per_page' => 8, 'orderby' => 'date', 'order' => 'DESC' ) ) ) {
				echo '<div class="content-card"><p>' . esc_html__( 'هنوز محصولی اضافه نشده است.', 'micro-shop' ) . '</p></div>';
			}
			?>
		</section>

		<?php
		$sale_ids = wc_get_product_ids_on_sale();
		if ( ! empty( $sale_ids ) ) :
			?>
			<section class="section" aria-labelledby="sale-title">
				<div class="section-head">
					<div><span class="section-eyebrow"><?php esc_html_e( 'فرصت‌های ویژه', 'micro-shop' ); ?></span><h2 id="sale-title"><?php esc_html_e( 'تخفیف‌های امروز', 'micro-shop' ); ?></h2></div>
					<a class="section-link" href="<?php echo esc_url( add_query_arg( 'on_sale', '1', wc_get_page_permalink( 'shop' ) ) ); ?>"><?php esc_html_e( 'مشاهده همه', 'micro-shop' ); ?> &larr;</a>
				</div>
				<?php $microshop_row( array( 'post__in' => $sale_ids, 'orderby' => 'rand' ) ); ?>
			</section>
		<?php endif; ?>

		<?php
		$has_social = get_theme_mod( 'microshop_telegram' ) || get_theme_mod( 'microshop_whatsapp' ) || get_theme_mod( 'microshop_instagram' ) || microshop_mod( 'microshop_phone' );
		if ( $has_social ) :
			?>
			<section class="section" aria-labelledby="cta-title">
				<div class="cta-band">
					<div>
						<h3 id="cta-title"><?php esc_html_e( 'برای انتخاب کمک می‌خواهید؟', 'micro-shop' ); ?></h3>
						<p><?php esc_html_e( 'کارشناسان ما آماده پاسخ‌گویی هستند.', 'micro-shop' ); ?></p>
					</div>
					<div class="cta-actions">
						<?php if ( microshop_mod( 'microshop_phone' ) ) : ?>
							<a class="btn btn-primary" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', microshop_mod( 'microshop_phone' ) ) ); ?>"><?php esc_html_e( 'تماس تلفنی', 'micro-shop' ); ?></a>
						<?php endif; ?>
						<?php if ( get_theme_mod( 'microshop_telegram' ) ) : ?>
							<a class="btn btn-ghost-light" href="<?php echo esc_url( get_theme_mod( 'microshop_telegram' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'تلگرام', 'micro-shop' ); ?></a>
						<?php endif; ?>
						<?php if ( get_theme_mod( 'microshop_whatsapp' ) ) : ?>
							<a class="btn btn-ghost-light" href="<?php echo esc_url( get_theme_mod( 'microshop_whatsapp' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'واتساپ', 'micro-shop' ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php endif; // $has_wc. ?>

	</div>
</main>

<?php
get_footer();
