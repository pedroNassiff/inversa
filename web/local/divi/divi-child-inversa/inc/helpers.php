<?php
/**
 * Helpers de marca: generan el SVG del sello, el wordmark, las figuras y las líneas onduladas.
 *
 * @package Inversa
 */

defined( 'ABSPATH' ) || exit;

/**
 * Datos de trazados (inc/svg-data.php), cacheados en memoria.
 *
 * @return array
 */
function inversa_svg_data() {
	static $data = null;
	if ( null === $data ) {
		$data = require INVERSA_DIR . '/inc/svg-data.php';
	}
	return $data;
}

/**
 * Colores de marca por nombre, para usar en los atributos de los shortcodes.
 *
 * @param string $name Nombre (arena, caqui, cacao, bordo, oliva, rosa, rosa-claro) o un valor CSS.
 * @return string
 */
function inversa_color( $name ) {
	$palette = array( 'arena', 'caqui', 'cacao', 'bordo', 'oliva', 'rosa', 'rosa-claro' );
	$name    = sanitize_text_field( (string) $name );
	if ( in_array( $name, $palette, true ) ) {
		return 'var(--inv-' . $name . ')';
	}
	if ( preg_match( '/^#[0-9a-fA-F]{3,8}$/', $name ) || 'transparent' === $name || 'currentColor' === $name ) {
		return $name;
	}
	return 'currentColor';
}

/**
 * Convierte una lista de trazados en <path>.
 *
 * @param array  $paths Trazados.
 * @param string $attr  Atributos extra para cada path.
 * @return string
 */
function inversa_paths( $paths, $attr = '' ) {
	$out = '';
	foreach ( (array) $paths as $d ) {
		$out .= '<path' . ( $attr ? ' ' . $attr : '' ) . ' d="' . esc_attr( $d ) . '"/>';
	}
	return $out;
}

/**
 * Sello animable. La figura en reposo es $rest; el JS la hace fluir entre posturas.
 *
 * @param string $rest  Postura en reposo: logo, 2, 3 o 4.
 * @param array  $args  id, class, label (texto accesible; vacío = decorativo).
 * @return string
 */
function inversa_seal_svg( $rest = 'logo', $args = array() ) {
	$d    = inversa_svg_data();
	$rest = isset( $d['figs'][ $rest ] ) ? $rest : 'logo';
	$args = wp_parse_args( $args, array( 'id' => '', 'class' => '', 'label' => '' ) );

	$a11y = $args['label']
		? 'role="img" aria-label="' . esc_attr( $args['label'] ) . '"'
		: 'aria-hidden="true" focusable="false"';

	$svg  = '<svg class="inv-seal ' . esc_attr( $args['class'] ) . '"'
		. ( $args['id'] ? ' id="' . esc_attr( $args['id'] ) . '"' : '' )
		. ' data-inversa-seal data-rest="' . esc_attr( $rest ) . '" viewBox="' . esc_attr( $d['seal_viewbox'] ) . '" ' . $a11y . '>';
	$svg .= '<g fill="currentColor">';
	$svg .= inversa_paths( array( $d['ring'] ) );
	$svg .= inversa_paths( $d['horizon'] );
	$svg .= inversa_paths( $d['dots'] );
	$svg .= inversa_paths( $d['arcs'] );
	$svg .= inversa_paths( $d['rays'], 'class="ray"' );
	$svg .= inversa_paths( $d['waves'], 'class="wave"' );
	$svg .= '<path data-fig d="' . esc_attr( $d['figs'][ $rest ] ) . '"/>';
	$svg .= '<path data-flow d="' . esc_attr( $d['outer'][ $rest ] ) . '"/>';
	$svg .= '</g></svg>';
	return $svg;
}

/**
 * Wordmark "inversa".
 *
 * @param string $class Clase CSS.
 * @return string
 */
function inversa_wordmark_svg( $class = 'inv-wordmark' ) {
	$d = inversa_svg_data();
	return '<svg class="' . esc_attr( $class ) . '" viewBox="' . esc_attr( $d['wordmark']['viewbox'] ) . '" aria-hidden="true" focusable="false"><g fill="currentColor">'
		. inversa_paths( $d['wordmark']['d'] ) . '</g></svg>';
}

/**
 * Figura del brand book (1 a 4).
 *
 * @param int    $n     Figura.
 * @param string $class Clase CSS.
 * @return string
 */
