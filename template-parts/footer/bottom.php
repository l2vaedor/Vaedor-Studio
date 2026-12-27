<?php
/**
 * Footer bottom line. A child theme can override this part.
 *
 * @package Vaedor_Base
 */

$vaedor_copyright = vaedor_option( 'footer_copyright' );
if ( '' === $vaedor_copyright ) {
	/* translators: {year} and {site} are replaced with the current year and site name. */
	$vaedor_copyright = __( '© {year} {site}. All rights reserved.', 'vaedor-theme' );
}
?>
<div class="footer__bottom">
	<p class="footer__copyright"><?php echo esc_html( str_replace( array( '{year}', '{site}' ), array( wp_date( 'Y' ), get_bloginfo( 'name' ) ), $vaedor_copyright ) ); ?></p>
</div>
