<?php

namespace App\Http\Controllers;

use App\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class CategoriesController extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index()
	{
		$categories = Category::all();

		return view('admin.categories.list', ['categories' => $categories]);
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function create()
	{
		return view('admin.categories.create');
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
			'categoria' =>  'required'
		]);
		$categoria = new Category();
		$categoria->name = $request->categoria;
		$categoria->icon = $request->icono;
		$categoria->description = $request->descripcion;
		$categoria->save();

		return redirect()->route('admin.categories.list')->with('success', 'El registro se guardó correctamente.');
	}

	public function storeIcon(Request $request)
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
	    $dir = 'uploads/icons/';
	    $filename = uniqid() . '_' . time() . '.' . $extension;
	    $request->file('file')->move($dir, $filename);
	    return $filename;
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
		$categoria = Category::findOrfail($id);
		return view('admin.categories.edit', compact('categoria'));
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
			'categoria' =>  'required'
		]);
		$categoria = Category::findOrfail($id);
		// echo '<pre>';
		// var_dump($request->descripcion);exit;
		$categoria->name = $request->categoria;
		$categoria->icon = $request->icono;
		$categoria->description = $request->descripcion;
		// $categoria->update($request->all());
		$categoria->update();

		return redirect()->route('admin.categories.list')->with('success', 'El registro se actualizó correctamente.');
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function destroy($id)
	{
		$category = Category::findOrFail($id);
		$category->delete();

		return redirect()->route('admin.categories.list')->with('success', 'El registro se borró correctamente.');
	}
}
