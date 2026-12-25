<?php
/**
 * Vaedor Base functions and definitions.
 *
 * Base stays presentational: design values live in theme.json, a few brand
 * options live in the Customizer. Anything with business logic belongs in a plugin.
 *
 * @package Vaedor_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$vaedor_includes = array(
	'/inc/setup.php',
	'/inc/menus.php',
	'/inc/widgets.php',
	'/inc/enqueue.php',
	'/inc/product-grid.php',
	'/inc/block-styles.php',
	'/inc/template-functions.php',
	'/inc/breadcrumbs.php',
	'/inc/customizer.php',
	'/inc/contacts.php',
	'/inc/icons.php',
	'/inc/header-search.php',
);

foreach ( $vaedor_includes as $vaedor_file ) {
	// Always the base theme's file: a child theme may have its own inc/setup.php.
	require_once get_template_directory() . $vaedor_file;
}
