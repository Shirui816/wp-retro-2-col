<?php
/**
 * Full Archive Content Template (All Posts by Year + All Categories + All Tags)
 *
 * @package Retro_2_Col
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
<article class="r2c-post r2c-full-archive">
	<div class="r2c-post-topbar">
		<div class="r2c-post-topbar-left">
			<span>ARCHIVE // COMPLETE INDEX</span>
		</div>
		<div class="r2c-post-topbar-right">
			<span>
				<?php
				printf(
					/* translators: %d: total published posts */
					esc_html( _n( '%d Post', '%d Posts', $total_posts, 'retro-2-col' ) ),
					$total_posts
				);
				?>
			</span>
		</div>
	</div>

	<div class="r2c-post-body">
		<header class="r2c-post-header">
			<h1 class="r2c-post-title"><?php esc_html_e( 'Full Archive', 'retro-2-col' ); ?></h1>
			<p class="r2c-archive-intro">
				<?php esc_html_e( 'Complete chronological index of all published entries, categories, and tags.', 'retro-2-col' ); ?>
			</p>
		</header>

		<!-- Archive Overview Metrics -->
		<div class="r2c-archive-stats">
			<div class="r2c-stat-pill r2c-stat-pill--lime">
				<strong><?php echo esc_html( $total_posts ); ?></strong>
				<span><?php esc_html_e( 'Posts', 'retro-2-col' ); ?></span>
			</div>
			<div class="r2c-stat-pill r2c-stat-pill--pink">
				<strong><?php echo esc_html( count( $all_categories ) ); ?></strong>
				<span><?php esc_html_e( 'Categories', 'retro-2-col' ); ?></span>
			</div>
			<div class="r2c-stat-pill r2c-stat-pill--apricot">
				<strong><?php echo esc_html( count( $all_tags ) ); ?></strong>
				<span><?php esc_html_e( 'Tags', 'retro-2-col' ); ?></span>
			</div>
			<div class="r2c-stat-pill r2c-stat-pill--lavender">
				<strong><?php echo esc_html( $total_comments ); ?></strong>
				<span><?php esc_html_e( 'Comments', 'retro-2-col' ); ?></span>
			</div>
		</div>

		<?php if ( ! empty( $posts_by_year ) ) : ?>
			<!-- Quick Year Jump Bar -->
			<nav class="r2c-year-jump" aria-label="<?php esc_attr_e( 'Jump to year', 'retro-2-col' ); ?>">
				<span class="r2c-year-jump-label"><?php esc_html_e( 'YEARS:', 'retro-2-col' ); ?></span>
				<?php foreach ( $posts_by_year as $yr => $yr_posts ) : ?>
					<a class="r2c-year-pill" href="#archive-year-<?php echo esc_attr( $yr ); ?>">
						<?php echo esc_html( $yr ); ?> <small>(<?php echo esc_html( count( $yr_posts ) ); ?>)</small>
					</a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<!-- Complete Categories Directory -->
		<?php if ( ! empty( $all_categories ) ) : ?>
			<section class="r2c-archive-section">
				<h2 class="r2c-archive-section-title"><?php esc_html_e( 'All Categories', 'retro-2-col' ); ?></h2>
				<div class="r2c-archive-chip-wrap">
					<?php foreach ( $all_categories as $cat ) : ?>
						<a class="r2c-archive-chip" href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>">
							<?php echo esc_html( $cat->name ); ?>
							<span class="r2c-archive-chip-count"><?php echo esc_html( $cat->count ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<!-- Complete Tags Directory -->
		<?php if ( ! empty( $all_tags ) ) : ?>
			<section class="r2c-archive-section">
				<h2 class="r2c-archive-section-title"><?php esc_html_e( 'All Tags', 'retro-2-col' ); ?></h2>
				<div class="r2c-tags-list">
					<?php foreach ( $all_tags as $tg ) : ?>
						<a href="<?php echo esc_url( get_tag_link( $tg->term_id ) ); ?>">
							#<?php echo esc_html( $tg->name ); ?> (<?php echo esc_html( $tg->count ); ?>)
						</a>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<!-- Complete Chronological Post List Grouped by Year -->
		<section class="r2c-archive-section">
			<h2 class="r2c-archive-section-title"><?php esc_html_e( 'All Posts by Year', 'retro-2-col' ); ?></h2>

			<?php if ( ! empty( $posts_by_year ) ) : ?>
				<?php foreach ( $posts_by_year as $yr => $yr_posts ) : ?>
					<div class="r2c-archive-year-group" id="archive-year-<?php echo esc_attr( $yr ); ?>">
						<h3 class="r2c-archive-year-heading">
							<span><?php echo esc_html( $yr ); ?></span>
							<span class="r2c-archive-year-count">
								<?php
								printf(
									/* translators: %d: post count in year */
									esc_html( _n( '%d entry', '%d entries', count( $yr_posts ), 'retro-2-col' ) ),
									count( $yr_posts )
								);
								?>
							</span>
						</h3>
						<ul class="r2c-archive-post-list">
							<?php foreach ( $yr_posts as $p ) : ?>
								<?php
								$cats      = get_the_category( $p->ID );
								$first_cat = ! empty( $cats ) ? $cats[0] : null;
								$c_num     = get_comments_number( $p->ID );
								?>
								<li class="r2c-archive-post-row">
									<time class="r2c-archive-post-date" datetime="<?php echo esc_attr( get_the_date( 'c', $p ) ); ?>">
										<?php echo esc_html( get_the_date( 'M d', $p ) ); ?>
									</time>
									<a class="r2c-archive-post-link" href="<?php echo esc_url( get_permalink( $p->ID ) ); ?>">
										<?php echo esc_html( get_the_title( $p->ID ) ); ?>
									</a>
									<span class="r2c-archive-post-meta">
										<?php if ( $first_cat ) : ?>
											<a class="r2c-archive-post-cat" href="<?php echo esc_url( get_category_link( $first_cat->term_id ) ); ?>">
												<?php echo esc_html( $first_cat->name ); ?>
											</a>
										<?php endif; ?>
										<?php if ( $c_num > 0 ) : ?>
											<span class="r2c-archive-post-comments">[<?php echo esc_html( $c_num ); ?>]</span>
										<?php endif; ?>
									</span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
			<?php else : ?>
				<p><?php esc_html_e( 'No published posts yet.', 'retro-2-col' ); ?></p>
			<?php endif; ?>
		</section>
	</div>
</article>
