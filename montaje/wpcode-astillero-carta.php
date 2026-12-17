// MAP · El Astillero en la carta (16 de diciembre de 2026). Se usa una sola vez y se desactiva.
// /?map_astillero_carta=1 → cambia el panel «Astillero» en la portada (Elementor), en plana.html y la línea de Contacto en la versión clásica.
// Guarda copias: plana.html.antes-astillero, clasica/index.html.antes-astillero y la meta _map_elementor_antes_astillero en la portada.
add_action( 'wp_loaded', function () {
	if ( empty( $_GET['map_astillero_carta'] ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$nuevo = '<section class="pliego" id="p-astillero" hidden role="dialog" aria-modal="true" aria-labelledby="t-ast">
    <div class="hoja">
      <div class="hoja-cab"><div><div class="eti">Busca sponsor · Serie MAP temporada 2</div><h2 id="t-ast">Astillero</h2></div><button class="cerrar" type="button" aria-label="Cerrar">✕</button></div>
      <p>En MAP, el sponsor funciona como en el skate. Respalda la obra. No la dirige.</p>
      <p>La segunda temporada ya tiene escaleta, con ocho episodios en cuatro actos. Lo que falta es el combustible, y ese lo pone el sponsor.</p>
      <div class="secciones"><a class="btn lleno" href="https://www.mapradiocr.com/astillero/" target="_blank" rel="noopener">Ir al Astillero</a></div>
    </div>
  </section>';
	$patron = '#<section class="pliego" id="p-astillero".*?</section>#s';
	$informe = array();

	// 1 · portada: el widget HTML de Elementor
	$portada = (int) get_option( 'page_on_front' );
	$crudo   = get_post_meta( $portada, '_elementor_data', true );
	$datos   = is_array( $crudo ) ? $crudo : json_decode( (string) $crudo, true );
	$cambios = 0;
	$recorrer = function ( &$elementos ) use ( &$recorrer, $patron, $nuevo, &$cambios ) {
		foreach ( $elementos as &$el ) {
			if ( isset( $el['settings']['html'] ) && false !== strpos( $el['settings']['html'], 'id="p-astillero"' ) ) {
				$n = 0;
				$el['settings']['html'] = preg_replace( $patron, $nuevo, $el['settings']['html'], 1, $n );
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
		if ( ! get_post_meta( $portada, '_map_elementor_antes_astillero', true ) ) {
			update_post_meta( $portada, '_map_elementor_antes_astillero', wp_slash( is_array( $crudo ) ? wp_json_encode( $crudo ) : $crudo ) );
		}
		update_post_meta( $portada, '_elementor_data', wp_slash( wp_json_encode( $datos ) ) );
		delete_post_meta( $portada, '_elementor_element_cache' );
		if ( class_exists( '\Elementor\Plugin' ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}
	$informe[] = 'Portada (página ' . $portada . '): ' . $cambios . ' panel cambiado.';

	// 2 · archivos de la carta
	$base = wp_upload_dir()['basedir'] . '/2026/carta/';
	$archivos = array(
		'plana.html'         => array( 'regex', $patron, $nuevo ),
		'clasica/index.html' => array( 'texto', 'Frecuencia abierta, El Pañol y El Astillero', 'Frecuencia abierta y El Pañol' ),
	);
	foreach ( $archivos as $nombre => $c ) {
		$ruta = $base . $nombre;
		if ( ! file_exists( $ruta ) ) {
			$informe[] = $nombre . ': no existe.';
			continue;
		}
		$txt = file_get_contents( $ruta );
		$n   = 0;
		$out = 'regex' === $c[0] ? preg_replace( $c[1], $c[2], $txt, 1, $n ) : str_replace( $c[1], $c[2], $txt, $n );
		if ( $n ) {
			if ( ! file_exists( $ruta . '.antes-astillero' ) ) {
				copy( $ruta, $ruta . '.antes-astillero' );
			}
			file_put_contents( $ruta, $out );
		}
		$informe[] = $nombre . ': ' . $n . ' cambio.';
	}

	if ( function_exists( 'rocket_clean_domain' ) ) {
		rocket_clean_domain();
		$informe[] = 'Caché de WP Rocket limpiada.';
	}
	wp_die( '<h1>Astillero en la carta</h1><p>' . implode( '</p><p>', array_map( 'esc_html', $informe ) ) . '</p><p>Ya puede desactivar este snippet.</p>' );
} );
