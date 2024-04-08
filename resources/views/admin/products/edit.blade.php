@extends('admin.layout')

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
	}
	.leaflet-container.crosshair-cursor-enabled {
		cursor:crosshair;
	}
</style>

<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-4 text-gray-800">Negocios</h1>

	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">
				Editar Negocio
				<a href="{{route('admin.business.list')}}" class="btn btn-warning float-right"><i class="fa fa-list"></i> Listar Negocios</a>
			</h6>
		</div>
		<div class="card-body">
			<!-- <div class="row justify-content-center"> -->
				<form action="{{ route('admin.business.update', $business->id) }}" method="post" class="with-files" data-csrf-token="{{ csrf_token() }}" data-storage-logo="{{ route('admin.business.storeLogo') }}" data-storage-background="{{ route('admin.business.storeBackground') }}">
					@csrf
					<div class="row">
						<div class="col-sm-6">
							<div class="form-group">
								<label for="negocio">Negocio <strong class="text-danger">*</strong></label>
								<input type="text" name="negocio" id="negocio" class="form-control" value="{{$business->name}}" required>
							</div>
							<div class="form-group">
								<label for="img_logo">Logo</label><br>
								<img src="{{ asset('uploads/logos/' . $business->logo_image) }}" id="img-preview-logo" class="img-thumbnail" style="max-width: 300px;">
								<input type="file" name="img_logo" id="img_logo" class="file-icon" accept="image/*" style="visibility: hidden; position: absolute;">
								<input type="hidden" name="logo" value="{{$business->logo_image}}">
								<div class="input-group my-3">
									<input type="text" class="form-control" disabled placeholder="Subir Logo" id="file-name-logo">
									<div class="input-group-append">
										<button type="button" class="browse-icon btn btn-primary">Buscar...</button>
									</div>
								</div>
							</div>
							<div class="form-group">
								<label for="categoria">Categoría <strong class="text-danger">*</strong></label>
								<select name="categoria" id="categoria" class="form-control" required>
									<option value="">-- Seleccionar --</option>
									@foreach ($categories as $category)
										<option value="{{$category->id}}" <?=($business->category_id == $category->id) ? 'selected' : '' ?> >{{$category->name}}</option>
									@endforeach
								</select>
							</div>
							<div class="form-group">
								<label for="ciudad">Ciudad <strong class="text-danger">*</strong></label>
								<select name="ciudad" id="ciudad" class="form-control" required>
									<option value="">-- Seleccionar --</option>
									@foreach ($cities as $city)
										<option value="{{$city->id}}" <?=($business->city_id == $city->id) ? 'selected' : '' ?> >{{$city->name}}</option>
									@endforeach
								</select>
							</div>
							<div class="form-group">
								<label for="descripcion">Descripción</label>
								<textarea name="descripcion" id="descripcion" rows="5" class="form-control">{{$business->description}}</textarea>
							</div>
						</div>
						<div class="col-sm-6">
							<div class="form-group">
								<label for="img_background">Imágen de Fondo</label><br>
								<img src="{{ asset('uploads/backgrounds/' . $business->background_image) }}" id="img-preview-background" class="img-thumbnail" style="width: 100%;">
								<input type="file" name="img_background" id="img_background" class="file-background" accept="image/*" style="visibility: hidden; position: absolute;">
								<input type="hidden" name="background" value="{{$business->background_image}}">
								<div class="input-group my-3">
									<input type="text" class="form-control" disabled placeholder="Subir Imágen de fondo" id="file-name-background">
									<div class="input-group-append">
										<button type="button" class="browse-background btn btn-primary">Buscar...</button>
									</div>
								</div>
							</div>
							<div class="form-group">
								<label for="lat_lng">Ubicación</label>
								<input type="text" name="lat_lng" class="form-control" id="ubicacion-lat-lng" value="{{$business->latitude . ', ' . $business->longitude}}" readonly>
								<input type="hidden" name="latitud" value="{{$business->latitude}}">
								<input type="hidden" name="longitud" value="{{$business->longitude}}">
								<div id="mapa"></div>
							</div>
						</div>
					</div>
					
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<button type="submit" class="btn btn-success float-right"><i class="fa fa-save"></i> Guardar</button>
							</div>
						</div>
					</div>
				</form>
			<!-- </div> -->
		</div>
	</div>

</div>

<script>

	<?php if ($business->latitude && $business->longitude) : ?>
		var mymap = L.map('mapa').setView([<?=$business->latitude?>, <?=$business->longitude?>], 15);
	<?php else : ?>
		var mymap = L.map('mapa').setView([-16.494053, -68.140812], 15);
	<?php endif; ?>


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

	mymap.on('click', onMapClick);


	L.DomUtil.addClass(mymap._container,'crosshair-cursor-enabled');

	<?php if ($business->latitude && $business->longitude) : ?>
		marker = L.marker([<?=$business->latitude?>, <?=$business->longitude?>]).addTo(mymap);
	<?php endif; ?>

	function onMapClick(e) {

		if (marker) {
			mymap.removeLayer(marker);
		}

		marker = L.marker([e.latlng.lat, e.latlng.lng], {draggable:true}).addTo(mymap);
		document.querySelector('input[name="lat_lng"]').value = e.latlng.lat + ', ' + e.latlng.lng;
		document.querySelector('input[name="latitud"]').value = e.latlng.lat;
		document.querySelector('input[name="longitud"]').value = e.latlng.lng;
		mymap.addLayer(marker);


	}

</script>

@endsection

