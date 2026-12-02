<?php
/**
 * Retro Browser Window Header
 *
 * @package Retro_Rounders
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

<a class="screen-reader-text" href="#main-content"><?php esc_html_e( 'Skip to content', 'retro-rounders' ); ?></a>

<div class="rr-browser-window" id="top">
	<!-- Row 1: Retro Browser Top Bar -->
	<div class="rr-titlebar">
		<div class="rr-titlebar-label">
			<span><?php echo esc_html( get_theme_mod( 'rr_browser_label', 'Browser' ) ); ?></span>
			<span style="opacity:0.65;">—</span>
			<span><?php bloginfo( 'name' ); ?></span>
		</div>
		<div class="rr-window-dots" aria-hidden="true">
			<span class="rr-dot rr-dot--pink"></span>
			<span class="rr-dot rr-dot--apricot"></span>
			<span class="rr-dot rr-dot--lime"></span>
		</div>
	</div>

	<!-- Row 2: Toolbar Icons + Folder-Style Navigation Tabs -->
	<div class="rr-toolbar">
		<div class="rr-toolbar-icons">
			<a class="rr-icon-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php esc_attr_e( 'Home', 'retro-rounders' ); ?>" aria-label="<?php esc_attr_e( 'Home', 'retro-rounders' ); ?>">
				<svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="8" cy="8" r="6"/><path d="M8 5v6M5 8h6"/></svg>
			</a>
			<a class="rr-icon-btn" href="<?php echo esc_url( get_bloginfo( 'rss2_url' ) ); ?>" title="<?php esc_attr_e( 'RSS Feed', 'retro-rounders' ); ?>" aria-label="<?php esc_attr_e( 'RSS Feed', 'retro-rounders' ); ?>">
				<svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 12.5a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/><path d="M3 7a6 6 0 0 1 6 6M3 3a10 10 0 0 1 10 10"/></svg>
			</a>
			<a class="rr-icon-btn" href="#sidebar" title="<?php esc_attr_e( 'Jump to Sidebar', 'retro-rounders' ); ?>" aria-label="<?php esc_attr_e( 'Jump to Sidebar', 'retro-rounders' ); ?>">
				<svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2.5" width="12" height="11"/><path d="M9.5 2.5v11"/></svg>
			</a>
		</div>

		<nav class="rr-nav-wrap" aria-label="<?php esc_attr_e( 'Primary Navigation', 'retro-rounders' ); ?>">
			<button type="button" class="rr-nav-toggle" aria-expanded="false">
				<?php esc_html_e( 'MENU ≡', 'retro-rounders' ); ?>
			</button>
			<?php retro_rounders_render_top_tabs(); ?>
		</nav>

		<div class="rr-toolbar-arrows" aria-hidden="true">
			<button type="button" class="rr-icon-btn" onclick="window.history.back();" title="<?php esc_attr_e( 'Back', 'retro-rounders' ); ?>">
				<svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10.5 3L5 8l5.5 5"/></svg>
			</button>
			<button type="button" class="rr-icon-btn" onclick="window.history.forward();" title="<?php esc_attr_e( 'Forward', 'retro-rounders' ); ?>">
				<svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5.5 3L11 8l-5.5 5"/></svg>
			</button>
		</div>
	</div>

	<!-- Row 3: Bold Retro Masthead -->
	<header class="rr-masthead">
		<div class="rr-brand">
			<?php if ( is_front_page() && is_home() ) : ?>
				<h1 class="rr-site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></h1>
			<?php else : ?>
				<p class="rr-site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></p>
			<?php endif; ?>

			<?php
			$desc = get_bloginfo( 'description', 'display' );
			if ( $desc || is_customize_preview() ) :
				?>
				<p class="rr-site-tagline"><?php echo esc_html( $desc ); ?></p>
			<?php endif; ?>
		</div>

		<div class="rr-masthead-badge">
			<span><?php echo esc_html( wp_count_posts()->publish ); ?></span>
			<span><?php esc_html_e( 'POSTS', 'retro-rounders' ); ?></span>
		</div>
	</header>

	<!-- Main Two-Column Narrow Workspace -->
	<div class="rr-workspace">
