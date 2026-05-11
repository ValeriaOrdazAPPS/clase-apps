<?php

use Illuminate\Support\Facades\Route;
use App\Models\Universidad;
use App\Models\Carrera;
use App\Models\Aspirante;
use Illuminate\Http\Request;

//Layout
Route::get('/app', function () {
    return view('layout.app');
});

//Vista principal
Route::get('/', function () {
    return view('universidad');
});

//Ruta para universidades
Route::get('/', function (){
    $universidades = Universidad::latest()->get();
    return view('universidad', compact ('universidades'));
});

//Ruta para universidad-detalle
Route::get('/universidades/{universidad}', function (Universidad $universidad) {
    $universidad->load('carreras');
    return view('universidad-detalle', compact ('universidad'));
})->name('universidades.show');

//Ruta para carreras
Route::get('/carreras', function (){
    $carreras = Carrera::latest()->get();
    return view('carrera', compact ('carreras'));
});

//Ruta para carrera-detalle
Route::get('/carreras/{carrera}', function (Carrera $carrera) {
    $carrera->load('universidades');
    return view('carrera-detalle', compact ('carrera'));
})->name('carreras.show');

//Ruta para contacto
Route::get('/contacto', function (){
 return view('contacto');
})->name('contacto');

Route::post('/contacto', function (Request $request) {
    $datos = $request->validate([
        'nombre_completo' => 'required|string|max:255',
        'correo' => 'required|email|max:255',
        'telefono' => 'required|string|max:20',
        'pregunta' => 'required|string|max:1000',
    ]);

    Aspirante::create($datos);

    return redirect()
        ->route('contacto')
        ->with('success', 'Tu pregunta fue enviada correctamente.');
})->name('contacto.envia');