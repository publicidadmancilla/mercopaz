
@extends('layouts.main')

@section('Titulo', $app_setting->name_app)

@section('descripcion_negocio',$app_setting->description)

@section('content')
<style>
	.carousel-item {
		-webkit-background-size: cover;
		-moz-background-size: cover;
		-o-background-size: cover;
        background-position: center center;
		background:#ccc;
		background: no-repeat;
        position: relative;
	}
    
	#carousel-item{
		background-size: cover;
	}

    .s-size-slider {
        width: 100%;
        height: 50vh;
    }   
    
@media only screen and (min-width:320px) and (max-width:768px) {
    .s-size-slider {
        height: 25vh;
    }
}
    
	.text-2-lines {
	   overflow: hidden;
	   text-overflow: ellipsis;
	   display: -webkit-box;
	   -webkit-line-clamp: 2; /* number of lines to show */
	   -webkit-box-orient: vertical;
	}

	.text-3-lines {
	   overflow: hidden;
	   text-overflow: ellipsis;
	   display: -webkit-box;
	   -webkit-line-clamp: 3; /* number of lines to show */
	   -webkit-box-orient: vertical;
	}

	.display-4 {
		background-size:contain;	
	}

	.lead {
		-webkit-background-size: cover;
		-moz-background-size: cover;
		-o-background-size: cover;
		background-size: cover;
	}

</style>
<br/><br/><br/>
<div class="hero-wrap-- img" style="">
	<div class="overlay"></div>
	<div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
		<ol class="carousel-indicators">
			@foreach ($banners as $k => $banner)
				<li data-target="#carouselExampleIndicators" data-slide-to="{{$k}}" class="{{($k==0)?'active':''}}"></li>
			@endforeach
		</ol>
		<div class="carousel-inner" role="listbox">
			
			@foreach ($banners as $k => $banner)
			    <div id="carousel-item" class="carousel-item {{($k == 0) ? 'active' : ''}}" > 
					@if (!empty($banner->website_url))
					<a href="{{ $banner->website_url }}">
                      <img class="d-block w-100" src="{{asset('uploads/slides/' . $banner->image)}}" alt="{{$banner->description}}" class="s-size-slider">
					</a>
					@else
					  <img class="d-block w-100" src="{{asset('uploads/slides/' . $banner->image)}}" alt="{{$banner->description}}" class="s-size-slider">
					@endif
				</div>
			@endforeach
		</div>
		<a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
			<span class="carousel-control-prev-icon" aria-hidden="true"  style="background-color: black; padding:2px; margin:1px;"></span>
			<span class="sr-only">Previous</span>
		</a>
		<a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next" >
			<span class="carousel-control-next-icon" aria-hidden="true" style="background-color: black; padding:2px; margin:1px;"></span>
			<span class="sr-only">Next</span>
		</a>
	</div>
</div>

<section class="ftco-section" style="padding: 0; background: #e9ecef;">
	<div class="container">
		<div class="row justify-content-center pb-4 pt-4">
			<div class="col-md-7 text-center heading-section ftco-animate">
				<!-- <span class="subheading">Testimonios</span> -->
				<h2 class="mb-4">@yield('Titulo')</h2>
				<p>@yield('descripcion_negocio')</p>
			</div>
		</div>
	</div>
</section>

<section class="ftco-section" style="padding: 0; background: #e9ecef; padding-bottom: 50px;">
	<div class="container">
		<div class="row justify-content-center pb-4">
			<div class="col-10">
				@if ( count($main_advertisements) > 0 )
				<div id="carousel2_indicator" class="carousel slide carousel-fade" data-ride="carousel">
					<div class="carousel-inner">
						@foreach ($main_advertisements as $k => $madvertisement)
							<div class="carousel-item {{($k==0)?'active':''}}" style="height: 350px;">
								<img class="d-block w-100" src="{{ asset('uploads/advertisements/' . $madvertisement->image) }}" alt="First slide">
								<article class="carousel-caption d-none d-md-block">
									<h5>{{ $madvertisement->title }}</h5>
									<p>{{ $madvertisement->description }}</p>
								</article>
							</div>
						@endforeach
					</div>
					<a class="carousel-control-prev" href="#carousel2_indicator" role="button" data-slide="prev">
						<span class="carousel-control-prev-icon" aria-hidden="true"></span>
						<span class="sr-only">Previous</span>
					</a>
					<a class="carousel-control-next" href="#carousel2_indicator" role="button" data-slide="next">
						<span class="carousel-control-next-icon" aria-hidden="true"></span>
						<span class="sr-only">Next</span>
					</a>
				</div>
				@endif
			</div>
		</div> 
	</div>
