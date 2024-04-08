@extends('admin.layout')

@section('content')

<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-4 text-gray-800">Negocios</h1>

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
				Lista de Negocios
				<a href="{{route('admin.business.create')}}" class="btn btn-primary float-right"><i class="fa fa-plus"></i> Nuevo Negocio</a>
			</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-bordered table-list" id="dataTable" width="100%" cellspacing="0">
					<thead>
						<tr>
							<th>Código</th>
							<th>Negocio</th>
							<th>Descripción</th>
							<th>Estado</th>
							<th>Opciones</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($business as $bus) 
						<tr>
							<td>{{$bus->id}}</td>
							<td>{{$bus->name}}</td>
							<td>{{$bus->description}}</td>
							<td><span class="badge badge-{{(($bus->status == 1) ? 'success' : 'danger')}}">{{(($bus->status == 1)? 'Habilitado' : 'Deshabilitado')}}</span></td>
							<td>
								<a href="{{ route('admin.business.advertisements', $bus->id) }}" class="btn btn-sm btn-secondary" title="Avisos"><i class="fa fa-fw fa-ad"></i></a>
								<a href="{{ route('admin.business.products', $bus->id) }}" class="btn btn-sm btn-secondary" title="Productos"><i class="fa fa-fw fa-box-open"></i></a>
								<a href="{{ route('admin.business.branches', $bus->id) }}" class="btn btn-sm btn-info" title="Sucursales"><i class="fa fa-fw fa-map-marked"></i></a>
								<a href="{{ route('admin.business.edit', $bus->id) }}" class="btn btn-sm btn-warning" title="Editar"><i class="fa fa-fw fa-pen"></i></a>
								<form action="{{ route('admin.business.destroy', $bus->id) }}" method="post" style="display: inline-block;">
									@csrf
									<!-- @method('DELETE') -->
									<button type="submit" class="btn btn-sm btn-danger btn-remove-item" data-name="{{$bus->name}}" title="Eliminar"><i class="fa fa-fw fa-times"></i></button>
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

