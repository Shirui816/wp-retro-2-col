<?php
/**
 * 404 Not Found Template
 *
 * @package Retro_2_Col
 */

get_header();
?>
<main id="main-content" class="r2c-main">
	<section class="r2c-404-box">
		<p class="r2c-404-code">404</p>
		<h1><?php esc_html_e( 'PAGE NOT FOUND', 'retro-2-col' ); ?></h1>
		<p><?php esc_html_e( 'The requested address does not exist in this browser archive. Try searching below or return home.', 'retro-2-col' ); ?></p>
		<div style="max-width:340px;margin:16px auto;">
			<?php get_search_form(); ?>
		</div>
		<a class="r2c-read-more" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '← BACK TO HOME', 'retro-2-col' ); ?></a>
	</section>
</main>

<?php
get_sidebar();
get_footer();
