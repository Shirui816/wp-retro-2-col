<?php
/**
 * Post Card Template (Rounders Date Ribbon + Meta + Tags)
 *
 * @package Retro_Rounders
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'rr-post' ); ?>>
	<div class="rr-post-topbar">
		<div class="rr-post-topbar-left">
			<?php if ( is_sticky() && is_home() && ! is_paged() ) : ?>
				<span class="rr-sticky-tag"><?php esc_html_e( 'PINNED', 'retro-rounders' ); ?></span>
			<?php endif; ?>
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
				<?php echo esc_html( get_the_date() ); ?>
			</time>
		</div>
		<div class="rr-post-topbar-right">
			<?php
			if ( ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
				comments_popup_link(
					__( '0 Comments', 'retro-rounders' ),
					__( '1 Comment', 'retro-rounders' ),
					__( '% Comments', 'retro-rounders' )
				);
			}
			?>
		</div>
	</div>

	<div class="rr-post-body">
		<header class="rr-post-header">
			<?php if ( is_singular() ) : ?>
				<h1 class="rr-post-title"><?php the_title(); ?></h1>
			<?php else : ?>
				<h2 class="rr-post-title">
					<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
				</h2>
			<?php endif; ?>

			<div class="rr-post-meta">
				<span><?php esc_html_e( 'By', 'retro-rounders' ); ?> <?php the_author_posts_link(); ?></span>
				<?php if ( has_category() ) : ?>
					<span>· <?php esc_html_e( 'In', 'retro-rounders' ); ?> <?php the_category( ', ' ); ?></span>
				<?php endif; ?>
				<?php edit_post_link( __( 'Edit', 'retro-rounders' ), '<span>· ', '</span>' ); ?>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="rr-post-thumb">
				<?php if ( is_singular() ) : ?>
					<?php the_post_thumbnail( 'large' ); ?>
				<?php else : ?>
					<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large' ); ?></a>
				<?php endif; ?>
			</figure>
		<?php endif; ?>

		<div class="rr-entry-content">
			<?php
			if ( is_singular() ) {
				the_content();
				wp_link_pages(
					array(
						'before' => '<div class="rr-pagination" style="margin-top:14px;">' . esc_html__( 'Pages:', 'retro-rounders' ),
						'after'  => '</div>',
					)
				);
			} else {
				if ( has_excerpt() || strpos( get_the_content(), '<!--more-->' ) !== false ) {
					the_content( __( 'Continue Reading →', 'retro-rounders' ) );
				} else {
					the_excerpt();
				}
			}
			?>
		</div>
	</div>

	<footer class="rr-post-footer">
		<div class="rr-tags-list">
			<?php
			$tags = get_the_tag_list( '', '' );
			if ( $tags ) {
				echo wp_kses_post( $tags );
			} else {
				echo '<span style="font-family:var(--rr-font-mono);font-size:0.72rem;color:var(--rr-ink-soft);">#' . esc_html__( 'untagged', 'retro-rounders' ) . '</span>';
			}
			?>
		</div>

		<?php if ( ! is_singular() ) : ?>
			<a class="rr-read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'READ →', 'retro-rounders' ); ?></a>
		<?php endif; ?>
	</footer>
</article>
