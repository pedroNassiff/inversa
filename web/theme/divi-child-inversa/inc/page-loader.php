<?php
/**
 * Herramientas → Inversa · Páginas
 *
 * Carga los layouts del prototipo (theme/divi-child-inversa/layouts/*.txt, generados por
 * docs/divi/build_prototipo.py) en las páginas de WordPress y en el header/footer del Theme Builder,
 * sin importar JSON a mano en Divi.
 *
 * - Crea las páginas que no existen (Formaciones, Alquiler, Journal).
 * - Antes de reemplazar, guarda el contenido anterior en _inversa_prev_content (además de la revisión de WP),
 *   y "Restaurar" lo vuelve a poner.
 * - Al terminar, borra el CSS estático de Divi.
 * - En producción pide escribir el dominio para confirmar.
 *
 * @package DiviChildInversa
 */

defined( 'ABSPATH' ) || exit;

/**
 * Páginas que maneja la herramienta: clave => slug, título (al crearla), layout y tipo.
 *
 * @return array<string, array{slug:string, title:string, layout:string, type:string}>
 */
function inversa_pages_map() {
	return apply_filters(
		'inversa_pages_map',
		array(
			'header'      => array( 'slug' => '', 'title' => 'Header (Theme Builder)', 'layout' => 'header', 'type' => 'tb_header' ),
			'footer'      => array( 'slug' => '', 'title' => 'Footer (Theme Builder)', 'layout' => 'footer', 'type' => 'tb_footer' ),
			'inicio'      => array( 'slug' => '', 'title' => 'Inicio', 'layout' => 'inicio', 'type' => 'front' ),
			'clases'      => array( 'slug' => 'nuestras-clases', 'title' => 'Nuestras clases', 'layout' => 'clases', 'type' => 'page' ),
			'retiros'     => array( 'slug' => 'retiros', 'title' => 'Retiros', 'layout' => 'retiros', 'type' => 'page' ),
			'contacto'    => array( 'slug' => 'contacto', 'title' => 'Contacto', 'layout' => 'contacto', 'type' => 'page' ),
			'somos'       => array( 'slug' => 'bio', 'title' => 'Somos', 'layout' => 'somos', 'type' => 'page' ),
			'formaciones' => array( 'slug' => 'formaciones', 'title' => 'Formaciones', 'layout' => 'formaciones', 'type' => 'page' ),
			'alquiler'    => array( 'slug' => 'alquiler', 'title' => 'Alquiler de sala', 'layout' => 'alquiler', 'type' => 'page' ),
			'journal'     => array( 'slug' => 'journal', 'title' => 'Journal', 'layout' => 'journal', 'type' => 'page' ),
		)
	);
}

/**
 * ¿Es el sitio de producción? (el staging es un subdominio).
 */
function inversa_is_production_host() {
	$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	return in_array( $host, array( 'inversaestudio.com', 'www.inversaestudio.com' ), true );
}

/**
 * Post donde va cada layout. 0 si no existe.
 *
 * @param array $item Entrada de inversa_pages_map().
 * @return int
 */
function inversa_target_id( $item ) {
	switch ( $item['type'] ) {
		case 'front':
			return (int) get_option( 'page_on_front' );
		case 'tb_header':
		case 'tb_footer':
			$templates = get_posts(
				array(
					'post_type'      => 'et_template',
					'post_status'    => 'any',
					'posts_per_page' => 1,
					'meta_key'       => '_et_default', // phpcs:ignore WordPress.DB.SlowDBQuery -- una consulta en una pantalla de admin.
					'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
					'fields'         => 'ids',
				)
			);
			if ( ! $templates ) {
				return 0;
			}
			$key = 'tb_header' === $item['type'] ? '_et_header_layout_id' : '_et_footer_layout_id';
			return (int) get_post_meta( $templates[0], $key, true );
		default:
			$page = get_page_by_path( $item['slug'], OBJECT, 'page' );
			return $page ? (int) $page->ID : 0;
	}
}

/**
 * Contenido del layout generado.
 *
 * @param string $layout Nombre del archivo en layouts/.
 * @return string|null
 */
