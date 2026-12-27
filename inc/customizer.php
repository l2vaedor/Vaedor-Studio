<?php
/**
 * Minimal Customizer: brand colors and header/footer contact details.
 *
 * Logo is handled by core (Site Identity). Every other design value lives in
 * theme.json. Values are stored as theme mods; empty means "use theme.json".
 *
 * @package Vaedor_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Brand colors exposed in the Customizer, keyed by theme.json palette slug.
 *
 * @return array<string, string>
 */
function vaedor_customizer_colors() {
	return array(
		'accent-color'     => __( 'Accent', 'vaedor-theme' ),
		'text-color'       => __( 'Text', 'vaedor-theme' ),
		'heading-color'    => __( 'Headings', 'vaedor-theme' ),
		'background-color' => __( 'Background', 'vaedor-theme' ),
	);
}

/**
 * Header and footer text fields.
 *
 * @return array<string, array{label: string, type: string, section: string}>
 */
function vaedor_customizer_fields() {
	return array(
		'header_cta_text'    => array(
			'label'   => __( 'Header button text', 'vaedor-theme' ),
			'type'    => 'text',
			'section' => 'vaedor_header',
		),
		'header_cta_url'     => array(
			'label'   => __( 'Header button URL', 'vaedor-theme' ),
			'type'    => 'url',
			'section' => 'vaedor_header',
		),
		'breadcrumbs'        => array(
			'label'   => __( 'Show breadcrumbs', 'vaedor-theme' ),
			'type'    => 'checkbox',
			'section' => 'vaedor_header',
		),
		'footer_description' => array(
			'label'   => __( 'Footer description', 'vaedor-theme' ),
			'type'    => 'textarea',
			'section' => 'vaedor_footer',
		),
		'footer_copyright'   => array(
			'label'   => __( 'Copyright ({year} and {site} are replaced)', 'vaedor-theme' ),
			'type'    => 'text',
			'section' => 'vaedor_footer',
		),
	);
}

/**
 * Register Customizer sections and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 * @return void
 */
function vaedor_customize_register( $wp_customize ) {
	foreach ( vaedor_customizer_colors() as $slug => $label ) {
		$id = 'vaedor_color_' . $slug;
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$id,
				array(
					'label'   => $label,
					'section' => 'colors',
				)
			)
		);
	}

	$wp_customize->add_section(
		'vaedor_header',
		array(
			'title'    => __( 'Header', 'vaedor-theme' ),
			'priority' => 40,
		)
	);
	$wp_customize->add_section(
		'vaedor_footer',
		array(
			'title'       => __( 'Footer', 'vaedor-theme' ),
			'description' => __( 'Address, opening hours, phone and email are in Settings → Contacts.', 'vaedor-theme' ),
			'priority'    => 41,
		)
	);

	$sanitizers = array(
		'text'     => 'sanitize_text_field',
		'textarea' => 'sanitize_textarea_field',
		'url'      => 'esc_url_raw',
		'checkbox' => static fn( $value ) => $value ? '1' : '',
	);
	foreach ( vaedor_customizer_fields() as $key => $field ) {
		$id = 'vaedor_' . $key;
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => vaedor_option_default( $key ),
				'sanitize_callback' => $sanitizers[ $field['type'] ],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $field['label'],
				'section' => $field['section'],
				'type'    => $field['type'],
			)
		);
	}
}
add_action( 'customize_register', 'vaedor_customize_register' );

/**
 * Read a header/footer field. Address, hours, phone and email come from
 * Settings → Contacts (see inc/contacts.php).
 *
 * @param string $key Field key without prefix.
 * @return string
 */
function vaedor_option( $key ) {
	$contacts = vaedor_contact_fields();
	if ( isset( $contacts[ $key ] ) ) {
		$value = get_option( $contacts[ $key ]['option'], null );
		if ( null !== $value ) {
			return (string) $value;
		}
		// Not saved in Settings yet: keep what was typed in the Customizer before.
	}
	return (string) get_theme_mod( 'vaedor_' . $key, vaedor_option_default( $key ) );
}

/**
 * Value of a field that was never saved. A child theme sets it with `vaedor_option_default`.
 *
 * @param string $key Field key without prefix.
 * @return string
 */
function vaedor_option_default( $key ) {
	// A child theme may have its own breadcrumbs, so there they start off.
	$value = 'breadcrumbs' === $key && ! is_child_theme() ? '1' : '';
	return (string) apply_filters( 'vaedor_option_default', $value, $key );
}

/**
 * Apply Customizer colors to the theme.json palette, so the frontend, the
 * editor and the has-*-color classes all use the same value.
 *
 * @param WP_Theme_JSON_Data $theme_json Theme data.
 * @return WP_Theme_JSON_Data
 */
