<?php
/**
 * Template Name: Full Archive
 * Description: Displays the complete chronological archive of all posts, categories, and tags.
 *
 * @package Retro_2_Col
 */

get_header();
?>
<main id="main-content" class="r2c-main">
	<?php get_template_part( 'template-parts/full-archive' ); ?>
</main>

<?php
get_sidebar();
get_footer();
