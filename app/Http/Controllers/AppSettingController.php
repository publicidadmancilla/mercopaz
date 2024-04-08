<?php

namespace App\Http\Controllers;

use App\AppSetting;
use Illuminate\Http\Request;

class AppSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $app_setting = AppSetting::all();

		return view('admin.app_setting.list', ['app_setting' => $app_setting]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
    public function edit()
    {
		$app_setting = AppSetting::first();
		return view('admin.app_setting.edit', ['app_setting' => $app_setting]);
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

        //dd($request->all());
        $this->validate($request, [
            'nombre' =>  'required'
        ]);

        $app_setting = AppSetting::findOrFail($id);

        $app_setting->name_app = $request->nombre;
        $app_setting->description = $request->descripcion;
        $app_setting->logo_image = $request->logo;
        $app_setting->address = $request->direccion;
        $app_setting->email = $request->email;
        $app_setting->telephones = $request->telephones;
        $app_setting->whatsapp = $request->nro_telefono;
        $app_setting->facebook_url = $request->facebook;
        $app_setting->instagram_url = $request->instagram;
        $app_setting->youtube_url = $request->youtube;
        $app_setting->twitter_url = $request->twitter;
        $app_setting->tiktok_url = $request->tiktok;
        $app_setting->threads_url = $request->threads;
        $app_setting->linkedin_url = $request->linkedin;

        if ($app_setting->update()) {            
            return redirect()->route('admin.appSetting.list')->with('success', 'El registro se actualizó correctamente.');
        }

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
