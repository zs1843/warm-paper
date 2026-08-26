<?php
/**
 * Single post template.
 *
 * @package WarmPaper
 */

get_header();
?>

<main class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		$warm_paper_processed = warm_paper_collect_headings( apply_filters( 'the_content', get_the_content() ) );
		?>
		<div class="content-layout">
			<article <?php post_class( 'entry-main' ); ?>>
				<header class="article-header">
					<div class="entry-meta">
						<?php echo wp_kses_post( warm_paper_first_category() ); ?>
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php printf( esc_html__( '发布于 %s', 'warm-paper' ), esc_html( get_the_date( 'Y年m月d日' ) ) ); ?></time>
						<span><?php echo esc_html( warm_paper_reading_time() ); ?></span>
					</div>
					<h1 class="entry-title"><?php the_title(); ?></h1>
					<div class="author-line">
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 42 ); ?>
						<span>
							<strong><?php the_author(); ?></strong>
							<?php esc_html_e( '专栏作者 / 自由撰稿人', 'warm-paper' ); ?>
						</span>
					</div>
				</header>

				<div class="entry-hero">
					<?php warm_paper_post_image( 'large', '', get_the_ID() ); ?>
				</div>

				<div class="entry-content">
					<?php
					echo $warm_paper_processed['content']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					wp_link_pages();
					?>
				</div>

				<nav class="post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'warm-paper' ); ?>">
					<div class="post-nav__prev">
						<?php previous_post_link( '<span>' . esc_html__( '上一篇 / Previous', 'warm-paper' ) . '</span>%link' ); ?>
					</div>
					<div class="post-nav__next">
						<?php next_post_link( '<span>' . esc_html__( '下一篇 / Next', 'warm-paper' ) . '</span>%link' ); ?>
					</div>
				</nav>
			</article>

			<?php if ( ! empty( $warm_paper_processed['headings'] ) ) : ?>
				<aside class="paper-toc" aria-label="<?php esc_attr_e( '文章目录', 'warm-paper' ); ?>">
					<h2 class="paper-toc__title"><?php esc_html_e( '文章目录 / TOC', 'warm-paper' ); ?></h2>
					<ol>
						<?php foreach ( $warm_paper_processed['headings'] as $heading ) : ?>
							<li>
								<a href="#<?php echo esc_attr( $heading['id'] ); ?>" data-toc-link><?php echo esc_html( $heading['text'] ); ?></a>
							</li>
						<?php endforeach; ?>
					</ol>
				</aside>
			<?php endif; ?>
		</div>
		<?php
	endwhile;
	?>
</main>

<?php get_template_part( 'template-parts/related' ); ?>

<?php
if ( comments_open() || get_comments_number() ) {
	comments_template();
}

get_footer();
