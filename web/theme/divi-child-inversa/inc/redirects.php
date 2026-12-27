<?php
/**
 * Redirecciones 301 del sitio nuevo. Los talleres viven en Formaciones y Retiros.
 */
function inversa_redirects() {
	if ( is_page( 'talleres' ) ) {
		wp_safe_redirect( home_url( '/retiros/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'inversa_redirects' );
