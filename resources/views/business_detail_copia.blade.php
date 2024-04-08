
@extends('layouts.sub_main')

@section('Titulo', 'Mercopaz')

@section('descripcion_negocio','Plataforma de negocios, donde encuentras avisos, productos, servicios y negocios.')

@section('content')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.4.0/dist/leaflet.css"
integrity="sha512-puBpdR0798OZvTTbP4A8Ix/l+A4dHDD0DGqYW6RQ+9jxkRFclaxxQb/SJAWZfWAkuyeQUytO7+7N4QKrDh+drA=="
crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.4.0/dist/leaflet.js"
integrity="sha512-QVftwZFqvtRNi0ZyCtsznlKSWOStnDORoefr1enyq5mVL4tmKB3S/EnC3rRJcxCPavG10IcrVGSmPh6Qw5lwrg=="
crossorigin=""></script>

<!-- Load Esri Leaflet from CDN -->
<script src="https://unpkg.com/esri-leaflet@2.2.4/dist/esri-leaflet.js"
integrity="sha512-tyPum7h2h36X52O2gz+Pe8z/3l+Y9S1yEUscbVs5r5aEY5dFmP1WWRY/WLLElnFHa+k1JBQZSCDGwEAnm2IxAQ=="
crossorigin=""></script>

<!-- Load Esri Leaflet Geocoder from CDN -->
<link rel="stylesheet" href="https://unpkg.com/esri-leaflet-geocoder@2.2.14/dist/esri-leaflet-geocoder.css"
integrity="sha512-v5YmWLm8KqAAmg5808pETiccEohtt8rPVMGQ1jA6jqkWVydV5Cuz3nJ9fQ7ittSxvuqsvI9RSGfVoKPaAJZ/AQ=="
crossorigin="">
<script src="https://unpkg.com/esri-leaflet-geocoder@2.2.14/dist/esri-leaflet-geocoder.js"
integrity="sha512-uK5jVwR81KVTGe8KpJa1QIN4n60TsSV8+DPbL5wWlYQvb0/nYNgSOg9dZG6ViQhwx/gaMszuWllTemL+K+IXjg=="
crossorigin=""></script>

<style>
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
</style>

<div class="hero-wrap hero-wrap-2" style="background-image: url({{ asset('uploads/backgrounds/' . $business->background_image) }});" data-stellar-background-ratio="0.5">
	<!-- <div class="overlay"></div> -->
	<div class="container">
		<div class="row no-gutters slider-text align-items-end justify-content-start">
			<div class="col-md-12 ftco-animate text-center mb-5">
				<p class="breadcrumbs mb-0"><span class="mr-3">{{ $business->categoria }}</span></p>
				<h1 class="mb-3 bread">{{ $business->name }}</h1>
			</div>
		</div>
	</div>
</div>

<section class="ftco-section ftco-degree-bg" style="background: #fdf59a;">
	<div class="container">
		<div class="row">
			<div class="col-md-4 ftco-animate text-center">
				<img src="{{ asset('uploads/logos/'  . $business->logo_image) }}" alt="" class="img-fluid rounded">
			</div>
			<div class="col-md-8 ftco-animate">
				<h2 class="mb-3">{{ 'Acerca de Nosotros' }}</h2>
				<p>{!! $business->description !!}</p>
				<ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-3">
					@if (!empty($business->telefono_whatsapp))
	                <li class="ftco-animate"><a href="https://api.whatsapp.com/send?phone=+591{{$business->telefono_whatsapp}}" target="_blank"><span class="icon-whatsapp"></span></a></li>
	                @endif
	                @if (!empty($business->facebook_url))
	                <li class="ftco-animate"><a href="{{$business->facebook_url}}" target="_blank"><span class="icon-facebook"></span></a></li>
	                @endif
	                @if (!empty($business->twitter_url))
	                <li class="ftco-animate"><a href="{{$bsuiness->twitter_url}}" target="_blank"><span class="icon-twitter"></span></a></li>
	                @endif
	                @if (!empty($business->instagram_url))
	                <li class="ftco-animate"><a href="{{$bsuiness->instagram_url}}" target="_blank"><span class="icon-instagram"></span></a></li>
	                @endif
	            </ul>
			</div>

		</div>
	</div>
</section>

