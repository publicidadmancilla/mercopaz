@extends('admin.layout')

@section('content')

<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-4 text-gray-800">Categorias</h1>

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
				Lista de Categorias
				<a href="{{route('admin.categories.create')}}" class="btn btn-primary float-right"><i class="fa fa-plus"></i> Nueva Categoria</a>
			</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-bordered table-list" id="dataTable" width="100%" cellspacing="0">
					<thead>
						<tr>
							<th>Código</th>
							<th>Ícono</th>
							<th>Categoría</th>
							<th>Descripción</th>
							<th>Opciones</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($categories as $categoria) 
						<tr>
							<td>{{$categoria->id}}</td>
							<td><img src="{{ asset('uploads/icons/' . $categoria->icon) }}" style="width: 32px;" alt=""></td>
							<td>{{$categoria->name}}</td>
							<td>{{$categoria->description}}</td>
							<td>
								<a href="{{ route('admin.categories.edit', $categoria->id) }}" class="btn btn-sm btn-warning"><i class="fa fa-fw fa-pen"></i></a>
								<form action="{{ route('admin.categories.destroy', $categoria->id) }}" method="post" style="display: inline-block;">
									@csrf
									<!-- @method('DELETE') -->
									<button type="submit" class="btn btn-sm btn-danger btn-remove-item" data-name="{{$categoria->name}}"><i class="fa fa-fw fa-times"></i></button>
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

