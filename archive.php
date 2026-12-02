<?php
/**
 * Archive Template
 *
 * @package Retro_Rounders
 */

get_header();
?>
<main id="main-content" class="rr-main">
	<header class="rr-archive-banner">
		<?php the_archive_title( '<h1>', '</h1>' ); ?>
		<?php the_archive_description( '<div class="rr-archive-desc">', '</div>' ); ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content' );
		endwhile;
		?>
		<nav class="rr-pagination" aria-label="<?php esc_attr_e( 'Archive pagination', 'retro-rounders' ); ?>">
			<?php
			echo paginate_links(
				array(
					'prev_text' => __( '← Prev', 'retro-rounders' ),
					'next_text' => __( 'Next →', 'retro-rounders' ),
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
