<?php
/**
 * Template Name: No sidebar
 * Template Post Type: page
 *
 * A normal page with its title, without the sidebar.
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
