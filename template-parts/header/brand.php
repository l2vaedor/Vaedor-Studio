<?php
/**
 * Header brand: logo, or site title and tagline.
 *
 * @package Vaedor_Base
 */

?>
<div class="header__brand">
	<?php if ( has_custom_logo() ) : ?>
		<div class="header__logo"><?php the_custom_logo(); ?></div>
	<?php else : ?>
		<a class="header__site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
		<?php if ( get_bloginfo( 'description' ) ) : ?>
			<p class="header__tagline"><?php bloginfo( 'description' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>
</div>
