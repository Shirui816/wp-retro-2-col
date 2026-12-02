<?php
/**
 * Custom RESEARCHER-Style Search Form
 *
 * @package Retro_Rounders
 */
?>
<form role="search" method="get" class="rr-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="rr-search-<?php echo esc_attr( wp_unique_id() ); ?>">
		<?php esc_html_e( 'Search for:', 'retro-rounders' ); ?>
	</label>
	<input
		type="search"
		class="rr-search-input"
		placeholder="<?php echo esc_attr_x( 'Search posts...', 'placeholder', 'retro-rounders' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
	/>
	<button type="submit" class="rr-search-btn"><?php echo esc_html_x( 'Search', 'submit button', 'retro-rounders' ); ?></button>
</form>
