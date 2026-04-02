<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Ajustes;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function Ajustes()
    {
        $ajustes = Ajustes::find(1);
        return view('modulos.inicio', compact('ajustes'));
    }

    public function ActualizarAjustes(Request $request)
    {
         if(request('logo')){
            
            // Storage::delete('public/logo.png');
            // $datos["logo"]->storeAs('public', 'logo.png');

            // $imagen = $request('logo');
            // $nombreImagen = Str::uuid() . "." . $imagen->extension();
            // $imagenPath = public_path('perfiles'). '/' . $nombreImagen;

            $path = storage_path('app/public/logo.png');
            unlink($path);
            $path =  $datos["logo"]->store('/','public');

        }

        $datos = request();
        $ajustes = Ajustes::find(1);
        $ajustes->telefono = $datos["telefono"];
        $ajustes->direccion = $datos["direccion"];
        $ajustes->moneda = $datos["moneda"];
        $ajustes->zona_horaria = $datos["zona_horaria"];
        // $ajustes->logo = $datos["logo"];

        $ajustes->save;
        return redirect('Inicio');
    }

    
    // public function create()
    // {
    //     User::create([
    //         'name' => 'Herberth Medina',
    //         'email' => 'admin@gmail.com',
    //         'password' => Hash::make('123456'),
    //         'foto' => '',
    //         'rol' => 'admin',
    //         'estado' => 'disponible',
    //     ]);
    // }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
