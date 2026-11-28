<?php
/**
 * Single blog post.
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
			<?php
			while ( have_posts() ) :
				the_post();
				microshop_breadcrumb();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'content-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="entry-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
					<?php endif; ?>
					<header class="entry-header">
						<h1 class="entry-title"><?php the_title(); ?></h1>
						<p class="entry-meta"><?php microshop_posted_on(); ?> · <?php the_category( '، ' ); ?></p>
					</header>
					<div class="entry-content">
						<?php
						the_content();
						wp_link_pages();
						?>
					</div>
					<footer class="entry-footer"><?php the_tags( '<p class="entry-tags">', ' ', '</p>' ); ?></footer>
				</article>
				<?php
				the_post_navigation();
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
			endwhile;
			?>
		</main>
		<?php if ( $has_sidebar ) : ?>
			<?php get_sidebar(); ?>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
