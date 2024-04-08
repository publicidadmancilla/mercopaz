<?php

namespace App\Http\Controllers;

use App\City;
use App\Category;
use App\Business;
use App\Testimony;
use App\AppSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
	public function index()
	{
		// $categories = Category::all();
		try {
			$categories = DB::table('categories')
									->select(DB::raw('COUNT(businesses.id) AS nro_businesses, categories.id, categories.name, categories.icon'))
									->leftJoin('businesses', 'categories.id', '=', 'businesses.category_id')
									->groupBy('categories.id')
									->get();
		} catch (\Throwable $th) {
			$categories = Category::all();
		}		

		$last_businesses = DB::table('businesses')
								->select('categories.name as category_name', 'businesses.*')
								->join('categories', 'businesses.category_id', '=', 'categories.id')
								->where('businesses.status', '=', 1)
								->orderByRaw('businesses.created_at DESC')
								->limit(6)
								->get();
		$last_advertisements = DB::table('advertisements')
									->where([['advertisements.type', '=', 1], ['advertisements.status', '=', 1]])
									->orderByRaw('advertisements.created_at DESC')
									->limit(8)
									->get();
		$main_advertisements = DB::table('advertisements')
									->where([['advertisements.type', '=', 2], ['advertisements.status', '=', 1]])
									->orderByRaw('advertisements.created_at DESC')
									->limit(8)
									->get();					

		try {
			$testimonials = DB::table('testimonies')
				->where('testimonies.status', '=', 1)
				->orderByRaw('testimonies.created_at DESC')
				->limit(6)
				->get();
		} catch (\Throwable $th) {
			$testimonials = [];
		}

		$banners = DB::table('banners')
					->select('id', 'title', 'description', 'image', 'website_url')
					->where('status', '=', 1)
					->get();

		$cities = City::all();
		$businesses = Business::all();
		$app_setting = AppSetting::first();

		$categories_footer = DB::table('categories')->limit(6)->get();
		$cities_footer = DB::table('cities')->limit(6)->get();

		return view('main_page', [
			'cities'            	=>      $cities, 
			'businesses'        	=>      $businesses, 
			'categories'        	=>      $categories, 
			'last_businesses'   	=>      $last_businesses,
			'last_advertisements'   =>      $last_advertisements,
			'main_advertisements'   =>      $main_advertisements,
			'categories6'			=>		$categories_footer,
			'cities6'				=>		$cities_footer,
			'banners'				=>		$banners,
			'testimonials'			=>		$testimonials,
			'app_setting'			=>		$app_setting
		]);
	}

	public function organization($id)
	{
		$organization = DB::table('businesses')
								->select('businesses.id', 'businesses.name', 'businesses.description', 'businesses.logo_image', 'businesses.background_image',  'businesses.latitude',  'businesses.longitude', 'categories.name AS categoria', 'businesses.address','businesses.city_id', 'businesses.telephones', 'businesses.telefono_whatsapp', 'businesses.email', 'businesses.website_url', 'businesses.youtube_id', 'businesses.address','businesses.facebook_url', 'businesses.twitter_url', 'businesses.instagram_url', 'businesses.youtube_url','businesses.tiktok_url', 'businesses.linkedin_url', 'businesses.threads_url')
								->join('categories', 'businesses.category_id', '=', 'categories.id')
								->where('businesses.id', '=', $id)
								->first();
		$organizacion_city_id = DB::table('businesses')
								->select('businesses.city_id')
								->where('businesses.id', '=', $id)
								->get();
		$branches = DB::table('branches')
							->select('branches.status', 'branches.branch', 'branches.name', 'branches.description', 'branches.address', 'branches.latitude', 'branches.longitude')
							->where('branches.business_id', '=', $id)
							->get();
		$products = DB::table('products')
							->select('products.id', 'products.name', 'products.description', 'products.image')
							->where('products.business_id', '=', $id)
							// ->join('businesses', 'businesses.id', '=', 'products.business_id')
							->limit(8)
							->get();
		$products_count = DB::table('products')
							->where('products.business_id', '=', $id)
							->count();					
		$advertisements = DB::table('advertisements')
								->select('advertisements.title', 'advertisements.image', 'advertisements.description')
								->join('businesses', 'businesses.id', '=', 'advertisements.business_id')
								->where('advertisements.business_id', '=', $id)
								->limit(8)
								->get();
		$advertisements_count = DB::table('advertisements')
								->where('advertisements.business_id', '=', $id)
								->count();

		$categories = DB::table('categories')->limit(6)->get();
		$cities = DB::table('cities')->limit(6)->get();	
		$app_setting = AppSetting::first();

		$city_id = 2;
		foreach ($organizacion_city_id as $city){
			$city_id = $city->city_id;
		}
		$organization_city_name = DB::table('cities')
								->select('cities.id', 'cities.name')
								->where('cities.id', '=', $city_id)
								->first();
		// dd($organization);

		return view('business_detail', [
			'business' 				=> $organization,
			'ciudad' 			 	=> $organization_city_name, 
			'branches' 				=> $branches,
			'products' 				=> $products,
			'products_count' 		=> $products_count,
			'categorias' 			=> $categories,
			'ciudades' 				=> $cities,
			'advertisements' 	    => $advertisements,
			'advertisements_count'  => $advertisements_count,
			'app_setting' 			=> $app_setting
		]);
	}

	public function busqueda(Request $request)
	{
		$categories = Category::all();
		$cities = City::all();
		$categories_footer = DB::table('categories')->limit(6)->get();
		$cities_footer = DB::table('cities')->limit(6)->get();
		$app_setting = AppSetting::first();

		if ( $request->get('b') && $request->get('cat') && $request->get('ciu') ) {
			$buscados = Business::where([
				["name", "LIKE", "%{$request->get('b')}%"], 
				["category_id", "=", $request->get('cat')], 
				["city_id", "=", $request->get('ciu')]
			])->paginate(10);
			return view('search', [
				'categories' => $categories, 
				'cities' => $cities,
				'categorias' => $categories_footer,
				'ciudades' => $cities_footer,
				'app_setting' => $app_setting
			])->with('buscados',  $buscados);
		}

		if ( $request->get('c') ) {
			$buscados = Business::where("category_id", "=", "{$request->get('c')}")->paginate(10);
			return view('search', [
				'categories' => $categories, 
				'cities' => $cities,
				'categorias' => $categories_footer,
				'ciudades' => $cities_footer,
				'app_setting' => $app_setting
			])->with('buscados',  $buscados);
		}



		return view('search', [
			'categories' => $categories, 
			'cities' => $cities,
			'categorias' => $categories_footer,
			'ciudades' => $cities_footer,
			'app_setting' => $app_setting
		]);
	}
}
