{{-- Vista de cualquier página de resources/contenido/paginas.php que no tenga una propia: título, texto y, si la tiene, su foto --}}
@extends('layouts.app')
@section('title', "{$pagina->titulo} · Nando's Art")
@section('description', $pagina->resumen())
@if ($pagina->fotoUrl())
    @section('og_image', $pagina->fotoUrl())
@endif

@section('content')
<article class="contenedor py-16 md:py-24">
    <div @class(['grid grid-cols-1 gap-12 lg:gap-20 items-start', 'md:grid-cols-[1.5fr_1fr]' => $pagina->fotoUrl()])>
        @if ($pagina->fotoUrl())
            <div class="md:order-last marco max-w-md">
                <img src="{{ $pagina->fotoUrl() }}" alt="" class="w-full object-cover">
            </div>
        @endif

        <div>
            <h1 class="titulo-pagina">{{ $pagina->titulo }}</h1>
            {{-- Texto plano: los saltos de línea se respetan y no se interpreta HTML --}}
            <div class="mt-10 max-w-3xl texto-largo whitespace-pre-line">{{ $pagina->contenido }}</div>

            <div class="mt-12 flex flex-wrap gap-3">
                <a href="{{ route('galeria') }}" class="btn btn-primario">Ver la galería</a>
                <a href="{{ route('paginas.contacto') }}" class="btn btn-secundario">Contactar</a>
            </div>
        </div>
    </div>
</article>
@endsection
