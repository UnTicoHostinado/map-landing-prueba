<?php
/**
 * MAP 2027 · página «El Astillero» (mapradiocr.com/astillero)
 * Maqueta aprobada el 16 de diciembre de 2026: GitHub mesa-2027/astillero/. La papelería compartida está en map-archivo.php.
 * Formulario: el mismo WPForms «CONTACTO MAP» (18966), con el asunto «El Astillero» en el campo 5.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
require_once get_stylesheet_directory() . '/map-archivo.php';
map_ar_preparar();
add_action( 'wp_enqueue_scripts', function () {
	$v = '20261216a';
	wp_enqueue_style( 'map-astillero', content_url( '/uploads/2026/archivo/astillero.css' ), array( 'map-archivo' ), $v );
	wp_enqueue_script( 'map-astillero', content_url( '/uploads/2026/archivo/astillero.js' ), array(), $v, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}, 21 );
map_ar_abrir( 'El Astillero', 'Saltar al contenido' );
?>
<main class="ap ct as" id="contenido">

  <!-- 1 · cabecera -->
  <div class="ap-wrap"><header class="ct-cab as-cab ap-ancho">
    <p class="ap-kicker">Busca sponsor · Serie MAP temporada 2</p>
    <h1>El Astillero</h1>
    <p class="as-cab__txt">El Astillero es un espacio para construir con las personas que creen en la idea de MAP. MAP proyecta el trabajo de artistas que hacen su obra fuera de la academia y de las instituciones. Gente de mucho talento, que no sale en los grandes medios y aun así no para.</p>
    <p class="as-lema">En MAP, el sponsor funciona como en el skate. <span>Respalda la obra. No la dirige.</span></p>
  </header></div>

  <!-- 2 · el pedido -->
  <div class="ap-wrap"><section class="ct-sec ap-ancho" id="temporada-2" aria-labelledby="as-t2-t">
    <div class="ct-sec__cab">
      <p class="ap-kicker">El pedido</p>
      <h2 id="as-t2-t">Serie MAP · temporada 2</h2>
      <p class="ct-sec__intro">La primera temporada de Serie MAP tuvo siete episodios. El octavo se llama «Sin combustible» y nunca se grabó. La segunda temporada ya tiene escaleta, con ocho episodios en cuatro actos.</p>
    </div>
    <ol class="as-actos">
      <li><span>01</span><b>La herida</b></li>
      <li><span>02</span><b>El tiempo</b></li>
      <li><span>03</span><b>La rabia</b></li>
      <li><span>04</span><b>El fuego</b></li>
    </ol>
    <p class="as-remate">Lo que falta es el combustible, y ese lo pone el sponsor.</p>
  </section></div>

  <!-- 3 · la prueba -->
  <div class="ap-wrap"><section class="ct-sec ap-ancho" id="prueba" aria-labelledby="as-pr-t">
    <div class="ct-sec__cab">
      <p class="ap-kicker">La prueba</p>
      <h2 id="as-pr-t">Lo que ya salió al aire</h2>
    </div>
    <ul class="as-datos">
      <li>En 2016, MAP salió al aire en TD Más, canal 15 de Cabletica, con la serie, cápsulas y clips de Nasional Skateboards.</li>
      <li>En la página de Facebook de TD Más, once de esos videos sumaron <b>69 400 reproducciones</b>. Se compartieron <b>529 veces</b>, sin un colón en publicidad.</li>
      <li>MAP Radio Pachuko lleva <b>más de 200 episodios</b>.</li>
      <li>RUIDO fue selección oficial del Festival Internacional de Cine de Costa Rica en 2018.</li>
    </ul>
    <p class="as-entrada">Abajo, en la sala de proyección, están las siete producciones.</p>

    <div class="ct-sala" id="ct-sala">
      <div class="ct-pantalla" id="ct-pantalla" aria-live="polite">
        <div class="ct-pantalla__reposo"><span>Sala de proyección</span><b>Elegí un rollo</b></div>
      </div>
      <div class="ct-sala__lista">
        <ol class="ct-prod">
          <li><span class="ct-prod__a">2014</span><div><b>4 Historias de Patineta</b><i>Corto documental</i></div><button type="button" class="ct-proy" data-yt="i5xr9GPTt6c" data-titulo="4 Historias de Patineta" aria-label="Proyectar 4 Historias de Patineta">▸</button></li>
          <li><span class="ct-prod__a">2018</span><div><b>RUIDO</b><i>Documental · selección oficial del Festival Internacional de Cine de Costa Rica</i></div><button type="button" class="ct-proy" data-yt="_g5LaE4DjVA" data-titulo="RUIDO" aria-label="Proyectar RUIDO">▸</button></li>
          <li><span class="ct-prod__a">2019</span><div><b>Finca Fest</b><i>Corto documental</i></div><button type="button" class="ct-proy" data-yt="lVAREwuqz_A" data-titulo="Finca Fest" aria-label="Proyectar Finca Fest">▸</button></li>
          <li><span class="ct-prod__a">2019</span><div><b>Continental y la versión extendida de las cosas</b><i>Corto documental</i></div><button type="button" class="ct-proy" data-yt="22LSFONUBcc" data-titulo="Continental y la versión extendida de las cosas" aria-label="Proyectar Continental y la versión extendida de las cosas">▸</button></li>
          <li><span class="ct-prod__a">2024</span><div><b>Sentido Común</b><i>Corto documental</i></div><button type="button" class="ct-proy" data-yt="8dDkYGbBD5o" data-titulo="Sentido Común" aria-label="Proyectar Sentido Común">▸</button></li>
          <li><span class="ct-prod__a">2026</span><div><b>YSM · Palo Miao</b><i>Videoclip</i></div><button type="button" class="ct-proy" data-yt="pHEW-0JTXRI" data-titulo="YSM · Palo Miao" aria-label="Proyectar YSM · Palo Miao">▸</button></li>
          <li><span class="ct-prod__a">2026</span><div><b>Falsi Prophetae</b><i>Cortometraje</i></div><button type="button" class="ct-proy" data-yt="bqpJXJAWjPA" data-titulo="Falsi Prophetae" aria-label="Proyectar Falsi Prophetae">▸</button></li>
        </ol>
      </div>
    </div>
  </section></div>

  <!-- 4 · qué recibe el sponsor -->
  <div class="ap-wrap"><section class="ct-sec ap-ancho" id="sponsor" aria-labelledby="as-sp-t">
    <div class="ct-sec__cab">
      <p class="ap-kicker">El trato</p>
      <h2 id="as-sp-t">Qué recibe el sponsor</h2>
    </div>
    <ol class="as-trato">
      <li>El sponsor aparece en los créditos, al inicio y al cierre de cada episodio de la segunda temporada.</li>
      <li>También aparece en las redes de MAP y en las cápsulas de la temporada.</li>
      <li class="as-trato__no">El sponsor no decide qué se cuenta, a quién se entrevista ni cómo se edita.</li>
      <li>En el sitio, su marca va en la sección del proyecto que respalda, en la carta de navegación y en el pie de todas las páginas.</li>
    </ol>
  </section></div>

  <!-- 5 · otras formas de respaldar -->
  <div class="ap-wrap"><section class="ct-sec ap-ancho" id="otras-formas" aria-labelledby="as-ot-t">
    <div class="ct-sec__cab">
      <p class="ap-kicker">Todo el archivo</p>
      <h2 id="as-ot-t">Otras formas de respaldar</h2>
      <p class="ct-sec__intro">El Astillero también recibe sponsors para todo el sitio. Ese respaldo sostiene todo el archivo de MAP, con los textos, el podcast y los videos. También se abren colaboraciones con marcas y proyectos que respeten el ideal de MAP, y cada una se conversa aparte.</p>
    </div>
  </section></div>

  <!-- 6 · contacto directo -->
  <div class="ap-wrap"><section class="ct-sec ap-ancho" id="ct-form" aria-labelledby="ct-f-t">
    <div class="ct-sec__cab">
      <p class="ap-kicker">Contacto directo</p>
      <p class="ct-sec__intro">Para hablar de la segunda temporada o de una colaboración, este formulario llega directo a la cabina de MAP.</p>
    </div>
    <div class="ar-tx ct-form" id="ct-tx">
      <h2 id="ct-f-t" class="ct-form__t">Transmitir mensaje</h2>
      <div class="ct-asunto"><span>Asunto</span><b id="ct-asunto">El Astillero</b></div>
      <?php echo do_shortcode( '[wpforms id="18966" title="false" description="false"]' ); // phpcs:ignore ?>
    </div>
  </section></div>
</main>
<?php map_ar_cerrar();
