<?php
/**
 * Retro 2-Col Theme Functions
 *
 * @package Retro_2_Col
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'R2C_THEME_VERSION', '1.1.0' );

/**
 * Enable WordPress Classic Links Manager (Blogroll) for Sidebar
 */
add_filter( 'pre_option_link_manager_enabled', '__return_true' );

/**
 * Theme Setup
 */
function retro_2_col_setup() {
	load_theme_textdomain( 'retro-2-col', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	register_nav_menus(
		array(
			'primary'  => __( 'Top Browser Tabs (Hyperlinks)', 'retro-2-col' ),
			'blogroll' => __( 'Sidebar Friend Links / Blogroll', 'retro-2-col' ),
		)
	);
}
add_action( 'after_setup_theme', 'retro_2_col_setup' );

/**
 * Set content width for traditional narrow column
 */
function retro_2_col_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'retro_2_col_content_width', 580 );
}
add_action( 'after_setup_theme', 'retro_2_col_content_width', 0 );

/**
 * Register Right Sidebar Widget Area
 */
function retro_2_col_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Main Sidebar (Right Column)', 'retro-2-col' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Widgets appear in the right narrow column with retro color-blocked headers.', 'retro-2-col' ),
			'before_widget' => '<section id="%1$s" class="r2c-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="r2c-widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'retro_2_col_widgets_init' );

/* ==========================================================================
   Built-in Full Archive Route (Works automatically even without creating a Page)
   ========================================================================== */

/**
 * Register custom query variable for built-in Full Archive page
 */
function retro_2_col_query_vars( $vars ) {
	$vars[] = 'r2c_archive';
	return $vars;
}
add_filter( 'query_vars', 'retro_2_col_query_vars' );

/**
 * Find an existing published Archive page (if user created one using template or slug)
 */
function retro_2_col_get_archive_page_id() {
	static $cached_id = null;
	if ( null !== $cached_id ) {
		return $cached_id;
	}

	// 1. Check for a published page using the "Full Archive" template
	$template_pages = get_pages(
		array(
			'meta_key'    => '_wp_page_template',
			'meta_value'  => 'page-archive.php',
			'post_status' => 'publish',
			'number'      => 1,
		)
	);
	if ( ! empty( $template_pages ) ) {
		$cached_id = (int) $template_pages[0]->ID;
		return $cached_id;
	}

	// 2. Check for a published page with slug "archive" or "archives"
	foreach ( array( 'archive', 'archives' ) as $slug ) {
		$pg = get_page_by_path( $slug );
		if ( $pg && 'publish' === $pg->post_status ) {
			$cached_id = (int) $pg->ID;
			return $cached_id;
		}
	}

	$cached_id = 0;
	return $cached_id;
}

/**
 * Return the URL for the fixed Archive tab
 */
function retro_2_col_get_archive_url() {
	$archive_page_id = retro_2_col_get_archive_page_id();
	if ( $archive_page_id > 0 ) {
		return get_permalink( $archive_page_id );
	}
	return add_query_arg( 'r2c_archive', 'all', home_url( '/' ) );
}

/**
 * Check if the current request is the Full Archive view
 */
function retro_2_col_is_full_archive() {
	if ( 'all' === get_query_var( 'r2c_archive' ) ) {
		return true;
	}
	$archive_page_id = retro_2_col_get_archive_page_id();
	if ( $archive_page_id > 0 && is_page( $archive_page_id ) ) {
		return true;
	}
	return false;
}

/**
 * Route /?r2c_archive=all cleanly to page-archive.php (200 OK, proper document title)
 */
function retro_2_col_archive_template_include( $template ) {
	if ( 'all' === get_query_var( 'r2c_archive' ) ) {
		global $wp_query;
		if ( $wp_query ) {
			$wp_query->is_404  = false;
			$wp_query->is_home = false;
		}
		status_header( 200 );

		$archive_tpl = locate_template( 'page-archive.php' );
		if ( $archive_tpl ) {
			return $archive_tpl;
		}
	}
	return $template;
}
add_filter( 'template_include', 'retro_2_col_archive_template_include' );

