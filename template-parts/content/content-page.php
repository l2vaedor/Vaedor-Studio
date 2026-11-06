<?php
/**
 * Page content template part.
 *
 * The front page has no visible title: its first block (usually a hero) is the heading.
 * Content is not wrapped in .shell, so .alignfull blocks can span the whole viewport.
 *
 * @package Vaedor_Base
 */

$vaedor_is_front = is_front_page();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( $vaedor_is_front ? 'entry entry--page entry--front' : 'entry entry--page' ); ?>>
	<?php if ( ! $vaedor_is_front ) : ?>
		<header class="entry__header">
			<?php the_title( '<h1 class="entry__title">', '</h1>' ); ?>
		</header>
	<?php endif; ?>

	<div class="entry__content">
		<?php
		the_content();

		wp_link_pages(
			array(
				'before' => '<nav class="pagination pagination--pages" aria-label="' . esc_attr__( 'Page', 'vaedor-theme' ) . '">',
				'after'  => '</nav>',
			)
		);
		?>
	</div>
</article>
