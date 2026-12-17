<?php
/**
 * MAP 2027 · página «contacto»
 * Generada desde la maqueta aprobada (gen_pagina.py contacto). La papelería compartida está en map-archivo.php.
 * 16 de diciembre de 2026: El Astillero sale de Contacto (ventanilla 03 y sección). Tiene página propia: /astillero/.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
require_once get_stylesheet_directory() . '/map-archivo.php';
map_ar_preparar();
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_script( 'map-contacto', content_url( '/uploads/2026/archivo/contacto.js' ), array(), MAP_AR_VER, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_add_inline_style( 'map-archivo', '.ct-v-fila{grid-template-columns:repeat(2,minmax(0,1fr))}@media (max-width:820px){.ct-v-fila{grid-template-columns:minmax(0,1fr)}}' );
}, 21 );
map_ar_abrir( 'Contacto', 'Saltar al formulario' );
?>
<main class="ap ct" id="contenido">

  <!-- 1 · cabecera -->
  <div class="ap-wrap"><header class="ct-cab ap-ancho">
    <p class="ap-kicker"><?php echo map_ar_texto_campo( 'ct_kicker', 'Contacto · MAP Radio CR' ); ?></p>
    <h1><?php echo map_ar_texto_campo( 'ct_titulo', 'Escribinos.' ); ?><br><span><?php echo map_ar_texto_campo( 'ct_titulo_2', 'Escuchamos.' ); ?></span></h1>
    <p class="ct-cab__sub"><?php echo map_ar_texto_campo( 'ct_sub', 'Colaboraciones · prensa · convocatorias · lo que sea' ); ?></p>
  </header></div>

  <!-- 2 · tres ventanillas -->
  <div class="ap-wrap"><section class="ct-ventanillas ap-ancho" aria-labelledby="ct-v-t">
    <div class="ar-tit"><h2 id="ct-v-t"><?php echo map_ar_texto_campo( 'ct_ventanillas_titulo', '¿Por cuál ventanilla?' ); ?></h2><span><?php echo map_ar_texto_campo( 'ct_ventanillas_nota', 'elegí una y el mensaje sale con su asunto' ); ?></span></div>
    <div class="ct-v-fila" role="group" aria-label="Asunto del mensaje">
      <button type="button" class="ct-v" data-asunto="Frecuencia abierta" aria-pressed="true">
        <span class="ct-v__n">01</span>
        <b>Frecuencia abierta</b>
        <span class="ct-v__txt"><?php echo map_ar_texto_campo( 'ct_v1_texto', 'Una historia de cantina, una banda que hay que grabar, un patinador que nadie ha documentado.' ); ?></span>
      </button>
      <button type="button" class="ct-v" data-asunto="El Pañol · merch" aria-pressed="false">
        <span class="ct-v__n">02</span>
        <b>El Pañol</b>
        <span class="ct-v__txt"><?php echo map_ar_texto_campo( 'ct_v2_texto', 'Preguntas por la merch: tallas, colores, cuándo sale y cómo apartar.' ); ?></span>
      </button>
    </div>
  </section></div>

  <!-- 3 · formulario -->
  <div class="ap-wrap"><section class="ct-form-sec ap-ancho" id="ct-form" aria-labelledby="ct-f-t">
    <div class="ar-tx ct-form" id="ct-tx">
      <h2 id="ct-f-t" class="ct-form__t"><?php echo map_ar_texto_campo( 'ct_form_titulo', 'Transmitir mensaje' ); ?></h2>
      <div class="ct-asunto" aria-live="polite"><span>Asunto</span><b id="ct-asunto">Frecuencia abierta</b></div>
      <?php echo do_shortcode( '[wpforms id="18966" title="false" description="false"]' ); // phpcs:ignore ?>
    </div>
  </section></div>

  <!-- 4 · el pañol -->
  <div class="ap-wrap"><section class="ct-sec ap-ancho" id="panol" aria-labelledby="ct-panol-t">
    <div class="ct-sec__cab">
      <p class="ap-kicker"><?php echo map_ar_texto_campo( 'ct_panol_kicker', 'Depósito de a bordo · MAP × Nasional 20 años' ); ?></p>
      <h2 id="ct-panol-t">El Pañol</h2>
      <p class="ct-sec__intro"><?php echo map_ar_texto_campo( 'ct_panol_intro', 'Piezas en el taller. Pocas, bien hechas y pensadas para el calor y la lluvia de este país. Apuntate y te avisamos primero cuando salgan.' ); ?></p>
    </div>
    <ol class="ct-piezas">
      <li>
        <div class="ct-foto ct-foto--doble" data-otra="Espalda">
          <img src="<?php echo esc_url( content_url( '/uploads/2026/carta/assets/panol/' ) ); ?>coach-jacket-nasional-frente.jpg" alt="Coach jacket Nasional azul marino de nailon, vista de frente, con broches y el escudo 15 bordado en rojo sobre el pecho." loading="lazy">
          <img src="<?php echo esc_url( content_url( '/uploads/2026/carta/assets/panol/' ) ); ?>coach-jacket-nasional-espalda.jpg" alt="Espalda de la coach jacket Nasional en malla naranja, con el puño de Nasional estampado en blanco." loading="lazy">
        </div>
        <b><?php echo map_ar_texto_campo( 'ct_pieza_1_nombre', 'Coach jacket' ); ?></b><span><?php echo map_ar_texto_campo( 'ct_pieza_1_texto', 'La pieza ancla. Cien hechas para Nasional, cien vendidas.' ); ?></span><i><?php echo map_ar_texto_campo( 'ct_pieza_1_estado', 'En el taller' ); ?></i>
      </li>
      <li>
        <div class="ct-foto ct-foto--doble" data-otra="Negro">
          <img src="<?php echo esc_url( content_url( '/uploads/2026/carta/assets/panol/' ) ); ?>sueter-capucha-gris.jpg" alt="Suéter con capucha gris jaspeado, holgado, con bolsillo canguro." loading="lazy">
          <img src="<?php echo esc_url( content_url( '/uploads/2026/carta/assets/panol/' ) ); ?>sueter-capucha-negro.jpg" alt="Suéter con capucha negro, holgado, con bolsillo canguro." loading="lazy">
        </div>
        <b><?php echo map_ar_texto_campo( 'ct_pieza_2_nombre', 'Suéter con capucha' ); ?></b><span><?php echo map_ar_texto_campo( 'ct_pieza_2_texto', 'Unisex. Gris jaspeado y negro.' ); ?></span><i><?php echo map_ar_texto_campo( 'ct_pieza_2_estado', 'En el taller' ); ?></i><small>Foto: Los Angeles Apparel</small>
      </li>
      <li>
        <div class="ct-foto ct-foto--doble" data-otra="Negro">
          <img src="<?php echo esc_url( content_url( '/uploads/2026/carta/assets/panol/' ) ); ?>sueter-ziper-gris.jpg" alt="Suéter con capucha y zíper, gris jaspeado, con cordones blancos." loading="lazy">
          <img src="<?php echo esc_url( content_url( '/uploads/2026/carta/assets/panol/' ) ); ?>sueter-ziper-negro.jpg" alt="Suéter con capucha y zíper, negro, con cordones blancos." loading="lazy">
        </div>
        <b><?php echo map_ar_texto_campo( 'ct_pieza_3_nombre', 'Suéter con zíper' ); ?></b><span><?php echo map_ar_texto_campo( 'ct_pieza_3_texto', 'Unisex. Gris jaspeado y negro.' ); ?></span><i><?php echo map_ar_texto_campo( 'ct_pieza_3_estado', 'En el taller' ); ?></i><small>Foto: Los Angeles Apparel</small>
      </li>
      <li>
        <div class="ct-foto"><img src="<?php echo esc_url( content_url( '/uploads/2026/carta/assets/panol/' ) ); ?>gorra-ripstop-map.jpg" alt="Gorra ripstop negra de cinco paneles con el logo MAP y el contorno de Costa Rica estampados en blanco." loading="lazy"></div>
        <b><?php echo map_ar_texto_campo( 'ct_pieza_4_nombre', 'Gorra ripstop' ); ?></b><span><?php echo map_ar_texto_campo( 'ct_pieza_4_texto', 'Tela liviana, aire retro. El mapa de Costa Rica al frente.' ); ?></span><i><?php echo map_ar_texto_campo( 'ct_pieza_4_estado', 'En el taller' ); ?></i>
      </li>
    </ol>
    <form class="ct-lista" id="ct-lista" novalidate><input type="text" name="web" class="ct-trampa" tabindex="-1" autocomplete="off" aria-hidden="true">
      <label for="ct-lista-correo">Correo para la lista</label>
      <div class="ct-lista__fila"><input id="ct-lista-correo" type="email" autocomplete="email" placeholder="tu@correo.com" required><button type="submit" class="ap-boton">Apuntarme</button></div>
      <span id="ct-lista-estado" role="status"></span>
    </form>
  </section></div>

  <!-- 5 · apoyo directo -->
  <div class="ap-wrap"><section class="ct-apoyo ap-ancho" aria-labelledby="ct-apoyo-t">
    <div>
      <p class="ap-kicker"><?php echo map_ar_texto_campo( 'ct_apoyo_kicker', 'Apoyo directo' ); ?></p>
      <h2 id="ct-apoyo-t"><?php echo map_ar_texto_campo( 'ct_apoyo_titulo', 'Mantener la señal al aire' ); ?></h2>
      <p><?php echo map_ar_texto_campo( 'ct_apoyo_texto', 'MAP se sostiene sin pauta. Un café en Ko-fi paga horas de edición, discos duros y cervezas de entrevista.' ); ?></p>
    </div>
    <div class="ap-acciones">
      <a class="ap-boton" href="https://ko-fi.com/mapradiocr">Invitar un café en Ko-fi</a>
    </div>
  </section></div>
</main>
<?php map_ar_cerrar();
