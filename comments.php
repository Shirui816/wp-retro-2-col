<?php
/**
 * Threaded Comments Template (with MathJax & Prism Syntax Guide)
 *
 * @package Retro_2_Col
 */

if ( post_password_required() ) {
	return;
}

$r2c_comment_count = get_comments_number();
?>
<section id="comments" class="r2c-comments-area">
	<div class="r2c-comments-header">
		<h2 class="r2c-comments-title"><?php esc_html_e( 'Comments', 'retro-2-col' ); ?></h2>
		<span class="r2c-comments-count-pill">
			<?php
			printf(
				/* translators: %d: comment count */
				esc_html( _n( '%d Message', '%d Messages', (int) $r2c_comment_count, 'retro-2-col' ) ),
				(int) $r2c_comment_count
			);
			?>
		</span>
	</div>

	<div class="r2c-comments-inner">
		<?php if ( have_comments() ) : ?>
			<ol class="r2c-comment-list">
				<?php
				wp_list_comments(
					array(
						'style'      => 'ol',
						'type'       => 'comment',
						'short_ping' => true,
						'callback'   => 'retro_2_col_comment_callback',
					)
				);
				?>
			</ol>

			<?php
			// Separate Pingbacks / Trackbacks section (classic blog feature)
			$pings = get_comments(
				array(
					'post_id'  => get_the_ID(),
					'status'   => 'approve',
					'type__in' => array( 'pingback', 'trackback' ),
				)
			);
			if ( ! empty( $pings ) ) :
				?>
				<div class="r2c-pingbacks">
					<h3 class="r2c-pingbacks-title">
						<?php
						printf(
							/* translators: %d: pingback count */
							esc_html__( 'Pingbacks & Trackbacks (%d)', 'retro-2-col' ),
							count( $pings )
						);
						?>
					</h3>
					<ol>
						<?php foreach ( $pings as $ping ) : ?>
							<li>
								<a href="<?php echo esc_url( $ping->comment_author_url ); ?>" rel="external nofollow ugc">
									<?php echo esc_html( $ping->comment_author ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ol>
				</div>
			<?php endif; ?>

			<?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
				<nav class="r2c-pagination" style="margin:14px 0;" aria-label="<?php esc_attr_e( 'Comments navigation', 'retro-2-col' ); ?>">
					<?php
					paginate_comments_links(
						array(
							'prev_text' => __( '← Older', 'retro-2-col' ),
							'next_text' => __( 'Newer →', 'retro-2-col' ),
						)
					);
					?>
				</nav>
			<?php endif; ?>
		<?php endif; ?>

		<?php if ( ! comments_open() && $r2c_comment_count && post_type_supports( get_post_type(), 'comments' ) ) : ?>
			<p class="r2c-comment-awaiting"><?php esc_html_e( 'Comments are closed for this post.', 'retro-2-col' ); ?></p>
		<?php endif; ?>

		<?php
		$commenter = wp_get_current_commenter();
		$req       = get_option( 'require_name_email' );
		$aria_req  = $req ? ' required' : '';

		// Clear English syntax guide rendered right below "Post a Comment" (no-mathjax keeps examples literal)
		$r2c_comment_guide  = '<div class="r2c-comment-guide no-mathjax">';
		$r2c_comment_guide .= '<div class="r2c-comment-guide-head">SYNTAX GUIDE // MATH &amp; CODE FORMATTING</div>';
		$r2c_comment_guide .= '<ul class="r2c-comment-guide-list">';

		$r2c_comment_guide .= '<li class="r2c-comment-guide-item">';
		$r2c_comment_guide .= '<span class="r2c-comment-guide-label">Inline Math (LaTeX)</span>';
		$r2c_comment_guide .= '<code class="r2c-comment-guide-code">$E = mc^2$' . "\n" . ' or ' . "\n" . '\(E = mc^2\)</code>';
		$r2c_comment_guide .= '</li>';

		$r2c_comment_guide .= '<li class="r2c-comment-guide-item">';
		$r2c_comment_guide .= '<span class="r2c-comment-guide-label">Display Math (Block)</span>';
		$r2c_comment_guide .= '<code class="r2c-comment-guide-code">$$\int_0^\infty e^{-x^2}\,dx$$' . "\n" . ' or ' . "\n" . '\[...\]</code>';
		$r2c_comment_guide .= '</li>';

		$r2c_comment_guide .= '<li class="r2c-comment-guide-item">';
		$r2c_comment_guide .= '<span class="r2c-comment-guide-label">Inline Code</span>';
		$r2c_comment_guide .= '<code class="r2c-comment-guide-code">`inline code`' . "\n" . ' or ' . "\n" . '&lt;code&gt;code&lt;/code&gt;</code>';
		$r2c_comment_guide .= '</li>';

		$r2c_comment_guide .= '<li class="r2c-comment-guide-item">';
		$r2c_comment_guide .= '<span class="r2c-comment-guide-label">Code Block (Prism Highlight)</span>';
		$r2c_comment_guide .= '<code class="r2c-comment-guide-code">```python' . "\n" . 'print("hi")' . "\n" . '```</code>';
		$r2c_comment_guide .= '</li>';

		$r2c_comment_guide .= '</ul>';
		$r2c_comment_guide .= '<p class="r2c-comment-guide-note">HTML code blocks are also supported: <code>&lt;pre&gt;&lt;code class="language-python"&gt;...&lt;/code&gt;&lt;/pre&gt;</code> (replace <code>python</code> with <code>js</code>, <code>css</code>, <code>cpp</code>, <code>php</code>, <code>bash</code>, etc.).</p>';
		$r2c_comment_guide .= '</div>';

		comment_form(
			array(
				'title_reply'          => __( 'Post a Comment', 'retro-2-col' ),
				'title_reply_to'       => __( 'Reply to %s', 'retro-2-col' ),
				'title_reply_after'    => '</h3>' . $r2c_comment_guide,
				'cancel_reply_link'    => __( 'Cancel ✕', 'retro-2-col' ),
				'label_submit'         => __( 'Send Comment →', 'retro-2-col' ),
				'comment_notes_before' => '<p style="font-size:0.78rem;color:var(--r2c-ink-soft);margin-bottom:10px;">' . esc_html__( 'Your email address will not be published. Required fields are marked *', 'retro-2-col' ) . '</p>',
				'fields'               => array(
					'author' => '<div class="r2c-comment-form-grid"><p><label for="author">' . esc_html__( 'Name', 'retro-2-col' ) . ( $req ? ' *' : '' ) . '</label><input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '"' . $aria_req . ' /></p>',
					'email'  => '<p><label for="email">' . esc_html__( 'Email', 'retro-2-col' ) . ( $req ? ' *' : '' ) . '</label><input id="email" name="email" type="email" value="' . esc_attr( $commenter['comment_author_email'] ) . '"' . $aria_req . ' /></p>',
					'url'    => '<p><label for="url">' . esc_html__( 'Website', 'retro-2-col' ) . '</label><input id="url" name="url" type="url" value="' . esc_attr( $commenter['comment_author_url'] ) . '" /></p></div>',
				),
				'comment_field'        => '<p><label for="comment">' . esc_html__( 'Message *', 'retro-2-col' ) . '</label><textarea id="comment" name="comment" rows="5" required></textarea></p>',
			)
		);
		?>
	</div>
</section>
