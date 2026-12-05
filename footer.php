<?php
/**
 * Retro Browser Status Bar Footer + Unified Back2Top
 *
 * @package Retro_2_Col
 */

$comment_counts   = wp_count_comments();
$approved_count   = isset( $comment_counts->approved ) ? (int) $comment_counts->approved : 0;
$status_left_text = get_theme_mod( 'r2c_status_text', 'researcher ready' );
?>
	</div><!-- /.r2c-workspace -->

	<footer class="r2c-statusbar">
		<div class="r2c-statusbar-left">
			<span class="r2c-status-dot" aria-hidden="true"></span>
			<span><?php echo esc_html( $status_left_text ); ?></span>
			<span>·</span>
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
		</div>
		<div class="r2c-statusbar-right">
			<span>
				<?php
				printf(
					/* translators: %d: number of approved comments */
					esc_html( _n( '%d Comment', '%d Comments', $approved_count, 'retro-2-col' ) ),
					$approved_count
				);
				?>
			</span>
		</div>
	</footer>
</div><!-- /.r2c-browser-window -->

<!-- Redesigned Retro Browser Back2Top -->
<button type="button" id="r2c-back2top" class="r2c-back2top" aria-label="<?php esc_attr_e( 'Back to top', 'retro-2-col' ); ?>" title="<?php esc_attr_e( 'Back to top', 'retro-2-col' ); ?>">
	<span class="r2c-back2top-bar" aria-hidden="true">
		<span class="r2c-back2top-progress"></span>
	</span>
	<span class="r2c-back2top-body">
		<svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="square" aria-hidden="true">
			<path d="M8 13V3M3.5 7.5L8 3l4.5 4.5"/>
		</svg>
		<span class="r2c-back2top-label">TOP</span>
	</span>
</button>

<?php wp_footer(); ?>
</body>
</html>
