<?php
/**
 * Site footer.
 *
 * @package MicroShop
 */

defined( 'ABSPATH' ) || exit;

$socials = array(
	'microshop_instagram' => array( 'اینستاگرام', 'instagram' ),
	'microshop_telegram'  => array( 'تلگرام', 'svg-send' ),
	'microshop_whatsapp'  => array( 'واتساپ', 'whatsapp' ),
);
?>
	</div><!-- #content -->

	<footer class="site-footer">
		<div class="footer-top">
			<div class="container footer-grid">
				<div class="footer-brand">
					<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></p>
					<p><?php echo esc_html( microshop_mod( 'microshop_footer_text' ) ); ?></p>
					<?php
					$has_social = false;
					foreach ( $socials as $key => $meta ) {
						if ( get_theme_mod( $key ) ) {
							$has_social = true;
						}
					}
					if ( $has_social ) :
						?>
						<div class="footer-social">
							<?php foreach ( $socials as $key => $meta ) : ?>
								<?php if ( get_theme_mod( $key ) ) : ?>
									<a href="<?php echo esc_url( get_theme_mod( $key ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $meta[0] ); ?>">
										<?php if ( 'svg-send' === $meta[1] ) : ?>
											<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
										<?php else : ?>
											<span class="dashicons dashicons-<?php echo esc_attr( $meta[1] ); ?>" aria-hidden="true"></span>
										<?php endif; ?>
									</a>
								<?php endif; ?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<?php foreach ( array( 1, 2, 3, 4 ) as $i ) : ?>
					<div class="footer-col">
						<?php if ( is_active_sidebar( 'footer-' . $i ) ) : ?>
							<?php dynamic_sidebar( 'footer-' . $i ); ?>
						<?php elseif ( 1 === $i ) : ?>
							<h3 class="widget-title"><?php esc_html_e( 'دسترسی سریع', 'micro-shop' ); ?></h3>
							<ul>
								<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'صفحه اصلی', 'micro-shop' ); ?></a></li>
								<?php if ( microshop_has_wc() ) : ?>
									<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'فروشگاه', 'micro-shop' ); ?></a></li>
									<li><a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'سبد خرید', 'micro-shop' ); ?></a></li>
								<?php endif; ?>
							</ul>
						<?php elseif ( 2 === $i && microshop_has_wc() ) : ?>
							<h3 class="widget-title"><?php esc_html_e( 'حساب کاربری', 'micro-shop' ); ?></h3>
							<ul>
								<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'ورود / ثبت‌نام', 'micro-shop' ); ?></a></li>
								<li><a href="<?php echo esc_url( wc_get_endpoint_url( 'orders', '', wc_get_page_permalink( 'myaccount' ) ) ); ?>"><?php esc_html_e( 'سفارش‌های من', 'micro-shop' ); ?></a></li>
							</ul>
						<?php elseif ( 3 === $i ) : ?>
							<h3 class="widget-title"><?php esc_html_e( 'چرا ما؟', 'micro-shop' ); ?></h3>
							<div class="footer-badges">
								<span class="footer-badge"><span class="dashicons dashicons-update" aria-hidden="true"></span> <?php esc_html_e( 'قیمت و موجودی به‌روز', 'micro-shop' ); ?></span>
								<span class="footer-badge"><span class="dashicons dashicons-shield" aria-hidden="true"></span> <?php esc_html_e( 'پرداخت امن', 'micro-shop' ); ?></span>
							</div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="footer-bottom">
			<div class="container">
				<span>
					<?php
					/* translators: 1: year, 2: site name */
					echo esc_html( sprintf( __( '© %1$s %2$s — تمامی حقوق محفوظ است.', 'micro-shop' ), microshop_digits( wp_date( 'Y' ) ), get_bloginfo( 'name' ) ) );
					?>
				</span>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-bottom-links',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</div>
		</div>
	</footer>

	<button class="back-to-top" type="button" aria-label="<?php esc_attr_e( 'بازگشت به بالا', 'micro-shop' ); ?>"><span class="dashicons dashicons-arrow-up-alt2" aria-hidden="true"></span></button>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
