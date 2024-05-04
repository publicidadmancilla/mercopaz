
@extends('layouts.sub_main')

@section('Titulo', $app_setting->name_app)

@section('descripcion_negocio',$app_setting->description)

@section('content')
<style>
	.text-3-lines {
	   overflow: hidden;
	   text-overflow: ellipsis;
	   display: -webkit-box;
	   -webkit-line-clamp: 3; /* number of lines to show */
	   -webkit-box-orient: vertical;
	}
</style>

<div class="hero-wrap hero-wrap-2" style="" data-stellar-background-ratio="0.5">
	<div class="overlay"></div>
	<div class="container">
		<div class="row no-gutters slider-text align-items-end justify-content-start">
			<div class="col-md-12 ftco-animate text-center mb-0" style="margin-bottom: -300px;">
				<p class="breadcrumbs mb-0"><span class="mr-3">Encuentra Productos, negocios y mas</span></p>
				<h1 class="mb-3 bread">Busqueda</h1>
			</div>
			<div class="col-md-12 tab-wrap">

				<div class="tab-content p-4" id="v-pills-tabContent">

					<div class="tab-pane fade show active" id="v-pills-1" role="tabpanel" aria-labelledby="v-pills-nextgen-tab">
						<form action="{{route('page.buscar')}}" method="get" class="search-job">
							<div class="row no-gutters">
								<div class="col-md mr-md-2">
									<div class="form-group">
										<div class="form-field">
											<input type="text" name="b" class="form-control" placeholder="Ej. marketing digital">
										</div>
									</div>
								</div>
								<div class="col-md mr-md-2">
									<div class="form-group">
										<div class="form-field">
											<div class="select-wrap">
												<div class="icon"><span class="ion-ios-arrow-down"></span></div>
												<select name="cat" id="categoria" class="form-control">
													@if ( count($categories) > 0 ) 
													@foreach ( $categories as $category )
													<option value="{{$category->id}}">{{$category->name}}</option>
													@endforeach
													@endif
												</select>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md mr-md-2">
									<div class="form-group">
										<div class="form-field">
											<div class="select-wrap">
												<div class="icon"><span class="ion-ios-arrow-down"></span></div>
												<select name="ciu" id="ciudad" class="form-control">
													@if ( count($cities) > 0 ) 
													@foreach ( $cities as $city )
													<option value="{{$city->id}}">{{$city->name}}</option>
													@endforeach
													@endif
												</select>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md">
									<div class="form-group">
										<div class="form-field">
											<button type="submit" class="form-control btn btn-primary">Buscar</button>
										</div>
									</div>
								</div>
							</div>
						</form>
					</div>									
				</div>
			</div>
		</div>
	</div>
</div>

<section class="ftco-section" id="ultimos-avisos" style="background: #e9ecef;">
	<div class="container">
		<div class="row justify-content-center mb-5 pb-3">
			<div class="col-md-7 heading-section text-center ftco-animate">
				@if ( isset($buscados) ) 
					<h2>Resultados: {{count($buscados)}}</h2>
				@else
					<h5>No se encontraron coincidencias...</h5>
				@endif
			</div>
		</div>
		@if ( isset($buscados) ) 
		<div class="row d-flex">
			@foreach ( $buscados as $business )
			<div class="col-sm-6 ftco-animate">
				<div class="job-post-item p-2 d-block d-lg-flex align-items-center">
					@if (!empty($business->logo_image))
					<img src="{{ asset('uploads/logos/' . $business->logo_image) }}" class="img-fluid img-thumbnail mr-4" style="display: inline-block; max-width: 130px;" alt="">
					@endif
					<div class="one-third mb-4 mb-md-0" style="width: 100%">
						<div class="job-post-item-header align-items-center">
							@if (!empty($business->category_name))
							<span class="subadge">{{$business->category_name}}</span>
							@endif
							<h4 class="mr-2 text-black">{{$business->name}}</h4>
							<p class="mb-2 text-3-lines">{!! $business->description !!}</p>
							<a href="{{route('page.organization', $business->id)}}" class=" py-2">Más Información</a>
						</div>
					</div>
				</div>
			</div>
			@endforeach
		</div>
		@endif
	</div>
</section>

@stop       
