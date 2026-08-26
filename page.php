<?php
/**
 * Page template.
 *
 * @package WarmPaper
 */

get_header();
?>

<main class="site-main">
	<div class="content-layout">
		<article class="entry-main">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<header class="article-header">
					<h1 class="entry-title"><?php the_title(); ?></h1>
				</header>
				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
			<?php endwhile; ?>
		</article>
	</div>
</main>

<?php
get_footer();
