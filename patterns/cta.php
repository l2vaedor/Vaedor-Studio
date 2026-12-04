<?php
/**
 * Title: Vaedor Base / CTA
 * Slug: vaedor-theme/cta
 * Categories: vaedor-base
 * Viewport Width: 1440
 * Description: Dark band with eyebrow, title and one button.
 *
 * @package Vaedor_Base
 */

?>
<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"background-color-contrast","textColor":"text-color-contrast","className":"section section--cta"} -->
<section class="wp-block-group alignfull section section--cta has-text-color has-background has-text-color-contrast-color has-background-color-contrast-background-color"><!-- wp:group {"className":"section__cta-inner"} -->
<div class="wp-block-group section__cta-inner"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"section__eyebrow"} -->
<p class="section__eyebrow"><?php esc_html_e( 'Ready?', 'vaedor-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"section__title"} -->
<h2 class="wp-block-heading section__title"><?php esc_html_e( 'Let’s build your website.', 'vaedor-theme' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Discuss a project →', 'vaedor-theme' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