/**
 * Set clean browser <title> for virtual Full Archive view
 */
function retro_2_col_archive_document_title( $parts ) {
	if ( 'all' === get_query_var( 'r2c_archive' ) ) {
		$parts['title'] = __( 'Archive', 'retro-2-col' );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'retro_2_col_archive_document_title' );

/* ==========================================================================
   Top Browser Tabs: Home -> Pages -> Archive -> Hyperlinks
   ========================================================================== */

/**
 * Helper: Determine whether a URL points outside this WordPress site
 */
function retro_2_col_is_external_url( $url ) {
	if ( empty( $url ) ) {
		return false;
	}
	$url = trim( $url );
	if ( '#' === $url[0] || '/' === $url[0] || 0 === stripos( $url, 'mailto:' ) || 0 === stripos( $url, 'tel:' ) ) {
		return false;
	}

	$link_host = wp_parse_url( $url, PHP_URL_HOST );
	$site_host = wp_parse_url( home_url(), PHP_URL_HOST );

	if ( empty( $link_host ) || empty( $site_host ) ) {
		return false;
	}

	$norm_link = preg_replace( '/^www\./i', '', strtolower( $link_host ) );
	$norm_site = preg_replace( '/^www\./i', '', strtolower( $site_host ) );

	return ( $norm_link !== $norm_site );
}

/**
 * Helper: Normalize URL for deduplication
 */
function retro_2_col_normalize_url( $url ) {
	$url = trim( (string) $url );
	$url = preg_replace( '#^https?://#i', '', $url );
	$url = preg_replace( '#^www\.#i', '', $url );
	return rtrim( strtolower( $url ), '/' );
}

/**
 * Filter Top Browser Tabs ('primary') menu items so it strictly renders Hyperlinks after Archive:
 * - Removes duplicate Home link (Home is always Position 1)
 * - Removes duplicate Archive link (Archive is always fixed after Pages)
 * - Removes duplicate top-level WP Pages that are already auto-iterated before Archive
 */
function retro_2_col_filter_primary_menu_objects( $items, $args ) {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $items;
	}

	$home_norm        = retro_2_col_normalize_url( home_url( '/' ) );
	$archive_norm     = retro_2_col_normalize_url( retro_2_col_get_archive_url() );
	$auto_page_ids    = isset( $GLOBALS['r2c_auto_listed_page_ids'] ) ? (array) $GLOBALS['r2c_auto_listed_page_ids'] : array();
	$auto_page_urls   = isset( $GLOBALS['r2c_auto_listed_page_urls'] ) ? (array) $GLOBALS['r2c_auto_listed_page_urls'] : array();
	$filtered         = array();

	foreach ( $items as $item ) {
		if ( 0 === (int) $item->menu_item_parent ) {
			$item_norm = retro_2_col_normalize_url( $item->url );

			// Skip Home or Archive duplicates
			if ( $item_norm === $home_norm || $item_norm === $archive_norm ) {
				continue;
			}

			// Skip Pages already auto-iterated in the Pages slot
			if ( isset( $item->object ) && 'page' === $item->object && in_array( (int) $item->object_id, $auto_page_ids, true ) ) {
				continue;
			}
			if ( '' !== $item_norm && in_array( $item_norm, $auto_page_urls, true ) ) {
				continue;
			}
		}

		$filtered[] = $item;
	}

	return $filtered;
}
add_filter( 'wp_nav_menu_objects', 'retro_2_col_filter_primary_menu_objects', 10, 2 );

/**
 * Automatically open External Links in a new tab (_blank) while keeping Internal Links in current tab
 */