function vaedor_customizer_palette( $theme_json ) {
	$data    = $theme_json->get_data();
	$palette = $data['settings']['color']['palette'] ?? array();
	// Processed data is keyed by origin; raw theme.json data is a plain list.
	$palette = $palette['theme'] ?? $palette;

	// With a child theme active this filter only sees the child's theme.json; the
	// base theme.json is merged in later. A child without its own palette uses the base one.
	if ( ! $palette && is_child_theme() ) {
		$base    = wp_json_file_decode( get_template_directory() . '/theme.json', array( 'associative' => true ) );
		$palette = $base['settings']['color']['palette'] ?? array();
	}
	$changed = false;

	$colors = array();
	foreach ( $palette as $index => $color ) {
		$custom = sanitize_hex_color( (string) get_theme_mod( 'vaedor_color_' . $color['slug'], '' ) );
		if ( $custom ) {
			$palette[ $index ]['color'] = $custom;
			$changed                    = true;
		}
		$colors[ $color['slug'] ] = $index;
	}

	// A new background the theme's own text or headings do not read on: use the text for dark areas.
	$background = sanitize_hex_color( (string) get_theme_mod( 'vaedor_color_background-color', '' ) );
	foreach ( $background ? array( 'text-color', 'heading-color' ) : array() as $slug ) {
		if ( ! isset( $colors[ $slug ] ) || get_theme_mod( 'vaedor_color_' . $slug, '' ) ) {
			continue;
		}
		$current = sanitize_hex_color( $palette[ $colors[ $slug ] ]['color'] );
		if ( ! $current || vaedor_contrast_ratio( $current, $background ) >= 4.5 ) {
			continue;
		}
		$light                                = isset( $colors['text-color-contrast'] ) ? sanitize_hex_color( $palette[ $colors['text-color-contrast'] ]['color'] ) : '';
		$palette[ $colors[ $slug ] ]['color'] = vaedor_on_accent_hex( $background, $light ? $light : '#FFFFFF' );
	}

	// A new accent also needs a matching hover color and a readable text color on it.
	$accent = sanitize_hex_color( (string) get_theme_mod( 'vaedor_color_accent-color', '' ) );
	if ( $accent ) {
		$heading   = isset( $colors['heading-color'] ) ? sanitize_hex_color( $palette[ $colors['heading-color'] ]['color'] ) : '';
		$on_accent = vaedor_on_accent_hex( $accent, $heading ? $heading : '#000000' );
		if ( isset( $colors['secondary-accent-color'] ) ) {
			// Darker on hover, or lighter when the text on it would become hard to read.
			$hover = vaedor_mix_hex( $accent, '#000000', 0.2 );
			if ( vaedor_contrast_ratio( $on_accent, $hover ) < 4.5 ) {
				$hover = vaedor_mix_hex( $accent, '#FFFFFF', 0.2 );
			}
			$palette[ $colors['secondary-accent-color'] ]['color'] = $hover;
		}
		if ( isset( $colors['on-accent-color'] ) ) {
			$palette[ $colors['on-accent-color'] ]['color'] = $on_accent;
		}
	}

	// A new text or background color also needs a matching surface, muted text and borders.
	$has_text = sanitize_hex_color( (string) get_theme_mod( 'vaedor_color_text-color', '' ) );
	$has_bg   = sanitize_hex_color( (string) get_theme_mod( 'vaedor_color_background-color', '' ) );
	if ( ( $has_text || $has_bg ) && isset( $colors['text-color'], $colors['background-color'] ) ) {
		$text = sanitize_hex_color( $palette[ $colors['text-color'] ]['color'] );
		$bg   = sanitize_hex_color( $palette[ $colors['background-color'] ]['color'] );
		if ( $text && $bg ) {
			$surface = isset( $colors['secondary-background-color'] ) ? sanitize_hex_color( $palette[ $colors['secondary-background-color'] ]['color'] ) : '';
			// Cards, footer and inputs: follow the background when the text reads worse on them than on it.
			if ( $surface && vaedor_contrast_ratio( $text, $surface ) < min( 4.5, vaedor_contrast_ratio( $text, $bg ) ) ) {
				$surface = vaedor_mix_hex( $bg, $text, 0.06 );
				$palette[ $colors['secondary-background-color'] ]['color'] = $surface;
			}
			if ( isset( $colors['secondary-text-color'] ) ) {
				$palette[ $colors['secondary-text-color'] ]['color'] = vaedor_muted_hex( $text, $bg, $surface ? $surface : $bg );
			}
			if ( isset( $colors['border-color'] ) ) {
				$palette[ $colors['border-color'] ]['color'] = vaedor_mix_hex( $bg, $text, 0.15 );
			}
		}
	}

	if ( ! $changed ) {
		return $theme_json;
	}
	$settings = array( 'color' => array( 'palette' => $palette ) );

	// Links and outline buttons use the accent as text. When it does not read on the background, they
	// get a version of it that does (--wp--custom--accent-text); filled buttons keep the chosen color.
	$slugs = array( 'accent-color', 'text-color', 'background-color' );
	if ( ! array_diff_key( array_flip( $slugs ), $colors ) ) {
		list( $accent, $text, $bg ) = array_map( static fn( $slug ) => sanitize_hex_color( $palette[ $colors[ $slug ] ]['color'] ), $slugs );

		$surface = isset( $colors['secondary-background-color'] ) ? sanitize_hex_color( $palette[ $colors['secondary-background-color'] ]['color'] ) : '';
		if ( $accent && $text && $bg ) {
			$readable = vaedor_accent_text_hex( $accent, $text, $bg, $surface );
			if ( $readable !== $accent ) {
				$settings['custom'] = array(
					'accent-text'       => $readable,
					'accent-text-hover' => vaedor_mix_hex( $readable, $text, 0.3 ),
				);
			}
		}
	}

	return $theme_json->update_with(
		array(
			'version'  => 3,
			'settings' => $settings,
		)
	);
}
add_filter( 'wp_theme_json_data_theme', 'vaedor_customizer_palette' );

