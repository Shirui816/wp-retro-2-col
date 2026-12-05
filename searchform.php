<?php
/**
 * Custom RESEARCHER-Style Search Form
 *
 * @package Retro_2_Col
 */
?>
<form role="search" method="get" class="r2c-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="r2c-search-<?php echo esc_attr( wp_unique_id() ); ?>">
		<?php esc_html_e( 'Search for:', 'retro-2-col' ); ?>
	</label>
	<input
		type="search"
		class="r2c-search-input"
		placeholder="<?php echo esc_attr_x( 'Search posts...', 'placeholder', 'retro-2-col' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
	/>
	<button type="submit" class="r2c-search-btn"><?php echo esc_html_x( 'Search', 'submit button', 'retro-2-col' ); ?></button>
</form>
