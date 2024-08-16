@extends('layouts.sub_main')

@section('Titulo', $app_setting->name_app)

@section('descripcion_negocio',$app_setting->description)

@section('content')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>

 <!-- Make sure you put this AFTER Leaflet's CSS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>

<style>
	
	/*CSS del boton flotante*/
	.btn-flotante {
		font-size: 16px; /* Cambiar el tamaño de la tipografia */
		text-transform: uppercase; /* Texto en mayusculas */
		font-weight: bold; /* Fuente en negrita o bold */
		color: #ffffff; /* Color del texto */
		border-radius: 5px; /* Borde del boton */
		letter-spacing: 2px; /* Espacio entre letras */
		padding: 1px 1px; /* Relleno del boton */
		position: fixed;
		bottom: 40px;
		right: 40px;
		transition: all 300ms ease 0ms;	
		z-index: 199;
	}
	.btn-flotante:hover {
	
		color: #ffffff; /* Color del texto */

	}
	@media only screen and (max-width: 600px) {
		.btn-flotante {
			font-size: 14px;
			padding: 12px 20px;
			bottom: 20px;
			right: 20px;
		}
	}
	/*Final CSS del boton flotante*/

	#mapa{
		position: relative;
		width: 100%;
		display: block;
		height: 350px;
		border: 1px dashed #ccc;
		margin-top: 10px;
		z-index: -1;
	}

	.leaflet-container.crosshair-cursor-enabled {
		cursor:crosshair;
	}

	.text-2-lines {
	   overflow: hidden;
	   text-overflow: ellipsis;
	   display: -webkit-box;
	   -webkit-line-clamp: 2; /* number of lines to show */
	   -webkit-box-orient: vertical;
	}

	.text-3-lines {
	   overflow: hidden;
	   text-overflow: ellipsis;
	   display: -webkit-box;
	   -webkit-line-clamp: 3; /* number of lines to show */
	   -webkit-box-orient: vertical;
	}

	.joinchat__button {
    display: flex;
    flex-direction: row;
    position: absolute;
    z-index: 2;
    bottom: 8px;
    right: 8px;
    height: var(--s);
    min-width: var(--s);
    max-width: 95vw;

    color: inherit;
    border-radius: calc(var(--s)/2);
    box-shadow: 1px 6px 24px 0 rgba(7,94,84,.24);
    cursor: pointer;
    transition: background-color .2s linear;
	}

	.joinchat__button__send {
    display: none;
    flex-shrink: 0;
    width: var(--s);
    height: var(--s);
    max-width: var(--s);
    padding: calc(var(--s)*0.18);
    margin: 0;
    overflow: hidden;
	}

	.negocio_info {
	color: #3f3d3d;
	}

	#ver_mapa {
	color: #ffffff;
	font-size: 14px;
	padding: 1px;
	}

	/*
	Color de fondo del botón por defecto
	(en pantallas no táctiles).
	*/
	#ver_mapa {
	padding: 1px;
	font-size: 14px;
	border-color: cadetblue;

	}

	/*
	Si el dispositivo es táctil cambiamos
	el color de fondo y el texto del botón.
	*/
	@media (pointer: coarse) {
		#ver_mapa {
		background: #fff;
		color: dodgerblue;
	}
	}

	#imagen-producto{
		align-content:center;
	}

	.hytPlayerWrap {
    	width: 100%;
    	height: 15em;
    	position: relative;
    	overflow: hidden;
	}

	.hytPlayerWrap.ended::after {
		content: "";
		position: absolute;
		top: 0;
		left: 0;
		bottom: 0;
		right: 0;
		cursor: pointer;
		background-color: black;
		background-repeat: no-repeat;
		background-position: center;
		background-size: 128px 128px;
		background-image: url("{{ asset('uploads/icons/repeat.png') }}");
	}

	.hytPlayerWrap.paused::after {
		content: "";
		position: absolute;
		top: 0;
		left: 0;
		bottom: 0;
		right: 0;
		width: calc(100%);
		cursor: pointer;
		background-color: black;
		background-repeat: no-repeat;
		background-position: center;
		background-size: 128px 128px;
		background-image: url("{{ asset('uploads/icons/play.png') }}");
	}

	.youtube {
    	height: 100%;
    	width: 100%;
    	border: 0;
	}


