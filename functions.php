<?php
/**
 * Warm Paper theme functions.
 *
 * @package WarmPaper
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WARM_PAPER_VERSION', '1.4.4' );

function warm_paper_setup() {
	load_theme_textdomain( 'warm-paper', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'warm-paper' ),
			'footer'  => __( 'Footer Menu', 'warm-paper' ),
		)
	);
}
add_action( 'after_setup_theme', 'warm_paper_setup' );

function warm_paper_assets() {
	wp_enqueue_style(
		'warm-paper-fonts',
		'https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Noto+Serif+SC:wght@400;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'warm-paper-style', get_stylesheet_uri(), array( 'warm-paper-fonts' ), WARM_PAPER_VERSION );
	wp_enqueue_script( 'warm-paper-search', get_template_directory_uri() . '/assets/js/search.js', array(), WARM_PAPER_VERSION, true );

	wp_localize_script(
		'warm-paper-search',
		'warmPaperSearch',
		array(
			'restUrl'     => esc_url_raw( rest_url( 'wp/v2/search' ) ),
			'nonce'       => wp_create_nonce( 'wp_rest' ),
			'placeholder' => __( '搜索文章、页面...', 'warm-paper' ),
			'empty'       => __( '没有找到相关内容', 'warm-paper' ),
			'loading'     => __( '正在搜索...', 'warm-paper' ),
			'openLabel'   => __( '搜索', 'warm-paper' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'warm_paper_assets' );

function warm_paper_excerpt_length() {
	return 92;
}
add_filter( 'excerpt_length', 'warm_paper_excerpt_length' );

function warm_paper_excerpt_more() {
	return '...';
}
add_filter( 'excerpt_more', 'warm_paper_excerpt_more' );

function warm_paper_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$words   = mb_strlen( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	$minutes = max( 1, (int) ceil( $words / 500 ) );

	return sprintf(
		/* translators: %d: reading minutes. */
		_n( '%d 分钟阅读', '%d 分钟阅读', $minutes, 'warm-paper' ),
		$minutes
	);
}

function warm_paper_first_category() {
	$categories = get_the_category();
	if ( empty( $categories ) || is_wp_error( $categories ) ) {
		return '';
	}

	return sprintf(
		'<a class="entry-cat" href="%1$s">%2$s</a>',
		esc_url( get_category_link( $categories[0] ) ),
		esc_html( $categories[0]->name )
	);
}

function warm_paper_fallback_image_url( $index = 0 ) {
	$images = array(
		'0bb8b0591f4431cbeb0c0c6c6e1a8d983465e099.png',
		'7076c5e15d3ecebdfb7a8e112afeb2f526448e63.png',
		'7f3ef019bfc12c366488648316b913a15170ee00.png',
		'dc1f9789bdaaf189dbe7a9cd668af62e364518f9.png',
	);

	return get_template_directory_uri() . '/assets/images/' . $images[ absint( $index ) % count( $images ) ];
}

function warm_paper_default_menu() {
	echo '<ul class="site-nav__menu">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( '首页', 'warm-paper' ) . '</a></li>';
	echo '<li><a href="' . esc_url( get_post_type_archive_link( 'post' ) ? get_post_type_archive_link( 'post' ) : home_url( '/' ) ) . '">' . esc_html__( '归档', 'warm-paper' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/about/' ) ) . '">' . esc_html__( '关于我', 'warm-paper' ) . '</a></li>';
	echo '</ul>';
}

function warm_paper_category_links() {
	$categories = get_categories(
		array(
			'hide_empty' => true,
			'number'     => 8,
		)
	);

	if ( empty( $categories ) || is_wp_error( $categories ) ) {
		echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( '全部文章', 'warm-paper' ) . '</a>';
		return;
	}

	foreach ( $categories as $category ) {
		echo '<a href="' . esc_url( get_category_link( $category ) ) . '">' . esc_html( $category->name ) . '</a>';
	}
}

function warm_paper_post_image( $size = 'large', $class = '', $fallback_index = 0 ) {
	if ( has_post_thumbnail() ) {
		the_post_thumbnail( $size, array( 'class' => $class ) );
		return;
	}

	printf(
		'<img class="%1$s" src="%2$s" alt="%3$s">',
		esc_attr( $class ),
		esc_url( warm_paper_fallback_image_url( $fallback_index ) ),
		esc_attr( get_the_title() )
	);
}

function warm_paper_collect_headings( $content ) {
	$headings = array();
	$used_ids = array();

	if ( preg_match_all( '/<h([2-3])([^>]*)>(.*?)<\/h\1>/i', $content, $matches, PREG_SET_ORDER ) ) {
		foreach ( $matches as $match ) {
			$text = trim( wp_strip_all_tags( $match[3] ) );
			if ( '' === $text ) {
				continue;
			}

			$base_id = sanitize_title( $text );
			$id      = $base_id;
			$suffix  = 2;

			if ( ! preg_match( '/id=["\']([^"\']+)["\']/i', $match[2], $id_match ) ) {
				while ( in_array( $id, $used_ids, true ) ) {
					$id = $base_id . '-' . $suffix;
					$suffix++;
				}
				$content = str_replace( $match[0], '<h' . $match[1] . $match[2] . ' id="' . esc_attr( $id ) . '">' . $match[3] . '</h' . $match[1] . '>', $content );
			} else {
				$id = $id_match[1];
			}

			$used_ids[] = $id;

			$headings[] = array(
				'level' => (int) $match[1],
				'id'    => $id,
				'text'  => $text,
			);
		}
	}

	return array(
		'content'  => $content,
		'headings' => $headings,
	);
}

function warm_paper_related_posts( $post_id = null ) {
	$post_id  = $post_id ? $post_id : get_the_ID();
	$category = wp_get_post_categories( $post_id );

	$args = array(
		'post__not_in'        => array( $post_id ),
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
	);

	if ( ! empty( $category ) ) {
		$args['category__in'] = $category;
	}

	return new WP_Query( $args );
}
