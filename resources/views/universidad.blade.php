@extends('layout.app')
@section('content')
@php 
use Illuminate\Support\Facades\Storage
@endphp
<!--Sección de foto Principal -->
   <section class="relative w-screen h-screen left-1/2 right-1/2 -ml-[50vw] -mr-[50vw]">
        <img src="universidad.webp" alt="Universidad" class="w-full h-full object-cover">
        <!--Div de opacidad -->
        <div class="absolute inset-0 bg-black/50 z-10"></div>
        <!--div para titulo y parrafo sobre la foto -->
        <div class="absolute inset-0 flex flex-col items-center justify-center text-white text-center z-20 px-4"> 
            <h1 class="text-4xl md:text-5xl font-bold">Encuentra tu universidad ideal </h1>
            <p class="text-lg md:text-x1 max-w-2x1">Explora las mejores opciones académicas y descubre tu futuro profesional.</p>
        </div>
</section>

<!--Seccion de titulo y parrafo-->
<section class="pt-20 pb-20">
    <h1 class="text-3xl font-bold text-center mb-8">Universidades destacadas</h1>
    <div class="max-w-3xl mx-auto text-gray-700 leading-relaxed">
    <p class="mb-4">Esta página web tiene como objetivo prinicpal brindar informacion clara, organizada y accesibe a estudiantes preuniversitarios que se encuentan en el proceso de elegir su futuro académico. Sabemos que esta etapa implica tomar datos importantes, por lo que el propósito de este sitio es facilitar el acceso a datos relevantes sobre universidades, carreras y opciones educativas disponibles </p>
    <p class="mb-4">A través de esta plataforma, los estudiantes podrán explorar distintas instituciones, conocer características generales de cada una y comparar alteranativas que se ajustan a sus intereses y metas personales. La intención es ofrecer un herramienta informativa que ayude a tomar decisiones más seguras y fundamentadas sobre su formación profesional</p>
</div>
</section>

<!--Secccion de universidades -->
<section class="w-full pt-10 grid grid-cols-2 gap-8">
    @foreach($universidades as $universidad)
    <!--Card 1-->
    <div class="bg-white rounded-lg shadow">
        <img src="{{ Storage::url($universidad->imagen)}}" alt="Tec" class="w-full object cover h-50">
        <h3 class="text-lg font-semibold text-center">{{$universidad->nombre}}</h3>
    <a href="{{ route('universidades.show', $universidad) }}"  class="block w-full text-center bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
                Más detalles
            </a>
    </div>
        @endforeach
</section>

@endsection 