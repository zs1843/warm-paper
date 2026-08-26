<?php
/**
 * Home and fallback template.
 *
 * @package WarmPaper
 */

get_header();
?>

<main class="site-main">
	<section class="post-list">
		<h2 class="section-heading"><?php echo is_home() ? esc_html__( '最近更新 / Recent Articles', 'warm-paper' ) : esc_html__( '文章列表 / Articles', 'warm-paper' ); ?></h2>

		<?php if ( have_posts() ) : ?>
			<?php
			$warm_paper_index = 0;
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', 'card', array( 'index' => $warm_paper_index ) );
				$warm_paper_index++;
			endwhile;
			?>

			<div class="pagination">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<div class="not-found">
				<h1 class="archive-title"><?php esc_html_e( '暂时没有文章', 'warm-paper' ); ?></h1>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</section>
</main>

<?php
get_footer();
