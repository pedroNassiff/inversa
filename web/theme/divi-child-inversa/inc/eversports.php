<?php
/**
 * Integración de Eversports (widgets nuevos, loader.js + un div por widget).
 *
 * Uso en Divi (módulo Código):
 *   [inversa_eversports id="3f16b40b-..." fallback="https://www.eversports.es/..." label="Reservar en Eversports"]
 *
 * - loader.js se carga una sola vez por página, como módulo, y marcado para Cookiebot como
 *   "ignore" (necesario): es lo que dejaba sin calendario a bsport en octubre.
 * - Si el widget no carga en 6 s, se muestra el enlace de respaldo.
 *
 * @package Inversa
 */

defined( 'ABSPATH' ) || exit;

const INVERSA_EVERSPORTS_LOADER = 'https://widget-static.eversports.io/loader.js';

/**
 * Shortcode del widget.
 */
function inversa_sc_eversports( $atts ) {
	$atts = shortcode_atts(
		array(
			'id'       => '',
			'fallback' => '',
			'label'    => __( 'Reservar en Eversports', 'inversa' ),
		),
		$atts,
		'inversa_eversports'
	);

	$id = preg_replace( '/[^a-f0-9\-]/i', '', $atts['id'] );
	if ( '' === $id ) {
		return current_user_can( 'edit_posts' )
			? '<p class="inv-ev-missing">' . esc_html__( 'Falta el ID del widget de Eversports.', 'inversa' ) . '</p>'
			: '';
	}

	wp_enqueue_script( 'eversports-loader', INVERSA_EVERSPORTS_LOADER, array(), null, true ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- lo versiona Eversports.

	$fallback = $atts['fallback']
		? sprintf( '<p class="inv-ev-fallback" hidden><a class="et_pb_button inv-btn" href="%1$s" target="_blank" rel="noopener">%2$s</a></p>', esc_url( $atts['fallback'] ), esc_html( $atts['label'] ) )
		: '';

	return sprintf(
		'<div class="inv-eversports"><div data-eversports-widget-id="%1$s"></div>%2$s</div>',
		esc_attr( $id ),
		$fallback
	);
}
add_shortcode( 'inversa_eversports', 'inversa_sc_eversports' );

/**
 * loader.js como módulo y exento del bloqueo de Cookiebot.
 */
function inversa_eversports_script_tag( $tag, $handle, $src ) {
	if ( 'eversports-loader' !== $handle ) {
		return $tag;
	}
	return sprintf( '<script type="module" src="%s" data-cookieconsent="ignore" async></script>' . "\n", esc_url( $src ) ); // phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedScript
}
add_filter( 'script_loader_tag', 'inversa_eversports_script_tag', 10, 3 );
