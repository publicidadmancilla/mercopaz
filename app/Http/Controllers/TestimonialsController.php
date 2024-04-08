<?php

namespace App\Http\Controllers;

use App\Testimony;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class TestimonialsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $testimonials = Testimony::all();
        return view('admin.testimonials.list', ['testimonials' => $testimonials]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.testimonials.create');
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
            'testimonio'    =>      'required'
        ]);

        $testimony = new Testimony();

        $testimony->testimony = $request->testimonio;
        $testimony->name = $request->nombre;
        $testimony->position = $request->cargo;
        $testimony->image = $request->imagen_usuario;
        $testimony->status = $request->estado;

        $testimony->save();

        return redirect()->route('admin.testimonials.list')->with('success', 'El registro se guardó correctamente.');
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
        $testimony = Testimony::findOrFail($id);
        return view('admin.testimonials.edit', ['testimony' => $testimony]);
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
            'testimonio'    =>      'required'
        ]);

        $testimony = Testimony::findOrFail($id);

        $testimony->testimony = $request->testimonio;
        $testimony->name = $request->nombre;
        $testimony->position = $request->cargo;
        $testimony->image = $request->imagen_usuario;
        $testimony->status = $request->estado;

        $testimony->update();

        return redirect()->route('admin.testimonials.list')->with('success', 'El registro se actualizó correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $testimony = Testimony::findOrFail($id);
        $testimony->delete();

        return redirect()->route('admin.testimonials.list')->with('success', 'El registro se borró correctamente.');
    }

    public function storeUser(Request $request)
    {
        $validator = Validator::make($request->all(),
            [
                'file' => 'image',
            ],
            [
                'file.image' => 'El archivo debe ser una imágen (jpeg, png, bmp, gif, or svg)'
            ]);
        if ($validator->fails())
            return array(
                'fail' => true,
                'errors' => $validator->errors()
            );
        $extension = $request->file('file')->getClientOriginalExtension();
        $dir = 'uploads/user_testimonies/';
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $request->file('file')->move($dir, $filename);
        return $filename;
    }
}
