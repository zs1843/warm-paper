<?php
/**
 * Archive template.
 *
 * @package WarmPaper
 */

get_header();
?>

<main class="site-main">
	<header class="archive-header">
		<h1 class="archive-title"><?php the_archive_title(); ?></h1>
		<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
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
			<p><?php esc_html_e( '这个归档里还没有内容。', 'warm-paper' ); ?></p>
		<?php endif; ?>
	</section>
</main>

<?php
get_footer();
