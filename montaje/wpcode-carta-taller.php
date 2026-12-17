// MAP · Carta: «Taller de Refrigeración de Gargantas» (17 de diciembre de 2026). Se usa una sola vez y se desactiva.
// Pasos anteriores de este snippet: montaje/wpcode-astillero-carta.php y montaje/wpcode-carta-aria.php (GitHub).
// /?map_carta_taller=1 → la zona de nubes «Taller» pasa a ser la marca «Taller de Refrigeración de Gargantas», sin nubes, con botón al mapa de cantinas.
// Cambia carta.js y plana.html (copias .antes-taller) y sube la versión de carta.js en la portada (copia en la meta _map_elementor_antes_taller).
// Si algún texto no aparece exactamente una vez en un archivo, ese archivo no se toca.
add_action( 'wp_loaded', function () {
	if ( empty( $_GET['map_carta_taller'] ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$base     = wp_upload_dir()['basedir'] . '/2026/carta/';
	// La lista de cambios vive en GitHub (el cortafuegos no deja guardar código de la carta dentro de WPCode).
	$url = 'https://raw.githubusercontent.com/unticohostinado/map-landing-prueba/13b54c10c3ae4688bbcd79d70698515cf8554b6f/montaje/taller-reemplazos.json';
	$res = wp_remote_get( $url, array( 'timeout' => 30 ) );
	$archivos = is_wp_error( $res ) ? null : json_decode( wp_remote_retrieve_body( $res ), true );
	if ( ! is_array( $archivos ) || empty( $archivos['carta.js'] ) || empty( $archivos['plana.html'] ) ) {
		wp_die( 'No se pudo leer la lista de cambios desde GitHub. No se tocó nada.' );
	}
	$informe = array();
	foreach ( $archivos as $nombre => $cambios ) {
		$ruta = $base . $nombre;
		$txt  = file_exists( $ruta ) ? file_get_contents( $ruta ) : '';
		if ( '' === $txt ) {
			$informe[] = $nombre . ': no existe.';
			continue;
		}
		if ( false !== strpos( $txt, 'puerta:true' ) ) {
			$informe[] = $nombre . ': ya tenía el cambio.';
			continue;
		}
		$malos = array();
		foreach ( $cambios as $i => $c ) {
			if ( 1 !== substr_count( $txt, $c[0] ) ) {
				$malos[] = $i + 1;
			}
		}
		if ( $malos ) {
			$informe[] = $nombre . ': NO se tocó. No calzan los cambios ' . implode( ', ', $malos ) . '.';
			continue;
		}
		foreach ( $cambios as $c ) {
			$txt = str_replace( $c[0], $c[1], $txt );
		}
		if ( ! file_exists( $ruta . '.antes-taller' ) ) {
			copy( $ruta, $ruta . '.antes-taller' );
		}
		file_put_contents( $ruta, $txt );
		$informe[] = $nombre . ': ' . count( $cambios ) . ' cambios puestos.';
	}

	// versión nueva de carta.js en la portada, para que nadie se quede con la copia vieja del navegador
	$viejo   = 'carta.js?v=20261106c';
	$nuevo   = 'carta.js?v=20261217a';
	$portada = (int) get_option( 'page_on_front' );
	$crudo   = get_post_meta( $portada, '_elementor_data', true );
	$datos   = is_array( $crudo ) ? $crudo : json_decode( (string) $crudo, true );
	$n_total = 0;
	$recorrer = function ( &$elementos ) use ( &$recorrer, $viejo, $nuevo, &$n_total ) {
		foreach ( $elementos as &$el ) {
			if ( isset( $el['settings']['html'] ) && false !== strpos( $el['settings']['html'], $viejo ) ) {
				$n = 0;
				$el['settings']['html'] = str_replace( $viejo, $nuevo, $el['settings']['html'], $n );
				$n_total += $n;
			}
			if ( ! empty( $el['elements'] ) ) {
				$recorrer( $el['elements'] );
			}
		}
	};
	if ( is_array( $datos ) ) {
		$recorrer( $datos );
	}
	if ( $n_total ) {
		if ( ! get_post_meta( $portada, '_map_elementor_antes_taller', true ) ) {
			update_post_meta( $portada, '_map_elementor_antes_taller', wp_slash( is_array( $crudo ) ? wp_json_encode( $crudo ) : $crudo ) );
		}
		update_post_meta( $portada, '_elementor_data', wp_slash( wp_json_encode( $datos ) ) );
		delete_post_meta( $portada, '_elementor_element_cache' );
		if ( class_exists( '\Elementor\Plugin' ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}
	$informe[] = 'Portada (página ' . $portada . '): versión de carta.js cambiada ' . $n_total . ' vez.';

	if ( function_exists( 'rocket_clean_domain' ) ) {
		rocket_clean_domain();
		$informe[] = 'Caché de WP Rocket limpiada.';
	}
	wp_die( '<h1>Carta: Taller de Refrigeración de Gargantas</h1><p>' . implode( '</p><p>', array_map( 'esc_html', $informe ) ) . '</p><p>Ya puede desactivar este snippet.</p>' );
} );
