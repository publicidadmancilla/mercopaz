@extends('admin.layout')

@section('content')

<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-4 text-gray-800">Usuarios</h1>

	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">
				Editar Usuario
				<a href="{{route('admin.users.list')}}" class="btn btn-warning float-right"><i class="fa fa-list"></i> Listar Usuarios</a>
			</h6>
		</div>
		<div class="card-body">
			<div class="row justify-content-center">
				<form action="{{ route('admin.users.update', $user->id) }}" method="post" class="col-sm-8">
					@csrf
					<div class="form-group">
						<label for="usuario">Nombre <strong class="text-danger">*</strong></label>
						<input type="text" name="usuario" id="usuario" class="form-control" value="{{$user->name}}" required>
					</div>
					<div class="form-group">
						<label for="correo">Email (Usuario) </label>
						<input type="email" name="correo" id="correo" class="form-control" value="{{$user->email}}" >
					</div>
					<div class="form-group">
						<label for="contrasena">Contraseña </label>
						<input type="password" name="contrasena" id="contrasena" class="form-control" >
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

