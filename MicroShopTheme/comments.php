<?php
/**
 * Comments.
 *
 * @package MicroShop
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments-area content-card" style="margin-top:24px">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			/* translators: %s: number of comments */
			echo esc_html( sprintf( __( '%s دیدگاه', 'micro-shop' ), microshop_digits( (string) get_comments_number() ) ) );
			?>
		</h2>
		<ol class="comment-list" style="list-style:none">
			<?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 48 ) ); ?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>
