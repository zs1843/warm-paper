<?php
/**
 * Site footer.
 *
 * @package WarmPaper
 */
?>
	<footer class="site-footer">
		<div class="site-footer__inner">
			<div>
				<strong><?php bloginfo( 'name' ); ?></strong>
				<span>
					&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>.
					Powered by @zs1843.
					<a href="https://beian.miit.gov.cn/#/Integrated/recordQuery" target="_blank" rel="noreferrer">苏ICP备2026012001号-1</a>
				</span>
			</div>
			<nav class="footer-links" aria-label="<?php esc_attr_e( 'Footer links', 'warm-paper' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-menu',
						'fallback_cb'    => false,
						'depth'          => 1,
					)
				);
				?>
				<a href="<?php echo esc_url( get_feed_link() ); ?>"><?php esc_html_e( 'RSS 订阅', 'warm-paper' ); ?></a>
				<a href="#top"><?php esc_html_e( '回到顶部', 'warm-paper' ); ?></a>
			</nav>
		</div>
	</footer>
</div>

<div class="paper-search" data-search-modal aria-hidden="true">
	<div class="paper-search__backdrop" data-search-close></div>
	<div class="paper-search__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( '全局搜索', 'warm-paper' ); ?>">
		<div class="paper-search__bar">
			<span aria-hidden="true">⌕</span>
			<input class="paper-search__input" type="search" data-search-input autocomplete="off">
			<kbd class="paper-search__esc">Esc</kbd>
		</div>
		<div class="paper-search__results" data-search-results></div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
