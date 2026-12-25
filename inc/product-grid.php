<?php
/**
 * Product grid: block registration, column helpers and post-list Customizer settings.
 *
 * Columns: desktop 1–6, tablet 1–4, mobile 1–2. Values become CSS variables,
 * so one stylesheet serves every grid.
 *
 * @package Vaedor_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Keep a column count inside its allowed range.
 *
 * @param mixed $value    Raw value.
 * @param int   $max      Largest allowed count.
 * @param int   $fallback Used when the value is out of range.
 * @return int
 */
function vaedor_grid_columns( $value, $max, $fallback ) {
	$value = (int) $value;
	return ( $value >= 1 && $value <= $max ) ? $value : $fallback;
}

/**
 * Inline CSS variables for one grid, one per breakpoint.
 *
 * @param mixed $desktop Desktop columns (1–6).
 * @param mixed $tablet  Tablet columns (1–4).
 * @param mixed $mobile  Mobile columns (1–2).
 * @return string
 */
function vaedor_grid_style( $desktop, $tablet, $mobile ) {
	return sprintf(
		'--product-grid-cols-desktop:%d;--product-grid-cols-tablet:%d;--product-grid-cols-mobile:%d;',
		vaedor_grid_columns( $desktop, 6, 4 ),
		vaedor_grid_columns( $tablet, 4, 2 ),
		vaedor_grid_columns( $mobile, 2, 1 )
	);
}

/**
 * Render callback for vaedor/product-grid.
 *
 * The wrapper attributes (get_block_wrapper_attributes()) add the block class,
 * extra CSS classes, alignment (alignwide / alignfull) and the HTML anchor.
 *
 * @param array  $attributes Block attributes.
 * @param string $content    Saved inner blocks.
 * @return string
 */
function vaedor_render_product_grid( $attributes, $content ) {
	$wrapper = get_block_wrapper_attributes(
		array(
			'class' => 'product-grid',
			'style' => vaedor_grid_style(
				$attributes['columnsDesktop'] ?? 4,
				$attributes['columnsTablet'] ?? 2,
				$attributes['columnsMobile'] ?? 1
			),
		)
	);

	return sprintf( '<div %s>%s</div>', $wrapper, $content );
}

/**
 * Register the block from blocks/product-grid/block.json.
 * block.json loads editor.js; the grid CSS is in main.min.css and editor.min.css
 * (assets/scss/components/_product-grid.scss).
 */
function vaedor_register_product_grid_block() {
	register_block_type(
		get_theme_file_path( '/blocks/product-grid' ),
		array( 'render_callback' => 'vaedor_render_product_grid' )
	);

	// Core sets the text domain from block.json; add the theme's languages folder (JSON files from bin/i18n.mjs).
	wp_set_script_translations(
		generate_block_asset_handle( 'vaedor/product-grid', 'editorScript' ),
		'vaedor-theme',
		get_template_directory() . '/languages'
	);
}
add_action( 'init', 'vaedor_register_product_grid_block' );

/**
 * Customizer sliders for post lists (home and archive templates).
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function vaedor_customize_post_grid( $wp_customize ) {
	$wp_customize->add_section(
		'vaedor_grid',
		array(
			'title'    => __( 'List columns', 'vaedor-theme' ),
			'priority' => 42,
		)
	);

	$fields = array(
		'grid_posts_desktop' => array( __( 'Desktop (1–6)', 'vaedor-theme' ), 3, 6 ),
		'grid_posts_tablet'  => array( __( 'Tablet (1–4)', 'vaedor-theme' ), 2, 4 ),
		'grid_posts_mobile'  => array( __( 'Mobile (1–2)', 'vaedor-theme' ), 1, 2 ),
	);

	foreach ( $fields as $key => $field ) {
		$id = 'vaedor_' . $key;
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $field[1],
				'sanitize_callback' => 'absint',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'       => $field[0],
				'section'     => 'vaedor_grid',
				'type'        => 'range',
				'input_attrs' => array(
					'min'  => 1,
					'max'  => $field[2],
					'step' => 1,
				),
			)
		);
	}
}
add_action( 'customize_register', 'vaedor_customize_post_grid' );

/** Show the chosen number next to each column slider. */
function vaedor_customize_controls_script() {
	$js = '/assets/js/customizer-controls.js';
	wp_enqueue_script( 'vaedor-customizer-controls', get_theme_file_uri( $js ), array( 'customize-controls' ), vaedor_asset_version( $js ), true );
}
add_action( 'customize_controls_enqueue_scripts', 'vaedor_customize_controls_script' );

/**
 * Style attribute for post lists, from the Customizer sliders.
 *
 * @return string
 */
function vaedor_post_grid_style() {
	return vaedor_grid_style(
		get_theme_mod( 'vaedor_grid_posts_desktop', 3 ),
		get_theme_mod( 'vaedor_grid_posts_tablet', 2 ),
		get_theme_mod( 'vaedor_grid_posts_mobile', 1 )
	);
}

/**
 * `sizes` attribute for card images in post lists, from the same column settings,
 * so the browser picks a file that fits one column instead of a third of the screen.
 *
 * @return string
 */
function vaedor_post_grid_sizes() {
	$desktop = vaedor_grid_columns( get_theme_mod( 'vaedor_grid_posts_desktop', 3 ), 6, 3 );
	$tablet  = vaedor_grid_columns( get_theme_mod( 'vaedor_grid_posts_tablet', 2 ), 4, 2 );
	$mobile  = vaedor_grid_columns( get_theme_mod( 'vaedor_grid_posts_mobile', 1 ), 2, 1 );
	$shell   = (int) wp_get_global_settings( array( 'custom', 'shell-width' ) );
	$shell   = $shell > 0 ? $shell : 1400;

	// Breakpoints match assets/scss/components/_product-grid.scss.
	return sprintf(
		'(max-width: 37.5rem) %dvw, (max-width: 63.99rem) %dvw, %dpx',
		(int) ceil( 100 / $mobile ),
		(int) ceil( 100 / $tablet ),
		(int) ceil( $shell / $desktop )
	);
}
