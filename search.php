<?php
/**
 * Search results template.
 *
 * @package WarmPaper
 */

get_header();
?>

<main class="site-main">
	<header class="archive-header">
		<h1 class="archive-title">
			<?php
			printf(
				/* translators: %s: search query. */
				esc_html__( '搜索：%s', 'warm-paper' ),
				esc_html( get_search_query() )
			);
			?>
		</h1>
		<?php get_search_form(); ?>
	</header>

	<section class="post-list">
		<?php if ( have_posts() ) : ?>
			<?php
			$warm_paper_index = 0;
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', 'card', array( 'index' => $warm_paper_index ) );
				$warm_paper_index++;
			endwhile;
			?>
			<div class="pagination"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<p><?php esc_html_e( '没有找到相关内容，可以换一个关键词。', 'warm-paper' ); ?></p>
		<?php endif; ?>
	</section>
</main>

<?php
get_footer();
