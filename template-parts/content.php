<?php
/**
 * Post Card Template (Date Ribbon + Meta + Tags)
 *
 * @package Retro_2_Col
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'r2c-post' ); ?>>
	<div class="r2c-post-topbar">
		<div class="r2c-post-topbar-left">
			<?php if ( is_sticky() && is_home() && ! is_paged() ) : ?>
				<span class="r2c-sticky-tag"><?php esc_html_e( 'PINNED', 'retro-2-col' ); ?></span>
			<?php endif; ?>
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
				<?php echo esc_html( get_the_date() ); ?>
			</time>
		</div>
		<div class="r2c-post-topbar-right">
			<?php
			if ( ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
				comments_popup_link(
					__( '0 Comments', 'retro-2-col' ),
					__( '1 Comment', 'retro-2-col' ),
					__( '% Comments', 'retro-2-col' )
				);
			}
			?>
		</div>
	</div>

	<div class="r2c-post-body">
		<header class="r2c-post-header">
			<?php if ( is_singular() ) : ?>
				<h1 class="r2c-post-title"><?php the_title(); ?></h1>
			<?php else : ?>
				<h2 class="r2c-post-title">
					<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
				</h2>
			<?php endif; ?>

			<div class="r2c-post-meta">
				<span><?php esc_html_e( 'By', 'retro-2-col' ); ?> <?php the_author_posts_link(); ?></span>
				<?php if ( has_category() ) : ?>
					<span>· <?php esc_html_e( 'In', 'retro-2-col' ); ?> <?php the_category( ', ' ); ?></span>
				<?php endif; ?>
				<?php edit_post_link( __( 'Edit', 'retro-2-col' ), '<span>· ', '</span>' ); ?>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="r2c-post-thumb">
				<?php if ( is_singular() ) : ?>
					<?php the_post_thumbnail( 'large' ); ?>
				<?php else : ?>
					<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large' ); ?></a>
				<?php endif; ?>
			</figure>
		<?php endif; ?>

		<div class="r2c-entry-content">
			<?php
			if ( is_singular() ) {
				the_content();
				wp_link_pages(
					array(
						'before' => '<div class="r2c-pagination" style="margin-top:14px;">' . esc_html__( 'Pages:', 'retro-2-col' ),
						'after'  => '</div>',
					)
				);
			} else {
				// Render full HTML up to <!--more--> (if inserted), or the full post otherwise.
				// Never fall back to the_excerpt(), which strips HTML tags (breaking blockquotes & <code>$$</code>).
				the_content( '' );
			}
			?>
		</div>
	</div>

	<footer class="r2c-post-footer">
		<div class="r2c-tags-list">
			<?php
			$tags = get_the_tag_list( '', '' );
			if ( $tags ) {
				echo wp_kses_post( $tags );
			} else {
				echo '<span style="font-family:var(--r2c-font-mono);font-size:0.72rem;color:var(--r2c-ink-soft);">#' . esc_html__( 'untagged', 'retro-2-col' ) . '</span>';
			}
			?>
		</div>

		<?php if ( ! is_singular() ) : ?>
			<a class="r2c-read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'READ →', 'retro-2-col' ); ?></a>
		<?php endif; ?>
	</footer>
</article>