</style>

@php
$link_whatsapp = 'https://wa.me/591'.$business->telefono_whatsapp.'?text=Hola, estoy interesado en un producto, deseo mas información.';

$negocio_direccion = $business->address.', '.$ciudad->name.', Bolivia';

@endphp	

@if (!empty($business->background_image))
<div class="hero-wrap hero-wrap-2" style="background-image: url({{ asset('uploads/backgrounds/' . $business->background_image) }});" data-stellar-background-ratio="0.5">
	<!-- <div class="overlay"></div> -->
</div>
@endif

<section class="ftco-section ftco-degree-bg" style="background: #fdf59a;">
	<div class="container" >
		<div class="row">
				<p class="breadcrumbs"><span class="titulo_negocio">{{ $business->categoria }}</span></p>	
		</div>
		<div class="row">
				<span class="titulo_negocio"><h1 class="bread">{{ $business->name }} </h1></span>
		</div>
	</div>
	<div class="container">
		<div class="row">
			@if (!empty($business->logo_image))
			<div class="col-md-4 ftco-animate text-center">
				<img src="{{ asset('uploads/logos/'  . $business->logo_image) }}" alt="" class="img-fluid rounded">
			</div>
			@endif
			<div class="col-md-4 ftco-animate">
				<h4 class="mb-3">{{ 'Acerca de Nosotros' }}</h4>
				@if (!empty($business->description))
				<p>{!! $business->description !!}</p>
				@endif
				@if (!empty($business->address))
				<p class="negocio_info">
					<i class="fa-solid fa-location-dot"></i> Dirección: 
						<a href="#direccion_mapa">{!! $negocio_direccion !!} </a>
				</p>
				@endif
				@if (!empty($business->telephones)) 
				<p class="negocio_info"><i class="fa-solid fa-phone"></i> Teléfono: 
					<a href="tel:+591{!! $business->telephones !!}">{!! $business->telephones !!}</a>
				</p>
				@endif
				@if (!empty($business->website_url)) 
				<p class="negocio_info"><i class="fa-solid fa-globe"></i> 
					Página Web: <a href="{{ $business->website_url }}" target="_blank">{!! $business->website_url !!}</a>
				</p>
				@endif
				@if (!empty($business->email))
				<p class="negocio_info"><i class="fa-regular fa-envelope"></i> 
					Correo electrónico: <a href="mailto:{{ $business->email }}" target="_blank">{!! $business->email !!}</a>
				</p>
				@endif
				<ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-3">
					@if (!empty($business->telefono_whatsapp))
	                  <li class="ftco-animate"><a href="{{$link_whatsapp}}" target="_blank"><span class="fa-brands fa-whatsapp"></span></a></li>
	                @endif
	                @if (!empty($business->facebook_url))
	                  <li class="ftco-animate"><a href="{{$business->facebook_url}}" target="_blank"><span class="fa-brands fa-facebook"></span></a></li>
	                @endif
	                @if (!empty($business->twitter_url))
	                  <li class="ftco-animate"><a href="{{$business->twitter_url}}" target="_blank"><span class="fa-brands fa-x-twitter"></span></a></li>
	                @endif
					@if (!empty($business->instagram_url))
	                  <li class="ftco-animate"><a href="{{$business->instagram_url}}" target="_blank"><span class="fa-brands fa-instagram"></span></a></li>
	                @endif
					@if (!empty($business->youtube_url))
	                  <li class="ftco-animate"><a href="{{$business->youtube_url}}" target="_blank"><span class="fa-brands fa-youtube"></span></a></li>
	                @endif
					@if (!empty($business->tiktok_url))
	                  <li class="ftco-animate"><a href="{{$business->tiktok_url}}" target="_blank"><span class="fa-brands fa-tiktok"></span></a></li>
	                @endif
					@if (!empty($business->threads_url))
	                  <li class="ftco-animate"><a href="{{$business->threads_url}}" target="_blank"><span class="fa-brands fa-threads"></span></a></li>
	                @endif
	                @if (!empty($business->linkedin_url))
	                  <li class="ftco-animate"><a href="{{$business->linkedin_url}}" target="_blank"><span class="fa-brands fa-linkedin"></span></a></li>
	                @endif
	            </ul>
			</div>
			<div class="col-md-4 ftco-animate text-center">
				@if (!empty($business->youtube_id))

				<div class="hytPlayerWrap">
					<iframe
						title="Live HTML Preview"
						allow="fullscreen;"
						class="youtube"
						src="https://www.youtube.com/embed/{{$business->youtube_id}}?ecver=2&enablejsapi=1">
					</iframe>
				</div>
				@endif
			</div>
		</div>
	</div>
