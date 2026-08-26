<?php
/**
 * Related posts section.
 *
 * @package WarmPaper
 */

$warm_paper_related = warm_paper_related_posts();
$warm_paper_posts_page_id = (int) get_option( 'page_for_posts' );
$warm_paper_archive_url   = $warm_paper_posts_page_id ? get_permalink( $warm_paper_posts_page_id ) : home_url( '/' );

if ( ! $warm_paper_related->have_posts() ) {
	return;
}
?>

<section class="related-posts">
	<div class="related-posts__head">
		<h2 class="related-posts__title"><?php esc_html_e( '相关推荐 / RELATED', 'warm-paper' ); ?></h2>
		<a href="<?php echo esc_url( $warm_paper_archive_url ); ?>"><?php esc_html_e( '查看更多', 'warm-paper' ); ?></a>
	</div>

	<div class="related-grid">
		<?php
		$warm_paper_i = 1;
		while ( $warm_paper_related->have_posts() ) :
			$warm_paper_related->the_post();
			?>
			<article class="related-card">
				<a href="<?php the_permalink(); ?>">
					<?php warm_paper_post_image( 'medium_large', '', $warm_paper_i ); ?>
				</a>
				<div class="related-card__body">
					<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'm月d日' ) ); ?></time>
				</div>
			</article>
			<?php
			$warm_paper_i++;
		endwhile;
		wp_reset_postdata();
		?>
	</div>
</section>