function inversa_layout_content( $layout ) {
	$file = INVERSA_DIR . '/layouts/' . sanitize_file_name( $layout ) . '.txt';
	return is_readable( $file ) ? (string) file_get_contents( $file ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions -- archivo local del tema.
}

/**
 * Estado de una entrada: no existe, contenido anterior, diseño nuevo (actualizado o desactualizado).
 *
 * @param array $item Entrada de inversa_pages_map().
 * @return array{id:int, label:string, can_restore:bool}
 */
function inversa_page_status( $item ) {
	$id = inversa_target_id( $item );
	if ( ! $id || ! get_post( $id ) ) {
		$label = in_array( $item['type'], array( 'tb_header', 'tb_footer', 'front' ), true )
			? 'No encontrado (asignalo en Divi una vez)'
			: 'No existe: se crea al cargar';
		return array( 'id' => 0, 'label' => $label, 'can_restore' => false );
	}
	$content = (string) get_post_field( 'post_content', $id );
	$layout  = inversa_layout_content( $item['layout'] );
	if ( null !== $layout && $content === $layout ) {
		$label = 'Diseño nuevo, al día';
	} elseif ( false !== strpos( $content, 'inv-p' ) ) {
		$label = 'Diseño nuevo, hay una versión más reciente';
	} else {
		$label = 'Contenido anterior';
	}
	return array(
		'id'          => $id,
		'label'       => $label,
		'can_restore' => '' !== (string) get_post_meta( $id, '_inversa_prev_content', true ),
	);
}

/**
 * Escribe contenido en un post sin que kses toque el SVG (la acción es solo para administradores).
 *
 * @param int    $id      Post.
 * @param string $content Contenido.
 * @return true|WP_Error
 */
function inversa_write_content( $id, $content ) {
	kses_remove_filters();
	$res = wp_update_post( array( 'ID' => $id, 'post_content' => wp_slash( $content ) ), true );
	kses_init_filters();
	if ( is_wp_error( $res ) ) {
		return $res;
	}
	update_post_meta( $id, '_et_pb_use_builder', 'on' );
	// Divi guarda qué módulos usa cada página para cargar solo su CSS/JS: se recalcula con el contenido nuevo.
	delete_post_meta( $id, '_et_dynamic_cached_shortcodes' );
	delete_post_meta( $id, '_et_dynamic_cached_attributes' );
	return true;
}

/**
 * Carga un layout. Devuelve un mensaje para mostrar.
 *
 * @param string $key Clave de inversa_pages_map().
 * @return string
 */
function inversa_load_page( $key ) {
	$map = inversa_pages_map();
	if ( ! isset( $map[ $key ] ) ) {
		return 'Página desconocida.';
	}
	$item    = $map[ $key ];
	$content = inversa_layout_content( $item['layout'] );
	if ( null === $content ) {
		return "{$item['title']}: falta layouts/{$item['layout']}.txt (corré docs/divi/build_prototipo.py y volvé a desplegar el tema).";
	}

	$id = inversa_target_id( $item );
	if ( ! $id ) {
		if ( 'page' !== $item['type'] ) {
			return "{$item['title']}: no hay una plantilla global en el Theme Builder o una página de inicio asignada. Asignala una vez en Divi y volvé a intentar.";
		}
		kses_remove_filters();
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $item['title'],
				'post_name'    => $item['slug'],
				'post_content' => wp_slash( $content ),
			),
			true
		);
		kses_init_filters();
		if ( is_wp_error( $id ) ) {
			return "{$item['title']}: " . $id->get_error_message();
		}
		update_post_meta( $id, '_et_pb_use_builder', 'on' );
		update_post_meta( $id, '_et_pb_page_layout', 'et_no_sidebar' );
		return "{$item['title']}: creada en /{$item['slug']}/.";
	}

	// La copia de seguridad se guarda una sola vez: "Restaurar" vuelve siempre al contenido de antes del rediseño.
	if ( '' === (string) get_post_meta( $id, '_inversa_prev_content', true ) ) {
		update_post_meta( $id, '_inversa_prev_content', wp_slash( (string) get_post_field( 'post_content', $id ) ) );
	}
	$res = inversa_write_content( $id, $content );
	if ( is_wp_error( $res ) ) {
		return "{$item['title']}: " . $res->get_error_message();
	}
	if ( 'page' === $item['type'] ) {
		update_post_meta( $id, '_et_pb_page_layout', 'et_no_sidebar' );
	}
	return "{$item['title']}: cargada.";
}

/**
 * Vuelve al contenido de antes del rediseño.
 *
 * @param string $key Clave de inversa_pages_map().
 * @return string
 */
function inversa_restore_page( $key ) {
	$map = inversa_pages_map();
	if ( ! isset( $map[ $key ] ) ) {
		return 'Página desconocida.';
	}
	$id   = inversa_target_id( $map[ $key ] );
	$prev = $id ? (string) get_post_meta( $id, '_inversa_prev_content', true ) : '';
	if ( '' === $prev ) {
		return "{$map[$key]['title']}: no hay contenido anterior guardado.";
	}
	$res = inversa_write_content( $id, $prev );
	if ( is_wp_error( $res ) ) {
		return "{$map[$key]['title']}: " . $res->get_error_message();
	}
	delete_post_meta( $id, '_inversa_prev_content' );
	return "{$map[$key]['title']}: restaurada al contenido anterior.";
}

/**
 * Borra el CSS estático que genera Divi (si no, sigue sirviendo el de antes).
 */
function inversa_clear_divi_cache() {
	if ( class_exists( 'ET_Core_PageResource' ) && method_exists( 'ET_Core_PageResource', 'remove_static_resources' ) ) {
		ET_Core_PageResource::remove_static_resources( 'all', 'all' );
	}
	if ( function_exists( 'et_core_clear_wp_cache' ) ) {
		et_core_clear_wp_cache();
	}
}

/**
 * Procesa los botones (admin-post.php?action=inversa_paginas).
 */
