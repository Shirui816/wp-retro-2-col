<?php
/**
 * Rounders-Style Comments Template (with MathJax & Prism Syntax Guide)
 *
 * @package Retro_Rounders
 */

if ( post_password_required() ) {
	return;
}

$rr_comment_count = get_comments_number();
?>
<section id="comments" class="rr-comments-area">
	<div class="rr-comments-header">
		<h2 class="rr-comments-title"><?php esc_html_e( 'Comments', 'retro-rounders' ); ?></h2>
		<span class="rr-comments-count-pill">
			<?php
			printf(
				/* translators: %d: comment count */
				esc_html( _n( '%d Message', '%d Messages', (int) $rr_comment_count, 'retro-rounders' ) ),
				(int) $rr_comment_count
			);
			?>
		</span>
	</div>

	<div class="rr-comments-inner">
		<?php if ( have_comments() ) : ?>
			<ol class="rr-comment-list">
				<?php
				wp_list_comments(
					array(
						'style'      => 'ol',
						'type'       => 'comment',
						'short_ping' => true,
						'callback'   => 'retro_rounders_comment_callback',
					)
				);
				?>
			</ol>

			<?php
			// Separate Pingbacks / Trackbacks section (classic Rounders & WP blog feature)
			$pings = get_comments(
				array(
					'post_id'  => get_the_ID(),
					'status'   => 'approve',
					'type__in' => array( 'pingback', 'trackback' ),
				)
			);
			if ( ! empty( $pings ) ) :
				?>
				<div class="rr-pingbacks">
					<h3 class="rr-pingbacks-title">
						<?php
						printf(
							/* translators: %d: pingback count */
							esc_html__( 'Pingbacks & Trackbacks (%d)', 'retro-rounders' ),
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
				<nav class="rr-pagination" style="margin:14px 0;" aria-label="<?php esc_attr_e( 'Comments navigation', 'retro-rounders' ); ?>">
					<?php
					paginate_comments_links(
						array(
							'prev_text' => __( '← Older', 'retro-rounders' ),
							'next_text' => __( 'Newer →', 'retro-rounders' ),
						)
					);
					?>
				</nav>
			<?php endif; ?>
		<?php endif; ?>

		<?php if ( ! comments_open() && $rr_comment_count && post_type_supports( get_post_type(), 'comments' ) ) : ?>
			<p class="rr-comment-awaiting"><?php esc_html_e( 'Comments are closed for this post.', 'retro-rounders' ); ?></p>
		<?php endif; ?>

		<?php
		$commenter = wp_get_current_commenter();
		$req       = get_option( 'require_name_email' );
		$aria_req  = $req ? ' required' : '';

		// Clear English syntax guide rendered right below "Post a Comment" (no-mathjax keeps examples literal)
		$rr_comment_guide  = '<div class="rr-comment-guide no-mathjax">';
		$rr_comment_guide .= '<div class="rr-comment-guide-head">SYNTAX GUIDE // MATH &amp; CODE FORMATTING</div>';
		$rr_comment_guide .= '<ul class="rr-comment-guide-list">';

		$rr_comment_guide .= '<li class="rr-comment-guide-item">';
		$rr_comment_guide .= '<span class="rr-comment-guide-label">Inline Math (LaTeX)</span>';
		$rr_comment_guide .= '<code class="rr-comment-guide-code">$E = mc^2$' . "\n" . ' or ' . "\n" . '\(E = mc^2\)</code>';
		$rr_comment_guide .= '</li>';

		$rr_comment_guide .= '<li class="rr-comment-guide-item">';
		$rr_comment_guide .= '<span class="rr-comment-guide-label">Display Math (Block)</span>';
		$rr_comment_guide .= '<code class="rr-comment-guide-code">$$\int_0^\infty e^{-x^2}\,dx$$' . "\n" . ' or ' . "\n" . '\[...\]</code>';
		$rr_comment_guide .= '</li>';

		$rr_comment_guide .= '<li class="rr-comment-guide-item">';
		$rr_comment_guide .= '<span class="rr-comment-guide-label">Inline Code</span>';
		$rr_comment_guide .= '<code class="rr-comment-guide-code">`inline code`' . "\n" . ' or ' . "\n" . '&lt;code&gt;code&lt;/code&gt;</code>';
		$rr_comment_guide .= '</li>';

		$rr_comment_guide .= '<li class="rr-comment-guide-item">';
		$rr_comment_guide .= '<span class="rr-comment-guide-label">Code Block (Prism Highlight)</span>';
		$rr_comment_guide .= '<code class="rr-comment-guide-code">```python' . "\n" . 'print("hi")' . "\n" . '```</code>';
		$rr_comment_guide .= '</li>';

		$rr_comment_guide .= '</ul>';
		$rr_comment_guide .= '<p class="rr-comment-guide-note">HTML code blocks are also supported: <code>&lt;pre&gt;&lt;code class="language-python"&gt;...&lt;/code&gt;&lt;/pre&gt;</code> (replace <code>python</code> with <code>js</code>, <code>css</code>, <code>cpp</code>, <code>php</code>, <code>bash</code>, etc.).</p>';
		$rr_comment_guide .= '</div>';

		comment_form(
			array(
				'title_reply'          => __( 'Post a Comment', 'retro-rounders' ),
				'title_reply_to'       => __( 'Reply to %s', 'retro-rounders' ),
				'title_reply_after'    => '</h3>' . $rr_comment_guide,
				'cancel_reply_link'    => __( 'Cancel ✕', 'retro-rounders' ),
				'label_submit'         => __( 'Send Comment →', 'retro-rounders' ),
				'comment_notes_before' => '<p style="font-size:0.78rem;color:var(--rr-ink-soft);margin-bottom:10px;">' . esc_html__( 'Your email address will not be published. Required fields are marked *', 'retro-rounders' ) . '</p>',
				'fields'               => array(
					'author' => '<div class="rr-comment-form-grid"><p><label for="author">' . esc_html__( 'Name', 'retro-rounders' ) . ( $req ? ' *' : '' ) . '</label><input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '"' . $aria_req . ' /></p>',
					'email'  => '<p><label for="email">' . esc_html__( 'Email', 'retro-rounders' ) . ( $req ? ' *' : '' ) . '</label><input id="email" name="email" type="email" value="' . esc_attr( $commenter['comment_author_email'] ) . '"' . $aria_req . ' /></p>',
					'url'    => '<p><label for="url">' . esc_html__( 'Website', 'retro-rounders' ) . '</label><input id="url" name="url" type="url" value="' . esc_attr( $commenter['comment_author_url'] ) . '" /></p></div>',
				),
				'comment_field'        => '<p><label for="comment">' . esc_html__( 'Message *', 'retro-rounders' ) . '</label><textarea id="comment" name="comment" rows="5" required></textarea></p>',
			)
		);
		?>
	</div>
</section>