function inversa_figure_svg( $n = 1, $class = '' ) {
	$d = inversa_svg_data();
	$n = isset( $d['figures'][ (int) $n ] ) ? (int) $n : 1;
	$f = $d['figures'][ $n ];
	return '<svg class="inv-figure ' . esc_attr( $class ) . '" viewBox="' . esc_attr( $f['viewbox'] ) . '" aria-hidden="true" focusable="false"><g fill="currentColor">'
		. inversa_paths( $f['d'] ) . '</g></svg>';
}

/**
 * Línea ondulada (renglón 1 a 3).
 *
 * @param int    $n     Línea.
 * @param string $class Clase CSS.
 * @param string $style Estilo inline ya escapado por el llamador.
 * @return string
 */
function inversa_line_svg( $n = 1, $class = '', $style = '' ) {
	$d = inversa_svg_data();
	$n = isset( $d['lines'][ (int) $n ] ) ? (int) $n : 1;
	$l = $d['lines'][ $n ];
	return '<svg class="' . esc_attr( $class ) . '" viewBox="' . esc_attr( $l['viewbox'] ) . '" preserveAspectRatio="none" aria-hidden="true" focusable="false"'
		. ( $style ? ' style="' . esc_attr( $style ) . '"' : '' ) . '><g fill="currentColor">' . inversa_paths( $l['d'] ) . '</g></svg>';
}

/**
 * ¿Se muestra el loader en esta carga?
 *
 * @return bool
 */
function inversa_loader_enabled() {
	if ( is_admin() || wp_doing_ajax() || ! is_front_page() ) {
		return false;
	}
	if ( function_exists( 'et_core_is_fb_enabled' ) && et_core_is_fb_enabled() ) {
		return false;
	}
	if ( isset( $_GET['et_fb'] ) || isset( $_GET['preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return false;
	}
	return (bool) apply_filters( 'inversa_loader_enabled', true );
}

/**
 * Marcado del loader. El anillo se dibuja como barra de progreso y la figura arranca en la vertical recta.
 *
 * @return string
 */
function inversa_loader_markup() {
	$d = inversa_svg_data();
	$c = 'cx="420.5" cy="297.5" r="219" fill="none" stroke="currentColor" stroke-width="9"';

	$svg  = '<svg id="inv-loader-seal" viewBox="' . esc_attr( $d['seal_viewbox'] ) . '" role="img" aria-label="Inversa">';
	$svg .= '<circle id="inv-ld-track" ' . $c . ' opacity=".18"/>';
	$svg .= '<circle id="inv-ld-progress" ' . $c . ' pathLength="1" stroke-dasharray="1" stroke-dashoffset="1" transform="rotate(-90 420.5 297.5)"/>';
	$svg .= '<g fill="currentColor">';
	$svg .= '<path id="inv-ld-ring" d="' . esc_attr( $d['ring'] ) . '" opacity="0"/>';
	$svg .= '<g id="inv-ld-arcs">' . inversa_paths( $d['arcs'] ) . '</g>';
	$svg .= '<g id="inv-ld-rays">' . inversa_paths( $d['rays'] ) . '</g>';
	$svg .= '<g id="inv-ld-horizon">' . inversa_paths( $d['horizon'] ) . '</g>';
	$svg .= '<g id="inv-ld-waves">' . inversa_paths( $d['waves'] ) . '</g>';
	$svg .= '<g id="inv-ld-dots">' . inversa_paths( $d['dots'] ) . '</g>';
	$svg .= '<path data-fig d="' . esc_attr( $d['figs']['4'] ) . '"/>';
	$svg .= '<path data-flow d="' . esc_attr( $d['outer']['4'] ) . '" opacity="0"/>';
	$svg .= '</g></svg>';

	return '<div id="inversa-loader" aria-hidden="true"><div class="inv-ld-count" id="inv-ld-count">0</div>' . $svg . '</div>';
}

/**
 * Limpia una medida CSS de un atributo de shortcode. Un número solo se toma como px ("160" → "160px").
 *
 * @param string $value Medida tal como la escribe quien edita.
 * @return string
 */
function inversa_css_length( $value ) {
	$value = trim( preg_replace( '/[^a-z0-9.,()%+\- ]/i', '', (string) $value ) );
	return is_numeric( $value ) ? $value . 'px' : $value;
}
