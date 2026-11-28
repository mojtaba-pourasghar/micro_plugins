<?php
/**
 * Blog sidebar.
 *
 * @package MicroShop
 */

defined( 'ABSPATH' ) || exit;

if ( ! is_active_sidebar( 'blog-sidebar' ) ) {
	return;
}
?>
<aside id="secondary" class="widget-area" aria-label="<?php esc_attr_e( 'نوار کناری', 'micro-shop' ); ?>">
	<?php dynamic_sidebar( 'blog-sidebar' ); ?>
</aside>
