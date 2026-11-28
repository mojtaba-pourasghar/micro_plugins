<?php
/**
 * Front page. The full homepage (slider, offers band, mega-menu helpers…) is a licensed feature
 * (template-parts/pro-home.php); without an active license the basic homepage is shown so the site
 * never breaks.
 *
 * @package MicroShop
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main front-page">
	<div class="container">
		<?php if ( ! microshop_has_wc() ) : ?>
			<div class="content-card" style="margin-top:32px">
				<h1><?php esc_html_e( 'فروشگاه آماده راه‌اندازی است', 'micro-shop' ); ?></h1>
				<p><?php esc_html_e( 'برای نمایش محصولات، افزونه ووکامرس را نصب و فعال کنید.', 'micro-shop' ); ?></p>
			</div>
		<?php elseif ( microshop_pro_active() ) : ?>
			<?php get_template_part( 'template-parts/pro-home' ); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/basic-home' ); ?>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
