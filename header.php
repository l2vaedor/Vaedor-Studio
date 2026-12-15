<?php
/**
 * Site header.
 *
 * @package Vaedor_Base
 */

$vaedor_cta_text = vaedor_option( 'header_cta_text' );
$vaedor_cta_url  = vaedor_option( 'header_cta_url' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="site">
	<a class="screen-reader-text" href="#main-content"><?php esc_html_e( 'Skip to content', 'vaedor-theme' ); ?></a>

	<?php do_action( 'vaedor_before_header' ); ?>

	<header class="header">
		<div class="shell header__inner">
			<?php get_template_part( 'template-parts/header/brand' ); ?>

			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<nav id="primary-navigation" class="navigation navigation--primary header__nav" aria-label="<?php esc_attr_e( 'Primary menu', 'vaedor-theme' ); ?>" data-js="mobile-menu"
					<?php /* translators: %s: parent menu item, e.g. "Services". Label of the button that opens its submenu. */ ?>
					data-submenu-label="<?php esc_attr_e( '%s submenu', 'vaedor-theme' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'menu menu--primary',
							'fallback_cb'    => false,
							'depth'          => 3,
						)
					);
					?>
				</nav>
			<?php endif; ?>

			<?php if ( ( $vaedor_cta_text && $vaedor_cta_url ) || has_action( 'vaedor_header_actions' ) ) : ?>
				<div class="header__actions">
					<?php if ( $vaedor_cta_text && $vaedor_cta_url ) : ?>
						<a class="btn btn--primary" href="<?php echo esc_url( $vaedor_cta_url ); ?>"><?php echo esc_html( $vaedor_cta_text ); ?></a>
					<?php endif; ?>
					<?php do_action( 'vaedor_header_actions' ); ?>
				</div>
			<?php endif; ?>

			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<button class="header__menu-toggle" type="button" aria-controls="primary-navigation" aria-expanded="false" data-js="mobile-menu-toggle" hidden>
					<span class="header__menu-icon" aria-hidden="true"></span>
					<span class="header__menu-label"><?php esc_html_e( 'Menu', 'vaedor-theme' ); ?></span>
				</button>
			<?php endif; ?>
		</div>

		<?php do_action( 'vaedor_header_bottom' ); ?>
	</header>
