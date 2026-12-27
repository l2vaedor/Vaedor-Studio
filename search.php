<?php
/**
 * Search results template.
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
					<h1 class="section__title">
						<?php
						printf(
							/* translators: %s: search query. */
							esc_html__( 'Search results for: %s', 'vaedor-theme' ),
							esc_html( get_search_query() )
						);
						?>
					</h1>
					<?php get_search_form(); ?>
				</div>

				<?php get_template_part( 'template-parts/content/post-list' ); ?>
			</div>
		</section>
	</div>
</main>
<?php
get_footer();
