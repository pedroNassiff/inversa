<?php
/**
 * Inversa (Divi child) — arranque del tema.
 *
 * Qué hace:
 * - Carga los estilos de Divi y los propios (tokens, fuentes locales, componentes).
 * - Carga GSAP alojado en el tema (sin CDN) y el JS del sello y del movimiento.
 * - Registra los shortcodes para usar dentro de Divi (sello, logo, separadores, figuras, Eversports, loader).
 * - Agrega SEO/GEO: JSON-LD del estudio, robots.txt para bots de IA y /llms.txt.
 *
 * @package Inversa
 */

defined( 'ABSPATH' ) || exit;

define( 'INVERSA_VERSION', '0.1.0' );
define( 'INVERSA_DIR', get_stylesheet_directory() );
define( 'INVERSA_URI', get_stylesheet_directory_uri() );

require_once INVERSA_DIR . '/inc/helpers.php';
require_once INVERSA_DIR . '/inc/shortcodes.php';
require_once INVERSA_DIR . '/inc/eversports.php';
require_once INVERSA_DIR . '/inc/seo.php';

/**
 * Estilos y scripts del front.
 */
function inversa_enqueue_assets() {
	wp_enqueue_style( 'divi-parent', get_template_directory_uri() . '/style.css', array(), INVERSA_VERSION );
	wp_enqueue_style( 'inversa', INVERSA_URI . '/assets/css/inversa.css', array( 'divi-parent' ), INVERSA_VERSION );

	// GSAP 3.13 (licencia estándar de GSAP, gratuita, plugins incluidos) alojado en el tema.
	wp_register_script( 'gsap', INVERSA_URI . '/assets/vendor/gsap.min.js', array(), '3.13.0', true );
	wp_register_script( 'gsap-scrolltrigger', INVERSA_URI . '/assets/vendor/ScrollTrigger.min.js', array( 'gsap' ), '3.13.0', true );
	wp_register_script( 'gsap-morphsvg', INVERSA_URI . '/assets/vendor/MorphSVGPlugin.min.js', array( 'gsap' ), '3.13.0', true );
	wp_register_script( 'inversa-seal-data', INVERSA_URI . '/assets/js/inversa-seal-data.js', array(), INVERSA_VERSION, true );

	wp_enqueue_script(
		'inversa',
		INVERSA_URI . '/assets/js/inversa.js',
		array( 'gsap', 'gsap-scrolltrigger', 'gsap-morphsvg', 'inversa-seal-data' ),
		INVERSA_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'inversa_enqueue_assets', 20 );

/**
 * Precarga de las fuentes que se ven arriba del pliegue.
 */
function inversa_preload_fonts() {
	$fonts = array( 'Geloura-Regular.woff2', 'Juturu-Blaarr-Light.woff2' );
	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( INVERSA_URI . '/assets/fonts/' . $font )
		);
	}
}
add_action( 'wp_head', 'inversa_preload_fonts', 1 );

/**
 * Antes de pintar: si el loader ya se vio en esta sesión, se oculta sin parpadeo.
 */
function inversa_loader_session_flag() {
	if ( ! inversa_loader_enabled() ) {
		return;
	}
	echo "<script>try{if(sessionStorage.getItem('inv-loader-seen')||matchMedia('(prefers-reduced-motion: reduce)').matches){document.documentElement.classList.add('inv-loader-skip')}}catch(e){}</script>\n";
}
add_action( 'wp_head', 'inversa_loader_session_flag', 2 );

/**
 * Loader del sello: solo en la home, nunca dentro del builder de Divi.
 */
function inversa_print_loader() {
	if ( inversa_loader_enabled() ) {
		echo inversa_loader_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG propio, generado en el tema.
	}
}
add_action( 'wp_body_open', 'inversa_print_loader', 1 );

/**
 * Registro de reglas para /llms.txt al activar el tema.
 */
function inversa_activate() {
	inversa_register_llms_rewrite();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'inversa_activate' );
