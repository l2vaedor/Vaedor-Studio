<?php
/**
 * Title: Vaedor Base / Contact
 * Slug: vaedor-theme/contact
 * Categories: vaedor-base
 * Viewport Width: 1440
 * Description: Heading, text, contact details from Settings → Contacts and an enquiry button.
 *
 * @package Vaedor_Base
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"section section--contact"} -->
<section class="wp-block-group alignfull section section--contact"><!-- wp:columns {"className":"section__grid"} -->
<div class="wp-block-columns section__grid"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"section__eyebrow"} -->
<p class="section__eyebrow"><?php esc_html_e( 'Contact', 'vaedor-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"section__title"} -->
<h2 class="wp-block-heading section__title"><?php esc_html_e( 'Tell me about your project.', 'vaedor-theme' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"section__description"} -->
<p class="section__description"><?php esc_html_e( 'Send a message and I will get back to you as soon as possible to discuss the details.', 'vaedor-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","orientation":"horizontal"},"className":"section__contact-list"} -->
<div class="wp-block-group section__contact-list"><!-- wp:paragraph {"className":"section__contact-item"} -->
<p class="section__contact-item"><a href="#vaedor-email">[vaedor_email]</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"section__contact-item"} -->
<p class="section__contact-item"><a href="#vaedor-phone">[vaedor_phone]</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"section__contact-item"} -->
<p class="section__contact-item">[vaedor_address]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:buttons {"className":"section__actions"} -->
<div class="wp-block-buttons section__actions"><!-- wp:button {"width":100} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button" href="#vaedor-email"><?php esc_html_e( 'Send an enquiry →', 'vaedor-theme' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
