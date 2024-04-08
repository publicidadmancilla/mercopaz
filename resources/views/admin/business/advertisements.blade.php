@extends('admin.layout')

@section('content')

<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-4 text-gray-800">Anuncios</h1>

	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">
				Anuncios de <strong>{{$business->name}}</strong>
				<a href="{{route('admin.business.list')}}" class="btn btn-warning float-right"><i class="fa fa-list"></i> Listar Negocios</a>
			</h6>
		</div>
		<div class="card-body">
			<!-- <div class="row"> -->
				<form action="{{ route('admin.business.storeAdvertisements') }}" method="post" class="with-files" data-csrf-token="{{ csrf_token() }}" data-storage-advertisement="{{ route('admin.business.storeAdvertisement') }}" data-view-advertisement="{{ asset('uploads/advertisements/') }}" >
					<input type="hidden" name="business_id" value="{{$business->id}}">
					<div class="row">
						<div class="col-sm-12">
							<h5><strong>Nuevo anuncio</strong></h5>	
							<hr>					
						</div>
					</div>
					<div class="row">
						<div class="col-sm-6">
							@csrf
							<div class="form-group">
								<label for="titulo">Título </label>
								<input type="text" name="_titulo" id="titulo" class="form-control">
							</div>
							<div class="form-group">
								<label for="descripcion">Descripción</label>
								<textarea name="_descripcion" id="descripcion" rows="5" class="form-control"></textarea>
							</div>
						</div>
						<div class="col-sm-6">
							<div class="form-group">
								<label for="img_advertisement">Imágen del Anuncio</label><br>
								<img src="" id="img-preview-advertisement" class="img-fluid img-thumbnail" style="">
								<input type="file" name="img_advertisement" id="img_advertisement" class="file-advertisement" accept="image/*" style="visibility: hidden; position: absolute;">
								<input type="hidden" name="_advertisement" value="">
								<div class="input-group my-3">
									<input type="text" class="form-control" disabled placeholder="Subir Imágen del Anuncio" id="file-name-advertisement">
									<div class="input-group-append">
										<button type="button" class="browse-advertisement btn btn-primary">Buscar...</button>
									</div>
								</div>
							</div>
							<div class="form-group">
								<label for="">Tipo de Anuncio</label><br>
								<div class="custom-control custom-radio custom-control-inline">
									<input type="radio" id="tipo-propio" name="_tipo" class="custom-control-input" checked value="1">
									<label class="custom-control-label" for="tipo-propio">Ver en el perfil de la institución</label>
								</div>
								<div class="custom-control custom-radio custom-control-inline">
									<input type="radio" id="tipo-anunciar" name="_tipo" class="custom-control-input" value="2">
									<label class="custom-control-label" for="tipo-anunciar">Anunciar en la página</label>
								</div>
							</div>
							<div class="form-group">
								<label for="">Estado</label><br>
								<div class="custom-control custom-radio custom-control-inline">
									<input type="radio" id="estado-habilitado" name="_estado" class="custom-control-input" checked value="1">
									<label class="custom-control-label" for="estado-habilitado">Habilitado</label>
								</div>
								<div class="custom-control custom-radio custom-control-inline">
									<input type="radio" id="estado-deshabilitado" name="_estado" class="custom-control-input" value="0">
									<label class="custom-control-label" for="estado-deshabilitado">Deshabilitado</label>
								</div>
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group">
								<button type="button" class="btn btn-primary btn-agregar-anuncio float-right"><i class="fa fa-plus"></i> Agregar Anuncio</button>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-sm-12">
							<h5><strong>Listado de Anuncios</strong></h5>
							<hr>
						</div>
						<div class="col-sm-12">
							<table class="table" id="table-advertisements">
								<thead>
									<tr>
										<th>Título</th>
										<th>Imágen</th>
										<th>Descripción</th>
										<th>Tipo</th>
										<th>Estado</th>
										<th>Quitar</th>
									</tr>
								</thead>
								<tbody>
									@if ( count($advertisements) > 0 )
										@foreach ( $advertisements as $advertisement )
											<tr>
												<td>
													<input type="hidden" name="titulo[]" value="{{$advertisement->title}}"/> {{$advertisement->title}}
												</td>
												<td>
													<input type="hidden" name="imagen[]" value="{{$advertisement->image}}"/>
													<img src="{{ asset('uploads/advertisements/' . $advertisement->image) }}" style="max-width: 200px;" alt="" />
												</td>
												<td>
													<input type="hidden" name="descripcion[]" value="{{$advertisement->description}}"/> {{$advertisement->description}}
												</td>
												<td>
													<input type="hidden" name="tipo[]" value="{{$advertisement->type}}"/> {{($advertisement->type == 1) ? 'Institucional' : 'Para Anunciar'}}
												</td>
												<td>
													<input type="hidden" name="estado[]" value="{{$advertisement->status}}"/> {{($advertisement->status == 1) ? 'Habilitado' : 'Deshabilitado'}}
												</td>
												<td>
													<button type="button" class="btn btn-sm btn-danger btn-quitar-anuncio"><i class="fa fa-times"></i></button>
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

@endsection

