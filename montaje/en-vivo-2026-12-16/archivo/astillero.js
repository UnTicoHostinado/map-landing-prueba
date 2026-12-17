/* MAP 2027 · página El Astillero */
(function(){
  var $=function(s){return document.querySelector(s)}, $$=function(s){return [].slice.call(document.querySelectorAll(s))};

  /* el asunto «El Astillero» viaja en el campo 5 del formulario CONTACTO MAP */
  var c5=document.getElementById('wpforms-18966-field_5'); if(c5)c5.value='El Astillero';

  /* sala de proyección: un solo reproductor, carga al tocar */
  var pant=$('#ct-pantalla');
  if(!pant)return;
  function proyectar(id,titulo){
    $$('.ct-prod li').forEach(function(li){li.classList.toggle('activa',!!li.querySelector('[data-yt="'+id+'"]'))});
    pant.innerHTML='<iframe src="https://www.youtube-nocookie.com/embed/'+id+'?autoplay=1&rel=0&playsinline=1" title="'+titulo.replace(/"/g,'')+'" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>';
  }
  $$('[data-yt]').forEach(function(b){b.addEventListener('click',function(){proyectar(b.dataset.yt,b.dataset.titulo)})});
})();
