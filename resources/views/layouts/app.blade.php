<!DOCTYPE html>
<html lang="pt-AO">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'FONTE DE SABER • Complexo Escolar Privado')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/image/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/image/logo.png') }}">

    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-neutral-50 text-neutral-900 font-sans antialiased">

    <!-- Conteúdo principal -->
    <div id="app-content">
        <x-partials.header />
        <main class="pt-20">
            @yield('content')
        </main>
        <x-partials.footer />
    </div>
    
    <x-ui.bootscreen />
   

    @stack('scripts')
</body>
</html>