<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
// 	$organizations = App\Organization::all();
//     return view('welcome', compact('organizations'));
// });

Route::get('/', 'PageController@index')->name('index');

Route::get('/organization/{id}', 'PageController@organization')->name('page.organization');

Route::post('/business/register', 'BusinessController@registerStore')->name('page.register');

Route::get('/busqueda', 'PageController@busqueda')->name('page.buscar');

Route::get('/business/{business_id}/products/list', 'ProductsController@list')->name('products.list');
Route::get('/business/{business_id}/product/{id}/show/', 'ProductsController@show')->name('products.show');

// Auth::routes();

// Route::get('/home', 'HomeController@index')->name('home');

Auth::routes([
		'register'	=>	false,
		'verify'	=>	false,
		'reset'		=>	false,
	]);
Route::get('/admin', function(){
		return view('admin.dashboard');
	})->middleware('auth')->name('admin');

Route::group(['prefix' => 'admin', 'middleware' => 'auth'], function() {
	
	Route::get('/categories/list', 'CategoriesController@index')->name('admin.categories.list');
	Route::get('/categories/create', 'CategoriesController@create')->name('admin.categories.create');
	Route::post('/categories/store', 'CategoriesController@store')->name('admin.categories.store');
	Route::match(['get', 'post'], '/categories/store-icon', 'CategoriesController@storeIcon')->name('admin.categories.storeIcon');
	Route::get('/categories/{id}/edit', 'CategoriesController@edit')->name('admin.categories.edit');
	Route::post('/categories/{id}/update', 'CategoriesController@update')->name('admin.categories.update');
	Route::post('/categories/{id}/destroy', 'CategoriesController@destroy')->name('admin.categories.destroy');

	Route::get('/tags/list', 'TagsController@index')->name('admin.tags.list');
	Route::get('/tags/create', 'TagsController@create')->name('admin.tags.create');
	Route::post('/tags/store', 'TagsController@store')->name('admin.tags.store');
	Route::get('/tags/{id}/edit', 'TagsController@edit')->name('admin.tags.edit');
	Route::post('/tags/{id}/update', 'TagsController@update')->name('admin.tags.update');
	Route::post('/tags/{id}/destroy', 'TagsController@destroy')->name('admin.tags.destroy');

	Route::get('/cities/list', 'CitiesController@index')->name('admin.cities.list');
	Route::get('/cities/create', 'CitiesController@create')->name('admin.cities.create');
	Route::post('/cities/store', 'CitiesController@store')->name('admin.cities.store');
	Route::get('/cities/{id}/edit', 'CitiesController@edit')->name('admin.cities.edit');
	Route::post('/cities/{id}/update', 'CitiesController@update')->name('admin.cities.update');
	Route::post('/cities/{id}/destroy', 'CitiesController@destroy')->name('admin.cities.destroy');

	Route::get('/business/list', 'BusinessController@index')->name('admin.business.list');
	Route::get('/business/create', 'BusinessController@create')->name('admin.business.create');
	Route::post('/business/store', 'BusinessController@store')->name('admin.business.store');
	Route::match(['get', 'post'], '/business/store-logo', 'BusinessController@storeLogo')->name('admin.business.storeLogo');
	Route::match(['get', 'post'], '/business/store-icon', 'BusinessController@storeBackgroundImage')->name('admin.business.storeBackground');
	Route::match(['get', 'post'], '/business/store-qr-pago', 'BusinessController@storeQrPagoImage')->name('admin.business.storeQrPago');
	Route::match(['get', 'post'], '/business/store-product', 'BusinessController@storeProduct')->name('admin.business.storeProduct');
	Route::match(['get', 'post'], '/business/store-advertisement', 'BusinessController@storeAdvertisement')->name('admin.business.storeAdvertisement');
	Route::get('/business/{id}/edit', 'BusinessController@edit')->name('admin.business.edit');
	Route::post('/business/{id}/update', 'BusinessController@update')->name('admin.business.update');
	Route::post('/business/{id}/destroy', 'BusinessController@destroy')->name('admin.business.destroy');
	Route::get('/business/{id}/products', 'BusinessController@products')->name('admin.business.products');
	Route::get('/business/{id}/advertisements', 'BusinessController@advertisements')->name('admin.business.advertisements');
	Route::post('/business/store-products', 'BusinessController@storeProducts')->name('admin.business.storeProducts');
	Route::post('/business/store-advertisements', 'BusinessController@storeAdvertisements')->name('admin.business.storeAdvertisements');
	Route::get('/business/{id}/branches', 'BusinessController@branches')->name('admin.business.branches');
	Route::post('/business/store-branches', 'BusinessController@storeBranches')->name('admin.business.storeBranches');
	Route::post('/business/delete-product', 'BusinessController@deleteProduct')->name('admin.business.deleteProduct');

	Route::get('/banners/list', 'BannersController@index')->name('admin.banners.list');
	Route::get('/banners/create', 'BannersController@create')->name('admin.banners.create');
	Route::post('/banners/store', 'BannersController@store')->name('admin.banners.store');
	Route::get('/banners/{id}/edit', 'BannersController@edit')->name('admin.banners.edit');
	Route::post('/banners/{id}/update', 'BannersController@update')->name('admin.banners.update');
	Route::post('/banners/{id}/destroy', 'BannersController@destroy')->name('admin.banners.destroy');
	Route::match(['get', 'post'], '/banners/store-banner', 'BannersController@storeBanner')->name('admin.banners.storeBanner');

	Route::get('/products/list', 'ProductsController@index')->name('admin.products.list');
	Route::get('/products/business/{businessId}', 'ProductsController@showBusiness')->name('admin.products.showBusiness');
	Route::get('/products/create/{businessId}', 'ProductsController@create')->name('admin.products.create');
	Route::post('/products/store', 'ProductsController@store')->name('admin.products.store');
	Route::match(['get', 'post'], '/products/store-imagen', 'ProductsController@storeImagen')->name('admin.products.storeImagen');
	Route::get('/products/{id}/edit', 'ProductsController@edit')->name('admin.products.edit');
	Route::post('/products/{id}/update', 'ProductsController@update')->name('admin.products.update');
	Route::post('/products/{id}/destroy', 'ProductsController@destroy')->name('admin.products.destroy');

	Route::get('/testimonials/list', 'TestimonialsController@index')->name('admin.testimonials.list');
	Route::get('/testimonials/create', 'TestimonialsController@create')->name('admin.testimonials.create');
	Route::post('/testimonials/store', 'TestimonialsController@store')->name('admin.testimonials.store');
	Route::get('/testimonials/{id}/edit', 'TestimonialsController@edit')->name('admin.testimonials.edit');
	Route::post('/testimonials/{id}/update', 'TestimonialsController@update')->name('admin.testimonials.update');
	Route::post('/testimonials/{id}/destroy', 'TestimonialsController@destroy')->name('admin.testimonials.destroy');
	Route::match(['get', 'post'], '/testimonials/store-user', 'TestimonialsController@storeUser')->name('admin.testimonials.storeUser');

	Route::get('/users/list', 'UsersController@index')->name('admin.users.list');
	Route::get('/users/create', 'UsersController@create')->name('admin.users.create');
	Route::post('/users/store', 'UsersController@store')->name('admin.users.store');
	Route::get('/users/{id}/edit', 'UsersController@edit')->name('admin.users.edit');
	Route::post('/users/{id}/update', 'UsersController@update')->name('admin.users.update');
	Route::post('/users/{id}/destroy', 'UsersController@destroy')->name('admin.users.destroy');

	Route::get('/appSetting/list', 'AppSettingController@index')->name('admin.appSetting.list');
	Route::get('/appSetting/edit', 'AppSettingController@edit')->name('admin.appSetting.edit');
	Route::post('/appSetting/{id}/update', 'AppSettingController@update')->name('admin.appSetting.update');
	

});
// Route::get('/admin/organizations', function(){
// 	return view('admin.organization.list');
// });


// Route::get('/home', 'HomeController@index')->name('home');
