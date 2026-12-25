<?php
/**
 * Optional search button in the header.
 * Turn on with add_theme_support( 'vaedor-header-search' ).
 *
 * @package Vaedor_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Hook the button, the panel and the script when the child theme asks for them. */
function vaedor_header_search_setup() {
	if ( ! current_theme_supports( 'vaedor-header-search' ) ) {
		return;
	}
	add_action( 'vaedor_header_actions', 'vaedor_header_search_toggle', 5 );
	add_action( 'vaedor_header_bottom', 'vaedor_header_search_panel' );
	add_action( 'wp_enqueue_scripts', 'vaedor_header_search_script' );
}
add_action( 'after_setup_theme', 'vaedor_header_search_setup', 30 );

/** The button. */
function vaedor_header_search_toggle() {
	?>
	<button class="header__search-toggle" type="button" aria-controls="header-search" aria-expanded="false" aria-label="<?php esc_attr_e( 'Search', 'vaedor-theme' ); ?>" data-js="search-toggle" data-label-open="<?php esc_attr_e( 'Search', 'vaedor-theme' ); ?>" data-label-close="<?php esc_attr_e( 'Close search', 'vaedor-theme' ); ?>">
		<?php echo vaedor_icon( 'search', '', 'header__search-icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built with esc_*. ?>
		<?php echo vaedor_icon( 'close', '', 'header__search-icon header__search-icon--close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built with esc_*. ?>
	</button>
	<?php
}

/** The panel with the search form. A child theme can override the template part. */
function vaedor_header_search_panel() {
	get_template_part( 'template-parts/header/search' );
}

/** Open / close script. */
function vaedor_header_search_script() {
	$js = '/assets/js/search-toggle.js';
	wp_enqueue_script(
		'vaedor-search-toggle',
		get_theme_file_uri( $js ),
		array(),
		vaedor_asset_version( $js ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
