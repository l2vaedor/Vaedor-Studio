<?php
/**
 * Page content template part.
 *
 * The front page and the Landing template have no visible title: the first block
 * (usually a hero) is the heading.
 * Content is not wrapped in .shell, so .alignfull blocks can span the whole viewport.
 *
 * @package Vaedor_Base
 */

$vaedor_is_front   = is_front_page();
$vaedor_is_landing = is_page_template( 'page-templates/landing.php' );
$vaedor_classes    = 'entry entry--page' . ( $vaedor_is_front ? ' entry--front' : '' ) . ( $vaedor_is_landing ? ' entry--landing' : '' );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( $vaedor_classes ); ?>>
	<?php if ( ! $vaedor_is_front && ! $vaedor_is_landing ) : ?>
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
