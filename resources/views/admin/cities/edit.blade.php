@extends('admin.layout')

@section('content')

<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-4 text-gray-800">Ciudades</h1>

	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">
				Editar de Ciudad
				<a href="{{ route('admin.cities.list') }}" class="btn btn-warning float-right"><i class="fa fa-list"></i> Listar Ciudades</a>
			</h6>
		</div>
		<div class="card-body">
			<div class="row justify-content-center">
				<form action="{{ route('admin.cities.update', $ciudad->id) }}" method="post" class="col-sm-8">
					@csrf
					<div class="form-group">
						<label for="ciudad">Ciudad <strong class="text-danger">*</strong></label>
						<input type="text" name="ciudad" id="ciudad" class="form-control" value="{{ $ciudad->name }}" required>
					</div>
					<div class="form-group">
						<label for="departamento">Departamento</label>
						<select name="departamento" id="departamento" class="form-control">
							<option value="">-- Seleccionar --</option>
							@foreach ($departamentos as $key => $departamento)
								@if ($key == $ciudad->state)
									<option value="{{$key}}" selected>{{$departamento}}</option>
								@else
									<option value="{{$key}}">{{$departamento}}</option>
								@endif
							@endforeach
						</select>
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

