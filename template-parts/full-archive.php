<?php
/**
 * Full Archive Content Template (All Posts by Year + All Categories + All Tags)
 *
 * @package Retro_Rounders
 */

$all_posts = get_posts(
	array(
		'post_type'        => 'post',
		'post_status'      => 'publish',
		'posts_per_page'   => -1,
		'orderby'          => 'date',
		'order'            => 'DESC',
		'suppress_filters' => false,
	)
);

$posts_by_year = array();
foreach ( $all_posts as $p ) {
	$yr                     = get_the_date( 'Y', $p );
	$posts_by_year[ $yr ][] = $p;
}

$total_posts    = count( $all_posts );
$all_categories = get_categories(
	array(
		'orderby'    => 'count',
		'order'      => 'DESC',
		'hide_empty' => true,
	)
);
$all_tags       = get_tags(
	array(
		'orderby'    => 'count',
		'order'      => 'DESC',
		'hide_empty' => true,
	)
);
$comment_stats  = wp_count_comments();
$total_comments = isset( $comment_stats->approved ) ? (int) $comment_stats->approved : 0;
?>
<article class="rr-post rr-full-archive">
	<div class="rr-post-topbar">
		<div class="rr-post-topbar-left">
			<span>ARCHIVE // COMPLETE INDEX</span>
		</div>
		<div class="rr-post-topbar-right">
			<span>
				<?php
				printf(
					/* translators: %d: total published posts */
					esc_html( _n( '%d Post', '%d Posts', $total_posts, 'retro-rounders' ) ),
					$total_posts
				);
				?>
			</span>
		</div>
	</div>

	<div class="rr-post-body">
		<header class="rr-post-header">
			<h1 class="rr-post-title"><?php esc_html_e( 'Full Archive', 'retro-rounders' ); ?></h1>
			<p class="rr-archive-intro">
				<?php esc_html_e( 'Complete chronological index of all published entries, categories, and tags.', 'retro-rounders' ); ?>
			</p>
		</header>

		<!-- Archive Overview Metrics -->
		<div class="rr-archive-stats">
			<div class="rr-stat-pill rr-stat-pill--lime">
				<strong><?php echo esc_html( $total_posts ); ?></strong>
				<span><?php esc_html_e( 'Posts', 'retro-rounders' ); ?></span>
			</div>
			<div class="rr-stat-pill rr-stat-pill--pink">
				<strong><?php echo esc_html( count( $all_categories ) ); ?></strong>
				<span><?php esc_html_e( 'Categories', 'retro-rounders' ); ?></span>
			</div>
			<div class="rr-stat-pill rr-stat-pill--apricot">
				<strong><?php echo esc_html( count( $all_tags ) ); ?></strong>
				<span><?php esc_html_e( 'Tags', 'retro-rounders' ); ?></span>
			</div>
			<div class="rr-stat-pill rr-stat-pill--lavender">
				<strong><?php echo esc_html( $total_comments ); ?></strong>
				<span><?php esc_html_e( 'Comments', 'retro-rounders' ); ?></span>
			</div>
		</div>

		<?php if ( ! empty( $posts_by_year ) ) : ?>
			<!-- Quick Year Jump Bar -->
			<nav class="rr-year-jump" aria-label="<?php esc_attr_e( 'Jump to year', 'retro-rounders' ); ?>">
				<span class="rr-year-jump-label"><?php esc_html_e( 'YEARS:', 'retro-rounders' ); ?></span>
				<?php foreach ( $posts_by_year as $yr => $yr_posts ) : ?>
					<a class="rr-year-pill" href="#archive-year-<?php echo esc_attr( $yr ); ?>">
						<?php echo esc_html( $yr ); ?> <small>(<?php echo esc_html( count( $yr_posts ) ); ?>)</small>
					</a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<!-- Complete Categories Directory -->
		<?php if ( ! empty( $all_categories ) ) : ?>
			<section class="rr-archive-section">
				<h2 class="rr-archive-section-title"><?php esc_html_e( 'All Categories', 'retro-rounders' ); ?></h2>
				<div class="rr-archive-chip-wrap">
					<?php foreach ( $all_categories as $cat ) : ?>
						<a class="rr-archive-chip" href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>">
							<?php echo esc_html( $cat->name ); ?>
							<span class="rr-archive-chip-count"><?php echo esc_html( $cat->count ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<!-- Complete Tags Directory -->
		<?php if ( ! empty( $all_tags ) ) : ?>
			<section class="rr-archive-section">
				<h2 class="rr-archive-section-title"><?php esc_html_e( 'All Tags', 'retro-rounders' ); ?></h2>
				<div class="rr-tags-list">
					<?php foreach ( $all_tags as $tg ) : ?>
						<a href="<?php echo esc_url( get_tag_link( $tg->term_id ) ); ?>">
							#<?php echo esc_html( $tg->name ); ?> (<?php echo esc_html( $tg->count ); ?>)
						</a>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<!-- Complete Chronological Post List Grouped by Year -->
		<section class="rr-archive-section">
			<h2 class="rr-archive-section-title"><?php esc_html_e( 'All Posts by Year', 'retro-rounders' ); ?></h2>

			<?php if ( ! empty( $posts_by_year ) ) : ?>
				<?php foreach ( $posts_by_year as $yr => $yr_posts ) : ?>
					<div class="rr-archive-year-group" id="archive-year-<?php echo esc_attr( $yr ); ?>">
						<h3 class="rr-archive-year-heading">
							<span><?php echo esc_html( $yr ); ?></span>
							<span class="rr-archive-year-count">
								<?php
								printf(
									/* translators: %d: post count in year */
									esc_html( _n( '%d entry', '%d entries', count( $yr_posts ), 'retro-rounders' ) ),
									count( $yr_posts )
								);
								?>
							</span>
						</h3>
						<ul class="rr-archive-post-list">
							<?php foreach ( $yr_posts as $p ) : ?>
								<?php
								$cats      = get_the_category( $p->ID );
								$first_cat = ! empty( $cats ) ? $cats[0] : null;
								$c_num     = get_comments_number( $p->ID );
								?>
								<li class="rr-archive-post-row">
									<time class="rr-archive-post-date" datetime="<?php echo esc_attr( get_the_date( 'c', $p ) ); ?>">
										<?php echo esc_html( get_the_date( 'M d', $p ) ); ?>
									</time>
									<a class="rr-archive-post-link" href="<?php echo esc_url( get_permalink( $p->ID ) ); ?>">
										<?php echo esc_html( get_the_title( $p->ID ) ); ?>
									</a>
									<span class="rr-archive-post-meta">
										<?php if ( $first_cat ) : ?>
											<a class="rr-archive-post-cat" href="<?php echo esc_url( get_category_link( $first_cat->term_id ) ); ?>">
												<?php echo esc_html( $first_cat->name ); ?>
											</a>
										<?php endif; ?>
										<?php if ( $c_num > 0 ) : ?>
											<span class="rr-archive-post-comments">[<?php echo esc_html( $c_num ); ?>]</span>
										<?php endif; ?>
									</span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
			<?php else : ?>
				<p><?php esc_html_e( 'No published posts yet.', 'retro-rounders' ); ?></p>
			<?php endif; ?>
		</section>
	</div>
</article>
