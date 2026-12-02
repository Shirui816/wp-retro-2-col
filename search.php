<?php
/**
 * Search Results Template (Researcher Style)
 *
 * @package Retro_Rounders
 */

get_header();
?>
<main id="main-content" class="rr-main">
	<header class="rr-archive-banner">
		<h1>
			<?php
			printf(
				/* translators: %s: search query */
				esc_html__( 'RESEARCHER // %s', 'retro-rounders' ),
				'<span>' . esc_html( get_search_query() ) . '</span>'
			);
			?>
		</h1>
		<div style="margin-top:8px;">
			<?php get_search_form(); ?>
		</div>
	</header>

	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content' );
		endwhile;
		?>
		<nav class="rr-pagination" aria-label="<?php esc_attr_e( 'Search pagination', 'retro-rounders' ); ?>">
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
