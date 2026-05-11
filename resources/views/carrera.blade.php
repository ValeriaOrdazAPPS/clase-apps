@extends('layout.app')
@section('content')
@php 
use Illuminate\Support\Facades\Storage
@endphp
<!--Sección de foto Principal -->
   <section class="relative w-screen h-screen left-1/2 right-1/2 -ml-[50vw] -mr-[50vw]">
        <img src="gorritos.jpg" alt="Universidad" class="w-full h-full object-cover">
        <!--Div de opacidad -->
        <div class="absolute inset-0 bg-black/50 z-10"></div>
        <!--div para titulo y parrafo sobre la foto -->
        <div class="absolute inset-0 flex flex-col items-center justify-center text-white text-center z-20 px-4"> 
            <h1 class="text-4xl md:text-5xl font-bold">Encuentra tu carrea ideal </h1>
            <p class="text-lg md:text-x1 max-w-2x1">Explora las mejores opciones académicas y descubre tu futuro profesional.</p>
        </div>
</section>

<!--Seccion de titulo y parrafo-->
<section class="pt-20 pb-20">
    <h1 class="text-3xl font-bold text-center mb-8">Carreras destacadas</h1>
    <div class="max-w-3xl mx-auto text-gray-700 leading-relaxed">
    <p class="mb-4">Elegir una buena carrera es importante porque influye en el futuro personal y profesional de una persona. Una carrera adecuada permite desarrollar habilidades, obtener estabilidad económica y encontrar oportunidades de crecimiento. Además, cuando se elige algo que realmente interesa, es más probable sentirse motivado, disfrutar el trabajo y alcanzar metas a largo plazo.
 </p>
    <p class="mb-4">A través de esta plataforma, los estudiantes podrán conocer diferentes opciones de carrera, descubrir las características principales de cada una y comparar alternativas que se adapten a sus intereses y objetivos personales. El propósito es brindar una herramienta informativa que facilite tomar decisiones más claras y bien fundamentadas sobre su futuro profesional.
</p>
</div>
</section>

<!--Secccion de universidades -->
<section class="w-full pt-10 grid grid-cols-2 gap-8">
    @foreach($carreras as $carrera)
    <!--Card 1-->
    <div class="bg-white rounded-lg shadow">
        <img src="{{ Storage::url($carrera->imagen)}}" alt="Tec" class="w-full object cover h-50">
        <h3 class="text-lg font-semibold text-center">{{$carrera->nombre}}</h3>
    <a href="{{ route('carreras.show', $carrera) }}"  class="block w-full text-center bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
                Más detalles
            </a>
    </div>
        @endforeach
</section>

@endsection 