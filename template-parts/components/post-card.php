<?php
/**
 * Post card template part.
 *
 * @package Vaedor_Base
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card card--post' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php
			the_post_thumbnail(
				'medium_large',
				array(
					'class' => 'card__image',
					'sizes' => vaedor_post_grid_sizes(),
				)
			);
			?>
		</a>
	<?php endif; ?>

	<div class="card__body">
		<div class="card__meta">
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		</div>

		<h2 class="card__title">
			<a class="card__link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<div class="card__content">
			<?php the_excerpt(); ?>
		</div>

		<div class="card__actions">
			<a class="btn btn--text" href="<?php the_permalink(); ?>">
				<span class="btn__label"><?php esc_html_e( 'Read more', 'vaedor-theme' ); ?><span class="screen-reader-text">: <?php the_title(); ?></span></span>
			</a>
		</div>
	</div>
</article>
