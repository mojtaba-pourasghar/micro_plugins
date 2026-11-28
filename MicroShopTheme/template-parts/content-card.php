<?php
/**
 * Blog post card.
 *
 * @package MicroShop
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="post-card-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'microshop-card', array( 'loading' => 'lazy' ) ); ?></a>
	<?php endif; ?>
	<div class="post-card-body">
		<p class="post-card-meta"><?php microshop_posted_on(); ?></p>
		<h2 class="post-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>
		<a class="section-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'ادامه مطلب', 'micro-shop' ); ?> &larr;</a>
	</div>
</article>
