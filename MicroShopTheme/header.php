<?php
/**
 * Site header.
 *
 * @package MicroShop
 */

defined( 'ABSPATH' ) || exit;

$phone = microshop_mod( 'microshop_phone' );
?>
<!doctype html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#primary"><?php esc_html_e( 'رفتن به محتوای اصلی', 'micro-shop' ); ?></a>

<div id="page" class="site">

	<div class="topbar">
		<div class="container">
			<span><?php echo esc_html( microshop_mod( 'microshop_topbar_text' ) ); ?></span>
			<div class="topbar-links">
				<?php if ( '' !== $phone ) : ?>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>">
						<span class="dashicons dashicons-phone" aria-hidden="true"></span> <?php echo esc_html( $phone ); ?>
					</a>
				<?php endif; ?>
				<?php if ( microshop_has_wc() ) : ?>
					<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'پیگیری سفارش', 'micro-shop' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<header class="site-header">
		<div class="container header-row">
			<button class="menu-toggle" type="button" aria-controls="primary-nav" aria-expanded="false">
				<span></span><span class="screen-reader-text"><?php esc_html_e( 'منو', 'micro-shop' ); ?></span>
			</button>

			<div class="site-branding">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<div>
						<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
						<?php if ( get_bloginfo( 'description' ) ) : ?>
							<p class="site-description"><?php bloginfo( 'description' ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="header-search">
				<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="screen-reader-text" for="header-search-field"><?php esc_html_e( 'جستجو', 'micro-shop' ); ?></label>
					<input type="search" id="header-search-field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'جستجوی محصول…', 'micro-shop' ); ?>">
					<?php if ( microshop_has_wc() ) : ?>
						<input type="hidden" name="post_type" value="product">
					<?php endif; ?>
					<button type="submit" aria-label="<?php esc_attr_e( 'جستجو', 'micro-shop' ); ?>"><span class="dashicons dashicons-search" aria-hidden="true"></span></button>
				</form>
			</div>

			<div class="header-actions">
				<?php if ( microshop_has_wc() ) : ?>
					<a class="header-icon-link" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" aria-label="<?php esc_attr_e( 'حساب کاربری', 'micro-shop' ); ?>">
						<span class="dashicons dashicons-admin-users" aria-hidden="true"></span>
					</a>
					<a class="header-icon-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'سبد خرید', 'micro-shop' ); ?>">
						<span class="dashicons dashicons-cart" aria-hidden="true"></span>
						<?php echo microshop_cart_count_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
					</a>
				<?php endif; ?>
			</div>
		</div>

		<nav id="primary-nav" class="primary-nav-wrap" aria-label="<?php esc_attr_e( 'منوی اصلی', 'micro-shop' ); ?>">
			<button class="mobile-nav-close" type="button" aria-label="<?php esc_attr_e( 'بستن منو', 'micro-shop' ); ?>">&times;</button>
			<div class="container">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'container'      => false,
						'fallback_cb'    => 'microshop_fallback_menu',
					)
				);
				?>
			</div>
		</nav>
	</header>

	<div id="content" class="site-content">
