<?php
/**
 * Shortcodes para usar dentro de Divi (módulo Código o Texto).
 *
 * [inversa_brand]                          Logo horizontal (sello + wordmark) con el hover del sello. Para el header del Theme Builder.
 * [inversa_seal rest="4" size="92" color="cacao" label=""]
 *                                          Sello animable. rest: logo | 2 | 3 | 4. En una card con clase "inv-card" el hover de la card lo anima.
 * [inversa_sep n="1" color="rosa" bg="arena" height="clamp(30px,4.2vw,58px)"]
 *                                          Línea ondulada que se dibuja al entrar en pantalla (separador de secciones).
 * [inversa_figure n="2" floor="1" color="caqui" parallax="1"]
 *                                          Figura del brand book. floor = línea de piso bajo las manos; parallax = se mueve contra el scroll.
 * [inversa_invert n="4" color="bordo" height="110px"]
 *                                          Figura que gira 180° al entrar en pantalla: la firma "inversa".
 * [inversa_wave_text text="· una comunidad viva y en movimiento ·" color="caqui"]
 *                                          Texto real sobre una curva, que corre con el scroll.
 *
 * @package Inversa
 */

defined( 'ABSPATH' ) || exit;

/**
 * Logo horizontal con hover.
 */
function inversa_sc_brand( $atts ) {
	$atts = shortcode_atts(
		array(
			'href'  => home_url( '/' ),
			'color' => 'arena',
			'size'  => '46',
		),
		$atts,
		'inversa_brand'
	);
	$size = absint( $atts['size'] ) ? absint( $atts['size'] ) : 46;
	$seal = inversa_seal_svg( 'logo', array( 'id' => 'inv-header-seal', 'class' => 'inv-brand__seal' ) );

	return sprintf(
		'<a class="inv-brand" href="%1$s" style="color:%2$s;--inv-brand-size:%3$dpx" aria-label="%4$s">%5$s%6$s</a>',
		esc_url( $atts['href'] ),
		esc_attr( inversa_color( $atts['color'] ) ),
		$size,
		esc_attr__( 'Inversa, inicio', 'inversa' ),
		$seal,
		inversa_wordmark_svg()
	);
}
add_shortcode( 'inversa_brand', 'inversa_sc_brand' );

/**
 * Sello animable suelto.
 */
function inversa_sc_seal( $atts ) {
	$atts = shortcode_atts(
		array(
			'rest'  => 'logo',
			'size'  => '92',
			'color' => 'cacao',
			'label' => '',
		),
		$atts,
		'inversa_seal'
	);
	$size = absint( $atts['size'] ) ? absint( $atts['size'] ) : 92;
	return sprintf(
		'<span class="inv-seal-wrap" style="width:%1$dpx;height:%1$dpx;color:%2$s">%3$s</span>',
		$size,
		esc_attr( inversa_color( $atts['color'] ) ),
		inversa_seal_svg( sanitize_key( $atts['rest'] ), array( 'label' => sanitize_text_field( $atts['label'] ) ) )
	);
}
add_shortcode( 'inversa_seal', 'inversa_sc_seal' );

/**
 * Separador ondulado.
 */
function inversa_sc_sep( $atts ) {
	$atts = shortcode_atts(
		array(
			'n'      => '1',
			'color'  => 'rosa',
			'bg'     => 'transparent',
			'height' => 'clamp(30px,4.2vw,58px)',
		),
		$atts,
		'inversa_sep'
	);
	$height = inversa_css_length( $atts['height'] );
	return sprintf(
		'<div class="inv-sep-wrap" style="background:%1$s">%2$s</div>',
		esc_attr( inversa_color( $atts['bg'] ) ),
		inversa_line_svg( absint( $atts['n'] ), 'inv-sep', 'height:' . $height . ';color:' . inversa_color( $atts['color'] ) )
	);
}
add_shortcode( 'inversa_sep', 'inversa_sc_sep' );

/**
 * Figura grande, opcionalmente con piso y parallax.
 */
function inversa_sc_figure( $atts ) {
	$atts = shortcode_atts(
		array(
			'n'        => '2',
			'floor'    => '0',
			'color'    => 'caqui',
			'floor_color' => 'rosa',
			'parallax' => '0',
			'height'   => 'min(78vh,720px)',
			'class'    => '',
		),
		$atts,
		'inversa_figure'
	);
	$classes = 'inv-figure-wrap ' . sanitize_html_class( $atts['class'] );
	if ( '1' === $atts['parallax'] ) {
		$classes .= ' inv-parallax';
	}
	$floor = '1' === $atts['floor']
		? inversa_line_svg( 3, 'inv-floor', 'color:' . inversa_color( $atts['floor_color'] ) )
		: '';
	return sprintf(
		'<div class="%1$s" style="color:%2$s;height:%5$s">%3$s%4$s</div>',
		esc_attr( trim( $classes ) ),
		esc_attr( inversa_color( $atts['color'] ) ),
		inversa_figure_svg( absint( $atts['n'] ), 'inv-figure--big' ),
		$floor,
		esc_attr( inversa_css_length( $atts['height'] ) )
	);
}
add_shortcode( 'inversa_figure', 'inversa_sc_figure' );

/**
 * Figura que se invierte al entrar en pantalla.
 */
function inversa_sc_invert( $atts ) {
	$atts   = shortcode_atts(
		array(
			'n'      => '4',
			'color'  => 'bordo',
			'height' => '110px',
		),
		$atts,
		'inversa_invert'
	);
	$height = inversa_css_length( $atts['height'] );
	return sprintf(
		'<span class="inv-invert" style="color:%1$s;height:%2$s">%3$s</span>',
		esc_attr( inversa_color( $atts['color'] ) ),
		esc_attr( $height ),
		inversa_figure_svg( absint( $atts['n'] ) )
	);
}
add_shortcode( 'inversa_invert', 'inversa_sc_invert' );

/**
 * Texto sobre una ola.
 */
function inversa_sc_wave_text( $atts ) {
	static $i = 0;
	$i++;
	$atts = shortcode_atts(
		array(
			'text'  => '· una comunidad viva y en movimiento · un espacio donde reconectar lo que nunca debió sentirse separado ·',
			'color' => 'caqui',
		),
		$atts,
		'inversa_wave_text'
	);
	$id = 'inv-wave-path-' . $i;
	return sprintf(
		'<svg class="inv-wave-text" viewBox="0 0 1440 120" aria-hidden="true" focusable="false" style="color:%1$s"><path id="%2$s" d="M-40 86 C 180 40, 340 110, 560 72 S 920 30, 1100 70 S 1380 100, 1500 60" fill="none"/><text fill="currentColor"><textPath href="#%2$s" startOffset="4%%">%3$s</textPath></text></svg>',
		esc_attr( inversa_color( $atts['color'] ) ),
		esc_attr( $id ),
		esc_html( $atts['text'] )
	);
}
add_shortcode( 'inversa_wave_text', 'inversa_sc_wave_text' );
