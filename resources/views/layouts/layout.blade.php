<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistema Escolar')</title>


    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-white-bg text-gray-900 flex flex-col h-screen">

    @yield('header')

    <main class=" mx-auto p-4 w-full">
        @yield('content')
    </main>

    {{-- Rodapé --}}
    <footer class="bg-gray-800 text-white text-center p-3 mt-auto">
        <small>&copy; {{ date('Y') }} - Todos os direitos reservados.</small>
    </footer>

    {{-- Espaço para scripts extras --}}
    @stack('scripts')
</body>
</html>
