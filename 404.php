<?php
/**
 * 404 template.
 *
 * @package WarmPaper
 */

get_header();
?>

<main class="site-main">
	<section class="not-found">
		<h1 class="archive-title"><?php esc_html_e( '页面没有找到', 'warm-paper' ); ?></h1>
		<p><?php esc_html_e( '这页像一张从书里滑落的便签，暂时找不到归处。可以试试搜索，或回到首页继续翻阅。', 'warm-paper' ); ?></p>
		<?php get_search_form(); ?>
	</section>
</main>

<?php
get_footer();