</section>

{{-- boton flotante de whatsapp --}}
@if (!empty($business->telefono_whatsapp))
<div class="btn-flotante">
	<a href="{{ $link_whatsapp }}" class="bjoinchat__button" target="_blank">
		<svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="86" height="86" viewBox="0 0 48 48">
			<path fill="#fff" d="M4.868,43.303l2.694-9.835C5.9,30.59,5.026,27.324,5.027,23.979C5.032,13.514,13.548,5,24.014,5c5.079,0.002,9.845,1.979,13.43,5.566c3.584,3.588,5.558,8.356,5.556,13.428c-0.004,10.465-8.522,18.98-18.986,18.98c-0.001,0,0,0,0,0h-0.008c-3.177-0.001-6.3-0.798-9.073-2.311L4.868,43.303z"></path><path fill="#fff" d="M4.868,43.803c-0.132,0-0.26-0.052-0.355-0.148c-0.125-0.127-0.174-0.312-0.127-0.483l2.639-9.636c-1.636-2.906-2.499-6.206-2.497-9.556C4.532,13.238,13.273,4.5,24.014,4.5c5.21,0.002,10.105,2.031,13.784,5.713c3.679,3.683,5.704,8.577,5.702,13.781c-0.004,10.741-8.746,19.48-19.486,19.48c-3.189-0.001-6.344-0.788-9.144-2.277l-9.875,2.589C4.953,43.798,4.911,43.803,4.868,43.803z"></path><path fill="#cfd8dc" d="M24.014,5c5.079,0.002,9.845,1.979,13.43,5.566c3.584,3.588,5.558,8.356,5.556,13.428c-0.004,10.465-8.522,18.98-18.986,18.98h-0.008c-3.177-0.001-6.3-0.798-9.073-2.311L4.868,43.303l2.694-9.835C5.9,30.59,5.026,27.324,5.027,23.979C5.032,13.514,13.548,5,24.014,5 M24.014,42.974C24.014,42.974,24.014,42.974,24.014,42.974C24.014,42.974,24.014,42.974,24.014,42.974 M24.014,42.974C24.014,42.974,24.014,42.974,24.014,42.974C24.014,42.974,24.014,42.974,24.014,42.974 M24.014,4C24.014,4,24.014,4,24.014,4C12.998,4,4.032,12.962,4.027,23.979c-0.001,3.367,0.849,6.685,2.461,9.622l-2.585,9.439c-0.094,0.345,0.002,0.713,0.254,0.967c0.19,0.192,0.447,0.297,0.711,0.297c0.085,0,0.17-0.011,0.254-0.033l9.687-2.54c2.828,1.468,5.998,2.243,9.197,2.244c11.024,0,19.99-8.963,19.995-19.98c0.002-5.339-2.075-10.359-5.848-14.135C34.378,6.083,29.357,4.002,24.014,4L24.014,4z"></path><path fill="#40c351" d="M35.176,12.832c-2.98-2.982-6.941-4.625-11.157-4.626c-8.704,0-15.783,7.076-15.787,15.774c-0.001,2.981,0.833,5.883,2.413,8.396l0.376,0.597l-1.595,5.821l5.973-1.566l0.577,0.342c2.422,1.438,5.2,2.198,8.032,2.199h0.006c8.698,0,15.777-7.077,15.78-15.776C39.795,19.778,38.156,15.814,35.176,12.832z"></path><path fill="#fff" fill-rule="evenodd" d="M19.268,16.045c-0.355-0.79-0.729-0.806-1.068-0.82c-0.277-0.012-0.593-0.011-0.909-0.011c-0.316,0-0.83,0.119-1.265,0.594c-0.435,0.475-1.661,1.622-1.661,3.956c0,2.334,1.7,4.59,1.937,4.906c0.237,0.316,3.282,5.259,8.104,7.161c4.007,1.58,4.823,1.266,5.693,1.187c0.87-0.079,2.807-1.147,3.202-2.255c0.395-1.108,0.395-2.057,0.277-2.255c-0.119-0.198-0.435-0.316-0.909-0.554s-2.807-1.385-3.242-1.543c-0.435-0.158-0.751-0.237-1.068,0.238c-0.316,0.474-1.225,1.543-1.502,1.859c-0.277,0.317-0.554,0.357-1.028,0.119c-0.474-0.238-2.002-0.738-3.815-2.354c-1.41-1.257-2.362-2.81-2.639-3.285c-0.277-0.474-0.03-0.731,0.208-0.968c0.213-0.213,0.474-0.554,0.712-0.831c0.237-0.277,0.316-0.475,0.474-0.791c0.158-0.317,0.079-0.594-0.04-0.831C20.612,19.329,19.69,16.983,19.268,16.045z" clip-rule="evenodd"></path>
		</svg>
	</a>
	</div>
