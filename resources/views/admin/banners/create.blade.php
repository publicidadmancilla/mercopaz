@extends('admin.layout')

@section('content')

<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-4 text-gray-800">Banners</h1>

	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">
				Nuevo Banner
				<a href="{{route('admin.banners.list')}}" class="btn btn-warning float-right"><i class="fa fa-list"></i> Listar Banners</a>
			</h6>
		</div>
		<div class="card-body">
			<div class="row justify-content-center">
				<form action="{{ route('admin.banners.store') }}" method="post" class="col-sm-8 with-files" data-storage-banner="{{ route('admin.banners.storeBanner') }}" data-csrf-token="{{csrf_token()}}">
					@csrf
					<div class="form-group">
						<label for="titulo">Título <strong class="text-danger">*</strong></label>
						<input type="text" name="titulo" id="titulo" class="form-control" required>
					</div>
					<div class="form-group">
						<label for="file-banner">Imágen: (1024 * 600)px </label><br>
						<img src="" id="img-preview-banner" class="img-thumbnail" style="max-width: 300px;">
						<input type="file" name="img_banner" id="file-banner" class="file-banner" accept="image/*" style="visibility: hidden; position: absolute;">
						<input type="hidden" name="imagen_banner" value="">
						<div class="input-group my-3">
							<input type="text" class="form-control" disabled placeholder="Subir Banner" id="file-name-banner">
							<div class="input-group-append">
								<button type="button" class="browse-banner btn btn-primary">Buscar...</button>
							</div>
						</div>
					</div>
					<div class="form-group">
						<label for="descripcion">Descripción</label>
						<textarea name="descripcion" id="descripcion" rows="2" class="form-control"></textarea>
					</div>
					<div class="form-group">
						<label for="website_url">Sitio Web</label>
						<input type="text" name="website_url" id="website_url" class="form-control">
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
					<div class="form-group">
						<button type="submit" class="btn btn-success float-right"><i class="fa fa-save"></i> Guardar</button>
					</div>
				</form>
			</div>
		</div>
	</div>

</div>

@endsection

