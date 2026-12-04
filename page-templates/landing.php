<?php
/**
 * Template Name: Landing (no title)
 * Template Post Type: page
 *
 * For landing pages other than the front page: no page title, no sidebar, no comments.
 * The first block (usually a hero) is the heading; .alignfull blocks span the viewport.
 *
 * @package Vaedor_Base
 */

get_header();
?>
<main id="main-content" tabindex="-1" class="main">
	<div class="content">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content/content', 'page' );
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
