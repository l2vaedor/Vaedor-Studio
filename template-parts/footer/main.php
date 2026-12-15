<?php
/**
 * Footer columns. A child theme can override this part.
 *
 * @package Vaedor_Base
 */

$vaedor_description = vaedor_option( 'footer_description' );
$vaedor_address     = vaedor_option( 'footer_address' );
$vaedor_phone       = vaedor_option( 'footer_phone' );
$vaedor_email       = vaedor_option( 'footer_email' );
$vaedor_hours       = vaedor_hours_html();
?>
<div class="footer__main">
	<div class="footer__brand">
		<a class="footer__site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
		<?php if ( get_bloginfo( 'description' ) ) : ?>
			<p class="footer__tagline"><?php bloginfo( 'description' ); ?></p>
		<?php endif; ?>
		<?php if ( $vaedor_description ) : ?>
			<p class="footer__description"><?php echo esc_html( $vaedor_description ); ?></p>
		<?php endif; ?>
	</div>

	<?php if ( $vaedor_address || $vaedor_phone || $vaedor_email || $vaedor_hours ) : ?>
		<address class="footer__contact">
			<?php if ( $vaedor_address ) : ?>
				<span class="footer__contact-item footer__contact-item--address"><?php echo vaedor_address_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></span>
			<?php endif; ?>
			<?php if ( $vaedor_phone ) : ?>
				<a class="footer__contact-item footer__contact-item--phone" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $vaedor_phone ) ); ?>"><?php echo esc_html( $vaedor_phone ); ?></a>
			<?php endif; ?>
			<?php if ( $vaedor_email ) : ?>
				<a class="footer__contact-item footer__contact-item--email" href="mailto:<?php echo esc_attr( antispambot( $vaedor_email ) ); ?>"><?php echo esc_html( antispambot( $vaedor_email ) ); ?></a>
			<?php endif; ?>
			<?php if ( $vaedor_hours ) : ?>
				<span class="footer__contact-item footer__contact-item--hours"><?php echo $vaedor_hours; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in vaedor_hours_html(). ?></span>
			<?php endif; ?>
		</address>
	<?php endif; ?>

	<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
		<div class="footer__widgets"><?php dynamic_sidebar( 'footer-1' ); ?></div>
	<?php endif; ?>

	<?php if ( has_nav_menu( 'footer' ) ) : ?>
		<nav class="navigation navigation--footer" aria-label="<?php esc_attr_e( 'Footer menu', 'vaedor-theme' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'menu menu--footer',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</nav>
	<?php endif; ?>

	<?php if ( has_action( 'vaedor_footer_social' ) ) : ?>
		<div class="footer__social"><?php do_action( 'vaedor_footer_social' ); ?></div>
	<?php endif; ?>
</div>