<section class="ftco-section" id="ultimos-avisos" style="background: #e9ecef;">
	<div class="container">
		<div class="row justify-content-center pb-5 pb-3">
			<div class="col-md-7 heading-section text-center ftco-animate">
				<h2>Productos / Servicios</h2>
			</div>
		</div>
		@if ( count($products) > 0 ) 
		<div class="row d-flex">
			@foreach ( $products as $product )
			<div class="col-md-3 d-flex ftco-animate text-center">
				<div class="blog-entry align-self-stretch" style="width: 100%">
					<a href="#" class="item-producto">
					<img class="block-20 img-fluid _imagen-producto" src="{{ asset('uploads/products/' . $product->image ) }}">
					<div class="text mt-3">
						<h3 class="_titulo-producto"> {{ $product->name }} </h3>
						<p class="heading text-2-lines _descripcion-producto">{{ $product->description }}</p>						
					</div>
					</a>
				</div>
			</div>
			@endforeach
		</div>
		@endif
	</div>
</section>

<section class="fcto-section pb-5 pt-5" style="background: #fdf59a;">
	<div class="container">
		<div class="row justify-content-center pb-5">
			<div class="col-md-7 ftco-animate fadeInUp heading-section">
				<h2 class="mb-0 text-center">Sucursales</h2>
			</div>
		</div>
		<div class="row contenedor-sucursales" id="mapa" style="z-index: 99">
			
		</div>
	</div>
</section>

<section class="ftco-section" id="ultimos-avisos" style="background: #e9ecef;">
	<div class="container">
		<div class="row justify-content-center mb-5 pb-3">
			<div class="col-md-7 heading-section text-center ftco-animate">
				<h2>Avisos</h2>
			</div>
		</div>
		@if ( count($advertisements) > 0 ) 
		<div class="row d-flex">
			@foreach ( $advertisements as $advertisement )
			<div class="col-md-3 d-flex ftco-animate text-center">
				<div class="blog-entry align-self-stretch" style="width: 100%">
					<a href="#" class="item-aviso">
					<img class="block-20 modal-advertisement img-fluid _imagen-aviso" src="{{ asset('uploads/advertisements/' . $advertisement->image ) }}">
					<div class="text mt-3">
						<h3 class="_titulo-aviso"> {{ $advertisement->title }} </h3>
						<p class="heading text-3-lines _descripcion-aviso">{{ $advertisement->description }}</p>
					</div>
					</a>
				</div>
			</div>
			@endforeach
		</div>
		@endif
	</div>
</section>

<div class="modal fade" id="modal-producto" tabindex="-1" role="dialog" aria-labelledby="ModalLabelProducto" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<h4 class="modal-title text-center" id="titulo-producto"></h4>
				<img src="" alt="" class="imagen-producto img-fluid" id="imagen-producto">
				<p class="descripcion-producto" id="descripcion-producto"></p>
				<button type="button" data-dismiss="modal" class="btn btn-dark btn-block">Cerrar</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modal-aviso" tabindex="-1" role="dialog" aria-labelledby="ModalLabelAviso" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<h4 class="modal-title text-center" id="titulo-aviso"></h4>
				<img src="" alt="" class="imagen-aviso img-fluid" id="imagen-aviso">
				<p class="descripcion-aviso" id="descripcion-aviso"></p>
				<button type="button" data-dismiss="modal" class="btn btn-dark btn-block">Cerrar</button>
			</div>
		</div>
	</div>
</div>

<script>

	

	var mymap = L.map('mapa').setView([-16.494053, -68.140812], 13);

	var branches = [
	@if ( count($branches) > 0 )
		@foreach($branches as $branch)
			["{{$branch->name}}", {{$branch->latitude}}, {{$branch->longitude}}],
		@endforeach
	@endif
	];



	// setTimeout(mymap.invalidateSize.bind(mymap));
	var point;
	var marker;
	L.tileLayer('https://api.tiles.mapbox.com/v4/{id}/{z}/{x}/{y}.png?access_token=pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw', {
		maxZoom: 18,
		attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, ' +
			'<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, ' +
			'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
		id: 'mapbox.streets'
	}).addTo(mymap);

	if ( branches.length > 0 ) {
		for (var i = 0; i < branches.length; i++) {
			marker = new L.marker([parseFloat(branches[i][1]), parseFloat(branches[i][2])])
				.bindPopup(branches[i][0])
				.addTo(mymap);
		}
	}

	// mymap.on('click', onMapClick);


	// L.DomUtil.addClass(mymap._container,'crosshair-cursor-enabled');
	// function onMapClick(e) {

	// 	if (marker) {
	// 		mymap.removeLayer(marker);
	// 	}

	// 	marker = L.marker([e.latlng.lat, e.latlng.lng], {draggable:true}).addTo(mymap);
	// 	document.querySelector('input[name="lat_lng"]').value = e.latlng.lat + ', ' + e.latlng.lng;
	// 	document.querySelector('input[name="latitud"]').value = e.latlng.lat;
	// 	document.querySelector('input[name="longitud"]').value = e.latlng.lng;
	// 	mymap.addLayer(marker);


	// }

</script>

@stop       
