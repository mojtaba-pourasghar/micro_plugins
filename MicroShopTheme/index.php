<?php
/**
 * Fallback template: blog index, archives and search results.
 *
 * @package MicroShop
 */

defined( 'ABSPATH' ) || exit;

get_header();
$has_sidebar = is_active_sidebar( 'blog-sidebar' );
?>
<div class="container">
	<div class="content-with-sidebar<?php echo $has_sidebar ? '' : ' no-sidebar'; ?>">
		<main id="primary" class="site-main">
			<?php microshop_breadcrumb(); ?>

			<?php if ( is_home() && ! is_front_page() ) : ?>
				<h1 class="page-title"><?php single_post_title(); ?></h1>
			<?php elseif ( is_archive() ) : ?>
				<h1 class="page-title"><?php the_archive_title(); ?></h1>
				<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
			<?php elseif ( is_search() ) : ?>
				<h1 class="page-title">
					<?php
					/* translators: %s: search query */
					echo esc_html( sprintf( __( 'نتایج جستجو برای «%s»', 'micro-shop' ), get_search_query() ) );
					?>
				</h1>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<div class="grid grid-2 post-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'card' );
					endwhile;
					?>
				</div>
				<?php microshop_pagination(); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
			<?php endif; ?>
		</main>
		<?php if ( $has_sidebar ) : ?>
			<?php get_sidebar(); ?>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
