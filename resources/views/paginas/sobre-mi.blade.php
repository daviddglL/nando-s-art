@extends('layouts.app')
@section('title', "{$pagina->titulo} · Nando's Art")
@section('description', $pagina->resumen())
@if ($pagina->fotoUrl())
    @section('og_image', $pagina->fotoUrl())
@endif

@push('head')
    @php
        $personaJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => 'Fernando Delgado',
        'alternateName' => "Nando's Art",
        'description' => $pagina->resumen(),
        'image' => $pagina->fotoUrl() ?? asset('images/nandofoto-352.webp'),
        'url' => url('/'),
    ];
    @endphp
    <script type="application/ld+json">@json($personaJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP)</script>
@endpush

@section('content')
<article class="contenedor py-12 lg:py-20">
    <div class="grid grid-cols-1 md:grid-cols-[1.5fr_1fr] gap-12 lg:gap-20 items-start">
        <figure class="md:order-last max-w-md">
            <div>
                <img src="{{ $pagina->fotoUrl() ?? asset('images/nandofoto-352.webp') }}" alt="Fernando Delgado, el artista"
                     width="352" height="352" class="w-full aspect-square object-cover rounded-3xl sm:rounded-[2rem]">
            </div>
            <figcaption class="mt-3 text-tinta-suave">Fernando Delgado</figcaption>
        </figure>

        <div>
            <h1 class="titulo-pagina">{{ $pagina->titulo }}</h1>
            {{-- Texto plano: los saltos de línea se respetan y no se interpreta HTML --}}
            <div class="mt-10 max-w-3xl text-xl lg:text-2xl leading-relaxed whitespace-pre-line">{{ $pagina->contenido }}</div>

            <div class="mt-12 flex flex-wrap gap-3">
                <a href="{{ route('galeria') }}" class="btn btn-primario">Ver la galería</a>
                <a href="{{ route('paginas.contacto') }}" class="btn btn-secundario">Contactar</a>
            </div>
        </div>
    </div>
</article>
@endsection
