<?php
/**
 * Empty State Card
 *
 * @package Retro_2_Col
 */
?>
<section class="r2c-404-box">
	<h2><?php esc_html_e( 'Nothing Found', 'retro-2-col' ); ?></h2>
	<p><?php esc_html_e( 'No matching entries were found. Try another keyword in the Researcher box below.', 'retro-2-col' ); ?></p>
	<div style="max-width:340px;margin:14px auto 0;">
		<?php get_search_form(); ?>
	</div>
</section>