/**
 * Hex color as RGB channels (0–255).
 *
 * @param string $hex #RGB or #RRGGBB.
 * @return int[]
 */
function vaedor_hex_rgb( $hex ) {
	$hex = ltrim( $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	return array_map( 'hexdec', str_split( substr( str_pad( $hex, 6, '0' ), 0, 6 ), 2 ) );
}

/**
 * Mix two hex colors.
 *
 * @param string $color  Base color.
 * @param string $with   Color mixed in.
 * @param float  $amount Share of $with, 0–1.
 * @return string #RRGGBB
 */
function vaedor_mix_hex( $color, $with, $amount ) {
	$a = vaedor_hex_rgb( $color );
	$b = vaedor_hex_rgb( $with );
	$c = array();
	foreach ( $a as $i => $channel ) {
		$c[] = (int) round( $channel * ( 1 - $amount ) + $b[ $i ] * $amount );
	}
	return vsprintf( '#%02X%02X%02X', $c );
}

/**
 * Text color that reads on a filled area: white or the preferred color, whichever has more
 * contrast; black or white when neither reaches 4.5:1.
 *
 * @param string $fill      Color of the area.
 * @param string $preferred Preferred text color, e.g. the heading color.
 * @return string #RRGGBB
 */
function vaedor_on_accent_hex( $fill, $preferred ) {
	$best = vaedor_contrast_ratio( $fill, '#FFFFFF' ) >= vaedor_contrast_ratio( $fill, $preferred ) ? '#FFFFFF' : $preferred;
	if ( vaedor_contrast_ratio( $fill, $best ) >= 4.5 ) {
		return $best;
	}
	return vaedor_contrast_ratio( $fill, '#FFFFFF' ) >= vaedor_contrast_ratio( $fill, '#000000' ) ? '#FFFFFF' : '#000000';
}

/**
 * Muted text color: the text color moved toward the background, as far as it can go
 * while it still reads on the background and on the surface (WCAG AA, 4.5:1).
 *
 * @param string $text       Text color.
 * @param string $background Background color.
 * @param string $surface    Color of cards and the footer; the background when empty.
 * @return string #RRGGBB
 */
function vaedor_muted_hex( $text, $background, $surface = '' ) {
	$surface = $surface ? $surface : $background;
	foreach ( array( 0.3, 0.25, 0.2, 0.15, 0.1, 0.05 ) as $amount ) {
		$muted = vaedor_mix_hex( $text, $background, $amount );
		if ( min( vaedor_contrast_ratio( $muted, $background ), vaedor_contrast_ratio( $muted, $surface ) ) >= 4.5 ) {
			return $muted;
		}
	}
	return vaedor_mix_hex( $text, $background, 0 );
}

/**
 * The accent as a text color: the accent itself when it reads on the background and on the
 * surface (WCAG AA, 4.5:1), otherwise moved toward the text color until it does.
 *
 * @param string $accent     Accent color.
 * @param string $text       Text color.
 * @param string $background Background color.
 * @param string $surface    Color of cards and the footer; the background when empty.
 * @return string Hex color.
 */
function vaedor_accent_text_hex( $accent, $text, $background, $surface = '' ) {
	$surface = $surface ? $surface : $background;
	foreach ( range( 0, 9 ) as $step ) {
		$color = $step ? vaedor_mix_hex( $accent, $text, $step / 10 ) : $accent;
		if ( min( vaedor_contrast_ratio( $color, $background ), vaedor_contrast_ratio( $color, $surface ) ) >= 4.5 ) {
			return $color;
		}
	}
	return $text;
}

/**
 * WCAG contrast ratio between two hex colors (1–21).
 *
 * @param string $one First color.
 * @param string $two Second color.
 * @return float
 */
function vaedor_contrast_ratio( $one, $two ) {
	$luminance = static function ( $hex ) {
		$channels = array_map(
			static function ( $channel ) {
				$channel /= 255;
				return $channel <= 0.03928 ? $channel / 12.92 : ( ( $channel + 0.055 ) / 1.055 ) ** 2.4;
			},
			vaedor_hex_rgb( $hex )
		);
		return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
	};
	$l1        = $luminance( $one );
	$l2        = $luminance( $two );
	return ( max( $l1, $l2 ) + 0.05 ) / ( min( $l1, $l2 ) + 0.05 );
}
add_action( 'customize_save_after', 'wp_clean_theme_json_cache' );
