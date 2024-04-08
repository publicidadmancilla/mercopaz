@extends('admin.layout')

@section('content')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>

 <!-- Make sure you put this AFTER Leaflet's CSS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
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
				Nuevo Negocio
				<a href="{{route('admin.business.list')}}" class="btn btn-warning float-right"><i class="fa fa-list"></i> Listar Negocios</a>
			</h6>
		</div>
		<div class="card-body">
			<!-- <div class="row"> -->
				<form action="{{ route('admin.business.store') }}" method="post" class="with-files" data-csrf-token="{{ csrf_token() }}" data-storage-logo="{{ route('admin.business.storeLogo') }}" data-storage-background="{{ route('admin.business.storeBackground') }}" data-storage-qr-pago="{{ route('admin.business.storeQrPago') }}">
					<div class="row">
						<div class="col-sm-6">
							@csrf
							<div class="form-group">
								<label for="negocio">Negocio <strong class="text-danger">*</strong></label>
								<input type="text" name="negocio" id="negocio" class="form-control" required>
							</div>
							<div class="form-group">
								<label for="img_logo">Logo</label><br>
								<img src="" id="img-preview-logo" class="img-thumbnail" style="max-width: 300px;">
								<input type="file" name="img_logo" id="img_logo" class="file-icon" accept="image/*" style="visibility: hidden; position: absolute;">
								<input type="hidden" name="logo" value="">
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
										<option value="{{$category->id}}">{{$category->name}}</option>
									@endforeach
								</select>
							</div>
							<div class="form-group">
								<label for="ciudad">Ciudad <strong class="text-danger">*</strong></label>
								<select name="ciudad" id="ciudad" class="form-control" required>
									<option value="">-- Seleccionar --</option>
									@foreach ($cities as $city)
										<option value="{{$city->id}}">{{$city->name}}</option>
									@endforeach
								</select>
							</div>
							<div class="form-group">
								<label for="direccion">Dirección</label>
								<input type="text" name="direccion" id="direccion" class="form-control">
							</div>
							<div class="form-group">
								<label for="telephones">Teléfonos</label>
								<input type="text" name="telephones" id="telephones" class="form-control">
							</div>							
							<div class="form-group">
								<label for="nro_telefono">Teléfono - Whatsapp</label>
								<input type="text" name="nro_telefono" id="nro_telefono" class="form-control">
							</div>
							<div class="form-group">
								<label for="website_url">Sitio Web</label>
								<input type="text" name="website_url" id="website_url" class="form-control">
							</div>
							<div class="form-group">
								<label for="email">Correo Electrónico</label>
								<input type="text" name="email" id="email" class="form-control">
							</div>
							<div class="form-group">
								<label for="video_incrustado">Video Incrustado:</label>
								<input type="text" name="video_incrustado" id="video_incrustado" class="form-control">
							</div>
							<div class="form-group">
								<label for="facebook">Facebook</label>
								<input type="text" name="facebook" id="facebook" class="form-control">
							</div>
							<div class="form-group">
								<label for="instagram">Instagram</label>
								<input type="text" name="instagram" id="instagram" class="form-control">
							</div>
							<div class="form-group">
								<label for="twitter">Twitter</label>
								<input type="text" name="twitter" id="twitter" class="form-control">
							</div>
							<div class="form-group">
								<label for="youtube">Youtube</label>
								<input type="text" name="youtube" id="youtube" class="form-control" >
							</div>
							<div class="form-group">
								<label for="tiktok">Tiktok</label>
								<input type="text" name="tiktok" id="tiktok" class="form-control" >
							</div>
							<div class="form-group">
								<label for="threads">Threads</label>
								<input type="text" name="threads" id="threads" class="form-control" >
							</div>
							<div class="form-group">
								<label for="linkedin">Linkedin</label>
								<input type="text" name="linkedin" id="linkedin" class="form-control" >
							</div>
						</div>

						<div class="col-sm-6">
							<div class="form-group">
								<label for="img_background">Imágen de Fondo</label><br>
								<img src="" id="img-preview-background" class="img-thumbnail" style="width: 100%;">
								<input type="file" name="img_background" id="img_background" class="file-background" accept="image/*" style="visibility: hidden; position: absolute;">
								<input type="hidden" name="background" value="">
								<strong class="text-primary">1280px x 420px</strong>
								<div class="input-group my-3">
									<input type="text" class="form-control" disabled placeholder="Subir Imágen de fondo" id="file-name-background">
									<div class="input-group-append">
										<button type="button" class="browse-background btn btn-primary">Buscar...</button>
									</div>
								</div>
							</div>

							<div class="form-group">
								<label for="lat_lng">Ubicación</label>
								<input type="text" name="lat_lng" class="form-control" id="ubicacion-lat-lng" readonly>
								<input type="hidden" name="latitud">
								<input type="hidden" name="longitud">
								<div id="mapa"></div>
							</div>

							<div class="form-group">
								<label for="img_qr_pago">Imágen de QR de Pago</label><br>
								<img src="" id="img-preview-qr_pago" class="img-thumbnail" style="width: 200px;">
								<input type="file" name="img_qr_pago" id="img_qr_pago" class="file-qr_pago" accept="image/*" style="visibility: hidden; position: absolute;">
								<input type="hidden" name="qr_pago" value="">
								<div class="input-group my-3">
									<input type="text" class="form-control" disabled placeholder="Subir QR de pago" id="file-name-qr_pago">
									<div class="input-group-append">
										<button type="button" class="browse-qr_pago btn btn-primary">Buscar...</button>
									</div>
								</div>
							</div>

							<div class="form-group">
								<label for="descripcion-negocio">Descripción</label>
								<textarea name="descripcion" id="descripcion-negocio" rows="5" class="form-control"></textarea>
							</div>
							<div class="form-group">
								<label for="">Estado</label><br>
								<div class="custom-control custom-radio custom-control-inline">
									<input type="radio" id="estado-habilitado" name="estado" class="custom-control-input" checked value="1">
									<label class="custom-control-label" for="estado-habilitado">Habilitado</label>
								</div>
								<div class="custom-control custom-radio custom-control-inline">
									<input type="radio" id="estado-deshabilitado" name="estado" class="custom-control-input" value="0">
									<label class="custom-control-label" for="estado-deshabilitado">Deshabilitado</label>
								</div>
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

	var mapa = L.map('mapa').setView([-16.494053, -68.140812], 15);

	// setTimeout(mymap.invalidateSize.bind(mymap));
	var point;
	var marker;

	const tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
		maxZoom: 19,
		attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>',
		id: 'mapbox.streets'
	}).addTo(mapa);

	mapa.on('click', onMapClick);

	L.DomUtil.addClass(mapa._container,'crosshair-cursor-enabled');
	function onMapClick(e) {

		if (marker) {
			mapa.removeLayer(marker);
		}

		marker = L.marker([e.latlng.lat, e.latlng.lng], {draggable:true}).addTo(mapa);
		document.querySelector('input[name="lat_lng"]').value = e.latlng.lat + ', ' + e.latlng.lng;
		document.querySelector('input[name="latitud"]').value = e.latlng.lat;
		document.querySelector('input[name="longitud"]').value = e.latlng.lng;
		mapa.addLayer(marker);


	}

</script>

@endsection