function retro_2_col_nav_link_attributes( $atts, $item, $args ) {
	if ( empty( $args->theme_location ) || ! in_array( $args->theme_location, array( 'primary', 'blogroll' ), true ) ) {
		return $atts;
	}

	$href = isset( $atts['href'] ) ? $atts['href'] : '';
	if ( retro_2_col_is_external_url( $href ) ) {
		$atts['target'] = '_blank';
		$existing_rel   = isset( $atts['rel'] ) ? trim( $atts['rel'] ) : '';
		$rel_parts      = array_filter( explode( ' ', $existing_rel ) );
		if ( ! in_array( 'noopener', $rel_parts, true ) ) {
			$rel_parts[] = 'noopener';
		}
		if ( ! in_array( 'noreferrer', $rel_parts, true ) ) {
			$rel_parts[] = 'noreferrer';
		}
		$atts['rel'] = implode( ' ', $rel_parts );
	} elseif ( 'primary' === $args->theme_location ) {
		unset( $atts['target'] );
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'retro_2_col_nav_link_attributes', 10, 3 );

/**
 * Add .r2c-tab-external CSS class to external menu links so we can show a subtle ↗ marker
 */
function retro_2_col_nav_menu_css_class( $classes, $item, $args ) {
	if ( ! empty( $args->theme_location ) && in_array( $args->theme_location, array( 'primary', 'blogroll' ), true ) ) {
		if ( ! empty( $item->url ) && retro_2_col_is_external_url( $item->url ) ) {
			$classes[] = 'r2c-tab-external';
		}
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'retro_2_col_nav_menu_css_class', 10, 3 );

/**
 * Helper: Cleanly truncate a post title for the top browser tab bar
 * Width 20 fits ~19 Latin chars or ~10 CJK chars comfortably on narrow screens.
 */
function retro_2_col_truncate_tab_title( $title, $max_width = 20 ) {
	$title = trim( wp_strip_all_tags( (string) $title ) );
	if ( '' === $title ) {
		return __( 'Post', 'retro-2-col' );
	}
	if ( function_exists( 'mb_strimwidth' ) ) {
		$short = mb_strimwidth( $title, 0, $max_width, '…', 'UTF-8' );
		return preg_replace( '/\s+…$/u', '…', $short );
	}
	return wp_html_excerpt( $title, $max_width, '…' );
}

/**
 * Render the Top Browser Folder Tabs Bar in exact order:
 * 1. Home
 * 2. Current Post tab (shown immediately after Home when viewing a single post)
 * 3. Published top-level Pages (e.g. About)
 * 4. Archive (fixed link to Full Archive; active on Full Archive & WP archives)
 * 5. Hyperlinks (from Appearance -> Menus -> Top Browser Tabs, external links auto _blank)
 */
function retro_2_col_render_top_tabs() {
	$is_full_archive = retro_2_col_is_full_archive();
	$is_archive_view = ( $is_full_archive || is_archive() );
	$is_home_view    = ( ! $is_full_archive && ( is_front_page() || is_home() ) );
	$archive_page_id = retro_2_col_get_archive_page_id();

	// Collect published top-level Pages (excluding front/posts/archive pages)
	$exclude_ids = array();
	$front_id    = absint( get_option( 'page_on_front' ) );
	$posts_id    = absint( get_option( 'page_for_posts' ) );
	if ( $front_id > 0 ) {
		$exclude_ids[] = $front_id;
	}
	if ( $posts_id > 0 ) {
		$exclude_ids[] = $posts_id;
	}
	if ( $archive_page_id > 0 ) {
		$exclude_ids[] = $archive_page_id;
	}

	$pages = get_pages(
		array(
			'sort_column' => 'menu_order,post_title',
			'parent'      => 0,
			'post_status' => 'publish',
			'exclude'     => $exclude_ids,
		)
	);

	$auto_page_ids  = array();
	$auto_page_urls = array();
	$pages_html     = '';
	$current_obj_id = get_queried_object_id();

	foreach ( $pages as $pg ) {
		$pg_url           = get_permalink( $pg->ID );
		$auto_page_ids[]  = (int) $pg->ID;
		$auto_page_urls[] = retro_2_col_normalize_url( $pg_url );

		$is_curr    = ( ! $is_full_archive && is_page() && (int) $pg->ID === (int) $current_obj_id );
		$li_class   = $is_curr ? ' class="page_item current_page_item current-menu-item"' : ' class="page_item"';
		$aria_curr  = $is_curr ? ' aria-current="page"' : '';
		$pages_html .= '<li' . $li_class . '><a href="' . esc_url( $pg_url ) . '"' . $aria_curr . '>' . esc_html( $pg->post_title ) . '</a></li>';
	}

	$GLOBALS['r2c_auto_listed_page_ids']  = $auto_page_ids;
	$GLOBALS['r2c_auto_listed_page_urls'] = $auto_page_urls;

	// Collect Hyperlinks from Primary menu (deduplicated against Home, Pages, Archive)
	$hyperlinks_html = '';
	if ( has_nav_menu( 'primary' ) ) {
		$hyperlinks_html = wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'echo'           => false,
				'items_wrap'     => '%3$s',
				'fallback_cb'    => false,
			)
		);
	}

	echo '<ul class="r2c-tabs-menu">';

	// 1. Fixed Home Tab
	$home_li_class = $is_home_view ? 'r2c-tab-home current-menu-item' : 'r2c-tab-home';
	$home_aria     = $is_home_view ? ' aria-current="page"' : '';
	echo '<li class="' . esc_attr( $home_li_class ) . '"><a href="' . esc_url( home_url( '/' ) ) . '"' . $home_aria . '>' . esc_html__( 'Home', 'retro-2-col' ) . '</a></li>';

	// 2. Active Single Post Tab (immediately follows Home when viewing a single post)
	if ( is_single() ) {
		$post_full_title  = trim( wp_strip_all_tags( get_the_title() ) );
		$post_short_title = retro_2_col_truncate_tab_title( $post_full_title, 20 );
		echo '<li class="r2c-tab-current r2c-tab-post current-menu-item">';
		echo '<a href="' . esc_url( get_permalink() ) . '" title="' . esc_attr( $post_full_title ) . '" aria-current="page">';
		echo esc_html( $post_short_title );
		echo '</a></li>';
	}

	// 3. Iterated Published Pages (e.g. About)
	echo $pages_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	// 4. Fixed Full Archive Tab
	$archive_li_class = $is_archive_view ? 'r2c-tab-archive current-menu-item' : 'r2c-tab-archive';
	$archive_aria     = $is_archive_view ? ' aria-current="page"' : '';
	echo '<li class="' . esc_attr( $archive_li_class ) . '"><a href="' . esc_url( retro_2_col_get_archive_url() ) . '"' . $archive_aria . '>' . esc_html__( 'Archive', 'retro-2-col' ) . '</a></li>';

	// 5. Iterated Hyperlinks (e.g. My GitHub ↗)
	echo $hyperlinks_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	echo '</ul>';
}

