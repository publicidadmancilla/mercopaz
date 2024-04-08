@extends('admin.layout')

@section('content')

<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-4 text-gray-800">Usuarios</h1>

	@if ($message = Session::get('success'))
	<div class="alert alert-success alert-response">
		<button type="button" class="close" data-dismiss="alert">x</button>
    	<strong>Exito! </strong>
		<span>{{ $message }}</span>
	</div>
	@endif
	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">
				Lista de Usuarios
				<a href="{{route('admin.users.create')}}" class="btn btn-primary float-right"><i class="fa fa-plus"></i> Nuevo Usuario</a>
			</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-bordered table-list" id="dataTable" width="100%" cellspacing="0">
					<thead>
						<tr>
							<th>Código</th>
							<th>Nombre</th>
							<th>Email</th>
							<th>Opciones</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($users as $user) 
						<tr>
							<td>{{$user->id}}</td>
							<td>{{$user->name}}</td>
							<td>{{$user->email}}</td>
							<td>
								<a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-warning"><i class="fa fa-fw fa-pen"></i></a>
								<form action="{{ route('admin.users.destroy', $user->id) }}" method="post" style="display: inline-block;">
									@csrf
									<!-- @method('DELETE') -->
									<button type="submit" class="btn btn-sm btn-danger btn-remove-item" data-name="{{$user->name}}"><i class="fa fa-fw fa-times"></i></button>
								</form>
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

