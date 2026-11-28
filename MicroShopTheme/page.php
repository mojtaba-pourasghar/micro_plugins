<?php
/**
 * Static pages (cart, checkout and my-account are rendered through here as well).
 *
 * @package MicroShop
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="container">
	<main id="primary" class="site-main page-main" style="padding-block:32px">
		<?php
		while ( have_posts() ) :
			the_post();
			microshop_breadcrumb();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'content-card' ); ?>>
				<header class="entry-header"><h1 class="entry-title"><?php the_title(); ?></h1></header>
				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
			</article>
			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</main>
</div>
<?php
get_footer();
