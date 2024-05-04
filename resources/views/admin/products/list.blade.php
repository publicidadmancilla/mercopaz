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

				Listado de Productos de <strong>{{$business->name}}</strong>

				<a href="{{route('admin.products.create', $business->id )}}" class="btn btn-primary float-right"><i class="fa fa-plus"></i> Nuevo Producto</a>

			</h6>

		</div>

		<div class="card-body">

			<div class="table-responsive">

				<table class="table table-bordered table-list" id="dataTable" width="100%" cellspacing="0">

					<thead>
						<tr>
							<th>Nº</th>
							<th>Producto</th>
							<th>Imagen</th>
							<th>Descripción</th>
							<th>Precio Bs.</th>
							<th>Opciones</th>
						</tr>
					</thead>

					<tbody>

						@if ( count($products) > 0 )
							@php
								$contadorProduct = 1;
							@endphp

							@foreach ( $products as $product )

							<tr>
								<td>
									{{$contadorProduct++}}
								</td>

								<td>
									{{$product->name}}
								</td>

								<td>
									<img src="{{ asset('uploads/products/' . $product->image) }}" style="max-width: 150px;" alt="" />
								</td>

								<td>
									{{$product->description}}
								</td>

								<td>
									{{$product->new_price}}
								</td>

								<td>

									<a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-warning" title="Editar"><i class="fa fa-fw fa-pen"></i></a>

									<form action="{{ route('admin.products.destroy', $product->id) }}" method="post" style="display: inline-block;">

										@csrf
	
										<input type="hidden" name="id" value="{{$product->id}}"/> 

										<!-- @method('DELETE') -->
	
										<button type="submit" class="btn btn-sm btn-danger btn-remove-item" data-name="{{$product->name}}" title="Eliminar"><i class="fa fa-fw fa-times"></i></button>
	
									</form>

								</td>

							</tr>

							@endforeach

						@endif

					</tbody>

				</table>

			</div>

		</div>

	</div>

</div>



@endsection



