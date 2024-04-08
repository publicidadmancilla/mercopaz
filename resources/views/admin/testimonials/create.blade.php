@extends('admin.layout')

@section('content')

<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-4 text-gray-800">Testimonios</h1>

	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">
				Nuevo Testimonio
				<a href="{{route('admin.testimonials.list')}}" class="btn btn-warning float-right"><i class="fa fa-list"></i> Listar Testimonios</a>
			</h6>
		</div>
		<div class="card-body">
			<div class="row justify-content-center">
				<form action="{{ route('admin.testimonials.store') }}" method="post" class="col-sm-8 with-files" data-storage-user="{{ route('admin.testimonials.storeUser') }}" data-csrf-token="{{csrf_token()}}">
					@csrf
					<div class="form-group">
						<label for="testimonio">Testimonio <strong class="text-danger">*</strong></label>
						<textarea name="testimonio" id="testimonio" rows="5" class="form-control" required></textarea>
					</div>
					<div class="form-group">
						<label for="file-usuario">Fotografía</label><br>
						<img src="" id="img-preview-usuario" class="img-thumbnail" style="max-width: 300px;">
						<input type="file" name="img_usuario" id="file-usuario" class="file-usuario" accept="image/*" style="visibility: hidden; position: absolute;">
						<input type="hidden" name="imagen_usuario" value="">
						<div class="input-group my-3">
							<input type="text" class="form-control" disabled placeholder="Subir Fotografía" id="file-name-usuario">
							<div class="input-group-append">
								<button type="button" class="browse-usuario btn btn-primary">Buscar...</button>
							</div>
						</div>
					</div>
					<div class="form-group">
						<label for="nombre">Nombre</label>
						<input type="text" name="nombre" id="nombre" class="form-control">
					</div>
					<div class="form-group">
						<label for="cargo">Cargo</label>
						<input type="text" name="cargo" id="cargo" class="form-control">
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

