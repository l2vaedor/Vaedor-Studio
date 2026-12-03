<?php
/**
 * Block styles: theme looks that editors pick in the block sidebar (Styles),
 * instead of typing BEM classes into "Additional CSS class(es)".
 *
 * Each style adds `is-style-{name}`; the CSS is in assets/scss (card, section).
 *
 * @package Vaedor_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the theme's block styles.
 *
 * @return void
 */
function vaedor_register_block_styles() {
	$styles = array(
		'core/group'     => array(
			'card' => __( 'Card', 'vaedor-theme' ),
		),
		'core/paragraph' => array(
			'eyebrow' => __( 'Eyebrow', 'vaedor-theme' ),
			'lead'    => __( 'Lead', 'vaedor-theme' ),
		),
	);

	foreach ( $styles as $block => $variations ) {
		foreach ( $variations as $name => $label ) {
			register_block_style(
				$block,
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
}
add_action( 'init', 'vaedor_register_block_styles' );
