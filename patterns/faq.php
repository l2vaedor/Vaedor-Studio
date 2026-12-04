<?php
/**
 * Title: Vaedor Base / FAQ
 * Slug: vaedor-theme/faq
 * Categories: vaedor-base
 * Viewport Width: 1440
 * Description: Heading on the left, expandable questions on the right.
 *
 * @package Vaedor_Base
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"section section--faq"} -->
<section class="wp-block-group alignfull section section--faq"><!-- wp:columns {"className":"section__grid"} -->
<div class="wp-block-columns section__grid"><!-- wp:column {"width":"33%"} -->
<div class="wp-block-column" style="flex-basis:33%"><!-- wp:paragraph {"className":"section__eyebrow"} -->
<p class="section__eyebrow"><?php esc_html_e( 'FAQ', 'vaedor-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"section__title"} -->
<h2 class="wp-block-heading section__title"><?php esc_html_e( 'Before we start.', 'vaedor-theme' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:details {"className":"section__faq-item","showContent":true} -->
<details open class="wp-block-details section__faq-item"><summary><?php esc_html_e( 'How long does it take to build a website?', 'vaedor-theme' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Usually 2 to 6 weeks, depending on how complex the project and its content are.', 'vaedor-theme' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"section__faq-item"} -->
<details class="wp-block-details section__faq-item"><summary><?php esc_html_e( 'Do you work with WordPress?', 'vaedor-theme' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes. We build and maintain websites entirely on WordPress.', 'vaedor-theme' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"section__faq-item"} -->
<details class="wp-block-details section__faq-item"><summary><?php esc_html_e( 'Can I manage the website myself?', 'vaedor-theme' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes. You get a short training and can update texts, images and pages yourself.', 'vaedor-theme' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
