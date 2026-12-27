<?php
/**
 * Archive template.
 *
 * @package Vaedor_Base
 */

get_header();
?>
<main id="main-content" tabindex="-1" class="main">
	<div class="content">
		<section class="section">
			<div class="shell">
				<div class="section__head">
					<?php vaedor_breadcrumbs(); ?>
					<?php the_archive_title( '<h1 class="section__title">', '</h1>' ); ?>
					<?php the_archive_description( '<div class="section__description">', '</div>' ); ?>
				</div>

				<?php get_template_part( 'template-parts/content/post-list' ); ?>
			</div>
		</section>
	</div>
</main>
<?php
get_footer();
