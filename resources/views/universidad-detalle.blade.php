@extends('layout.app')
@section('content')

<!--Sección para detalles de universidades -->
<section class="max-w-5xl mx-auto px-6 py-12">
<!--Se muestra la imagen -->
    <img src="{{ asset('storage/' . $universidad->imagen) }}"
         class="w-full h-[400px] object-cover rounded-xl shadow mb-8"
         alt="{{ $universidad->nombre }}">
<!--Se muestra el nombre de la universidad -->
    <h1 class="text-4xl font-bold mb-6">
        {{ $universidad->nombre }}
    </h1>
 <!--Se muestra la descripcion -->
    <div class="text-gray-700 leading-relaxed space-y-4">
        {!! $universidad->descripcion !!}
    </div>
<!--Se muestra un botón para regresar -->
    <div class="mt-10">
        <a href="{{ url('/') }}"
           class="inline-block bg-gray-800 text-white px-6 py-3 rounded-lg hover:bg-gray-900 transition">
            ← Regresar
        </a>
    </div>
</section>

@endsection