/**
 * Helper: Safe sanitization for Sidebar Custom HTML (preserves full HTML for admins)
 */
function retro_2_col_sanitize_custom_html( $input ) {
	if ( current_user_can( 'unfiltered_html' ) ) {
		return $input;
	}
	return wp_kses_post( $input );
}

/**
 * Check whether the current view (singular post + comments, or visible posts on home/archive/search) contains code blocks
 */
function retro_2_col_current_view_has_code() {
	if ( is_singular() ) {
		global $post;
		if ( $post instanceof WP_Post ) {
			$content = $post->post_content;
			if ( false !== strpos( $content, '<pre' ) || false !== strpos( $content, 'wp-block-code' ) || false !== strpos( $content, 'language-' ) ) {
				return true;
			}

			// Also check comments on this post so code blocks inside comments get Prism highlighting
			$commenter = wp_get_current_commenter();
			$comments  = get_comments(
				array(
					'post_id'            => $post->ID,
					'status'             => 'approve',
					'include_unapproved' => is_user_logged_in() ? array( get_current_user_id() ) : array( $commenter['comment_author_email'] ?? '' ),
					'number'             => 100,
				)
			);
			foreach ( $comments as $c ) {
				if ( false !== strpos( $c->comment_content, '<pre' ) || false !== strpos( $c->comment_content, 'language-' ) ) {
					return true;
				}
			}
		}
	} else {
		if ( get_theme_mod( 'r2c_prism_load_everywhere', false ) ) {
			return true;
		}

		// Home / archive / search views render full HTML up to <!--more-->, so detect visible code blocks there too
		global $wp_query;
		if ( isset( $wp_query->posts ) && is_array( $wp_query->posts ) ) {
			foreach ( $wp_query->posts as $listed_post ) {
				if ( ! ( $listed_post instanceof WP_Post ) ) {
					continue;
				}
				$visible = $listed_post->post_content;
				if ( preg_match( '/<!--more(.*?)?-->/', $visible ) ) {
					$parts   = preg_split( '/<!--more(.*?)?-->/', $visible, 2 );
					$visible = isset( $parts[0] ) ? $parts[0] : $visible;
				}
				if ( false !== strpos( $visible, '<pre' ) || false !== strpos( $visible, 'wp-block-code' ) || false !== strpos( $visible, 'language-' ) ) {
					return true;
				}
			}
		}
	}

	return false;
}