</section>

<section class="ftco-section services-section" style="padding: 0;" id="busca-encuentra">
	<div class="container">
		<div class="row d-md-flex no-gutters slider-text align-items-center justify-content-center">
			<div class="col-md-10 d-flex align-items-center ftco-animate">
				<div class="text text-center pt-5 ">
						<div class="ftco-counter ftco-no-pt ftco-no-pb">
							<div class="row">
								<div class="col-md-4 d-flex justify-content-center counter-wrap ftco-animate">
									<div class="block-18">
										<div class="text d-flex">
											<div class="icon mr-2">
												<span class="flaticon-worldwide"></span>
											</div>
											<div class="desc text-left">
												<strong class="number" data-number="{{ count($cities) }}">0</strong>
												<span>Ciudades</span>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-4 d-flex justify-content-center counter-wrap ftco-animate">
									<div class="block-18 text-center">
										<div class="text d-flex">
											<div class="icon mr-2">
												<span class="flaticon-visitor"></span>
											</div>
											<div class="desc text-left">
												<strong class="number" data-number="{{ count($businesses) }}">0</strong>
												<span>Negocios</span>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-4 d-flex justify-content-center counter-wrap ftco-animate">
									<div class="block-18 text-center">
										<div class="text d-flex">
											<div class="icon mr-2">
												<span class="flaticon-resume"></span>
											</div>
											<div class="desc text-left">
												<strong class="number" data-number="{{ count($categories) }}">0</strong>
												<span>Categorias</span>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="ftco-search my-md-5">
							<div class="row">
								<div class="col-md-12 nav-link-wrap">
									<div class="nav nav-pills text-center" id="v-pills-tab" role="tablist" aria-orientation="vertical">
										<a class="nav-link active mr-md-1" id="v-pills-1-tab" data-toggle="pill" href="#v-pills-1" role="tab" aria-controls="v-pills-1" aria-selected="true">Encuentra Productos, negocios y mas</a>
									</div>
								</div>
								<div class="col-md-12 tab-wrap">

									<div class="tab-content p-4" id="v-pills-tabContent">

										<div class="tab-pane fade show active" id="v-pills-1" role="tabpanel" aria-labelledby="v-pills-nextgen-tab">
											<form action="{{ route('page.buscar') }}" method="get" class="search-job">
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
				</div>
			</div>
		</div>
	</section>

	<section class="ftco-section" style="background: #e9ecef;">
		<div class="container">
			<div class="row justify-content-center mb-5 d-flex">
				<div class="col-md-7 heading-section text-center ftco-animate">
					<span class="subheading">Categorias</span>
					<h2 class="mb-10">Mas Solicitadas</h2>
				</div>
			</div>
			<div class="row ftco-animate">
				<div class="col-md-12">
					<div class="category-wrap d-flex mt-1">
						<div class="row no-gutters">
							@if ( count($categories) > 0 )
							@foreach ( $categories as $index => $category )
							<div class="col-md-2">
								<a href="{{route('page.buscar', 'c='.$category->id)}}">
								<div class="top-category text-center <?= ( $index == 0 ) ? 'no-border-left' : '' ?>">
									<h3>{{$category->name}}</h3>
									<img src="{{ asset('uploads/icons/' . $category->icon ) }}" alt="">
									<p><span class="number">{{$category->nro_businesses}}</span> <span>Negocios</span></p>
								</div>
								</a>
							</div>	
							@endforeach
							@endif
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="ftco-section" id="negocios-registrados" style="background: #fdf59a;">
		<div class="container">
			<div class="row justify-content-center mb-5">
				<div class="col-md-7 heading-section text-center ftco-animate">
					<span class="subheading">Ultimos</span>
					<h2 class="mb-0">Negocios Registrados</h2>
				</div>
			</div>
			<div class="row">
				@if ( count($last_businesses) > 0 )
				@foreach ( $last_businesses as $business )
				<div class="col-sm-6 ftco-animate">
					<div class="job-post-item p-2 d-block d-lg-flex align-items-center">
						<img src="{{ asset('uploads/logos/' . $business->logo_image) }}" class="img-fluid img-thumbnail mr-4" style="display: inline-block; max-width: 130px;" alt="">
						<div class="one-third mb-4 mb-md-0" style="width: 100%">
							<div class="job-post-item-header align-items-center">
								<span class="subadge">{{$business->category_name}}</span>
								<h4 class="mr-2 text-black">{{$business->name}}</h4>
								<!-- <p class="mb-2 text-2-lines">{!!$business->description!!}</p> -->
								<a href="{{route('page.organization', $business->id)}}" class=" py-2">Más Información</a>
							</div>
						</div>
					</div>
				</div>
				@endforeach
				@endif
			</div>
		</div>
	</section>

	<!--
		
	<section class="ftco-section testimony-section" style="background: rgba(0, 123, 255, 0.25);">
		<div class="container">
			<div class="row justify-content-center mb-4">
				<div class="col-md-7 text-center heading-section ftco-animate">
					<span class="subheading">Testimonios</span>
					<h2 class="mb-4">Personas que usan la Plataforma</h2>
				</div>
			</div>
			<div class="row ftco-animate">
				<div class="col-md-12">
					
					<div class="carousel-testimony owl-carousel ftco-owl">
						@if ( count($testimonials) > 0 )
						@foreach ($testimonials as $testimony)
							<div class="item">
								<div class="testimony-wrap py-4">
									<div class="text">
										<p class="mb-4">{{$testimony->testimony}}</p>
										<div class="d-flex align-items-center">
											<img src="{{asset('uploads/user_testimonies/' . $testimony->image)}}" class="user-img" style="max-width: 64px;" alt="">
											
											<div class="pl-3">
												<p class="name">{{$testimony->name}}</p>
												<span class="position">{{$testimony->position}}</span>
											</div>
										</div>
									</div>
								</div>
							</div>
						@endforeach
						@endif
						<div class="item">
							<div class="testimony-wrap py-4">
								<div class="text">
									<p class="mb-4">Mediante la plataforma pude contactar con la empresa en la cual ya voy trabajando 2 años, te invito a que uses la plataforma para hacer lo mismo.</p>
									<div class="d-flex align-items-center">
										<div class="user-img" style="background-image: url(uploads/customers/cliente1.jpg)"></div>
										<div class="pl-3">
											<p class="name">Carmen Salgado</p>
											<span class="position">Marketing Manager</span>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="item">
							<div class="testimony-wrap py-4">
								<div class="text">
									<p class="mb-4">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
									<div class="d-flex align-items-center">
										<div class="user-img" style="background-image: url(uploads/customers/cliente2.jpg)"></div>
										<div class="pl-3">
											<p class="name">Godofredo Nina</p>
											<span class="position">Nina Construcciones</span>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="item">
							<div class="testimony-wrap py-4">
								<div class="text">
									<p class="mb-4">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
									<div class="d-flex align-items-center">
										<div class="user-img" style="background-image: url(uploads/customers/cliente3.jpg)"></div>
										<div class="pl-3">
											<p class="name">Nohelia Herrera</p>
											<span class="position">Product Manager</span>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="item">
							<div class="testimony-wrap py-4">
								<div class="text">
									<p class="mb-4">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
									<div class="d-flex align-items-center">
										<div class="user-img" style="background-image: url(images/person_1.jpg)"></div>
										<div class="pl-3">
											<p class="name">Roger Scott</p>
											<span class="position">Marketing Manager</span>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="item">
							<div class="testimony-wrap py-4">
								<div class="text">
									<p class="mb-4">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
									<div class="d-flex align-items-center">
										<div class="user-img" style="background-image: url(images/person_2.jpg)"></div>
										<div class="pl-3">
											<p class="name">Roger Scott</p>
											<span class="position">Marketing Manager</span>
										</div>
									</div>
								</div>
							</div>
						</div> 
					</div> 
				</div>
			</div>
		</div>
	</section>	

	-->

