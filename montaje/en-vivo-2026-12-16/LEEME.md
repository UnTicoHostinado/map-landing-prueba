# Lo que está en vivo en mapradiocr.com · 16 de diciembre de 2026

Archivos instalados hoy en el sitio, para tenerlos guardados.

## Carpeta «tema» (van en el tema hijo)
- page-astillero.php · página nueva «El Astillero» (mapradiocr.com/astillero, página 23709)
- page-contacto.php · «Contacto» sin la sección del Astillero
- page-serie-map.php · el botón «Patrocinar la temporada 2» lleva a /astillero/

## Carpeta «archivo» (van en /wp-content/uploads/2026/archivo/)
- astillero.css
- astillero.js

## La carta
El panel «Astillero» se cambió con el snippet de un solo uso «MAP · El Astillero en la carta (una vez)» (WPCode 23710, desactivado).
Su código está en montaje/wpcode-astillero-carta.php.

## El pie
El enlace «El Astillero» se puso en el pie con el snippet de un solo uso «MAP · El Astillero en el pie (una vez)» (WPCode 23711, desactivado).
Cambió map-archivo.php (tema hijo, sirve a todas las páginas del archivo) y clasica/index.html. Código: montaje/wpcode-astillero-pie.php.
Copias en el sitio: map-archivo.php.antes-astillero y clasica/index.html.antes-pie.

## El pie, paso 2
«Privacidad · Términos» quedó a la par de «MAP — 2016 ⚡», y «El Astillero» en amarillo (#FFC83D), en negrita.
Se hizo con el mismo snippet 23711, con código nuevo (montaje/wpcode-astillero-pie-2.php). Ya desactivado.
Es un estilo en línea que map-archivo.php agrega después de archivo.css, y un bloque de estilo al final de clasica/index.html.
Copias en el sitio: map-archivo.php.antes-pie-2 y clasica/index.html.antes-pie-2.

## Comentarios en Grandes Éxitos Vol. 1
La página de autores (página 23067, /grandes-exitos-vol-1-autores/) tiene los comentarios abiertos.
Al final de la página sale la sección «Radiogramas» con wpDiscuz, igual que en las entradas.
La pone el snippet «MAP · Radiogramas en Grandes Éxitos Vol. 1 (activo)» (WPCode 23712). Este snippet se queda ACTIVO.
Código: montaje/wpcode-grandes-exitos-radiogramas.php.

## Carta: aria-hidden (revisión de Gemini)
La placa de lecturas de la carta (Lat, Lon, Frec, Alt, Marc.) tiene aria-hidden="true", en la portada y en plana.html.
Los NOTAM duplicados ya tenían aria-hidden y tabindex="-1" desde antes.
Se hizo con el snippet 23710, con código nuevo (montaje/wpcode-carta-aria.php). Ya desactivado.

## Carta: Taller de Refrigeración de Gargantas (17 de diciembre de 2026)
La zona de nubes «Taller» pasó a ser la marca «Taller de Refrigeración de Gargantas»: sin nubes, tema «Cantinas», frase «Aquí se atienden gargantas secas. Las cantinas de MAP están en su propio mapa.» y botón «Ir al mapa de cantinas» (https://www.mapradiocr.com/cantinas/).
En el código la marca lleva puerta:true. Cambió carta.js (9 cambios) y plana.html (8 cambios). La portada carga carta.js?v=20261217a.
El cortafuegos de Cloudflare bloquea guardar en WPCode un snippet con código de la carta adentro. Por eso la lista de cambios vive en montaje/taller-reemplazos.json y el snippet 23710 la descarga (código: montaje/wpcode-carta-taller.php). Ya desactivado.
Copias en el sitio: carta.js.antes-taller, plana.html.antes-taller y la meta _map_elementor_antes_taller de la portada.

## Cuidado
- montaje/archivo-2027.zip lleva solo el último archivo instalado. No es el paquete completo.
- montaje/carta-2027.zip es del 1 de noviembre. Los archivos de la carta en vivo son más nuevos. No se debe reinstalar.
- map-archivo.php y archivo.css en vivo también son más nuevos que los de los paquetes de noviembre.
