@extends('admin.layout')

@section('content')

<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-4 text-gray-800">Productos</h1>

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
				Lista de Productos de <strong>{{$business->name}}</strong>
				<a href="{{route('admin.products.create')}}" class="btn btn-primary float-right"><i class="fa fa-plus"></i> Nuevo Producto</a>
			</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-bordered table-list" id="dataTable" width="100%" cellspacing="0">
					<thead>
						<tr>
							<th>Código</th>
							<th>Producto</th>
							<th>Descripción</th>
							<th>Opciones</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($products as $product) 
						<tr>
							<td>{{$product->id}}</td>
							<td>{{$product->name}}</td>
							<td>{{$product->description}}</td>
							<td>
								<a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-warning" title="Editar"><i class="fa fa-fw fa-pen"></i></a>
								<form action="{{ route('admin.products.destroy', $product->id) }}" method="post" style="display: inline-block;">
									@csrf
									<!-- @method('DELETE') -->
									<button type="submit" class="btn btn-sm btn-danger btn-remove-item" data-name="{{$product->name}}" title="Eliminar"><i class="fa fa-fw fa-times"></i></button>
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

