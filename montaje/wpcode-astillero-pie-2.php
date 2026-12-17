// MAP · El Astillero en el pie (16 de diciembre de 2026). Se usa una sola vez y se desactiva.
// Paso 1 (ya hecho): enlace «El Astillero» en el pie. Código en GitHub: montaje/wpcode-astillero-pie.php.
// Paso 2: /?map_astillero_pie=2 → «Privacidad · Términos» a la par de «MAP — 2016 ⚡» y «El Astillero» en amarillo.
// Cambia map-archivo.php (estilo en línea después de archivo.css) y clasica/index.html. Copias: .antes-pie-2
add_action( 'wp_loaded', function () {
	if ( '2' !== ( $_GET['map_astillero_pie'] ?? '' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$css     = '.ar-pie__in{display:grid!important;grid-template-columns:auto minmax(0,1fr);align-items:center;gap:8px 18px}.ar-pie__marca{grid-column:1;grid-row:1}.ar-pie__in>nav{grid-column:2;grid-row:1;justify-self:start}.ar-pie__cred,.ar-pie__fq,.ar-pie__ast{grid-column:1/-1}.ar-pie a.ar-pie__ast{color:#FFC83D!important;font-weight:700}.ar-pie a.ar-pie__ast:hover,.ar-pie a.ar-pie__ast:focus-visible{text-decoration:underline}';
	$ancla   = "wp_enqueue_style( 'map-archivo', \$base . 'archivo.css', array(), MAP_AR_VER );";
	$informe = array();
	$cambios = array(
		get_stylesheet_directory() . '/map-archivo.php' => array( $ancla, $ancla . "\n\t\t\twp_add_inline_style( 'map-archivo', '" . $css . "' ); // pie: Privacidad a la par de MAP y El Astillero en amarillo (16 dic 2026)" ),
		wp_upload_dir()['basedir'] . '/2026/carta/clasica/index.html' => array( '</style>', "\n/* pie: Privacidad a la par de MAP y El Astillero en amarillo (16 dic 2026) */\n" . $css . "\n</style>" ),
	);
	foreach ( $cambios as $ruta => $c ) {
		$nombre = basename( dirname( $ruta ) ) . '/' . basename( $ruta );
		$txt    = file_exists( $ruta ) ? file_get_contents( $ruta ) : '';
		if ( '' === $txt ) {
			$informe[] = $nombre . ': no existe.';
			continue;
		}
		if ( false !== strpos( $txt, 'ar-pie__ast{color:#FFC83D' ) ) {
			$informe[] = $nombre . ': ya tenía el estilo.';
			continue;
		}
		$veces = substr_count( $txt, $c[0] );
		if ( ( 'index.html' === basename( $ruta ) && $veces < 1 ) || ( 'index.html' !== basename( $ruta ) && 1 !== $veces ) ) {
			$informe[] = $nombre . ': no se tocó (el punto de anclaje aparece ' . $veces . ' veces).';
			continue;
		}
		if ( ! file_exists( $ruta . '.antes-pie-2' ) ) {
			copy( $ruta, $ruta . '.antes-pie-2' );
		}
		$pos = 'index.html' === basename( $ruta ) ? strrpos( $txt, $c[0] ) : strpos( $txt, $c[0] );
		file_put_contents( $ruta, substr_replace( $txt, $c[1], $pos, strlen( $c[0] ) ) );
		$informe[] = $nombre . ': estilo puesto.';
	}
	if ( function_exists( 'rocket_clean_domain' ) ) {
		rocket_clean_domain();
		$informe[] = 'Caché de WP Rocket limpiada.';
	}
	wp_die( '<h1>Pie del Astillero, paso 2</h1><p>' . implode( '</p><p>', array_map( 'esc_html', $informe ) ) . '</p><p>Ya puede desactivar este snippet.</p>' );
} );
