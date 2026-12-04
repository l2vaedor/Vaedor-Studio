<?php
/**
 * Post list body: cards in the product grid, pagination, or "Nothing found".
 * Shared by home.php, archive.php and search.php; each template prints its own head.
 *
 * @package Vaedor_Base
 */

?>
<div class="section__body">
	<?php if ( have_posts() ) : ?>
		<div class="card-grid product-grid" style="<?php echo esc_attr( vaedor_post_grid_style() ); ?>">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/components/post-card' );
			endwhile;
			?>
		</div>

		<?php vaedor_posts_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
	<?php endif; ?>
</div>