@endif

@if ( count($products) > 0 ) 
<section class="ftco-section" id="ultimos-avisos" style="background: #e9ecef;">
	<div class="container">
		<div class="row justify-content-center pb-5 pb-3">
			<div class="col-md-7 heading-section text-center ftco-animate">
				<h2>Productos / Servicios</h2>
			</div>
		</div>

		<div class="row d-flex">
			@foreach ( $products as $product )
			<div class="col-md-3 d-flex ftco-animate text-center">
				<div class="blog-entry align-self-stretch" style="width: 100%">
					<a href="{{route('products.show', [ $business->id, $product->id] )}}#contenido-principal" >
						@if (!empty($product->image))						
							<img class="block-20 img-fluid _imagen-producto" src="{{ asset('uploads/products/' . $product->image ) }}" title="{{ $product->name.': '.$product->description }}" alt="{{ $product->name.': '.$product->description }}">
						@endif
						<span class="product_name"> {{ $product->name }} </span>
						<div class="text mt-3">													
						</div>					
					</a>
				</div>
			</div>
			@endforeach
		</div>
		
		@if ( $products_count > 8 ) 
		<div class="row justify-content-center pb-5 pb-3">
			<div class="col-md-7 heading-section text-center ftco-animate">
				<a href="{{route('products.list', $business->id)}}#contenido-principal" >				
					<button type="button" class="btn btn-info">Ver todos los productos / servicios</button>
				</a>
			</div>
		</div>
		@endif

	</div>
</section>
@endif

<section class="fcto-section pb-5 pt-5" style="background: #fdf59a;">
	<div class="container">
		<div class="row justify-content-center pb-5">
			<div class="col-md-7 ftco-animate fadeInUp heading-section">
				<h2 class="mb-0 text-center" id="direccion_mapa">Ubicación</h2>
			</div>
		</div>
		<div class="row contenedor-sucursales" id="mapa" style="z-index: 99">
			
		</div>
	</div>
</section>

@if ( count($advertisements) > 0 ) 
<section class="ftco-section" id="ultimos-avisos" style="background: #e9ecef;">
	<div class="container">
		<div class="row justify-content-center mb-5 pb-3">
			<div class="col-md-7 heading-section text-center ftco-animate">
				<h2>Avisos</h2>
			</div>
		</div>

		<div class="row d-flex">
			@foreach ( $advertisements as $advertisement )
			<div class="col-md-3 d-flex ftco-animate text-center">
				<div class="blog-entry align-self-stretch" style="width: 100%">
					<a href="#" class="item-aviso">
						@if (!empty($advertisement->image))
						<img class="block-20 modal-advertisement img-fluid _imagen-aviso" src="{{ asset('uploads/advertisements/' . $advertisement->image ) }}">
						@endif
						<div class="text mt-3">
							<h3 class="_titulo-aviso"> {{ $advertisement->title }} </h3>
							<p class="heading text-3-lines _descripcion-aviso">{{ $advertisement->description }}</p>
						</div>
					</a>
				</div>
			</div>
			@endforeach
		</div>

		@if ( $advertisements_count > 8 ) 
		<div class="row justify-content-center pb-5 pb-3">
			<div class="col-md-7 heading-section text-center ftco-animate">
				<a href="#" class="item-producto">				
					<button type="button" class="btn btn-info">Ver todos los avisos</button>
				</a>
			</div>
		</div>
		@endif

	</div>
