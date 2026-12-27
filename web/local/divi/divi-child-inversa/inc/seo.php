<?php
/**
 * SEO local y GEO: JSON-LD del estudio, robots.txt para bots de IA y /llms.txt.
 *
 * Los datos del estudio se pueden ajustar con el filtro 'inversa_business_data'.
 *
 * @package Inversa
 */

defined( 'ABSPATH' ) || exit;

/**
 * Datos del estudio (fuente: folleto de apertura e Instagram).
 *
 * @return array
 */
function inversa_business_data() {
	return apply_filters(
		'inversa_business_data',
		array(
			'name'        => 'Inversa Estudio',
			'description' => 'Estudio de handstands, yoga y movimiento frente al mar en Poblenou, Barcelona. Clases desde cero hasta niveles avanzados, talleres, retiros y formaciones.',
			'street'      => 'Passeig de Garcia Fària, 21',
			'locality'    => 'Barcelona',
			'region'      => 'Cataluña',
			'country'     => 'ES',
			'phone'       => '+34664193880',
			'email'       => 'hola@inversaestudio.com',
			'instagram'   => 'https://www.instagram.com/inversa.bcn/',
			'languages'   => array( 'es', 'ca', 'en' ),
		)
	);
}

/**
 * JSON-LD: negocio local (SportsActivityLocation). Convive con el grafo de Yoast.
 */
function inversa_print_business_schema() {
	if ( is_admin() ) {
		return;
	}
	$b      = inversa_business_data();
	$schema = array(
		'@context'          => 'https://schema.org',
		'@type'             => 'SportsActivityLocation',
		'@id'               => home_url( '/#estudio' ),
		'name'              => $b['name'],
		'description'       => $b['description'],
		'url'               => home_url( '/' ),
		'logo'              => INVERSA_URI . '/assets/img/inversa-sello.png',
		'telephone'         => $b['phone'],
		'email'             => $b['email'],
		'address'           => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $b['street'],
			'addressLocality' => $b['locality'],
			'addressRegion'   => $b['region'],
			'addressCountry'  => $b['country'],
		),
		'areaServed'        => 'Poblenou, Barcelona',
		'knowsLanguage'     => $b['languages'],
		'sameAs'            => array( $b['instagram'] ),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'inversa_print_business_schema', 30 );

/**
 * robots.txt virtual: permite explícitamente los bots de los asistentes de IA.
 * Ojo: si en el servidor hay un robots.txt físico, WordPress no usa este filtro.
 */
function inversa_robots_txt( $output, $public ) {
	if ( ! $public ) {
		return $output;
	}
	$bots = array( 'GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'PerplexityBot', 'ClaudeBot', 'Claude-SearchBot', 'Google-Extended' );
	$out  = "\n# Asistentes de IA: Inversa quiere aparecer en sus respuestas.\n";
	foreach ( $bots as $bot ) {
		$out .= "User-agent: {$bot}\nAllow: /\n\n";
	}
	return $output . $out;
}
add_filter( 'robots_txt', 'inversa_robots_txt', 20, 2 );

/**
 * /llms.txt: resumen en Markdown para asistentes de IA (texto en llms.txt del tema).
 */
function inversa_register_llms_rewrite() {
	add_rewrite_rule( '^llms\.txt$', 'index.php?inversa_llms=1', 'top' );
}
add_action( 'init', 'inversa_register_llms_rewrite' );

function inversa_llms_query_var( $vars ) {
	$vars[] = 'inversa_llms';
	return $vars;
}
add_filter( 'query_vars', 'inversa_llms_query_var' );

function inversa_serve_llms() {
	if ( ! get_query_var( 'inversa_llms' ) ) {
		return;
	}
	$file = INVERSA_DIR . '/llms.txt';
	if ( ! file_exists( $file ) ) {
		status_header( 404 );
		exit;
	}
	header( 'Content-Type: text/markdown; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	$text = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	echo str_replace( '{{home}}', untrailingslashit( home_url() ), $text ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- texto plano propio.
	exit;
}
add_action( 'template_redirect', 'inversa_serve_llms' );
