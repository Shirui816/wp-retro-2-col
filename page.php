<?php
/**
 * Static Page Template
 *
 * @package Retro_Rounders
 */

get_header();
?>
<main id="main-content" class="rr-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'rr-post' ); ?>>
			<div class="rr-post-topbar">
				<span><?php esc_html_e( 'PAGE', 'retro-rounders' ); ?></span>
				<?php edit_post_link( __( 'Edit', 'retro-rounders' ) ); ?>
			</div>
			<div class="rr-post-body">
				<header class="rr-post-header">
					<h1 class="rr-post-title"><?php the_title(); ?></h1>
				</header>
				<div class="rr-entry-content">
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<div class="rr-pagination" style="margin-top:14px;">' . esc_html__( 'Pages:', 'retro-rounders' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>
			</div>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</main>

<?php
get_sidebar();
get_footer();
