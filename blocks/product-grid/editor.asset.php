<?php
/**
 * Dependencies of editor.js (plain JavaScript, no build step).
 * The version follows the file, so browsers reload it after every change.
 *
 * @package Vaedor_Base
 */

return array(
	'dependencies' => array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
	'version'      => (string) filemtime( __DIR__ . '/editor.js' ),
);
