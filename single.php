<?php
/**
 * Single Post Template
 *
 * @package Retro_Rounders
 */

get_header();
?>
<main id="main-content" class="rr-main">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/content' );

		$prev_post = get_previous_post();
		$next_post = get_next_post();
		if ( $prev_post || $next_post ) :
			?>
			<nav class="rr-post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'retro-rounders' ); ?>">
				<div>
					<?php if ( $prev_post ) : ?>
						<a href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>">
							<span class="rr-post-nav-label"><?php esc_html_e( '← Previous Post', 'retro-rounders' ); ?></span>
							<strong><?php echo esc_html( get_the_title( $prev_post ) ); ?></strong>
						</a>
					<?php endif; ?>
				</div>
				<div class="rr-post-nav-next">
					<?php if ( $next_post ) : ?>
						<a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>">
							<span class="rr-post-nav-label"><?php esc_html_e( 'Next Post →', 'retro-rounders' ); ?></span>
							<strong><?php echo esc_html( get_the_title( $next_post ) ); ?></strong>
						</a>
					<?php endif; ?>
				</div>
			</nav>
			<?php
		endif;

		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</main>

<?php
get_sidebar();
get_footer();
