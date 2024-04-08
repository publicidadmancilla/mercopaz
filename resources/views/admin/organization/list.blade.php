@extends('admin.layout')

@section('content')

<div class="container-fluid">

  <!-- Page Heading -->
  <h1 class="h3 mb-4 text-gray-800">Categorias</h1>

  <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">
                Lista de Categorias
                <a href="{{route('admin.categories.create')}}" class="btn btn-primary float-right">Nueva Categoria</a>
              </h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Código</th>
                      <th>Categoría</th>
                      <th>Opciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($categories as $categoria) 
                      <tr>
                        <td>{{$categoria->id}}</td>
                        <td>{{$categoria->name}}</td>
                        <td>
                          <button class="btn btn-sm btn-warning"><i class="fa fa-fw fa-pen"></i></button>
                          <button class="btn btn-sm btn-danger"><i class="fa fa-fw fa-times"></i></button>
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

