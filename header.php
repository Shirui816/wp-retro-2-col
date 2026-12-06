<?php
/**
 * Retro Browser Window Header
 *
 * @package Retro_2_Col
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#main-content"><?php esc_html_e( 'Skip to content', 'retro-2-col' ); ?></a>

<div class="r2c-browser-window" id="top">
	<!-- Row 1: Retro Browser Top Bar -->
	<div class="r2c-titlebar">
		<div class="r2c-titlebar-label">
			<span><?php echo esc_html( get_theme_mod( 'r2c_browser_label', 'Browser' ) ); ?></span>
			<span style="opacity:0.65;">—</span>
			<span><?php bloginfo( 'name' ); ?></span>
		</div>
		<div class="r2c-window-dots" aria-hidden="true">
			<span class="r2c-dot r2c-dot--pink"></span>
			<span class="r2c-dot r2c-dot--apricot"></span>
			<span class="r2c-dot r2c-dot--lime"></span>
		</div>
	</div>

	<!-- Row 2: Toolbar Icons + Firefox-Style Scrollable Folder Tabs -->
	<div class="r2c-toolbar">
		<div class="r2c-toolbar-icons">
			<a class="r2c-icon-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php esc_attr_e( 'Home', 'retro-2-col' ); ?>" aria-label="<?php esc_attr_e( 'Home', 'retro-2-col' ); ?>">
				<svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="8" cy="8" r="6"/><path d="M8 5v6M5 8h6"/></svg>
			</a>
			<a class="r2c-icon-btn" href="<?php echo esc_url( get_bloginfo( 'rss2_url' ) ); ?>" title="<?php esc_attr_e( 'RSS Feed', 'retro-2-col' ); ?>" aria-label="<?php esc_attr_e( 'RSS Feed', 'retro-2-col' ); ?>">
				<svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 12.5a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/><path d="M3 7a6 6 0 0 1 6 6M3 3a10 10 0 0 1 10 10"/></svg>
			</a>
			<a class="r2c-icon-btn" href="#sidebar" title="<?php esc_attr_e( 'Jump to Sidebar', 'retro-2-col' ); ?>" aria-label="<?php esc_attr_e( 'Jump to Sidebar', 'retro-2-col' ); ?>">
				<svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2.5" width="12" height="11"/><path d="M9.5 2.5v11"/></svg>
			</a>
		</div>

		<nav class="r2c-nav-wrap" aria-label="<?php esc_attr_e( 'Primary Navigation', 'retro-2-col' ); ?>">
			<?php retro_2_col_render_top_tabs(); ?>
		</nav>

		<div class="r2c-toolbar-arrows" aria-label="<?php esc_attr_e( 'Scroll tabs', 'retro-2-col' ); ?>">
			<button type="button" class="r2c-icon-btn r2c-tabs-prev" title="<?php esc_attr_e( 'Scroll tabs left', 'retro-2-col' ); ?>" aria-label="<?php esc_attr_e( 'Scroll tabs left', 'retro-2-col' ); ?>" disabled>
				<svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10.5 3L5 8l5.5 5"/></svg>
			</button>
			<button type="button" class="r2c-icon-btn r2c-tabs-next" title="<?php esc_attr_e( 'Scroll tabs right', 'retro-2-col' ); ?>" aria-label="<?php esc_attr_e( 'Scroll tabs right', 'retro-2-col' ); ?>" disabled>
				<svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5.5 3L11 8l-5.5 5"/></svg>
			</button>
		</div>
	</div>

	<!-- Row 3: Bold Retro Masthead -->
	<header class="r2c-masthead">
		<div class="r2c-brand">
			<?php if ( is_front_page() && is_home() ) : ?>
				<h1 class="r2c-site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></h1>
			<?php else : ?>
				<p class="r2c-site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></p>
			<?php endif; ?>

			<?php
			$desc = get_bloginfo( 'description', 'display' );
			if ( $desc || is_customize_preview() ) :
				?>
				<p class="r2c-site-tagline"><?php echo esc_html( $desc ); ?></p>
			<?php endif; ?>
		</div>

		<div class="r2c-masthead-badge">
			<span><?php echo esc_html( wp_count_posts()->publish ); ?></span>
			<span><?php esc_html_e( 'POSTS', 'retro-2-col' ); ?></span>
		</div>
	</header>

	<!-- Main Two-Column Narrow Workspace -->
	<div class="r2c-workspace">
