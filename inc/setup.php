<?php
/**
 * Theme setup.
 *
 * @package Vaedor_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and editor styles.
 *
 * @return void
 */
function vaedor_setup() {
	// Always the base theme's folder: get_theme_file_path() would prefer a child theme's languages/.
	load_theme_textdomain( 'vaedor-theme', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	// Core's opinionated block styles (quote, separator, table…). Turn off with
	// add_filter( 'vaedor_wp_block_styles', '__return_false' ) in a child theme or plugin.
	if ( apply_filters( 'vaedor_wp_block_styles', true ) ) {
		add_theme_support( 'wp-block-styles' );
	}
	add_theme_support(
		'html5',
		array(
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_editor_style( 'assets/css/editor.min.css' );

	// Child theme styles apply in the editor too (path resolves to the child first).
	if ( is_child_theme() ) {
		add_editor_style( 'style.css' );
	}
}
add_action( 'after_setup_theme', 'vaedor_setup' );

/**
 * Content width for embeds and image sizes, taken from theme.json
 * (settings.layout.contentSize, a child theme's value wins). Runs on init, after
 * blocks are registered, so theme.json is not resolved too early.
 *
 * @return void
 */
function vaedor_content_width() {
	$size  = wp_get_global_settings( array( 'layout', 'contentSize' ) );
	$width = ( is_string( $size ) && str_ends_with( $size, 'px' ) ) ? (int) $size : 640;

	$GLOBALS['content_width'] = (int) apply_filters( 'vaedor_content_width', $width > 0 ? $width : 640 );
}
add_action( 'init', 'vaedor_content_width', 20 );

/** Register the category used by theme patterns. */
function vaedor_register_pattern_category() {
	register_block_pattern_category( 'vaedor-base', array( 'label' => __( 'Vaedor Base', 'vaedor-theme' ) ) );
}
add_action( 'init', 'vaedor_register_pattern_category' );

/**
 * Optional: remove WordPress emoji scripts and styles (browsers render emoji natively).
 * Off by default; turn on with add_filter( 'vaedor_disable_emoji', '__return_true' ).
 *
 * @return void
 */
function vaedor_maybe_disable_emoji() {
	if ( ! apply_filters( 'vaedor_disable_emoji', false ) ) {
		return;
	}

	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	// Core keeps these old hooks and only drops them inside wp_enqueue_emoji_styles().
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );
}
add_action( 'init', 'vaedor_maybe_disable_emoji' );

/**
 * Translate the base theme's page template names under a child theme too: core
 * translates the merged list with the child's text domain only.
 *
 * @param string[] $templates Template names keyed by file.
 * @return string[]
 */
function vaedor_translate_page_templates( $templates ) {
	foreach ( $templates as $file => $name ) {
		if ( is_file( get_template_directory() . '/' . $file ) && ! is_file( get_stylesheet_directory() . '/' . $file ) ) {
			$templates[ $file ] = translate( $name, 'vaedor-theme' ); // phpcs:ignore WordPress.WP.I18n -- names come from file headers, extracted by bin/i18n.mjs.
		}
	}
	return $templates;
}
add_filter( 'theme_page_templates', 'vaedor_translate_page_templates' );
