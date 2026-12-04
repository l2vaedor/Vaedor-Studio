<?php
/**
 * Production assets.
 *
 * @package Vaedor_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cache-busting version for a theme file: its modification time, or the theme version.
 *
 * @param string $relative_path Path inside the theme, e.g. /assets/css/main.min.css.
 * @return string
 */
function vaedor_asset_version( $relative_path ) {
	$path = get_theme_file_path( $relative_path );
	return is_file( $path ) ? (string) filemtime( $path ) : wp_get_theme()->get( 'Version' );
}

/**
 * Frontend styles and scripts.
 *
 * @return void
 */
function vaedor_enqueue_assets() {
	$css = '/assets/css/main.min.css';
	wp_enqueue_style( 'vaedor-base', get_theme_file_uri( $css ), array(), vaedor_asset_version( $css ) );

	// A child theme needs no PHP: its style.css is loaded automatically after the base.
	if ( is_child_theme() ) {
		$child_css = get_stylesheet_directory() . '/style.css';
		wp_enqueue_style( 'vaedor-child', get_stylesheet_uri(), array( 'vaedor-base' ), is_file( $child_css ) ? (string) filemtime( $child_css ) : null );
	}

	if ( has_nav_menu( 'primary' ) ) {
		$js = '/assets/js/navigation.js';
		wp_enqueue_script(
			'vaedor-navigation',
			get_theme_file_uri( $js ),
			array(),
			vaedor_asset_version( $js ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}

	// Core's progressive enhancement is needed only for threaded comments.
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'vaedor_enqueue_assets' );
