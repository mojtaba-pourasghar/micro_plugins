<?php
/**
 * 404 page.
 *
 * @package MicroShop
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="container">
	<main id="primary" class="site-main error-404" style="padding-block:64px;text-align:center">
		<p style="font-size:84px;font-weight:900;color:var(--ms-red);margin:0;line-height:1">۴۰۴</p>
		<h1><?php esc_html_e( 'صفحه‌ای که دنبالش بودید پیدا نشد', 'micro-shop' ); ?></h1>
		<p><?php esc_html_e( 'ممکن است نشانی تغییر کرده باشد. از جستجو استفاده کنید یا به فروشگاه برگردید.', 'micro-shop' ); ?></p>
		<div style="max-width:420px;margin:24px auto"><?php get_search_form(); ?></div>
		<a class="btn btn-primary" href="<?php echo esc_url( microshop_has_wc() ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'بازگشت به فروشگاه', 'micro-shop' ); ?></a>
	</main>
</div>
<?php
get_footer();
