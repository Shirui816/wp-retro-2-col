<?php
/**
 * Archive Template
 *
 * @package Retro_2_Col
 */

get_header();
?>
<main id="main-content" class="r2c-main">
	<header class="r2c-archive-banner">
		<?php the_archive_title( '<h1>', '</h1>' ); ?>
		<?php the_archive_description( '<div class="r2c-archive-desc">', '</div>' ); ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content' );
		endwhile;
		?>
		<nav class="r2c-pagination" aria-label="<?php esc_attr_e( 'Archive pagination', 'retro-2-col' ); ?>">
			<?php
			echo paginate_links(
				array(
					'prev_text' => __( '← Prev', 'retro-2-col' ),
					'next_text' => __( 'Next →', 'retro-2-col' ),
				)
			);
			?>
		</nav>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>
</main>

<?php
get_sidebar();
get_footer();