/**
 * Enqueue Lightweight Styles & Scripts (Zero Bootstrap, Zero jQuery required)
 */
function retro_2_col_enqueue_assets() {
	// Optional Bunny Fonts (Archivo Black + Space Grotesk + Space Mono)
	if ( get_theme_mod( 'r2c_enable_bunny_fonts', true ) ) {
		wp_enqueue_style(
			'retro-2-col-fonts',
			'https://fonts.bunny.net/css2?family=Archivo+Black&family=Space+Grotesk:wght@400;500;700&family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap',
			array(),
			null
		);
	}

	// Main lightweight stylesheet
	wp_enqueue_style(
		'retro-2-col-style',
		get_stylesheet_uri(),
		array(),
		R2C_THEME_VERSION
	);

	// Apply Customizer narrow max-width override
	$max_width = absint( get_theme_mod( 'r2c_container_width', 880 ) );
	if ( $max_width >= 720 && $max_width <= 1040 && 880 !== $max_width ) {
		wp_add_inline_style(
			'retro-2-col-style',
			':root { --r2c-max-width: ' . $max_width . 'px; }'
		);
	}

	// Conditional Prism.js Syntax Highlighting (posts + comments)
	if ( get_theme_mod( 'r2c_enable_prism', true ) && retro_2_col_current_view_has_code() ) {
		wp_enqueue_style(
			'retro-2-col-prism-theme',
			get_template_directory_uri() . '/assets/css/prism-retro-browser.css',
			array( 'retro-2-col-style' ),
			R2C_THEME_VERSION
		);

		wp_enqueue_script(
			'prism-core',
			'https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-core.min.js',
			array(),
			'1.29.0',
			true
		);

		wp_enqueue_script(
			'prism-autoloader',
			'https://cdn.jsdelivr.net/npm/prismjs@1.29.0/plugins/autoloader/prism-autoloader.min.js',
			array( 'prism-core' ),
			'1.29.0',
			true
		);
	}

	// MathJax v3 (LaTeX Math for Posts & Comments, non-blocking defer)
	if ( get_theme_mod( 'r2c_enable_mathjax', true ) ) {
		wp_enqueue_script(
			'retro-2-col-mathjax',
			'https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js',
			array(),
			null,
			true
		);

		$mathjax_config = <<<'JS'
window.MathJax = {
  tex: {
    inlineMath: [['$', '$'], ['\\(', '\\)']],
    displayMath: [['$$', '$$'], ['\\[', '\\]']],
    processEscapes: true,
    processEnvironments: true
  },
  options: {
    skipHtmlTags: ['script', 'noscript', 'style', 'textarea', 'pre', 'code'],
    ignoreHtmlClass: 'no-mathjax'
  }
};
JS;
		wp_add_inline_script( 'retro-2-col-mathjax', $mathjax_config, 'before' );
	}

	// Lightweight vanilla JS (Back2Top, mobile nav, code copy button)
	wp_enqueue_script(
		'retro-2-col-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		R2C_THEME_VERSION,
		true
	);

	// Threaded comments reply script
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'retro_2_col_enqueue_assets', 20 );

