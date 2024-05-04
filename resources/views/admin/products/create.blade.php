@extends('admin.layout')



@section('content')



<style>



</style>



<div class="container-fluid">



	<!-- Page Heading -->

	<h1 class="h3 mb-4 text-gray-800">Productos</h1>



	<div class="card shadow mb-4">

		<div class="card-header py-3">

			<h6 class="m-0 font-weight-bold text-primary">

				Nuevo Producto

				<a href="{{route('admin.products.showBusiness', $business->id )}}" class="btn btn-warning float-right"><i class="fa fa-list"></i> Listar Productos</a>

			</h6>

		</div>

		<div class="card-body">

			<!-- <div class="row"> -->

				<form action="{{ route('admin.products.store') }}" method="post" class="with-files" data-csrf-token="{{ csrf_token() }}" data-storage-imagen="{{ route('admin.products.storeImagen') }}" >

					<div class="row">

						<div class="col-sm-6">

							@csrf

							<div class="form-group">

								<input type="hidden" name="business_id" value="{{$business->id}}">

								<label for="name">Producto: <strong class="text-danger">*</strong></label>
								<input type="text" name="name" id="name" class="form-control" required>

							</div>

							<div class="form-group">

								<label for="descripcion">Descripción</label>

								<input type="text" name="descripcion" id="descripcion" class="form-control">

							</div>

							<div class="form-group">

								<label for="img_logo">Logo</label><br>

								<img src="" id="img-preview-logo" class="img-thumbnail" style="max-width: 300px;">

								<input type="file" name="img_logo" id="img_logo" class="file-icon" accept="image/*" style="visibility: hidden; position: absolute;">

								<input type="hidden" name="imagen" value="">

								<div class="input-group my-3">

									<input type="text" class="form-control" disabled placeholder="Subir Logo" id="file-name-logo">

									<div class="input-group-append">

										<button type="button" class="browse-icon btn btn-primary">Buscar...</button>

									</div>

								</div>

							</div>

						</div>

						<div class="col-sm-6">

							<div class="form-group">

								<label for="precio">Precio Bs.</label>

								<input type="text" name="precio" id="precio" class="form-control"> 

							</div>	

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

<script>

</script>



@endsection