<section class="ftco-section bg-light" id="ultimos-avisos" style="background: #e9ecef !important">
	<div class="container">
		<div class="row justify-content-center mb-5 pb-3">
			<div class="col-md-7 heading-section text-center ftco-animate">
				<span class="subheading">Publicaciones</span>
				<h2>Ultimos Avisos</h2>
			</div>
		</div>
		@if ( count($last_advertisements) > 0 )
		<div class="row d-flex">
			@foreach ($last_advertisements as $advertisement)
			<div class="col-md-3 d-flex ftco-animate text-center">
				<div class="blog-entry align-self-stretch" style="width: 100%">
			<a href="#" class="item-aviso">
					<img href="javascript:void(0)" class="block-20 modal-advertisement img-fluid _imagen-aviso" src="{{ asset('uploads/advertisements/' . $advertisement->image) }}">
					
					<div class="text mt-3">						
						<h3 class="_titulo-aviso"> {{ $advertisement->title }} </h3>
						<p class="heading text-3-lines _descripcion-aviso">{{ $advertisement->description }}</p>
					</div>
			</a>
				</div>
			</div>
			@endforeach
		</div>
		@endif
	</div>
</section>



<!-- Modal registro -->
<div class="modal fade" id="modal-suscripcion" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<h5 class="modal-title text-center">Registra tu negocio</h5>
				<form action="{{ route('page.register') }}" method="post">
					@csrf
					<div class="row">
						<div class="col">
							<div class="form-group">
								<label for="">Negocio <strong class="text-danger">*</strong></label>
								<input type="text" name="negocio" class="form-control form-control-sm" required>
							</div>
							<div class="form-group">
								<label for="">Categoría <strong class="text-danger">*</strong></label>
								<select name="categoria" id="" class="form-control form-control-sm" required>
									<option value="">-- Seleccionar --</option>
									@if ( count($categories) > 0 ) 
										@foreach ( $categories as $category )
										<option value="{{$category->id}}">{{$category->name}}</option>
										@endforeach
									@endif
								</select>
							</div>
							<div class="form-group">
								<label for="">Ciudad <strong class="text-danger">*</strong></label>
								<select name="ciudad" id="" class="form-control form-control-sm" required>
									<option value="">-- Seleccionar --</option>
									@if ( count($cities) > 0 ) 
										@foreach ( $cities as $city )
										<option value="{{$city->id}}">{{$city->name}}</option>
										@endforeach
									@endif
								</select>
							</div>
							<div class="form-group">
								<label for="">Correo Electrónico <strong class="text-danger">*</strong></label>
								<input type="email" name="correo" id="" class="form-control form-control-sm" required>
							</div>
							<div class="form-group">
								<div class="row">
									<div class="col-sm-3">
										<button type="button" data-dismiss="modal" class="btn btn-secondary btn-block">Cancelar</button>
									</div>
									<div class="col-sm-9">
										<button type="submit" class="btn btn-primary btn-block">Registrarse</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

{{-- modal para avisos funcion JS en layouts/main.blade.php --}}
<div class="modal fade" id="modal-aviso" tabindex="-1" role="dialog" aria-labelledby="ModalLabelAviso" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<h4 class="modal-title text-center" id="titulo-aviso"></h4>
				<img src="" alt="" class="mx-auto d-block img-fluid" id="imagen-aviso">
				<p class="descripcion-aviso" id="descripcion-aviso"></p>
				<button type="button" data-dismiss="modal" class="btn btn-dark btn-block">Cerrar</button>
			</div>
		</div>
	</div>
</div>

@stop       
