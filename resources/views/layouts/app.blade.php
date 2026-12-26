<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', "Nando's Art")</title>

    {{-- SEO y vista previa al compartir en redes (cada página puede cambiar título, descripción e imagen) --}}
    <meta name="description" content="@yield('description', 'Galería de Nando\'s Art: acuarela, óleo, rotulador y más. Obras originales y encargos personalizados.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="Nando's Art">
    <meta property="og:locale" content="es_ES">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', "Nando's Art")">
    <meta property="og:description" content="@yield('description', 'Galería de Nando\'s Art: acuarela, óleo, rotulador y más. Obras originales y encargos personalizados.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('images/mujer-960.webp'))">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#15171a">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
@php
    // Enlaces del menú principal: [ruta, texto, rutas que lo marcan como página actual]
    $menu = [
        ['landing', 'Inicio', ['landing']],
        ['galeria', 'Galería', ['galeria', 'obras.*']],
        ['paginas.sobre-mi', 'Sobre mí', ['paginas.sobre-mi']],
        ['paginas.contacto', 'Contacto', ['paginas.contacto']],
    ];
@endphp
{{-- La portada cambia el fondo con @section('fondo') para que toda la página sea una sola superficie --}}
<body class="min-h-screen flex flex-col @yield('fondo', 'bg-papel text-tinta')">
    <a href="#contenido" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 btn btn-primario">Saltar al contenido</a>

    <header class="sticky top-0 z-40 bg-noche text-white">
        <nav class="contenedor flex flex-wrap items-center justify-between gap-y-3 py-3" aria-label="Principal">
            <a href="{{ route('landing') }}" class="group flex items-center min-h-11" aria-label="Nando's Art, inicio">
                <span class="font-display text-2xl font-extrabold tracking-tight [font-stretch:112%] group-hover:text-acento-claro transition">Nando's Art</span>
            </a>

            {{-- En móvil el menú se pliega; lo abre resources/js/menu.js --}}
            <button type="button" class="md:hidden -mr-2 p-2.5 text-white hover:text-acento-claro"
                    data-menu-boton aria-controls="menu-principal" aria-expanded="false" aria-label="Abrir menú">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h10"/>
                </svg>
            </button>

            <ul id="menu-principal"
                class="hidden w-full md:w-auto md:flex flex-col md:flex-row gap-2 md:gap-8 md:items-center border-t border-white/20 md:border-0 pt-4 md:pt-0">
                @foreach ($menu as [$ruta, $texto, $activas])
                    <li>
                        <a href="{{ route($ruta) }}" class="nav-enlace" @if (request()->routeIs(...$activas)) aria-current="page" @endif>{{ $texto }}</a>
                    </li>
                @endforeach
                <li>
                    <a href="{{ route('paginas.contacto') }}" class="btn btn-acento btn-pequeno">Pedir un encargo</a>
                </li>
            </ul>
        </nav>
    </header>

    {{-- Mensajes de éxito o error (redirect()->with('success'|'error', ...)) --}}
    @if (session('success'))
        <div class="contenedor mt-6">
            <p role="status" class="aviso aviso-ok">{{ session('success') }}</p>
        </div>
    @endif
    @if (session('error'))
        <div class="contenedor mt-6">
            <p role="alert" class="aviso aviso-error">{{ session('error') }}</p>
        </div>
    @endif

    <main id="contenido" class="flex-1" tabindex="-1">
        @yield('content')
    </main>

    <x-footer />
    @yield('scripts')
</body>
</html>
