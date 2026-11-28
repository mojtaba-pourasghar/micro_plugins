<?php
/**
 * Front page: slider, category circles, offers band with real countdown, banners,
 * tabbed product rows, brands, blog and support band.
 *
 * @package MicroShop
 */

defined( 'ABSPATH' ) || exit;

get_header();

$has_wc = microshop_has_wc();

/**
 * Render a product list with the theme's product card.
 *
 * @param array<string,mixed> $args  WP_Query args.
 * @param string              $class Extra class on the <ul>.
 * @return bool Whether any product was rendered.
 */
$microshop_row = static function ( array $args, $class = '' ) {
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
	echo '<ul class="products columns-4 ' . esc_attr( $class ) . '">';
	while ( $q->have_posts() ) {
		$q->the_post();
		wc_get_template_part( 'content', 'product' );
	}
	echo '</ul>';
	wp_reset_postdata();
	return true;
};

/**
 * Number text in Persian digits.
 *
 * @param int|string $n Number.
 */
$fa = static function ( $n ) {
	return microshop_digits( (string) $n );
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

		<?php
		/* ---------------- Hero slider ---------------- */
		$spots  = microshop_spotlight_products( 3 );
		$slides = array();
		for ( $i = 1; $i <= 3; $i++ ) {
			$img_id   = (int) get_theme_mod( 'microshop_slide_' . $i . '_image', 0 );
			$slides[] = array(
				'title'   => microshop_mod( 'microshop_slide_' . $i . '_title' ),
				'text'    => microshop_mod( 'microshop_slide_' . $i . '_text' ),
				'btn'     => microshop_mod( 'microshop_slide_' . $i . '_btn' ),
				'link'    => get_theme_mod( 'microshop_slide_' . $i . '_link', '' ),
				'img'     => $img_id ? wp_get_attachment_image( $img_id, 'full', false, array( 'class' => 'slide-bg', 'alt' => '', 'loading' => 1 === $i ? 'eager' : 'lazy' ) ) : '',
				'product' => $spots[ $i - 1 ] ?? null,
			);
		}
		?>
		<section class="slider" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'پیشنهادهای ویژه', 'micro-shop' ); ?>" data-autoplay="6000">
			<div class="slider-track" tabindex="0">
				<?php foreach ( $slides as $n => $sl ) : ?>
					<?php
					$link = '' !== $sl['link'] ? $sl['link'] : ( $sl['product'] ? $sl['product']->get_permalink() : wc_get_page_permalink( 'shop' ) );
					?>
					<article class="slide slide-g<?php echo (int) ( $n + 1 ); ?><?php echo '' !== $sl['img'] ? ' has-photo' : ''; ?>" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( ( $n + 1 ) . ' / ' . count( $slides ) ); ?>">
						<?php echo wp_kses_post( $sl['img'] ); ?>
						<div class="slide-inner">
							<div class="slide-copy">
								<h2><?php echo esc_html( $sl['title'] ); ?></h2>
								<p><?php echo esc_html( $sl['text'] ); ?></p>
								<a class="btn btn-primary" href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $sl['btn'] ); ?></a>
							</div>
							<?php if ( '' === $sl['img'] && $sl['product'] ) : ?>
								<a class="slide-product" href="<?php echo esc_url( $sl['product']->get_permalink() ); ?>">
									<span class="slide-product-photo"><?php echo wp_kses_post( $sl['product']->get_image( 'woocommerce_single', array( 'loading' => 1 === ( $n + 1 ) ? 'eager' : 'lazy' ) ) ); ?></span>
									<span class="slide-product-info">
										<strong><?php echo esc_html( $sl['product']->get_name() ); ?></strong>
										<span><?php echo wp_kses_post( $sl['product']->get_price_html() ); ?></span>
									</span>
								</a>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
			<button class="slider-btn slider-prev" type="button" aria-label="<?php esc_attr_e( 'اسلاید قبلی', 'micro-shop' ); ?>"><span class="dashicons dashicons-arrow-right-alt2" aria-hidden="true"></span></button>
			<button class="slider-btn slider-next" type="button" aria-label="<?php esc_attr_e( 'اسلاید بعدی', 'micro-shop' ); ?>"><span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span></button>
			<div class="slider-dots" role="tablist">
				<?php foreach ( $slides as $n => $sl ) : ?>
					<button type="button" role="tab" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: slide number */ __( 'اسلاید %d', 'micro-shop' ), $n + 1 ) ); ?>" class="<?php echo 0 === $n ? 'is-active' : ''; ?>"></button>
				<?php endforeach; ?>
			</div>
		</section>

		<?php
		/* ---------------- Category circles ---------------- */
		$tree = microshop_category_tree( 10, 0 );
		if ( ! empty( $tree ) ) :
			?>
			<section class="cat-circles" aria-label="<?php esc_attr_e( 'دسته‌بندی‌ها', 'micro-shop' ); ?>">
				<?php foreach ( $tree as $node ) : ?>
					<?php $img = microshop_category_image_url( $node['term'], 'thumbnail' ); ?>
					<a class="cat-circle" href="<?php echo esc_url( get_term_link( $node['term'] ) ); ?>">
						<span class="cat-circle-img">
							<?php if ( $img ) : ?>
								<img src="<?php echo esc_url( $img ); ?>" alt="" loading="lazy">
							<?php else : ?>
								<span class="dashicons dashicons-category" aria-hidden="true"></span>
							<?php endif; ?>
						</span>
						<span class="cat-circle-name"><?php echo esc_html( $node['term']->name ); ?></span>
					</a>
				<?php endforeach; ?>
			</section>
		<?php endif; ?>

		<?php
		/* ---------------- Amazing offers ---------------- */
		$sale_ids = wc_get_product_ids_on_sale();
		if ( ! empty( $sale_ids ) ) :
			$end = microshop_nearest_sale_end();
			?>
			<section class="offers" aria-labelledby="offers-title">
				<div class="offers-head">
					<div class="offers-title">
						<span class="offers-badge"><span class="dashicons dashicons-star-filled" aria-hidden="true"></span></span>
						<h2 id="offers-title"><?php esc_html_e( 'پیشنهاد شگفت‌انگیز', 'micro-shop' ); ?></h2>
					</div>
					<?php if ( $end ) : ?>
						<div class="countdown" data-end="<?php echo esc_attr( (string) $end ); ?>" data-persian="<?php echo get_theme_mod( 'microshop_persian_digits', true ) ? '1' : '0'; ?>">
							<span class="cd-label"><?php esc_html_e( 'پایان تخفیف تا', 'micro-shop' ); ?></span>
							<span class="cd-box" data-unit="h">--</span><span class="cd-sep">:</span><span class="cd-box" data-unit="m">--</span><span class="cd-sep">:</span><span class="cd-box" data-unit="s">--</span>
						</div>
					<?php endif; ?>
					<a class="offers-all" href="<?php echo esc_url( add_query_arg( 'on_sale', '1', wc_get_page_permalink( 'shop' ) ) ); ?>"><?php esc_html_e( 'مشاهده همه', 'micro-shop' ); ?> &larr;</a>
				</div>
				<?php $microshop_row( array( 'post__in' => $sale_ids, 'posts_per_page' => 10, 'orderby' => 'rand' ), 'scroll-row' ); ?>
			</section>
		<?php endif; ?>

		<?php
		/* ---------------- Promo banners (two biggest categories) ---------------- */
		$banners = array_slice( $tree, 0, 2 );
		if ( count( $banners ) >= 2 ) :
			?>
			<section class="promo-grid" aria-label="<?php esc_attr_e( 'دسته‌بندی‌های منتخب', 'micro-shop' ); ?>">
				<?php foreach ( $banners as $b => $node ) : ?>
					<?php $img = microshop_category_image_url( $node['term'], 'large' ); ?>
					<a class="promo promo-<?php echo (int) ( $b + 1 ); ?>" href="<?php echo esc_url( get_term_link( $node['term'] ) ); ?>">
						<?php if ( $img ) : ?>
							<img src="<?php echo esc_url( $img ); ?>" alt="" loading="lazy">
						<?php endif; ?>
						<span class="promo-copy">
							<strong><?php echo esc_html( $node['term']->name ); ?></strong>
							<span><?php echo esc_html( $fa( $node['term']->count ) ); ?> <?php esc_html_e( 'کالا با قیمت و موجودی به‌روز', 'micro-shop' ); ?></span>
							<span class="promo-btn"><?php esc_html_e( 'مشاهده', 'micro-shop' ); ?> &larr;</span>
						</span>
					</a>
				<?php endforeach; ?>
			</section>
		<?php endif; ?>

		<?php
		/* ---------------- Tabbed product rows ---------------- */
		?>
		<section class="section tabs-section" aria-labelledby="tabs-title">
			<div class="section-head">
				<h2 id="tabs-title"><?php esc_html_e( 'محصولات منتخب', 'micro-shop' ); ?></h2>
				<div class="tab-buttons" role="tablist">
					<button type="button" role="tab" aria-selected="true" data-tab="new"><?php esc_html_e( 'جدیدترین', 'micro-shop' ); ?></button>
					<button type="button" role="tab" aria-selected="false" data-tab="best"><?php esc_html_e( 'پرفروش‌ترین', 'micro-shop' ); ?></button>
					<button type="button" role="tab" aria-selected="false" data-tab="featured"><?php esc_html_e( 'ویژه', 'micro-shop' ); ?></button>
				</div>
				<a class="section-link" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'مشاهده همه', 'micro-shop' ); ?> &larr;</a>
			</div>
			<div class="tab-panel" data-panel="new" role="tabpanel">
				<?php
				if ( ! $microshop_row( array( 'posts_per_page' => 8, 'orderby' => 'date', 'order' => 'DESC' ) ) ) {
					echo '<div class="content-card"><p>' . esc_html__( 'هنوز محصولی اضافه نشده است.', 'micro-shop' ) . '</p></div>';
				}
				?>
			</div>
			<div class="tab-panel" data-panel="best" role="tabpanel" hidden>
				<?php
				if ( ! $microshop_row( array( 'posts_per_page' => 8, 'meta_key' => 'total_sales', 'orderby' => 'meta_value_num', 'order' => 'DESC' ) ) ) { // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					echo '<div class="content-card"><p>' . esc_html__( 'هنوز فروشی ثبت نشده است.', 'micro-shop' ) . '</p></div>';
				}
				?>
			</div>
			<div class="tab-panel" data-panel="featured" role="tabpanel" hidden>
				<?php
				$featured_ids = wc_get_featured_product_ids();
				if ( empty( $featured_ids ) || ! $microshop_row( array( 'post__in' => $featured_ids, 'posts_per_page' => 8 ) ) ) {
					echo '<div class="content-card"><p>' . esc_html__( 'محصولی به‌عنوان «ویژه» علامت نخورده است.', 'micro-shop' ) . '</p></div>';
				}
				?>
			</div>
		</section>

		<?php
		/* ---------------- Brands (WooCommerce 9.6+ product_brand taxonomy) ---------------- */
		if ( taxonomy_exists( 'product_brand' ) ) {
			$brands = get_terms( array( 'taxonomy' => 'product_brand', 'hide_empty' => true, 'number' => 12, 'orderby' => 'count', 'order' => 'DESC' ) );
			if ( ! is_wp_error( $brands ) && ! empty( $brands ) ) :
				?>
				<section class="brands" aria-label="<?php esc_attr_e( 'برندها', 'micro-shop' ); ?>">
					<h2><?php esc_html_e( 'برندهای محبوب', 'micro-shop' ); ?></h2>
					<div class="brand-chips">
						<?php foreach ( $brands as $brand ) : ?>
							<a href="<?php echo esc_url( get_term_link( $brand ) ); ?>"><?php echo esc_html( $brand->name ); ?></a>
						<?php endforeach; ?>
					</div>
				</section>
				<?php
			endif;
		}
		?>

		<?php
		/* ---------------- Blog ---------------- */
		$posts = new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true, 'post_status' => 'publish' ) );
		if ( $posts->have_posts() && $posts->post_count >= 1 && has_post_thumbnail( $posts->posts[0]->ID ) ) :
			?>
			<section class="section" aria-labelledby="blog-title">
				<div class="section-head">
					<h2 id="blog-title"><?php esc_html_e( 'مجله فروشگاه', 'micro-shop' ); ?></h2>
					<?php if ( (int) get_option( 'page_for_posts' ) ) : ?>
						<a class="section-link" href="<?php echo esc_url( get_permalink( (int) get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'همه مطالب', 'micro-shop' ); ?> &larr;</a>
					<?php endif; ?>
				</div>
				<div class="grid grid-3 post-grid">
					<?php
					while ( $posts->have_posts() ) {
						$posts->the_post();
						get_template_part( 'template-parts/content', 'card' );
					}
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>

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
		$has_contact = get_theme_mod( 'microshop_telegram' ) || get_theme_mod( 'microshop_whatsapp' ) || get_theme_mod( 'microshop_instagram' ) || microshop_mod( 'microshop_phone' );
		if ( $has_contact ) :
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
