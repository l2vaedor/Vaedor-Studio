<?php
/**
 * Inline SVG icons from the theme sprite.
 *
 * @package Vaedor_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Icon markup. By default the symbol comes from assets/icons/sprite.svg of the base
 * theme; a child theme with its own sprite changes the address with `vaedor_icon_href`.
 *
 * @param string $name     Symbol name without prefix, e.g. 'search'.
 * @param string $modifier Modifier of the .icon block.
 * @param string $extra    Extra class (element of another block).
 * @return string
 */
function vaedor_icon( $name, $modifier = '', $extra = '' ) {
	$classes = 'icon' . ( $modifier ? ' icon--' . $modifier : '' ) . ( $extra ? ' ' . $extra : '' );
	$href    = apply_filters( 'vaedor_icon_href', get_template_directory_uri() . '/assets/icons/sprite.svg#vaedor-icon-' . $name, $name );

	return sprintf(
		'<svg class="%1$s" aria-hidden="true" focusable="false"><use href="%2$s"></use></svg>',
		esc_attr( $classes ),
		esc_url( $href )
	);
}
