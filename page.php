<?php
/**
 * Static Page Template
 *
 * @package Retro_2_Col
 */

get_header();
?>
<main id="main-content" class="r2c-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'r2c-post' ); ?>>
			<div class="r2c-post-topbar">
				<span><?php esc_html_e( 'PAGE', 'retro-2-col' ); ?></span>
				<?php edit_post_link( __( 'Edit', 'retro-2-col' ) ); ?>
			</div>
			<div class="r2c-post-body">
				<header class="r2c-post-header">
					<h1 class="r2c-post-title"><?php the_title(); ?></h1>
				</header>
				<div class="r2c-entry-content">
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<div class="r2c-pagination" style="margin-top:14px;">' . esc_html__( 'Pages:', 'retro-2-col' ),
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
