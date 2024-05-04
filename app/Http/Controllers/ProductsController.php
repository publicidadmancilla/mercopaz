<?php

namespace App\Http\Controllers;

use App\Product;
use App\Business;
use App\City;
use App\Category;
use App\Testimony;
use App\AppSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class ProductsController extends Controller
{
        /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function showBusiness($businessId)
    {
        $products = Product::where('business_id', $businessId)->get();
        $business = Business::findOrFail($businessId);

        return view('admin.products.list', ['products' => $products, 'business' => $business]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($businessId)
    {
        $business = Business::where('id', $businessId)->find();
        $cities = City::all();
		$categories = Category::all();
		return view('admin.products.create', ['business' => $business, 'cities' => $cities, 'categories' => $categories]);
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
			'producto' =>  'required'
		]);
		$product = new Product();
        $product->business_id = $request->business_id ;  
		$product->name = $request->producto;      
		$product->description = $request->descripcion;
        $product->image = $request->imagen;
        $product->new_price = $request->precio;
		$product->save();

		return redirect()->route('admin.products.showBusiness', $request->business_id)->with('success', 'El registro se guardó correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($business_id, $id )
    {
        $organization = DB::table('businesses')
                ->select('businesses.id', 'businesses.name', 'businesses.description', 'businesses.logo_image', 'businesses.background_image', 'businesses.qr_pago_image', 'categories.name AS categoria', 'businesses.address','businesses.city_id', 'businesses.telephones', 'businesses.telefono_whatsapp', 'businesses.email', 'businesses.website_url', 'businesses.youtube_id', 'businesses.address','businesses.facebook_url', 'businesses.twitter_url', 'businesses.instagram_url', 'businesses.youtube_url','businesses.tiktok_url', 'businesses.linkedin_url', 'businesses.threads_url')
                ->join('categories', 'businesses.category_id', '=', 'categories.id')
                ->where('businesses.id', '=', $business_id)
                ->first();
        $product = DB::table('products')
            ->select('products.id', 'products.name', 'products.description', 'products.image', 'products.new_price', 'products.old_price')
            ->where('products.id', '=', $id)
            ->first();
        $products_count = DB::table('products')
            ->where('products.business_id', '=', $business_id)
            ->count();					

        $categories = DB::table('categories')->limit(6)->get();
        $cities = DB::table('cities')->limit(6)->get();	
        $app_setting = AppSetting::first();

        return view('products_detail', [
        'business' 				=> $organization,
        'product' 				=> $product,
        'products_count' 		=> $products_count,
        'categorias' 			=> $categories,
        'ciudades' 				=> $cities,
        'app_setting' 			=> $app_setting
        ]);
    }

        /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function list($business_id)
    {
        $organization = DB::table('businesses')
                ->select('businesses.id', 'businesses.name', 'businesses.description', 'businesses.logo_image', 'businesses.background_image', 'categories.name AS categoria', 'businesses.address','businesses.city_id', 'businesses.telephones', 'businesses.telefono_whatsapp', 'businesses.email', 'businesses.website_url', 'businesses.youtube_id', 'businesses.address','businesses.facebook_url', 'businesses.twitter_url', 'businesses.instagram_url', 'businesses.youtube_url','businesses.tiktok_url', 'businesses.linkedin_url', 'businesses.threads_url')
                ->join('categories', 'businesses.category_id', '=', 'categories.id')
                ->where('businesses.id', '=', $business_id)
                ->first();
        $products = DB::table('products')
            ->select('products.id', 'products.name', 'products.description', 'products.image')
            ->where('products.business_id', '=', $business_id)
            ->get();
        $products_count = DB::table('products')
            ->where('products.business_id', '=', $business_id)
            ->count();					

        $categories = DB::table('categories')->limit(6)->get();
        $cities = DB::table('cities')->limit(6)->get();	
        $app_setting = AppSetting::first();

        return view('products_list', [
        'business' 				=> $organization,
        'products' 				=> $products,
        'products_count' 		=> $products_count,
        'categorias' 			=> $categories,
        'ciudades' 				=> $cities,
        'app_setting' 			=> $app_setting
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
