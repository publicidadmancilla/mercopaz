<?php

namespace App\Http\Controllers;

use App\City;
use Illuminate\Http\Request;

class CitiesController extends Controller
{
    protected $departamentos;
    public function __construct()
    {
        $this->departamentos = [ 1 => 'Beni', 2 => 'Chuquisaca', 3 => 'Cochabamba', 4 => 'La Paz', 5 => 'Oruro', 6 => 'Pando', 7 => 'Potosí', 8 => 'Santa Cruz', 9 => 'Tarija'];
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $ciudades = City::all();
        return view('admin.cities.list', ['ciudades' => $ciudades, 'departamentos' => $this->departamentos]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.cities.create', ['departamentos' => $this->departamentos]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'ciudad' =>  'required'
        ]);
        $ciudad = new City();
        $ciudad->name = $request->ciudad;
        $ciudad->state = $request->departamento;
        $ciudad->save();

        return redirect()->route('admin.cities.list')->with('success', 'El registro se guardó correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $ciudad = City::findOrfail($id);
        return view('admin.cities.edit', ['ciudad' => $ciudad, 'departamentos' => $this->departamentos]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'ciudad' =>  'required'
        ]);
        $ciudad = City::findOrfail($id);
        // echo '<pre>';
        // var_dump($request->descripcion);exit;
        $ciudad->name = $request->ciudad;
        $ciudad->state = $request->departamento;
        // $categoria->update($request->all());
        $ciudad->update();

        return redirect()->route('admin.cities.list')->with('success', 'El registro se actualizó correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $city = City::findOrFail($id);
        $city->delete();

        return redirect()->route('admin.cities.list')->with('success', 'El registro se borró correctamente.');
    }
}
