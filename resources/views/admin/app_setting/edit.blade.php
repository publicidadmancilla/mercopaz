@extends('admin.layout')

@section('content')

<style>

</style>

<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-4 text-gray-800">Portal</h1>

	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">
				Editar Datos Informativos
				<a href="{{route('admin.appSetting.list')}}" class="btn btn-warning float-right"><i class="fa fa-list"></i> Información del Portal</a>
			</h6>
		</div>
		<div class="card-body">
			<!-- <div class="row justify-content-center"> -->
				<form action="{{ route('admin.appSetting.update', $app_setting->id) }}" method="post" class="with-files" data-csrf-token="{{ csrf_token() }}" data-storage-logo="{{ route('admin.business.storeLogo') }}" >
					@csrf
					<div class="row">
						<div class="col-sm-6">
							<div class="form-group">
								<label for="nombre"> Nombre <strong class="text-danger">*</strong></label>
								<input type="text" name="nombre" id="nombre" class="form-control" value="{{$app_setting->name_app}}" required>
							</div>
							<div class="form-group">
								<label for="img_logo">Logo</label><br>
								<img src="{{ asset('uploads/logos/' . $app_setting->logo_image) }}" id="img-preview-logo" class="img-thumbnail" style="max-width: 300px;">
								<input type="file" name="img_logo" id="img_logo" class="file-icon" accept="image/*" style="visibility: hidden; position: absolute;">
								<input type="hidden" name="logo" value="{{$app_setting->logo_image}}">
								<div class="input-group my-3">
									<input type="text" class="form-control" disabled placeholder="Subir Logo" id="file-name-logo">
									<div class="input-group-append">
										<button type="button" class="browse-icon btn btn-primary">Buscar...</button>
									</div>
								</div>
							</div>
                            <div class="form-group">
								<label for="descripcion">Descripción</label>
								<textarea name="descripcion" id="descripcion" rows="3" class="form-control">{{$app_setting->description}}</textarea>
							</div>
							<div class="form-group">
								<label for="direccion">Dirección</label>
								<input type="text" name="direccion" id="direccion" class="form-control" value="{{$app_setting->address}}">
							</div>
							<div class="form-group">
								<label for="telephones">Teléfonos</label>
								<input type="text" name="telephones" id="telephones" class="form-control" value="{{$app_setting->telephones}}">
							</div>
							<div class="form-group">
								<label for="nro_telefono">Teléfono - Whatsapp</label>
								<input type="text" name="nro_telefono" id="nro_telefono" class="form-control" value="{{$app_setting->whatsapp}}">
							</div>
							<div class="form-group">
								<label for="email">Correo Electrónico</label>
								<input type="text" name="email" id="email" class="form-control" value="{{$app_setting->email}}">
							</div>
						</div>
						<div class="col-sm-6">
							<div class="form-group">
								<label for="facebook">Facebook</label>
								<input type="text" name="facebook" id="facebook" class="form-control" value="{{$app_setting->facebook_url}}">
							</div>
							<div class="form-group">
								<label for="instagram">Instagram</label>
								<input type="text" name="instagram" id="instagram" class="form-control" value="{{$app_setting->instagram_url}}">
							</div>
							<div class="form-group">
								<label for="twitter">Twitter</label>
								<input type="text" name="twitter" id="twitter" class="form-control" value="{{$app_setting->twitter_url}}">
							</div>
							<div class="form-group">
								<label for="youtube">Youtube</label>
								<input type="text" name="youtube" id="youtube" class="form-control" value="{{$app_setting->youtube_url}}">
							</div>
							<div class="form-group">
								<label for="tiktok">Tiktok</label>
								<input type="text" name="tiktok" id="tiktok" class="form-control" value="{{$app_setting->tiktok_url}}">
							</div>
							<div class="form-group">
								<label for="threads">Threads</label>
								<input type="text" name="threads" id="threads" class="form-control" value="{{$app_setting->threads_url}}">
							</div>
							<div class="form-group">
								<label for="linkedin">Linkedin</label>
								<input type="text" name="linkedin" id="linkedin" class="form-control" value="{{$app_setting->linkedin_url}}">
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

		</div>
	</div>

</div>

<script>

</script>

@endsection

