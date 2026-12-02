<?php
/**
 * 404 Not Found Template
 *
 * @package Retro_Rounders
 */

get_header();
?>
<main id="main-content" class="rr-main">
	<section class="rr-404-box">
		<p class="rr-404-code">404</p>
		<h1><?php esc_html_e( 'PAGE NOT FOUND', 'retro-rounders' ); ?></h1>
		<p><?php esc_html_e( 'The requested address does not exist in this browser archive. Try searching below or return home.', 'retro-rounders' ); ?></p>
		<div style="max-width:340px;margin:16px auto;">
			<?php get_search_form(); ?>
		</div>
		<a class="rr-read-more" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '← BACK TO HOME', 'retro-rounders' ); ?></a>
	</section>
</main>

<?php
get_sidebar();
get_footer();