</section>
@endif

{{-- modal para productos funcion JS en layouts/sub_main.blade.php --}}
<div class="modal fade" id="modal-producto" tabindex="-1" role="dialog" aria-labelledby="ModalLabelProducto" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<h4 class="modal-title text-center" id="titulo-producto"></h4>
				<img src="" alt="" class="mx-auto d-block img-fluid" id="imagen-producto">
				<p class="descripcion-producto text-center" id="descripcion-producto"></p>
				<button type="button" data-dismiss="modal" class="btn btn-dark btn-block">Cerrar</button>
			</div>
		</div>
	</div>
</div>

{{-- modal para avisos funcion JS en layouts/sub_main.blade.php --}}
<div class="modal fade" id="modal-aviso" tabindex="-1" role="dialog" aria-labelledby="ModalLabelAviso" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<h4 class="modal-title text-center" id="titulo-aviso"></h4>
				<img src="" alt="" class="mx-auto d-block img-fluid" id="imagen-aviso">
				<p class="descripcion-aviso text-center" id="descripcion-aviso"></p>
				<button type="button" data-dismiss="modal" class="btn btn-dark btn-block">Cerrar</button>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">



	const mapa = L.map('mapa').setView([{{ $business->latitude }}, {{ $business->longitude }}], 15);

	const tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
		maxZoom: 19,
		attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
	}).addTo(mapa);

	var marker = L.marker([{{ $business->latitude }}, {{ $business->longitude }}])
		.addTo(mapa);
	marker.bindPopup("Central: {{ $negocio_direccion }}").openPopup();

	var markers = new Array();
	@foreach ( $branches as $branch )	
		markers[{{ $loop->index }}] =  new L.marker([{{ $branch->latitude }}, {{ $branch->longitude }}])
		.bindPopup("Suc. {{ $branch->branch }}: {{ $branch->name }} - {{ $branch->address }}")
		.addTo(mapa);
	@endforeach


</script>

<script type="text/javascript">
    /* YouTube Embeds */
	"use strict";
	document.addEventListener('DOMContentLoaded', function() {
	// Activate only if not already activated
	if (window.hideYTActivated) return;
	// Activate on all players
	let onYouTubeIframeAPIReadyCallbacks = [];
	for (let playerWrap of document.querySelectorAll(".hytPlayerWrap")) {
	let playerFrame = playerWrap.querySelector("iframe");

	let tag = document.createElement('script');
	tag.src = "https://www.youtube.com/iframe_api";
	let firstScriptTag = document.getElementsByTagName('script')[0];
	firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

	let onPlayerStateChange = function(event) {
	if (event.data == YT.PlayerState.ENDED) {
	playerWrap.classList.add("ended");
	} else if (event.data == YT.PlayerState.PAUSED) {
	playerWrap.classList.add("paused");
	} else if (event.data == YT.PlayerState.PLAYING) {
	playerWrap.classList.remove("ended");
	playerWrap.classList.remove("paused");
	}
	};

	let player;
	onYouTubeIframeAPIReadyCallbacks.push(function() {
	player = new YT.Player(playerFrame, {
	events: {
	'onStateChange': onPlayerStateChange
	}
	});
	});

	playerWrap.addEventListener("click", function() {
	let playerState = player.getPlayerState();
	if (playerState == YT.PlayerState.ENDED) {
	player.seekTo(0);
	} else if (playerState == YT.PlayerState.PAUSED) {
	player.playVideo();
	}
	});
	}

	window.onYouTubeIframeAPIReady = function() {
	for (let callback of onYouTubeIframeAPIReadyCallbacks) {
	callback();
	}
	};

	window.hideYTActivated = true;
	});
</script>


@stop       
