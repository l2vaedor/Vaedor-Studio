<?php
/**
 * Contact details outside header/footer: opening hours, shortcodes and
 * link placeholders, so page content follows
 * Settings → Contacts.
 *
 * @package Vaedor_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Contact fields of Settings → Contacts, keyed like the other vaedor_option() fields.
 *
 * @return array<string, array{option: string, label: string, type: string, sanitize: string}>
 */
function vaedor_contact_fields() {
	return array(
		'footer_address' => array(
			'option'   => 'vaedor_contact_address',
			'label'    => __( 'Address', 'vaedor-theme' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'footer_hours'   => array(
			'option'   => 'vaedor_contact_hours',
			'label'    => __( 'Opening hours', 'vaedor-theme' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'footer_phone'   => array(
			'option'   => 'vaedor_contact_phone',
			'label'    => __( 'Phone', 'vaedor-theme' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'footer_email'   => array(
			'option'   => 'vaedor_contact_email',
			'label'    => __( 'Email', 'vaedor-theme' ),
			'type'     => 'text',
			'sanitize' => 'vaedor_sanitize_contact_email',
		),
	);
}

/**
 * A wrong email is not saved: the old one stays and a message is shown.
 *
 * @param string $value Typed value.
 * @return string
 */
function vaedor_sanitize_contact_email( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value || is_email( $value ) ) {
		return $value;
	}
	add_settings_error( 'vaedor_contact_email', 'vaedor_contact_email', __( 'The email address is not valid and was not saved.', 'vaedor-theme' ) );
	return vaedor_option( 'footer_email' );
}

/** Register the options and the fields. */
function vaedor_contact_settings() {
	add_settings_section( 'vaedor_contacts', '', '__return_false', 'vaedor-contacts' );

	foreach ( vaedor_contact_fields() as $key => $field ) {
		register_setting(
			'vaedor_contacts',
			$field['option'],
			array(
				'type'              => 'string',
				'sanitize_callback' => $field['sanitize'],
			)
		);
		add_settings_field(
			$field['option'],
			$field['label'],
			'vaedor_contact_field',
			'vaedor-contacts',
			'vaedor_contacts',
			array(
				'label_for' => $field['option'],
				'key'       => $key,
				'type'      => $field['type'],
			)
		);
	}
}
add_action( 'admin_init', 'vaedor_contact_settings' );

/**
 * One field on the page.
 *
 * @param array $args label_for, key, type.
 * @return void
 */
function vaedor_contact_field( $args ) {
	$value = vaedor_option( $args['key'] );

	if ( 'textarea' === $args['type'] ) {
		printf( '<textarea class="large-text" rows="3" id="%1$s" name="%1$s">%2$s</textarea>', esc_attr( $args['label_for'] ), esc_textarea( $value ) );
	} else {
		printf( '<input class="regular-text" type="text" id="%1$s" name="%1$s" value="%2$s">', esc_attr( $args['label_for'] ), esc_attr( $value ) );
	}

	if ( 'footer_hours' === $args['key'] ) {
		echo '<p class="description">' . esc_html__( 'One day per line.', 'vaedor-theme' ) . '</p>';
	}
}

/** Add Settings → Contacts. */
function vaedor_contact_menu() {
	add_options_page( __( 'Contacts', 'vaedor-theme' ), __( 'Contacts', 'vaedor-theme' ), 'manage_options', 'vaedor-contacts', 'vaedor_contact_page' );
}
add_action( 'admin_menu', 'vaedor_contact_menu' );

/** The page. */
function vaedor_contact_page() {
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Contacts', 'vaedor-theme' ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'vaedor_contacts' );
			do_settings_sections( 'vaedor-contacts' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}

/**
 * Address on one line, for map links and tooltips.
 *
 * @return string
 */
function vaedor_address_line() {
	return implode( ', ', array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', vaedor_option( 'footer_address' ) ) ) ) );
}

/**
 * Address as escaped text with <br> between the lines.
 *
 * @return string
 */
function vaedor_address_html() {
	return implode( '<br>', array_map( 'esc_html', array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', vaedor_option( 'footer_address' ) ) ) ) ) );
}

/**
 * Opening hours as lines. A line is one day; ";" also separates lines.
 *
 * @return string[]
 */
function vaedor_hours_lines() {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n|;/', vaedor_option( 'footer_hours' ) ) ) ) );
}

/**
 * Opening hours split in label and value: "Saturday 08:00–13:00" → "Saturday", "08:00–13:00".
 *
 * @return array<int, array{label:string, value:string}>
 */
function vaedor_hours_rows() {
	$rows = array();
	foreach ( vaedor_hours_lines() as $line ) {
		if ( preg_match( '/^(.*?)[\s:,–-]*(\d{1,2}[:.]\d{2}.*)$/u', $line, $m ) && '' !== trim( $m[1] ) ) {
			$parts = array( $m[1], $m[2] );
		} else {
			$parts = array_pad( explode( ':', $line, 2 ), 2, '' );
		}
		$rows[] = array(
			'label' => trim( $parts[0] ),
			'value' => trim( $parts[1] ),
		);
	}
	return $rows;
}

/**
 * Opening hours as escaped text with <br> between the lines.
 *
 * @return string
 */
function vaedor_hours_html() {
	return implode( '<br>', array_map( 'esc_html', vaedor_hours_lines() ) );
}

/**
 * "tel:" address for a phone number.
 *
 * @param string $phone Phone as typed.
 * @return string
 */
function vaedor_tel_url( $phone ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', $phone );
}

/** [vaedor_phone] */
function vaedor_phone_shortcode() {
	return esc_html( vaedor_option( 'footer_phone' ) );
}
add_shortcode( 'vaedor_phone', 'vaedor_phone_shortcode' );

/** [vaedor_email] */
function vaedor_email_shortcode() {
	return esc_html( antispambot( vaedor_option( 'footer_email' ) ) );
}
add_shortcode( 'vaedor_email', 'vaedor_email_shortcode' );

/** [vaedor_address] */
function vaedor_address_shortcode() {
	return vaedor_address_html();
}
add_shortcode( 'vaedor_address', 'vaedor_address_shortcode' );

/** [vaedor_hours] */
add_shortcode( 'vaedor_hours', 'vaedor_hours_html' );

/**
 * Links in blocks written as href="#vaedor-phone" / "#vaedor-email" get the value from
 * Settings → Contacts. A button whose value is empty is not printed.
 *
 * @param string $content Block HTML.
 * @param array  $block   Block.
 * @return string
 */
function vaedor_contact_links( $content, $block ) {
	if ( false === strpos( $content, '#vaedor-' ) ) {
		return $content;
	}

	$phone = vaedor_option( 'footer_phone' );
	$email = vaedor_option( 'footer_email' );
	$links = array(
		'href="#vaedor-phone"' => $phone ? vaedor_tel_url( $phone ) : '',
		'href="#vaedor-email"' => $email ? 'mailto:' . antispambot( $email ) : '',
	);

	foreach ( $links as $placeholder => $url ) {
		if ( false === strpos( $content, $placeholder ) ) {
			continue;
		}
		if ( '' === $url && 'core/button' === ( $block['blockName'] ?? '' ) ) {
			return '';
		}
		$content = str_replace( $placeholder, 'href="' . esc_attr( $url ? $url : '#' ) . '"', $content );
	}

	return $content;
}
// Before child theme filters, so they already see the real address.
add_filter( 'render_block', 'vaedor_contact_links', 5, 2 );
