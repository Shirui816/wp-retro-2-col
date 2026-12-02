<?php
/**
 * Rounders-Style Right Sidebar
 * Includes: About Me, Dynamic Widgets / Fallbacks, Standalone Blogroll,
 * License / Custom HTML Block (CC BY-NC-SA 4.0 default), and Meta (Login / Logout).
 *
 * @package Retro_Rounders
 */
?>
<aside id="sidebar" class="rr-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'retro-rounders' ); ?>">
	<?php if ( get_theme_mod( 'rr_show_profile', true ) ) : ?>
		<?php
		$admin_email = get_option( 'admin_email' );
		$users       = get_users( array( 'role' => 'administrator', 'number' => 1 ) );
		$author_obj  = ! empty( $users ) ? $users[0] : null;
		$author_name = $author_obj ? $author_obj->display_name : get_bloginfo( 'name' );
		$custom_bio  = trim( (string) get_theme_mod( 'rr_profile_bio', '' ) );
		$bio_text    = $custom_bio ? $custom_bio : ( $author_obj ? get_the_author_meta( 'description', $author_obj->ID ) : '' );
		if ( ! $bio_text ) {
			$bio_text = get_bloginfo( 'description' );
		}
		?>
		<section class="rr-widget rr-profile-card">
			<h2 class="rr-widget-title"><?php esc_html_e( 'About Me', 'retro-rounders' ); ?></h2>
			<div class="rr-profile-head">
				<div class="rr-profile-avatar">
					<?php echo get_avatar( $author_obj ? $author_obj->ID : $admin_email, 96 ); ?>
				</div>
				<div>
					<div class="rr-profile-name"><?php echo esc_html( $author_name ); ?></div>
					<div class="rr-profile-role">@<?php echo esc_html( $author_obj ? $author_obj->user_nicename : 'admin' ); ?></div>
				</div>
			</div>
			<?php if ( $bio_text ) : ?>
				<p class="rr-profile-bio"><?php echo esc_html( $bio_text ); ?></p>
			<?php endif; ?>
		</section>
	<?php endif; ?>

	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php else : ?>
		<!-- Default Rounders Fallback Modules (shown until you add Widgets in WP Admin) -->
		<section class="rr-widget">
			<h2 class="rr-widget-title"><?php esc_html_e( 'Researcher', 'retro-rounders' ); ?></h2>
			<?php get_search_form(); ?>
		</section>

		<section class="rr-widget">
			<h2 class="rr-widget-title"><?php esc_html_e( 'Recent Posts', 'retro-rounders' ); ?></h2>
			<ul>
				<?php
				$recent = wp_get_recent_posts( array( 'numberposts' => 6, 'post_status' => 'publish' ) );
				foreach ( $recent as $item ) :
					?>
					<li>
						<a href="<?php echo esc_url( get_permalink( $item['ID'] ) ); ?>">
							<?php echo esc_html( $item['post_title'] ); ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>

		<section class="rr-widget">
			<h2 class="rr-widget-title"><?php esc_html_e( 'Categories', 'retro-rounders' ); ?></h2>
			<ul>
				<?php
				wp_list_categories(
					array(
						'title_li'   => '',
						'show_count' => true,
					)
				);
				?>
			</ul>
		</section>

		<section class="rr-widget">
			<h2 class="rr-widget-title"><?php esc_html_e( 'Recent Comments', 'retro-rounders' ); ?></h2>
			<ul>
				<?php
				$latest_comments = get_comments(
					array(
						'number' => 5,
						'status' => 'approve',
						'type'   => 'comment',
					)
				);
				if ( $latest_comments ) :
					foreach ( $latest_comments as $c ) :
						?>
						<li>
							<strong><?php echo esc_html( $c->comment_author ); ?></strong>:
							<a href="<?php echo esc_url( get_comment_link( $c ) ); ?>">
								<?php echo esc_html( wp_trim_words( $c->comment_content, 10 ) ); ?>
							</a>
						</li>
						<?php
					endforeach;
				else :
					echo '<li>' . esc_html__( 'No comments yet.', 'retro-rounders' ) . '</li>';
				endif;
				?>
			</ul>
		</section>

		<section class="rr-widget">
			<h2 class="rr-widget-title"><?php esc_html_e( 'Archives', 'retro-rounders' ); ?></h2>
			<ul>
				<?php
				wp_get_archives(
					array(
						'type'            => 'monthly',
						'limit'           => 8,
						'show_post_count' => true,
					)
				);
				?>
			</ul>
			<p class="rr-widget-more-link">
				<a href="<?php echo esc_url( retro_rounders_get_archive_url() ); ?>">
					<?php esc_html_e( 'View Full Archive →', 'retro-rounders' ); ?>
				</a>
			</p>
		</section>
	<?php endif; ?>

	<?php
	// Standalone Sidebar Friend Links / Blogroll Block (separate from Top Browser Tabs)
	if ( get_theme_mod( 'rr_show_blogroll', true ) ) :
		$blogroll_title    = get_theme_mod( 'rr_blogroll_title', 'Blogroll' );
		$bookmarks         = function_exists( 'get_bookmarks' ) ? get_bookmarks(
			array(
				'orderby' => 'rating',
				'order'   => 'DESC',
			)
		) : array();
		$has_blogroll_menu = has_nav_menu( 'blogroll' );

		if ( ! empty( $bookmarks ) || $has_blogroll_menu || current_user_can( 'manage_options' ) ) :
			?>
			<section class="rr-widget rr-blogroll-widget" aria-label="<?php echo esc_attr( $blogroll_title ); ?>">
				<h2 class="rr-widget-title"><?php echo esc_html( $blogroll_title ); ?></h2>

				<?php if ( ! empty( $bookmarks ) ) : ?>
					<ul class="rr-blogroll-list">
						<?php foreach ( $bookmarks as $bm ) : ?>
							<?php
							$target = ! empty( $bm->link_target ) ? $bm->link_target : '_blank';
							$rel    = trim( ( $bm->link_rel ? $bm->link_rel . ' ' : '' ) . ( '_blank' === $target ? 'noopener noreferrer' : '' ) );
							?>
							<li class="rr-blogroll-item">
								<a href="<?php echo esc_url( $bm->link_url ); ?>"
								   target="<?php echo esc_attr( $target ); ?>"
								   <?php echo $rel ? 'rel="' . esc_attr( $rel ) . '"' : ''; ?>
								   <?php echo ! empty( $bm->link_description ) ? 'title="' . esc_attr( $bm->link_description ) . '"' : ''; ?>>
									<span class="rr-blogroll-name"><?php echo esc_html( $bm->link_name ); ?></span>
									<span class="rr-ext-arrow" aria-hidden="true">↗</span>
								</a>
								<?php if ( ! empty( $bm->link_description ) ) : ?>
									<span class="rr-blogroll-desc"><?php echo esc_html( $bm->link_description ); ?></span>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php elseif ( $has_blogroll_menu ) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'blogroll',
							'container'      => false,
							'menu_class'     => 'rr-blogroll-list',
							'depth'          => 1,
						)
					);
					?>
				<?php else : ?>
					<p class="rr-blogroll-admin-hint">
						<?php
						printf(
							/* translators: 1: Links manager URL, 2: Menus URL */
							wp_kses(
								__( 'Admin note: Add friend links via <a href="%1$s">Links</a> or <a href="%2$s">Appearance &rarr; Menus &rarr; Sidebar Friend Links</a>.', 'retro-rounders' ),
								array( 'a' => array( 'href' => array() ) )
							),
							esc_url( admin_url( 'link-manager.php' ) ),
							esc_url( admin_url( 'nav-menus.php' ) )
						);
						?>
					</p>
				<?php endif; ?>
			</section>
			<?php
		endif;
	endif;
	?>

	<?php
	// Bottom Sidebar Block 1: License / Custom HTML (CC BY-SA 4.0 by default)
	if ( get_theme_mod( 'rr_show_custom_html', true ) ) :
		$custom_html_title = get_theme_mod( 'rr_custom_html_title', 'License' );
		$custom_html_body  = trim( (string) get_theme_mod( 'rr_sidebar_custom_html', '' ) );
		?>
		<section class="rr-widget rr-license-widget" aria-label="<?php echo esc_attr( $custom_html_title ); ?>">
			<h2 class="rr-widget-title"><?php echo esc_html( $custom_html_title ); ?></h2>
			<div class="rr-custom-html-content">
				<?php if ( '' !== $custom_html_body ) : ?>
					<?php echo $custom_html_body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php else : ?>
					<div class="rr-cc-box">
						<a class="rr-cc-badge" href="https://creativecommons.org/licenses/by-nc-sa/4.0/" target="_blank" rel="license noopener noreferrer" title="Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International">
							<span class="rr-cc-pill">CC</span>
							<span class="rr-cc-pill rr-cc-pill--by">BY</span>
							<span class="rr-cc-pill rr-cc-pill--nc">NC</span>
							<span class="rr-cc-pill rr-cc-pill--sa">SA</span>
							<span class="rr-cc-ver">4.0 ↗</span>
						</a>
						<p class="rr-cc-text">
							<?php
							echo wp_kses(
								__( 'Unless otherwise noted, all content on this blog is licensed under <a href="https://creativecommons.org/licenses/by-nc-sa/4.0/" target="_blank" rel="license noopener noreferrer">CC BY-NC-SA 4.0</a>.', 'retro-rounders' ),
								array(
									'a' => array(
										'href'   => array(),
										'target' => array(),
										'rel'    => array(),
									),
								)
							);
							?>
						</p>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php
	// Bottom Sidebar Block 2: Account / Meta (Login / Logout)
	if ( get_theme_mod( 'rr_show_meta_box', true ) ) :
		global $wp;
		$meta_title       = get_theme_mod( 'rr_meta_box_title', 'Meta' );
		$current_page_url = home_url( add_query_arg( array(), $wp->request ?? '' ) );
		if ( ! empty( $_SERVER['QUERY_STRING'] ) ) {
			$current_page_url .= '?' . sanitize_text_field( wp_unslash( $_SERVER['QUERY_STRING'] ) );
		}
		?>
		<section class="rr-widget rr-meta-widget" aria-label="<?php echo esc_attr( $meta_title ); ?>">
			<h2 class="rr-widget-title"><?php echo esc_html( $meta_title ); ?></h2>
			<?php if ( is_user_logged_in() ) : ?>
				<?php $current_user = wp_get_current_user(); ?>
				<p class="rr-meta-user">
					<?php
					printf(
						/* translators: %s: logged-in username */
						esc_html__( 'Signed in as %s', 'retro-rounders' ),
						'<strong>' . esc_html( $current_user->display_name ) . '</strong>'
					);
					?>
				</p>
				<ul class="rr-meta-list">
					<li><a href="<?php echo esc_url( admin_url() ); ?>"><?php esc_html_e( 'Site Admin', 'retro-rounders' ); ?></a></li>
					<?php if ( current_user_can( 'edit_posts' ) ) : ?>
						<li><a href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>"><?php esc_html_e( 'New Post', 'retro-rounders' ); ?></a></li>
					<?php endif; ?>
					<li><a href="<?php echo esc_url( wp_logout_url( $current_page_url ) ); ?>"><?php esc_html_e( 'Log out', 'retro-rounders' ); ?></a></li>
				</ul>
			<?php else : ?>
				<ul class="rr-meta-list">
					<li><a href="<?php echo esc_url( wp_login_url( $current_page_url ) ); ?>"><?php esc_html_e( 'Log in', 'retro-rounders' ); ?></a></li>
					<?php if ( get_option( 'users_can_register' ) ) : ?>
						<li><a href="<?php echo esc_url( wp_registration_url() ); ?>"><?php esc_html_e( 'Register', 'retro-rounders' ); ?></a></li>
					<?php endif; ?>
					<li><a href="<?php echo esc_url( get_bloginfo( 'rss2_url' ) ); ?>"><?php esc_html_e( 'Entries RSS', 'retro-rounders' ); ?></a></li>
					<li><a href="<?php echo esc_url( get_bloginfo( 'comments_rss2_url' ) ); ?>"><?php esc_html_e( 'Comments RSS', 'retro-rounders' ); ?></a></li>
				</ul>
			<?php endif; ?>
		</section>
	<?php endif; ?>
</aside>
