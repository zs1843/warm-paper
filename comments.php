<?php
/**
 * Comments template.
 *
 * @package WarmPaper
 */

if ( post_password_required() ) {
	return;
}
?>

<section id="comments" class="comments-area">
	<div class="comments-area__inner">
		<?php if ( have_comments() ) : ?>
			<h2 class="comments-title">
				<?php
				printf(
					/* translators: %s: comment count. */
					esc_html( _nx( '%s 条读者回响', '%s 条读者回响', get_comments_number(), 'comments title', 'warm-paper' ) ),
					esc_html( number_format_i18n( get_comments_number() ) )
				);
				?>
			</h2>

			<ol class="comment-list">
				<?php
				wp_list_comments(
					array(
						'style'      => 'ol',
						'short_ping' => true,
						'avatar_size' => 36,
					)
				);
				?>
			</ol>

			<?php the_comments_navigation(); ?>
		<?php endif; ?>

		<?php
		if ( comments_open() ) {
			comment_form();
		}
		?>
	</div>
</section>
