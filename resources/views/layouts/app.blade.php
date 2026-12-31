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
    <meta name="theme-color" content="#f7f2ea">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen flex flex-col bg-papel text-tinta">
    <a href="#contenido" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 btn btn-primario">Saltar al contenido</a>

    <header class="sticky top-0 z-40 border-b border-linea/80 bg-papel/85 backdrop-blur-md supports-[backdrop-filter]:bg-papel/70">
        <nav class="contenedor flex flex-wrap items-center justify-between gap-y-3 py-4" aria-label="Principal">
            <a href="{{ route('landing') }}" class="group flex items-baseline gap-2" aria-label="Nando's Art, inicio">
                <span class="font-display text-2xl font-semibold italic tracking-tight">Nando's Art</span>
                <span class="hidden xl:inline text-[11px] font-semibold tracking-[0.25em] uppercase text-tinta-tenue group-hover:text-acento transition">Fernando Delgado</span>
            </a>

            {{-- En móvil el menú se pliega; lo abre resources/js/menu.js --}}
            <button type="button" class="lg:hidden -mr-2 p-2 rounded-full text-tinta hover:bg-papel-oscuro"
                    data-menu-boton aria-controls="menu-principal" aria-expanded="false" aria-label="Abrir menú">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h10"/>
                </svg>
            </button>

            <ul id="menu-principal"
                class="hidden w-full lg:w-auto lg:flex lg:flex-row lg:gap-7 lg:items-center border-t border-linea lg:border-0 pt-2 pb-1 lg:p-0">
                {{-- $menu: App\Galeria\Menu (Inicio, Galería, Clases, Sorteo y las páginas de resources/contenido/paginas.php) --}}
                @foreach ($menu as $enlace)
                    <li class="border-b border-linea/60 lg:border-0">
                        <a href="{{ route($enlace['ruta']) }}" class="nav-enlace block py-3 text-base lg:inline lg:py-1 lg:text-sm" @if (request()->routeIs(...$enlace['activa'])) aria-current="page" @endif>{{ $enlace['texto'] }}</a>
                    </li>
                @endforeach
                <li class="pt-4 lg:pt-0">
                    <a href="{{ route('paginas.contacto') }}" class="btn btn-primario btn-pequeno w-full justify-center lg:w-auto">Pedir un encargo</a>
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
