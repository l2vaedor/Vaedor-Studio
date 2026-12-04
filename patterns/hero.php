<?php
/**
 * Title: Vaedor Base / Hero
 * Slug: vaedor-theme/hero
 * Categories: vaedor-base
 * Viewport Width: 1440
 * Description: Eyebrow, title, text, two buttons and a device mockup.
 *
 * @package Vaedor_Base
 */

$vaedor_image = esc_url( get_theme_file_uri( '/assets/images/section-placeholder.svg' ) );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"section section--hero"} -->
<section class="wp-block-group alignfull section section--hero"><!-- wp:columns {"verticalAlignment":"center","className":"section__grid"} -->
<div class="wp-block-columns are-vertically-aligned-center section__grid"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"section__eyebrow"} -->
<p class="section__eyebrow"><?php esc_html_e( 'Websites for business', 'vaedor-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"section__title section__title--hero"} -->
<h1 class="wp-block-heading section__title section__title--hero"><?php esc_html_e( 'Websites with character and purpose.', 'vaedor-theme' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"section__description"} -->
<p class="section__description"><?php esc_html_e( 'We build websites that look great, work flawlessly and help businesses grow.', 'vaedor-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"section__actions"} -->
<div class="wp-block-buttons section__actions"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Discuss a project →', 'vaedor-theme' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'See the projects', 'vaedor-theme' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"section__mockup"} -->
<figure class="wp-block-image size-large section__mockup"><img src="<?php echo $vaedor_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>" alt="<?php esc_attr_e( 'Business website demo on a laptop and a phone', 'vaedor-theme' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
