@extends('admin.layout')

@section('content')

<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-4 text-gray-800">Testimonios</h1>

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
				Lista de Testimonios
				<a href="{{route('admin.testimonials.create')}}" class="btn btn-primary float-right"><i class="fa fa-plus"></i> Nuevo Testimonio</a>
			</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-bordered table-list" id="dataTable" width="100%" cellspacing="0">
					<thead>
						<tr>
							<th>Código</th>
							<th>Nombre</th>
							<th>Cargo</th>
							<th>Testimonio</th>
							<th>Estado</th>
							<th>Opciones</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($testimonials as $testimony) 
						<tr>
							<td>{{$testimony->id}}</td>
							<td>{{$testimony->name}}</td>
							<td>{{$testimony->position}}</td>
							<td>{{$testimony->testimony}}</td>
							<td><span class="badge badge-{{(($testimony->status == 1) ? 'success' : 'danger')}}">{{(($testimony->status == 1)? 'Habilitado' : 'Deshabilitado')}}</span></td>
							<td>
								<a href="{{ route('admin.testimonials.edit', $testimony->id) }}" class="btn btn-sm btn-warning"><i class="fa fa-fw fa-pen"></i></a>
								<form action="{{ route('admin.testimonials.destroy', $testimony->id) }}" method="post" style="display: inline-block;">
									@csrf
									<!-- @method('DELETE') -->
									<button type="submit" class="btn btn-sm btn-danger btn-remove-item" data-name="{{$testimony->titulo}}"><i class="fa fa-fw fa-times"></i></button>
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

