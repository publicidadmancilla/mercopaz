<?php

namespace App\Http\Controllers;

use App\City;
use App\Branch;
use App\Product;
use App\Business;
use App\Category;
use App\Advertisement;
use App\AppSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class BusinessController extends Controller
{
	public function __construct()
	{
		// $this->middleware('auth');
	}
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index()
	{
		$business = Business::all();

		return view('admin.business.list', ['business' => $business]);
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function create()
	{
		$cities = City::all();
		$categories = Category::all();
		return view('admin.business.create', ['cities' => $cities, 'categories' => $categories]);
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
			'negocio' =>  'required'
		]);
		$business = new Business();
		$business->name = $request->negocio;
		$business->description = $request->descripcion;
		$business->latitude = $request->latitud;
		$business->longitude = $request->longitud;
		$business->logo_image = $request->logo;
		$business->background_image = $request->background;
		$business->qr_pago_image = $request->qr_pago;		
		$business->category_id = $request->categoria;
		$business->city_id = $request->ciudad;
		$business->email = $request->email;
		$business->telephones = $request->telephones;
		$business->telefono_whatsapp = $request->nro_telefono;
		$business->address = $request->direccion;
		$business->website_url = $request->website_url;
		$business->youtube_id = substr($request->video_incrustado,17);
		$business->youtube_url = $request->youtube_url;
		$business->facebook_url = $request->facebook;
		$business->twitter_url = $request->twitter;
		$business->instagram_url = $request->instagram; 
		$business->tiktok_url = $request->tiktok;
		$business->linkedin_url = $request->linkedin;
		$business->threads_url = $request->threads;
		$business->status = $request->estado;
		$business->save();

		return redirect()->route('admin.business.list')->with('success', 'El registro se guardó correctamente.');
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
			'negocio' =>  'required'
		]);

		$business = Business::findOrFail($id);

		$business->name = $request->negocio;
		$business->description = $request->descripcion;		
		$business->latitude = $request->latitud;
		$business->longitude = $request->longitud;
		$business->logo_image = $request->logo;
		$business->background_image = $request->background;
		$business->qr_pago_image = $request->qr_pago;
		$business->category_id = $request->categoria;
		$business->city_id = $request->ciudad;
		$business->email = $request->email;
		$business->telephones = $request->telephones;
		$business->telefono_whatsapp = $request->nro_telefono;
		$business->address = $request->direccion;
		$business->website_url = $request->website_url;
		$business->youtube_id = substr($request->video_incrustado,17,11);
		$business->youtube_url = $request->youtube;
		$business->facebook_url = $request->facebook;
		$business->twitter_url = $request->twitter;
		$business->instagram_url = $request->instagram;
		$business->tiktok_url = $request->tiktok;
		$business->linkedin_url = $request->linkedin;
		$business->threads_url = $request->threads;
		$business->status = $request->estado;

		$business->update();

		return redirect()->route('admin.business.list')->with('success', 'El registro se actualizó correctamente.');
	}


	public function registerStore(Request $request)
	{
		$this->validate($request, [
			'negocio' => 'required'
		]);

		$business = new Business();
		$business->name = $request->negocio;
		$business->category_id = $request->categoria;
		$business->city_id = $request->ciudad;
		$business->email = $request->correo;
		$business->status = 0;
		$business->save();
		// exit(0);

		return redirect()->back();
	}

	public function storeLogo(Request $request)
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
		$dir = 'uploads/logos/';
		$filename = uniqid() . '_' . time() . '.' . $extension;
		$request->file('file')->move($dir, $filename);
		return $filename;
	}

	public function storeBackgroundImage(Request $request)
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
		$dir = 'uploads/backgrounds/';
		$filename = uniqid() . '_' . time() . '.' . $extension;
		$request->file('file')->move($dir, $filename);
		return $filename;
	}

	public function storeQrPagoImage(Request $request)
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
		$dir = 'uploads/qr_pagos/';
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
		$business = Business::findOrfail($id);
		$cities = City::all();
		$categories = Category::all();
		return view('admin.business.edit', ['business' => $business, 'cities' => $cities, 'categories' => $categories]);
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function destroy($id)
	{
		$business = Business::findOrFail($id);
		$business->delete();

		return redirect()->route('admin.business.list')->with('success', 'El registro se borró correctamente.');
	}

	public function products($id)
	{
		$products = Product::where('business_id', $id)->get();
        $business = Business::findOrFail($id);

        return view('admin.business.products', ['products' => $products, 'business' => $business]);
	}

	public function deleteProduct($id)
	{
		$products = Product::where('id', $id)->get();
        $products->delete();

		try {
			// Encuentra el objeto por su ID
			$products = Product::findOrFail($id);
	
			// Elimina el objeto
			$products->delete();
	
			// Responde con un mensaje de éxito
			$messageDeleteProduct = 'El registro se borró correctamente.';
		} catch (\Exception $e) {
			// Maneja cualquier error que pueda ocurrir
			$messageDeleteProduct = 'El registro no se borró correctamente.';
		}

		return redirect()->route('admin.business.products')->with('success', $messageDeleteProduct);
	}

	public function storeProduct(Request $request)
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
		$dir = 'uploads/products/';
		$filename = uniqid() . '_' . time() . '.' . $extension;
		$request->file('file')->move($dir, $filename);
		return $filename;
	}

	public function storeProducts(Request $request)
	{
		Product::where('business_id', $request->input('business_id'))->delete();

		if ( $request->input('producto') && count($request->input('producto')) > 0 ) {
			
			for ( $i = 0; $i < count($request->input('producto')); $i++ ) {

				$producto = new Product();

				$producto->name = $request->input('producto')[$i];
				$producto->description = $request->input('descripcion')[$i];
				$producto->image = $request->input('imagen')[$i];
				$producto->business_id = $request->input('business_id')[$i];
				$producto->new_price = $request->input('precio')[$i];
	
				$producto->save();
				
			}
		}

		return redirect()->route('admin.business.list')->with('success', 'Los registros se guardaron correctamente.');
	}

	public function branches($id)
	{
        $cities = City::all();
		$business = Business::findOrFail($id);
        $branches = DB::table('branches')
        				->select('cities.name as city_name', 'branches.*')
        				->join('cities', 'branches.city_id', '=', 'cities.id')
        				->where('branches.business_id', $id)
        				->get();

        return view('admin.business.branches', ['branches' => $branches, 'business' => $business, 'cities' => $cities]);
	}

	public function storeBranches(Request $request)
	{
		Branch::where('business_id', $request->input('business_id'))->delete();

		if ( $request->input('latitud') && count($request->input('latitud')) > 0 ) {
			

			for ( $i = 0; $i < count($request->input('latitud')); $i++ ) {
				$branch = new Branch();

				$branch->name = $request->input('sucursal')[$i];
				$branch->address = $request->input('direccion')[$i];
				$branch->description = $request->input('descripcion')[$i];
				$branch->latitude = $request->input('latitud')[$i];
				$branch->longitude = $request->input('longitud')[$i];
				$branch->city_id = $request->input('ciudad')[$i];
				$branch->business_id = $request->input('business_id');

				$branch->save();
			}
		}

		return redirect()->route('admin.business.list')->with('success', 'Los registros se guardaron correctamente.');
	}

	public function advertisements($id)
	{
		$advertisements = Advertisement::where('business_id', $id)->get();
        $business = Business::findOrFail($id);

        return view('admin.business.advertisements', ['advertisements' => $advertisements, 'business' => $business]);
	}

	public function storeAdvertisement(Request $request)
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
		$dir = 'uploads/advertisements/';
		$filename = uniqid() . '_' . time() . '.' . $extension;
		$request->file('file')->move($dir, $filename);
		return $filename;
	}

	public function storeAdvertisements(Request $request)
	{
		Advertisement::where('business_id', $request->input('business_id'))->delete();
		
		if ( $request->input('titulo') && count($request->input('titulo')) > 0 ) {
			

			for ( $i = 0; $i < count($request->input('titulo')); $i++ ) {
				$anuncio = new Advertisement();

				$anuncio->title = $request->input('titulo')[$i];
				$anuncio->description = $request->input('descripcion')[$i];
				$anuncio->image = $request->input('imagen')[$i];
				$anuncio->type = $request->input('tipo')[$i];
				$anuncio->status = $request->input('estado')[$i];
				$anuncio->business_id = $request->input('business_id');

				$anuncio->save();
			}
		}

		return redirect()->route('admin.business.list')->with('success', 'Los registros se guardaron correctamente.');
	}
}
