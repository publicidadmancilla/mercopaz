@extends('admin.layout')

@section('content')

<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-4 text-gray-800">Información del Portal</h1>

	@if ($message = Session::get('success'))
	<div class="alert alert-success alert-response">
		<button type="button" class="close" data-dismiss="alert">x</button>
    	<strong>Exito! </strong>
		<span>{{ $message }}</span>
	</div>
	@endif
	<div class="card shadow mb-4">
		<div class="card-header py-3">
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-bordered table-list" id="dataTable" width="100%" cellspacing="0">
					<thead>
						<tr>
							<th></th>
							<th>Nombre</th>
							<th>Descripción</th>
							<th>Opciones</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($app_setting as $app) 
						<tr>
							<td><strong>Datos Informativos:</strong></td>
							<td>{{$app->name_app}}</td>
							<td>{{$app->description}}</td>
							<td>
								<a href="{{ route('admin.appSetting.edit', $app->id) }}" class="btn btn-sm btn-warning" title="Editar"><i class="fa fa-fw fa-pen"></i></a>
							</td>
						</tr>
						@endforeach
					</tbody>
				</table>
			</div>
		</div>
	</div>



</div>


@endsection

