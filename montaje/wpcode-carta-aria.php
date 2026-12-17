// MAP · Carta: telemetría con aria-hidden (16 de diciembre de 2026). Se usa una sola vez y se desactiva.
// Paso anterior de este snippet (panel del Astillero): código en GitHub, montaje/wpcode-astillero-carta.php.
// /?map_carta_aria=1 → la placa de lecturas (Lat, Lon, Frec, Alt, Marc.) queda fuera de los lectores de pantalla, en la portada (Elementor) y en plana.html.
// Los NOTAM duplicados ya tenían aria-hidden y tabindex="-1": no se tocan. Copias: _map_elementor_antes_aria y plana.html.antes-aria.
add_action( 'wp_loaded', function () {
	if ( empty( $_GET['map_carta_aria'] ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$viejo   = '<dl class="placa lecturas" aria-live="off">';
	$nuevo   = '<dl class="placa lecturas" aria-hidden="true">';
	$informe = array();

	$portada = (int) get_option( 'page_on_front' );
	$crudo   = get_post_meta( $portada, '_elementor_data', true );
	$datos   = is_array( $crudo ) ? $crudo : json_decode( (string) $crudo, true );
	$cambios = 0;
	$recorrer = function ( &$elementos ) use ( &$recorrer, $viejo, $nuevo, &$cambios ) {
		foreach ( $elementos as &$el ) {
			if ( isset( $el['settings']['html'] ) && false !== strpos( $el['settings']['html'], $viejo ) ) {
				$n = 0;
				$el['settings']['html'] = str_replace( $viejo, $nuevo, $el['settings']['html'], $n );
				$cambios += $n;
			}
			if ( ! empty( $el['elements'] ) ) {
				$recorrer( $el['elements'] );
			}
		}
	};
	if ( is_array( $datos ) ) {
		$recorrer( $datos );
	}
	if ( $cambios ) {
		if ( ! get_post_meta( $portada, '_map_elementor_antes_aria', true ) ) {
			update_post_meta( $portada, '_map_elementor_antes_aria', wp_slash( is_array( $crudo ) ? wp_json_encode( $crudo ) : $crudo ) );
		}
		update_post_meta( $portada, '_elementor_data', wp_slash( wp_json_encode( $datos ) ) );
		delete_post_meta( $portada, '_elementor_element_cache' );
		if ( class_exists( '\Elementor\Plugin' ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}
	$informe[] = 'Portada (página ' . $portada . '): ' . $cambios . ' cambio.';

	$ruta = wp_upload_dir()['basedir'] . '/2026/carta/plana.html';
	$txt  = file_exists( $ruta ) ? file_get_contents( $ruta ) : '';
	$n    = 0;
	$out  = str_replace( $viejo, $nuevo, $txt, $n );
	if ( $n ) {
		if ( ! file_exists( $ruta . '.antes-aria' ) ) {
			copy( $ruta, $ruta . '.antes-aria' );
		}
		file_put_contents( $ruta, $out );
	}
	$informe[] = 'plana.html: ' . $n . ' cambio.';

	if ( function_exists( 'rocket_clean_domain' ) ) {
		rocket_clean_domain();
		$informe[] = 'Caché de WP Rocket limpiada.';
	}
	wp_die( '<h1>Carta: aria-hidden</h1><p>' . implode( '</p><p>', array_map( 'esc_html', $informe ) ) . '</p><p>Ya puede desactivar este snippet.</p>' );
} );
