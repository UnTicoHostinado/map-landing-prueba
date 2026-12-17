// MAP · El Astillero en el pie (16 de diciembre de 2026). Se usa una sola vez y se desactiva.
// /?map_astillero_pie=1 → pone el enlace «El Astillero» en el pie de todas las páginas del archivo (map-archivo.php) y de la versión clásica de la carta.
// Guarda copias: map-archivo.php.antes-astillero y clasica/index.html.antes-pie.
add_action( 'wp_loaded', function () {
	if ( empty( $_GET['map_astillero_pie'] ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$buscar   = '<nav aria-label="Legal">';
	$informe  = array();
	$archivos = array(
		get_stylesheet_directory() . '/map-archivo.php' => array( '.antes-astillero', '<a class="ar-pie__ast" href="<?php echo esc_url( home_url( \'/astillero/\' ) ); ?>">El Astillero</a>' ),
		wp_upload_dir()['basedir'] . '/2026/carta/clasica/index.html' => array( '.antes-pie', '<a class="ar-pie__ast" href="/astillero/">El Astillero</a>' ),
	);
	foreach ( $archivos as $ruta => $c ) {
		$nombre = basename( dirname( $ruta ) ) . '/' . basename( $ruta );
		if ( ! file_exists( $ruta ) ) {
			$informe[] = $nombre . ': no existe.';
			continue;
		}
		$txt = file_get_contents( $ruta );
		if ( false !== strpos( $txt, 'ar-pie__ast' ) ) {
			$informe[] = $nombre . ': ya tenía el enlace.';
			continue;
		}
		$veces = substr_count( $txt, $buscar );
		if ( 1 !== $veces ) {
			$informe[] = $nombre . ': no se tocó (el pie aparece ' . $veces . ' veces).';
			continue;
		}
		if ( ! file_exists( $ruta . $c[0] ) ) {
			copy( $ruta, $ruta . $c[0] );
		}
		file_put_contents( $ruta, str_replace( $buscar, $c[1] . "\n\t\t" . $buscar, $txt ) );
		$informe[] = $nombre . ': enlace puesto.';
	}
	if ( function_exists( 'rocket_clean_domain' ) ) {
		rocket_clean_domain();
		$informe[] = 'Caché de WP Rocket limpiada.';
	}
	wp_die( '<h1>Astillero en el pie</h1><p>' . implode( '</p><p>', array_map( 'esc_html', $informe ) ) . '</p><p>Ya puede desactivar este snippet.</p>' );
} );
