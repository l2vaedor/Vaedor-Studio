<?php
/**
 * Page content template part.
 *
 * The front page and the Landing template have no visible title: the first block
 * (usually a hero) is the heading. Without an H1 there, a visually hidden one is printed.
 * Content is not wrapped in .shell, so .alignfull blocks can span the whole viewport.
 *
 * @package Vaedor_Base
 */

$vaedor_is_front   = is_front_page();
$vaedor_is_landing = is_page_template( 'page-templates/landing.php' );
$vaedor_classes    = 'entry entry--page' . ( $vaedor_is_front ? ' entry--front' : '' ) . ( $vaedor_is_landing ? ' entry--landing' : '' );
$vaedor_has_title  = ! $vaedor_is_front && ! $vaedor_is_landing;
$vaedor_content    = vaedor_get_content( $vaedor_has_title );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( $vaedor_classes ); ?>>
	<?php if ( $vaedor_has_title ) : ?>
		<header class="entry__header">
			<?php vaedor_breadcrumbs(); ?>
			<?php the_title( '<h1 class="entry__title">', '</h1>' ); ?>
		</header>
	<?php else : ?>
		<?php vaedor_hidden_title( $vaedor_content ); ?>
	<?php endif; ?>

	<div class="entry__content">
		<?php
		echo $vaedor_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- output of the_content().

		wp_link_pages(
			array(
				'before' => '<nav class="pagination pagination--pages" aria-label="' . esc_attr__( 'Page', 'vaedor-theme' ) . '">',
				'after'  => '</nav>',
			)
		);
		?>
	</div>
</article>
