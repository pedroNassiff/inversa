<?php
/**
 * Retiro: barra superior con el aviso y popup de presentación. Solo en /retiros/.
 * Los textos están acá (no en la página) para poder cambiarlos sin tocar Divi.
 */

// Interruptor: false = barra y popup apagados (el código queda listo para activar más adelante).
const INVERSA_RETIRO_ON = false;

function inversa_retiro_activo() {
	return INVERSA_RETIRO_ON && is_page( 'retiros' );
}

function inversa_retiro_enqueue() {
	if ( ! inversa_retiro_activo() ) {
		return;
	}
	wp_enqueue_style( 'inversa-retiro', INVERSA_URI . '/assets/css/retiro.css', array( 'inversa' ), INVERSA_VERSION );
	wp_enqueue_script( 'inversa-retiro', INVERSA_URI . '/assets/js/retiro.js', array(), INVERSA_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'inversa_retiro_enqueue', 30 );

function inversa_retiro_wa( $texto ) {
	return 'https://wa.me/34664193880?text=' . rawurlencode( $texto );
}

function inversa_retiro_markup() {
	if ( ! inversa_retiro_activo() ) {
		return;
	}
	$wa_info = inversa_retiro_wa( 'Hola, quiero info del retiro Stillness (4-7 de diciembre).' );
	$msgs = array(
		'Retiro Stillness · 4–7 de diciembre · Desrius, Cataluña',
		'Solo quedan 6 lugares',
	);
	?>
	<div class="inv-retiro-bar" id="inv-retiro-bar" role="region" aria-label="Aviso del retiro">
		<div class="inv-retiro-bar__track">
			<?php foreach ( array_merge( $msgs, $msgs ) as $m ) : ?>
				<span><?php echo esc_html( $m ); ?></span>
			<?php endforeach; ?>
		</div>
		<a class="inv-retiro-bar__cta" href="<?php echo esc_url( $wa_info ); ?>" target="_blank" rel="noopener">Escribinos</a>
	</div>

	<div class="inv-retiro-pop" id="inv-retiro-pop" role="dialog" aria-modal="true" aria-labelledby="inv-retiro-pop-h" hidden>
		<div class="inv-retiro-pop__box">
			<button class="inv-retiro-pop__x" type="button" aria-label="Cerrar">×</button>
			<p class="inv-retiro-pop__kicker">Inversa Retreats</p>
			<h2 id="inv-retiro-pop-h">Stillness</h2>
			<p class="inv-retiro-pop__dates">4–7 de diciembre</p>
			<p class="inv-retiro-pop__lead">Handstands, flexibilidad, cerámica y pausa. Cuatro días para entrenar, aprender, compartir y jugar, en un grupo pequeño.</p>
			<ul class="inv-retiro-pop__data">
				<li>Desrius, Cataluña</li>
				<li>Posibilidad de acampar en furgo</li>
				<li>Solo quedan 6 lugares</li>
			</ul>
			<a class="inv-retiro-pop__cta" href="<?php echo esc_url( $wa_info ); ?>" target="_blank" rel="noopener">Pedir info por WhatsApp</a>
		</div>
	</div>
	<?php
}
add_action( 'wp_body_open', 'inversa_retiro_markup', 5 );
