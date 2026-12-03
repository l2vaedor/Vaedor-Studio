<?php
/**
 * Title: Vaedor Base / Media
 * Slug: vaedor-theme/media
 * Categories: vaedor-base
 * Viewport Width: 1440
 * Description: Image with heading, text and a key figure. Matches VAEDOR BASE / 02.
 */
$vaedor_image = esc_url( get_theme_file_uri( '/assets/images/section-placeholder.svg' ) );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"section section--media"} -->
<section class="wp-block-group alignfull section section--media"><!-- wp:columns {"verticalAlignment":"center","className":"section__grid"} -->
<div class="wp-block-columns are-vertically-aligned-center section__grid"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"section__photo"} -->
<figure class="wp-block-image size-large section__photo"><img src="<?php echo $vaedor_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>" alt="Работно място с лаптоп и бележник" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"section__eyebrow"} -->
<p class="section__eyebrow">Заедно по-добри резултати</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"section__title"} -->
<h2 class="wp-block-heading section__title">Работим директно заедно.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"section__description"} -->
<p class="section__description">Вярваме в откритата комуникация и партньорството. Работим директно с теб – от първата идея до финалния резултат.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"section__stat"} -->
<div class="wp-block-group section__stat"><!-- wp:paragraph {"className":"section__stat-value"} -->
<p class="section__stat-value">10+</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"section__stat-label"} -->
<p class="section__stat-label">години опит<br>с уеб проекти</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
