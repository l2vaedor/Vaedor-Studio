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
					<h1 class="section__title"><?php echo esc_html( get_option( 'page_for_posts' ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : __( 'Latest posts', 'vaedor-theme' ) ); ?></h1>
				</div>
				<div class="section__body">
					<?php if ( have_posts() ) : ?>
						<div class="card-grid product-grid" style="<?php echo esc_attr( vaedor_post_grid_style() ); ?>">
							<?php while ( have_posts() ) : the_post(); ?>
								<?php get_template_part( 'template-parts/components/post-card' ); ?>
							<?php endwhile; ?>
						</div>
						<?php vaedor_posts_pagination(); ?>
					<?php else : ?>
						<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
					<?php endif; ?>
				</div>
			</div>
		</section>
	</div>
</main>
<?php get_footer(); ?>
