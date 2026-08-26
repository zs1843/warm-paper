<?php
/**
 * Post card template.
 *
 * @package WarmPaper
 */

$warm_paper_index = isset( $args['index'] ) ? absint( $args['index'] ) : 0;
?>

<article <?php post_class( 'post-card' ); ?>>
	<a class="post-card__image" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
		<?php warm_paper_post_image( 'medium_large', '', $warm_paper_index ); ?>
	</a>
	<div>
		<div class="post-card__meta">
			<?php echo wp_kses_post( warm_paper_first_category() ); ?>
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'Y年m月d日' ) ); ?></time>
		</div>
		<h3 class="post-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>
		<p class="post-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<a class="post-card__more" href="<?php the_permalink(); ?>"><?php esc_html_e( '阅读全文 +', 'warm-paper' ); ?></a>
	</div>
</article>