function inversa_pages_handle() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Sin permisos.' );
	}
	check_admin_referer( 'inversa_paginas' );

	$op  = isset( $_POST['op'] ) ? sanitize_key( wp_unslash( $_POST['op'] ) ) : '';
	$key = isset( $_POST['key'] ) ? sanitize_key( wp_unslash( $_POST['key'] ) ) : '';
	$msg = array();

	if ( inversa_is_production_host() ) {
		$confirm = isset( $_POST['confirm'] ) ? sanitize_text_field( wp_unslash( $_POST['confirm'] ) ) : '';
		if ( 'inversaestudio.com' !== $confirm ) {
			$msg[] = 'Esto es producción: escribí inversaestudio.com en la casilla de confirmación.';
			$op    = '';
		}
	}

	if ( 'load' === $op ) {
		$msg[] = inversa_load_page( $key );
	} elseif ( 'load_all' === $op ) {
		foreach ( array_keys( inversa_pages_map() ) as $k ) {
			$msg[] = inversa_load_page( $k );
		}
	} elseif ( 'restore' === $op ) {
		$msg[] = inversa_restore_page( $key );
	}
	if ( in_array( $op, array( 'load', 'load_all', 'restore' ), true ) ) {
		inversa_clear_divi_cache();
		$msg[] = 'CSS estático de Divi borrado.';
	}

	set_transient( 'inversa_paginas_msg_' . get_current_user_id(), $msg, 120 );
	wp_safe_redirect( admin_url( 'tools.php?page=inversa-paginas' ) );
	exit;
}
add_action( 'admin_post_inversa_paginas', 'inversa_pages_handle' );

/**
 * Pantalla de la herramienta.
 */
function inversa_pages_screen() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$msg = get_transient( 'inversa_paginas_msg_' . get_current_user_id() );
	delete_transient( 'inversa_paginas_msg_' . get_current_user_id() );
	$prod = inversa_is_production_host();

	$button = function ( $op, $label, $key = '', $primary = false ) use ( $prod ) {
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline">';
		wp_nonce_field( 'inversa_paginas' );
		echo '<input type="hidden" name="action" value="inversa_paginas"><input type="hidden" name="op" value="' . esc_attr( $op ) . '">';
		echo '<input type="hidden" name="key" value="' . esc_attr( $key ) . '">';
		if ( $prod ) {
			echo '<input type="text" name="confirm" placeholder="inversaestudio.com" size="16"> ';
		}
		$confirm = 'restore' === $op ? 'Vuelve al contenido de antes del rediseño. ¿Seguro?' : 'Reemplaza el contenido por el diseño nuevo (el anterior queda guardado). ¿Seguro?';
		echo '<button class="button' . ( $primary ? ' button-primary' : '' ) . '" onclick="return confirm(\'' . esc_js( $confirm ) . '\')">' . esc_html( $label ) . '</button></form> ';
	};

	echo '<div class="wrap"><h1>Inversa · Páginas</h1>';
	echo '<p>Carga en WordPress el diseño generado desde el prototipo (<code>layouts/*.txt</code> del tema, versión <code>' . esc_html( INVERSA_VERSION ) . '</code>). El contenido anterior queda guardado y se puede restaurar.</p>';
	if ( $prod ) {
		echo '<div class="notice notice-warning"><p><strong>Producción.</strong> Cada acción pide escribir <code>inversaestudio.com</code>. Antes, hacé un backup desde el panel del hosting.</p></div>';
	}
	if ( $msg ) {
		echo '<div class="notice notice-success"><ul style="margin:.6em 0">';
		foreach ( (array) $msg as $m ) {
			echo '<li>' . esc_html( $m ) . '</li>';
		}
		echo '</ul></div>';
	}

	echo '<table class="widefat striped" style="max-width:980px"><thead><tr><th>Página</th><th>URL</th><th>Estado</th><th></th></tr></thead><tbody>';
	foreach ( inversa_pages_map() as $key => $item ) {
		$st  = inversa_page_status( $item );
		$url = $st['id'] && 'page' === get_post_type( $st['id'] ) ? get_permalink( $st['id'] ) : '';
		echo '<tr><td><strong>' . esc_html( $item['title'] ) . '</strong></td>';
		echo '<td>' . ( $url ? '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( wp_make_link_relative( $url ) ) . '</a>' : '—' ) . '</td>';
		echo '<td>' . esc_html( $st['label'] ) . '</td><td>';
		$button( 'load', 'Cargar diseño', $key );
		if ( $st['can_restore'] ) {
			$button( 'restore', 'Restaurar anterior', $key );
		}
		echo '</td></tr>';
	}
	echo '</tbody></table><p style="margin-top:16px">';
	$button( 'load_all', 'Cargar todo', '', true );
	echo '</p></div>';
}

/**
 * Entrada en Herramientas.
 */
function inversa_pages_menu() {
	add_management_page( 'Inversa · Páginas', 'Inversa · Páginas', 'manage_options', 'inversa-paginas', 'inversa_pages_screen' );
}
add_action( 'admin_menu', 'inversa_pages_menu' );
