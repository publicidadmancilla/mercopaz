@extends('admin.layout')

@section('content')

<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-4 text-gray-800">Etiquetas</h1>

	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">
				Editar de Etiqueta
				<a href="{{ route('admin.tags.list') }}" class="btn btn-warning float-right"><i class="fa fa-list"></i> Listar Etiquetas</a>
			</h6>
		</div>
		<div class="card-body">
			<div class="row justify-content-center">
				<form action="{{ route('admin.tags.update', $etiqueta->id) }}" method="post" class="col-sm-8">
					@csrf
					<div class="form-group">
						<label for="etiqueta">Etiqueta <strong class="text-danger">*</strong></label>
						<input type="text" name="etiqueta" id="etiqueta" class="form-control" value="{{ $etiqueta->name }}" required>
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

