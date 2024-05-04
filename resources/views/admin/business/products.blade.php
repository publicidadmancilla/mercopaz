@extends('admin.layout')



@section('content')



<div class="container-fluid">



	<!-- Page Heading -->

	<h1 class="h3 mb-4 text-gray-800">Productos</h1>



	<div class="card shadow mb-4">

		<div class="card-header py-3">

			<h6 class="m-0 font-weight-bold text-primary">

				Productos de <strong>{{$business->name}}</strong>

				<a href="{{route('admin.business.list')}}" class="btn btn-warning float-right"><i class="fa fa-list"></i> Listar Negocios</a>

			</h6>

		</div>

		<div class="card-body">

			<!-- <div class="row"> -->

				<form action="{{ route('admin.business.storeProducts') }}" method="post" class="with-files" data-csrf-token="{{ csrf_token() }}" data-storage-product="{{ route('admin.business.storeProduct') }}" data-delete-product="{{ route('admin.business.deleteProduct') }}" data-view-product="{{ asset('uploads/products/') }}" >

					<input type="hidden" name="business_id" value="{{$business->id}}">

					<div class="row">

						<div class="col-sm-12">

							<h5><strong>Nuevo producto</strong></h5>	

							<hr>					

						</div>

					</div>

					<div class="row">

						<div class="col-sm-6">

							@csrf

							<div class="form-group">

								<input type="hidden" name="_contador_producto" value="NULL">
								<input type="hidden" name="_business_id" value="{{$business->id}}">
								<input type="hidden" name="_producto_id" value="NULL">
								<input type="hidden" name="_estado" value="activo">
								<input type="hidden" name="_registrado" value="no">

								<label for="producto">Producto </label>
								<input type="text" name="_producto" id="producto" class="form-control">

							</div>

							<div class="form-group">

								<label for="descripcion">Descripción</label>

								<textarea name="_descripcion" id="descripcion" rows="5" class="form-control"></textarea>

							</div>

						</div>

						<div class="col-sm-6">

							<div class="form-group">

								<label for="img_product">Imágen del Producto</label><br>

								<img src="" id="img-preview-product" class="img-fluid img-thumbnail" style="">

								<input type="file" name="img_product" id="img_product" class="file-product" accept="image/*" style="visibility: hidden; position: absolute;">

								<input type="hidden" name="_product" value="">

								<div class="input-group my-3">

									<input type="text" class="form-control" disabled placeholder="Subir Imágen del Producto" id="file-name-product">

									<div class="input-group-append">

										<button type="button" class="browse-product btn btn-primary">Buscar...</button>

									</div>

								</div>

							</div>

							<div class="form-group">

								<label for="precio">Precio Bs.</label>

								<input type="text" name="_precio" id="precio" class="form-control"> 

							</div>							

						</div>

						<div class="col-sm-12">

							<div class="form-group">

								<button type="button" class="btn btn-primary btn-agregar-producto float-right"><i class="fa fa-plus"></i> Agregar Producto</button>

							</div>

						</div>

					</div>

					<div class="row">

						<div class="col-sm-12">

							<h5><strong>Listado de Productos</strong></h5>

							<hr>

						</div>

						<div class="col-sm-12">
							<table class="table" id="table-products">
								<thead>
									<tr>
										<th>Nº</th>
										<th>Producto</th>
										<th>Imagen</th>
										<th>Descripción</th>
										<th>Precio Bs.</th>
										<th>Quitar</th>
									</tr>
								</thead>

								<tbody>

									@if ( count($products) > 0 )
										@php
											$contadorProduct = 0;
										@endphp

										@foreach ( $products as $product )

											<tr>

												<td>
													<input type="hidden" name="contadorProducto[]" value="{{$contadorProduct++}}"/> {{$contadorProduct}}
													<input type="hidden" name="business_id[]" value="{{$business->id}}"/>
													<input type="hidden" name="producto_id[]" value="{{$product->id}}"/> 
													<input type="hidden" name="estado[]" value="activo"/>
													<input type="hidden" name="registrado[]" value="si"/> 
												</td>

												<td>
													<input type="hidden" name="producto[]" value="{{$product->name}}"/> {{$product->name}}

												</td>

												<td>

													<input type="hidden" name="imagen[]" value="{{$product->image}}"/>

													<img src="{{ asset('uploads/products/' . $product->image) }}" style="max-width: 200px;" alt="" />

												</td>

												<td>

													<input type="hidden" name="descripcion[]" value="{{$product->description}}"/> {{$product->description}}

												</td>

												<td>

													<input type="hidden" name="precio[]" value="{{$product->new_price}}"/> {{$product->new_price}}

												</td>

												<td>

													<button type="button" class="btn btn-sm btn-danger btn-quitar-producto"><i class="fa fa-times"></i></button>

												</td>

											</tr>

										@endforeach

									@endif

								</tbody>

							</table>

						</div>

					</div>

					<div class="row">

						<div class="col-sm-12">

							<div class="form-group">

								<button type="submit" class="btn btn-success float-right"><i class="fa fa-save"></i> Guardar</button>

							</div>

						</div>

					</div>

				</form>

			<!-- </div> -->

		</div>

	</div>



</div>



@endsection



