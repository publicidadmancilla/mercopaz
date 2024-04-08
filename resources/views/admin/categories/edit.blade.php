@extends('admin.layout')

@section('content')

<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-4 text-gray-800">Categorias</h1>

	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">
				Editar de Categoría
				<a href="{{ route('admin.categories.list') }}" class="btn btn-warning float-right"><i class="fa fa-list"></i> Listar Categorias</a>
			</h6>
		</div>
		<div class="card-body">
			<div class="row justify-content-center">
				<form action="{{ route('admin.categories.update', $categoria->id) }}" method="post" class="col-sm-8 with-files" data-storage-icon="{{ route('admin.categories.storeIcon') }}" data-csrf-token="{{csrf_token()}}">
					@csrf
					<div class="form-group">
						<label for="categoria">Categoría <strong class="text-danger">*</strong></label>
						<input type="text" name="categoria" id="categoria" class="form-control" value="{{ $categoria->name }}" required>
					</div>
					<div class="form-group">
						<label for="file">Ícono</label><br>
						<img src="" id="img-preview" class="img-thumbnail" style="max-width: 300px;">
						<input type="file" name="img-icon" id="file" class="file" accept="image/*" style="visibility: hidden; position: absolute;">
						<input type="hidden" name="icono" value="">
						<div class="input-group my-3">
							<input type="text" class="form-control" disabled placeholder="Subir Icono" id="file-name">
							<div class="input-group-append">
								<button type="button" class="browse btn btn-primary">Buscar...</button>
							</div>
						</div>
					</div>
					<div class="form-group">
						<label for="descripcion">Descripción</label>
						<textarea name="descripcion" id="descripcion" rows="5" class="form-control">{{ $categoria->description }}</textarea>
					</div>
					<div class="form-group">
						<button type="submit" class="btn btn-success float-right"><i class="fa fa-save"></i> Guardar</button>
					</div>
				</form>
			</div>
		</div>
	</div>

</div>

<!-- <script type="text/javascript">
	$(function(){
		
	});
</script> -->

@endsection

