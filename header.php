<?php
/**
 * Site header.
 *
 * @package WarmPaper
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>
		(function () {
			try {
				var preset = localStorage.getItem('warmPaperThemePreset') || 'paper';
				var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
				var scheme = localStorage.getItem('warmPaperColorScheme') || (prefersDark ? 'dark' : 'light');
				document.documentElement.dataset.themePreset = preset;
				document.documentElement.dataset.colorScheme = scheme;
			} catch (error) {}
		})();
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="site-shell">
	<header class="site-header" id="top">
		<div class="site-header__inner">
			<a class="site-branding" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php bloginfo( 'name' ); ?>
			</a>

			<nav class="site-nav" aria-label="<?php esc_attr_e( 'Primary menu', 'warm-paper' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '首页', 'warm-paper' ); ?></a>

				<div class="nav-dropdown">
					<button class="nav-dropdown__trigger" type="button">
						<?php esc_html_e( '分类', 'warm-paper' ); ?>
						<span aria-hidden="true">⌄</span>
					</button>
					<div class="nav-dropdown__panel">
						<?php warm_paper_category_links(); ?>
					</div>
				</div>

				<a href="https://github.com/zs1843" target="_blank" rel="noreferrer"><?php esc_html_e( 'Github', 'warm-paper' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( '关于', 'warm-paper' ); ?></a>

				<div class="nav-dropdown theme-dropdown">
					<button class="nav-dropdown__trigger" type="button">
						<?php esc_html_e( '主题', 'warm-paper' ); ?>
						<span aria-hidden="true">⌄</span>
					</button>
					<div class="nav-dropdown__panel nav-dropdown__panel--theme">
						<button type="button" data-theme-choice="paper"><?php esc_html_e( '林间纸页', 'warm-paper' ); ?></button>
						<button type="button" data-theme-choice="sage"><?php esc_html_e( '茶室青苔', 'warm-paper' ); ?></button>
						<button type="button" data-theme-choice="amber"><?php esc_html_e( '旧灯琥珀', 'warm-paper' ); ?></button>
					</div>
				</div>

				<button class="color-toggle" type="button" data-color-toggle aria-label="<?php esc_attr_e( '切换浅色和暗色模式', 'warm-paper' ); ?>">
					<span class="color-toggle__track">
						<span class="color-toggle__icon color-toggle__icon--sun" aria-hidden="true">
							<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4 12H2M22 12h-2M4.93 4.93 6.34 6.34M17.66 17.66l1.41 1.41M19.07 4.93l-1.41 1.41M6.34 17.66l-1.41 1.41"></path></svg>
						</span>
						<span class="color-toggle__icon color-toggle__icon--moon" aria-hidden="true">
							<svg viewBox="0 0 24 24"><path d="M20 14.5A7.5 7.5 0 0 1 9.5 4 8.5 8.5 0 1 0 20 14.5Z"></path></svg>
						</span>
					</span>
				</button>

				<button class="search-trigger" type="button" data-search-open>
					<span><?php esc_html_e( '搜索', 'warm-paper' ); ?></span>
					<kbd data-search-key>Ctrl K</kbd>
				</button>
			</nav>
		</div>
	</header>
