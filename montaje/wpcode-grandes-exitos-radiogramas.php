// MAP · Radiogramas en Grandes Éxitos Vol. 1 (16 de diciembre de 2026). Este snippet se queda ACTIVO.
// Pone al final de la página de autores (página 23067, /grandes-exitos-vol-1-autores/) la misma sección de comentarios de las entradas: «Radiogramas» con wpDiscuz.
// La página está hecha en Elementor (plantilla «Elementor de ancho completo»), por eso la sección entra con el gancho de esa plantilla.
add_action( 'wp_enqueue_scripts', function () {
	if ( ! is_page( 23067 ) ) {
		return;
	}
	wp_enqueue_style( 'map-ge-fuentes', 'https://fonts.googleapis.com/css2?family=B612+Mono:wght@400;700&family=Bebas+Neue&family=IBM+Plex+Sans:ital,wght@0,300;0,400;0,600;1,300&display=swap', array(), null );
	wp_register_style( 'map-ge-radio', false, array(), '20261216a' );
	wp_enqueue_style( 'map-ge-radio' );
	wp_add_inline_style( 'map-ge-radio', <<<'CSS'
.ge-radio-wrap{--ar-papel:#F4F3EF; --ar-papel-2:#E9E7E0; --ar-tinta:#14120E; --ar-acento:#E8412C;--ar-gris:#6B6B6B; --ar-linea:rgba(20,18,14,.16); --ar-tiza:#B9B6AC;--ar-plano:#2C5876; --ar-patron:#A86A12;--ar-rot:'B612 Mono','IBM Plex Mono',ui-monospace,Consolas,monospace;--ar-tit:'Bebas Neue',Impact,'Arial Narrow',sans-serif;--ar-txt:'IBM Plex Sans',system-ui,-apple-system,'Segoe UI',sans-serif;padding:72px max(16px,env(safe-area-inset-left,0px)) 64px;background:var(--ar-papel)}
.ge-radio{max-width:1100px;margin:0 auto;color:var(--ar-tinta)}
.ge-radio *,.ge-radio *::before,.ge-radio *::after{box-sizing:border-box}
.ge-radio .ar-tit{display:flex;justify-content:space-between;align-items:baseline;gap:12px;flex-wrap:wrap;border-bottom:2px solid var(--ar-tinta);padding-bottom:6px;margin-bottom:6px}
.ge-radio .ar-tit h2{font:400 clamp(30px,4.4vw,40px)/1 var(--ar-tit)!important;letter-spacing:.02em;margin:0;color:var(--ar-tinta)}
.ge-radio .ar-tit span{font:11px var(--ar-rot);letter-spacing:.12em;text-transform:uppercase;color:var(--ar-gris)}
.ar-radio #wpdcom{max-width:none;padding:0;margin-top:14px;color:var(--ar-tinta);font-family:var(--ar-txt)}
.ar-radio #wpdcom .wpd-form-head,.ar-radio #wpdcom .wpd-thread-head{border-bottom:1px solid var(--ar-linea)}
.ar-radio #wpdcom .wpd-thread-info,.ar-radio #wpdcom .wpd-thread-head .wpd-thread-info{font:11px var(--ar-rot)!important;letter-spacing:.12em;text-transform:uppercase;color:var(--ar-gris)!important;border:0!important}
.ar-radio #wpdcom .wpd-comment-text,.ar-radio #wpdcom .wpd-comment-text p{color:var(--ar-tinta)!important;font:300 16.5px/1.65 var(--ar-txt)!important}
.ar-radio #wpdcom .wpd-comment-wrap{border:1.5px solid var(--ar-tinta);background:#FBFAF6;padding:0 0 4px;margin-top:16px}
.ar-radio #wpdcom .wpd-comment-header{background:var(--ar-tinta);color:var(--ar-papel);padding:7px 12px;margin:0}
.ar-radio #wpdcom .wpd-comment-author,.ar-radio #wpdcom .wpd-comment-author a{color:var(--ar-acento)!important;font:700 11px var(--ar-rot)!important;letter-spacing:.1em;text-transform:uppercase}
.ar-radio #wpdcom .wpd-comment-date,.ar-radio #wpdcom .wpd-comment-date *{color:var(--ar-tiza)!important;font:11px var(--ar-rot)!important;letter-spacing:.08em}
.ar-radio #wpdcom .wpd-comment-text{padding:12px 14px 6px}
.ar-radio #wpdcom .wpd-avatar{display:none}
.ar-radio #wpdcom textarea,.ar-radio #wpdcom input[type=text],.ar-radio #wpdcom input[type=email],.ar-radio #wpdcom input[type=url],.ar-radio #wpdcom .ql-editor{font:16px/1.5 var(--ar-txt)!important;color:var(--ar-tinta)!important;background:#FBFAF6!important;border:1px solid var(--ar-tinta)!important;border-radius:0!important}
.ar-radio #wpdcom .ql-toolbar,.ar-radio #wpdcom .ql-container{border-color:var(--ar-tinta)!important;border-radius:0!important;background:#FBFAF6}
.ar-radio #wpdcom .wpd_main_comm_form,.ar-radio #wpdcom .wpd-form-wrap{border:2px solid var(--ar-tinta);padding:14px;background:var(--ar-papel)}
.ar-radio #wpdcom .wc_comm_submit,.ar-radio #wpdcom input[type=submit],.ar-radio #wpdcom button[type=submit]{font:700 13px var(--ar-rot)!important;letter-spacing:.2em!important;text-transform:uppercase;background:var(--ar-acento)!important;color:var(--ar-papel)!important;border:0!important;border-radius:0!important;padding:12px 22px!important;cursor:pointer}
.ar-radio #wpdcom .wc_comm_submit:hover,.ar-radio #wpdcom input[type=submit]:hover{background:var(--ar-tinta)!important}
.ar-radio #wpdcom .wpd-reply-button,.ar-radio #wpdcom .wpd-vote,.ar-radio #wpdcom .wpd-tools{color:var(--ar-gris)}
.ar-radio #wpdcom .wpdiscuz-subscribe-bar,.ar-radio #wpdcom .wpd-sbs-toggle{font:11px var(--ar-rot);color:var(--ar-gris)}
.ar-radio .comments-area,.ar-radio .comment-respond{margin:0}
.ar-radio .wpd-post-rating{display:none!important}
#wpd-bubble-wrapper,.wpd-bubble-wrapper{display:none!important}
.ar-radio #wpdcom .wpd-form-wrap{border:0;padding:0;background:none}
.ar-radio #wpdcom #wpdiscuz-subscribe-form{display:flex!important;flex-wrap:wrap;align-items:stretch;gap:10px;padding:16px 0 6px;margin:0;width:100%}
.ar-radio #wpdcom #wpdiscuz-subscribe-form>div{float:none!important;position:static!important;width:auto!important;max-width:none!important;margin:0!important;padding:0!important;clear:none!important}
.ar-radio #wpdcom #wpdiscuz-subscribe-form .wpdiscuz-subscribe-form-intro{flex:1 0 100%;font:11px var(--ar-rot)!important;letter-spacing:.14em;text-transform:uppercase;color:var(--ar-gris)!important;line-height:1.4}
.ar-radio #wpdcom #wpdiscuz-subscribe-form .wpdiscuz-subscribe-form-option{flex:1 1 220px}
.ar-radio #wpdcom #wpdiscuz-subscribe-form .wpdiscuz-subscribe-form-email{flex:2 1 220px}
.ar-radio #wpdcom #wpdiscuz-subscribe-form .wpdiscuz-subscribe-form-button{flex:0 0 auto}
.ar-radio #wpdcom #wpdiscuz-subscribe-form select,.ar-radio #wpdcom #wpdiscuz-subscribe-form input[type=email]{display:block;width:100%!important;max-width:none!important;height:46px!important;box-sizing:border-box;margin:0!important;padding:0 12px!important;border:1.5px solid var(--ar-tinta)!important;border-radius:0!important;background:#FBFAF6!important;color:var(--ar-tinta)!important;font:15px var(--ar-txt)!important}
.ar-radio #wpdcom #wpdiscuz-subscribe-form input[type=submit]{display:block;height:46px!important;min-width:64px;margin:0!important;padding:0 18px!important;border:0!important;border-radius:0!important;font-size:20px!important;letter-spacing:0!important;line-height:1!important}
.ar-radio #wpdcom #wpdiscuz-subscribe-form .wpdiscuz-subscribe-agreement{flex:1 0 100%;display:flex!important;align-items:flex-start;gap:10px}
.ar-radio #wpdcom #wpdiscuz-subscribe-form .wpdiscuz-subscribe-agreement input{flex:0 0 auto;width:18px;height:18px;margin:2px 0 0!important;accent-color:var(--ar-acento)}
.ar-radio #wpdcom #wpdiscuz-subscribe-form .wpdiscuz-subscribe-agreement label{font:300 13.5px/1.5 var(--ar-txt)!important;color:var(--ar-tinta)!important}
CSS
	);
}, 30 );
add_action( 'elementor/page_templates/header-footer/after_content', function () {
	if ( ! is_page( 23067 ) || ! ( comments_open( 23067 ) || get_comments_number( 23067 ) ) ) {
		return;
	}
	$n = (int) get_comments_number( 23067 );
	echo '<div class="ge-radio-wrap"><section class="ar-radio ge-radio" id="radiogramas" aria-label="Radiogramas"><div class="ar-tit"><h2>Radiogramas</h2><span>' . esc_html( 0 === $n ? 'Ninguno todavía' : ( 1 === $n ? '1 recibido' : $n . ' recibidos' ) ) . '</span></div>';
	comments_template();
	echo '</section></div>';
} );
