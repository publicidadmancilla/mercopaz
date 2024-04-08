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
	<h1 class="h3 mb-4 text-gray-800">Sucursales</h1>

	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">
				Sucursales de <strong>{{$business->name}}</strong>
				<a href="{{route('admin.business.list')}}" class="btn btn-warning float-right"><i class="fa fa-list"></i> Listar Negocios</a>
			</h6>
		</div>
		<div class="card-body">
			<!-- <div class="row"> -->
				<form action="{{ route('admin.business.storeBranches') }}" method="post" class="with-files" data-csrf-token="{{ csrf_token() }}" data-storage-product="{{ route('admin.business.storeProduct') }}" data-view-product="{{ asset('uploads/products/') }}" >
					<input type="hidden" name="business_id" value="{{$business->id}}">
					<div class="row">
						<div class="col-sm-12">
							<h5><strong>Nueva sucursal</strong></h5>	
							<hr>					
						</div>
					</div>
					<div class="row">
						<div class="col-sm-6">
							@csrf
							<div class="form-group">
								<label for="sucursal">Sucursal </label>
								<input type="text" name="_sucursal" id="sucursal" class="form-control">
							</div>
							<div class="form-group">
								<label for="ciudad">Ciudad</label>
								<select name="_ciudad" id="ciudad" class="form-control">
									<option value="">-- Seleccionar --</option>
									@foreach ($cities as $city)
										<option value="{{$city->id}}">{{$city->name}}</option>
									@endforeach
								</select>
							</div>
							<div class="form-group">
								<label for="direccion">Dirección</label>
								<input type="text" name="_direccion" id="direccion" class="form-control">
							</div>
							<div class="form-group">
								<label for="descripcion">Descripción</label>
								<textarea name="_descripcion" id="descripcion" rows="5" class="form-control"></textarea>
							</div>
						</div>
						<div class="col-sm-6">
							<div class="form-group">
								<label for="lat_lng">Ubicación</label>
								<input type="text" name="lat_lng" class="form-control" id="ubicacion-lat-lng" readonly>
								<input type="hidden" name="_latitud">
								<input type="hidden" name="_longitud">
								<div id="mapa"></div>
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group">
								<button type="button" class="btn btn-primary btn-agregar-sucursal float-right"><i class="fa fa-plus"></i> Agregar Sucursal</button>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-sm-12">
							<h5><strong>Listado de Sucursales</strong></h5>
							<hr>
						</div>
						<div class="col-sm-12">
							<table class="table" id="table-branches">
								<thead>
									<tr>
										<th>Sucursal</th>
										<th>Ciudad</th>
										<th>Dirección</th>
										<th>Descripción</th>
										<th>Quitar</th>
									</tr>
								</thead>
								<tbody>
									@if ( count($branches) > 0 )
										@foreach ( $branches as $branch )
										<tr>
											<td>
												<input type="hidden" name="latitud[]" value="{{$branch->latitude}}"/>
												<input type="hidden" name="longitud[]" value="{{$branch->longitude}}"/>
												<input type="hidden" name="sucursal[]" value="{{$branch->name}}"/> {{$branch->name}}
											</td>
											<td>
												<input type="hidden" name="ciudad[]" value="{{$branch->city_id}}"/>	{{$branch->city_name}}
											</td>
											<td>
												<input type="hidden" name="direccion[]" value="{{$branch->address}}"/>	{{$branch->address}}
											</td>
											<td>
												<input type="hidden" name="descripcion[]" value="{{$branch->description}}"/> {{$branch->description}}
											</td>
											<td>
												<button type="button" class="btn btn-sm btn-danger btn-quitar-sucursal"><i class="fa fa-times"></i></button>
											</td>
										</tr>
										@endforeach
									@endif
								</tbody>
							</table>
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
		document.querySelector('input[name="_latitud"]').value = e.latlng.lat;
		document.querySelector('input[name="_longitud"]').value = e.latlng.lng;
		mapa.addLayer(marker);


	}

</script>

@endsection