/**
 * Add defer attribute to MathJax script for non-blocking rendering across WP versions
 */
function retro_2_col_script_loader_tag( $tag, $handle ) {
	if ( 'retro-2-col-mathjax' === $handle && false === strpos( $tag, 'defer' ) ) {
		$tag = str_replace( ' src=', ' defer src=', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'retro_2_col_script_loader_tag', 10, 2 );

/**
 * Allow <pre class="..."> and <code class="..."> safely in comments for Prism.js
 */
function retro_2_col_allow_comment_code_tags( $allowed, $context ) {
	if ( 'pre_comment_content' === $context || 'data' === $context ) {
		$allowed['pre']  = array( 'class' => true );
		$allowed['code'] = array( 'class' => true );
	}
	return $allowed;
}
add_filter( 'wp_kses_allowed_html', 'retro_2_col_allow_comment_code_tags', 10, 2 );

/**
 * Support Markdown backticks (`inline` and ```lang ... ```) in comments
 * Runs before wp_filter_kses (priority 5) and preserves LaTeX backslashes properly.
 */
function retro_2_col_format_comment_code( $comment_content ) {
	$content      = wp_unslash( $comment_content );
	$placeholders = array();

	// 1. Protect existing <pre>...</pre> and <code>...</code> tags written directly in HTML
	$content = preg_replace_callback(
		'#<(pre|code)\b[^>]*>.*?</\1>#is',
		function ( $matches ) use ( &$placeholders ) {
			$key                  = '%%R2C_CODE_PROTECT_' . count( $placeholders ) . '%%';
			$placeholders[ $key ] = $matches[0];
			return $key;
		},
		$content
	);

	// 2. Convert fenced code blocks: ```lang ... ```
	$content = preg_replace_callback(
		'/```([a-zA-Z0-9_+-]*)[ \t]*\r?\n(.*?)\r?\n?```/s',
		function ( $matches ) use ( &$placeholders ) {
			$raw_lang = strtolower( trim( $matches[1] ) );
			$lang     = $raw_lang ? preg_replace( '/[^a-z0-9_-]/', '', $raw_lang ) : 'none';
			$code     = htmlspecialchars( $matches[2], ENT_NOQUOTES, 'UTF-8' );
			$html     = '<pre class="language-' . $lang . '"><code class="language-' . $lang . '">' . $code . '</code></pre>';
			$key      = '%%R2C_CODE_PROTECT_' . count( $placeholders ) . '%%';
			$placeholders[ $key ] = $html;
			return $key;
		},
		$content
	);

	// 3. Convert inline backticks: `code` (single-line)
	$content = preg_replace_callback(
		'/`([^`\r\n]+)`/',
		function ( $matches ) {
			$code = htmlspecialchars( $matches[1], ENT_NOQUOTES, 'UTF-8' );
			return '<code>' . $code . '</code>';
		},
		$content
	);

	// 4. Restore protected HTML/code blocks
	if ( ! empty( $placeholders ) ) {
		$content = strtr( $content, $placeholders );
	}

	return wp_slash( $content );
}
add_filter( 'pre_comment_content', 'retro_2_col_format_comment_code', 5 );

/**
 * Customizer Settings (Width, Browser Chrome, Profile, Blogroll, License/Custom HTML, Meta, Prism, MathJax & Fonts)
 */
function retro_2_col_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'r2c_theme_options',
		array(
			'title'    => __( 'Retro 2-Col Settings', 'retro-2-col' ),
			'priority' => 30,
		)
	);

	// Container Narrow Width (720px - 1040px)
	$wp_customize->add_setting(
		'r2c_container_width',
		array(
			'default'           => 880,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'r2c_container_width',
		array(
			'label'       => __( 'Traditional Narrow Width (px, e.g. 760 - 920)', 'retro-2-col' ),
			'section'     => 'r2c_theme_options',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 720,
				'max'  => 1040,
				'step' => 10,
			),
		)
	);

	// Browser Top Bar Label
	$wp_customize->add_setting(
		'r2c_browser_label',
		array(
			'default'           => 'Browser',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'r2c_browser_label',
		array(
			'label'   => __( 'Top Browser Bar Title', 'retro-2-col' ),
			'section' => 'r2c_theme_options',
			'type'    => 'text',
		)
	);

	// Footer Status Text
	$wp_customize->add_setting(
		'r2c_status_text',
		array(
			'default'           => 'researcher ready',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'r2c_status_text',
		array(
			'label'   => __( 'Bottom Status Bar Text', 'retro-2-col' ),
			'section' => 'r2c_theme_options',
			'type'    => 'text',
		)
	);

	// Sidebar Profile Card Toggle
	$wp_customize->add_setting(
		'r2c_show_profile',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'r2c_show_profile',
		array(
			'label'   => __( 'Show About Me Profile Card in Sidebar', 'retro-2-col' ),
			'section' => 'r2c_theme_options',
			'type'    => 'checkbox',
		)
	);

	// Profile Bio
	$wp_customize->add_setting(
		'r2c_profile_bio',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'r2c_profile_bio',
		array(
			'label'   => __( 'Sidebar Profile Bio (defaults to Admin Bio if empty)', 'retro-2-col' ),
			'section' => 'r2c_theme_options',
			'type'    => 'textarea',
		)
	);

	// Standalone Sidebar Friend Links / Blogroll Toggle
	$wp_customize->add_setting(
		'r2c_show_blogroll',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'r2c_show_blogroll',
		array(
			'label'   => __( 'Show Standalone Blogroll (Friend Links) Block in Sidebar', 'retro-2-col' ),
			'section' => 'r2c_theme_options',
			'type'    => 'checkbox',
		)
	);

	// Blogroll Block Title
	$wp_customize->add_setting(
		'r2c_blogroll_title',
		array(
			'default'           => 'Blogroll',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'r2c_blogroll_title',
		array(
			'label'   => __( 'Sidebar Blogroll Block Title', 'retro-2-col' ),
			'section' => 'r2c_theme_options',
			'type'    => 'text',
		)
	);

	// Sidebar License / Custom HTML Block Toggle
	$wp_customize->add_setting(
		'r2c_show_custom_html',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'r2c_show_custom_html',
		array(
			'label'   => __( 'Show Sidebar License / Custom HTML Block (CC BY-NC-SA 4.0 default)', 'retro-2-col' ),
			'section' => 'r2c_theme_options',
			'type'    => 'checkbox',
		)
	);

	// Sidebar License / Custom HTML Title
	$wp_customize->add_setting(
		'r2c_custom_html_title',
		array(
			'default'           => 'License',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'r2c_custom_html_title',
		array(
			'label'   => __( 'Sidebar License / Custom HTML Block Title', 'retro-2-col' ),
			'section' => 'r2c_theme_options',
			'type'    => 'text',
		)
	);

	// Sidebar Custom HTML Content (defaults to CC BY-NC-SA 4.0 when empty)
	$wp_customize->add_setting(
		'r2c_sidebar_custom_html',
		array(
			'default'           => '',
			'sanitize_callback' => 'retro_2_col_sanitize_custom_html',
		)
	);
	$wp_customize->add_control(
		'r2c_sidebar_custom_html',
		array(
			'label'       => __( 'Sidebar Custom HTML (leave empty for default CC BY-NC-SA 4.0 badge)', 'retro-2-col' ),
			'description' => __( 'Enter any custom HTML (e.g. license notice, badges, Mastodon rel="me", visitor counter).', 'retro-2-col' ),
			'section'     => 'r2c_theme_options',
			'type'        => 'textarea',
		)
	);

	// Sidebar Login / Logout (Meta) Block Toggle
	$wp_customize->add_setting(
		'r2c_show_meta_box',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'r2c_show_meta_box',
		array(
			'label'   => __( 'Show Sidebar Account / Meta Block (Login / Logout)', 'retro-2-col' ),
			'section' => 'r2c_theme_options',
			'type'    => 'checkbox',
		)
	);

	// Sidebar Meta Block Title
	$wp_customize->add_setting(
		'r2c_meta_box_title',
		array(
			'default'           => 'Meta',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'r2c_meta_box_title',
		array(
			'label'   => __( 'Sidebar Account / Meta Block Title', 'retro-2-col' ),
			'section' => 'r2c_theme_options',
			'type'    => 'text',
		)
	);

	// Prism.js Toggle
	$wp_customize->add_setting(
		'r2c_enable_prism',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'r2c_enable_prism',
		array(
			'label'   => __( 'Enable Matched Prism.js Code Highlighting', 'retro-2-col' ),
			'section' => 'r2c_theme_options',
			'type'    => 'checkbox',
		)
	);

	// MathJax v3 Toggle
	$wp_customize->add_setting(
		'r2c_enable_mathjax',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'r2c_enable_mathjax',
		array(
			'label'   => __( 'Enable MathJax v3 (LaTeX Formulas in Posts & Comments)', 'retro-2-col' ),
			'section' => 'r2c_theme_options',
			'type'    => 'checkbox',
		)
	);

	// Bunny Fonts Toggle (turn off for pure local system fonts)
	$wp_customize->add_setting(
		'r2c_enable_bunny_fonts',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'r2c_enable_bunny_fonts',
		array(
			'label'   => __( 'Load Bunny Fonts (Archivo Black / Space Grotesk / Space Mono)', 'retro-2-col' ),
			'section' => 'r2c_theme_options',
			'type'    => 'checkbox',
		)
	);
}
add_action( 'customize_register', 'retro_2_col_customize_register' );

/**
 * Custom Threaded Comment Callback
 */
function retro_2_col_comment_callback( $comment, $args, $depth ) {
	$GLOBALS['comment'] = $comment;
	$post_author_id     = get_post_field( 'post_author', $comment->comment_post_ID );
	$is_post_author     = ( (int) $comment->user_id === (int) $post_author_id && (int) $post_author_id > 0 );
	?>
	<li id="comment-<?php comment_ID(); ?>" <?php comment_class( 'r2c-comment-item' ); ?>>
		<article class="r2c-comment-card">
			<header class="r2c-comment-meta-bar">
				<div class="r2c-comment-author-wrap">
					<?php echo get_avatar( $comment, 56, '', '', array( 'class' => 'r2c-comment-avatar' ) ); ?>
					<span class="r2c-comment-author-name"><?php comment_author_link(); ?></span>
					<?php if ( $is_post_author ) : ?>
						<span class="r2c-author-badge"><?php esc_html_e( 'Author', 'retro-2-col' ); ?></span>
					<?php endif; ?>
				</div>
				<a class="r2c-comment-time" href="<?php echo esc_url( get_comment_link( $comment->comment_ID ) ); ?>">
					<time datetime="<?php comment_time( 'c' ); ?>">
						<?php
						printf(
							/* translators: 1: date, 2: time */
							esc_html__( '%1$s %2$s', 'retro-2-col' ),
							esc_html( get_comment_date() ),
							esc_html( get_comment_time() )
						);
						?>
					</time>
				</a>
			</header>

			<div class="r2c-comment-body">
				<?php if ( '0' === $comment->comment_approved ) : ?>
					<p class="r2c-comment-awaiting"><?php esc_html_e( 'Your comment is awaiting moderation.', 'retro-2-col' ); ?></p>
				<?php endif; ?>

				<div class="r2c-comment-text">
					<?php comment_text(); ?>
				</div>
			</div>

			<footer class="r2c-comment-actions">
				<?php
				edit_comment_link( __( 'Edit', 'retro-2-col' ), '', '' );
				comment_reply_link(
					array_merge(
						$args,
						array(
							'depth'      => $depth,
							'max_depth'  => $args['max_depth'],
							'reply_text' => __( 'Reply ↩', 'retro-2-col' ),
						)
					)
				);
				?>
			</footer>
		</article>
	<?php
}
