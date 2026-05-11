<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Plataforma Universitaria - Valeria Ordaz</title>
</head>
<body class="bg-pink-100 text-gray-800 flex flex-col min-h-screen">

<header class="bg-purple-100"> 
    <div class= "max-w-7x1 max-auto px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
        <img src="logo.webp" alt="Logo" class="h-10 w-10 object-contain">
        <h1 class="text-x1 font-bold text-indigo-700">
            Uniweb Vale
        </h1>
    </div>

    <nav class="space-x-6 text-sm font-medium">
    <a href="{{url('/')}}" class="text-gray-600 hover:text-indigo-600">Inicio</a>
    <a href="{{url('/carreras')}}" class="text-gray-600 hover:text-indigo-600">Carreras</a>
    <a href="#" class="text-gray-600 hover:text-indigo-600">Preguntas Frecuentes</a>
    <a href="{{url('/contacto')}}" class="text-gray-600 hover:text-indigo-600">Contacto</a>
</nav>
</div>
</header>

<main class="flex-1">
    <div class="max-w-4xl mx-auto px-6 py-10">
        @yield('content')
</div>
   
</main> 

<footer class="bg-gray-900 text-gray-300">
    <div class="max-w-7x1 mx-auto px-6 py-6 text-sm text-center space-y-1">
        <p><strong>Nombre:</strong>Valeria Ordaz</p>
        <p><strong>Grupo:</strong>5°D</p>
        <p><strong>Núm. de lista:</strong>19</p>
        <p><strong>Materia:</strong>Páginas Web</p>
</div>
</footer>
</body>
</html>