<?php
/**
 * Posts index.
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
					<h1 class="section__title"><?php echo esc_html( get_option( 'page_for_posts' ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : __( 'Latest posts', 'vaedor-theme' ) ); ?></h1>
				</div>
				<?php get_template_part( 'template-parts/content/post-list' ); ?>
			</div>
		</section>
	</div>
</main>
<?php get_footer(); ?>
