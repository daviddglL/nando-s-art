@extends('layouts.app')
@section('title', "Nando's Art · Acuarelas y retratos de Fernando Delgado")
@section('description', 'Acuarelas, retratos y paisajes de Fernando Delgado. Descubre sus obras originales y pide un encargo personalizado.')

{{-- Toda la portada va sobre el mismo negro que la cabecera y el pie, sin cortes entre secciones --}}
@section('fondo', 'bg-noche text-white')

@push('head')
    {{-- Datos estructurados: Google entiende que la web es de un artista y quién es --}}
    @php
        $personaJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => 'Fernando Delgado',
        'alternateName' => "Nando's Art",
        'jobTitle' => 'Artista',
        'url' => url('/'),
        'image' => $sobreMi->fotoUrl() ?? asset('images/nandofoto-352.webp'),
        'sameAs' => array_values(array_filter([$contacto->instagram])),
    ];
    @endphp
    <script type="application/ld+json">@json($personaJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP)</script>
@endpush

@section('content')
{{-- Portada: el retrato del turbante entero, fundido con el negro de la página, y los talleres en una tarjeta a su lado --}}
<section class="relative overflow-hidden md:grid">
    <img src="{{ asset('images/portada-retrato.webp') }}"
         srcset="{{ asset('images/portada-retrato-640.webp') }} 640w, {{ asset('images/portada-retrato.webp') }} 1175w"
         sizes="(min-width: 1600px) 896px, (min-width: 768px) 56vw, 100vw" width="1175" height="1545" fetchpriority="high"
         alt="Retrato en acuarela de un hombre mayor de barba blanca con un turbante rojo y naranja, sobre fondo negro"
         class="w-full h-auto mask-t-from-90% mask-b-from-65% md:[grid-area:1/1] md:justify-self-end md:self-start md:w-[56%] md:max-w-4xl md:mask-l-from-60% md:mask-b-from-75%">
    <div class="contenedor relative -mt-32 md:mt-0 md:[grid-area:1/1] md:py-10 lg:py-12">
        <h1 class="font-display font-extrabold text-[clamp(3.25rem,10.5vw,10rem)] leading-[0.84] tracking-[-0.045em]">Fernando<br>Delgado</h1>
        <p class="mt-7 max-w-md md:max-w-xs lg:max-w-md text-lg lg:text-xl leading-relaxed text-white/85">Retratos, paisajes y encargos en acuarela, óleo y rotulador. También clases y talleres en San Pedro Alcántara.</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('galeria') }}" class="btn btn-acento">Ver la galería</a>
            <a href="{{ route('paginas.contacto') }}" class="btn btn-secundario hover:border-white hover:bg-white hover:text-tinta">Pedir un encargo</a>
        </div>

        {{-- Talleres: carrusel de uno en uno (resources/contenido/talleres.php, JS en resources/js/carrusel.js) --}}
        @if (count($talleres) > 0)
            <section class="mt-10 max-w-[36rem] overflow-hidden rounded-3xl bg-white text-tinta" aria-labelledby="titulo-talleres" aria-roledescription="carrusel" data-carrusel>
                <h2 id="titulo-talleres" class="px-5 pt-5 pb-4 text-xl font-extrabold leading-none">Talleres y clases</h2>

                {{-- Sin JS se deslizan con el dedo --}}
                <ul data-carrusel-pista tabindex="0" aria-label="Talleres y clases"
                    class="relative flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none] [&::-webkit-scrollbar]:hidden focus-visible:outline-2 focus-visible:-outline-offset-2">
                    @foreach ($talleres as $taller)
                        <li class="snap-center snap-always shrink-0 w-full grid grid-cols-[4.5rem_1fr] min-[360px]:grid-cols-[7rem_1fr] sm:grid-cols-[12rem_1fr] items-start gap-4 sm:gap-6 px-5"
                            role="group" aria-roledescription="diapositiva" aria-label="{{ $loop->iteration }} de {{ $loop->count }}: {{ $taller['titulo'] }}">
                            <img src="{{ asset('images/talleres/'.$taller['imagen']) }}" alt="{{ $taller['alt'] }}"
                                 width="640" height="640" loading="lazy" class="w-full aspect-[3/4] sm:aspect-square rounded-2xl object-cover">
                            <div>
                                @if (! empty($taller['etiqueta']))
                                    <p class="antetitulo">{{ $taller['etiqueta'] }}</p>
                                @endif
                                <h3 class="mt-1 text-xl sm:text-2xl font-extrabold leading-[1.05]">{{ $taller['titulo'] }}</h3>
                                <p class="mt-2.5 text-[0.9375rem] leading-snug text-tinta-suave">{{ $taller['texto'] }}</p>
                                @if (! empty($taller['enlace']))
                                    <p class="mt-2"><a href="{{ $taller['enlace'] }}" target="_blank" rel="noopener noreferrer" class="enlace text-[0.9375rem] pointer-coarse:inline-block pointer-coarse:py-2">Verlo en Instagram</a></p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>

                <div class="flex items-center justify-between gap-3 p-5 pt-4">
                    {{-- Los controles necesitan JS: carrusel.js les quita el hidden --}}
                    <div class="flex items-center" data-carrusel-controles hidden>
                        <button type="button" class="btn btn-secundario size-11 min-h-11 p-0" data-carrusel-anterior aria-label="Taller anterior"><span aria-hidden="true">←</span></button>
                        <div class="hidden sm:flex mx-1.5">
                            @foreach ($talleres as $taller)
                                <button type="button" data-carrusel-punto aria-label="Ver {{ $taller['titulo'] }}" class="group grid place-items-center h-11 w-6">
                                    <span class="block size-1.5 rounded-full bg-tinta/35 transition-all duration-300 group-hover:bg-tinta group-aria-[current=true]:w-5 group-aria-[current=true]:bg-acento"></span>
                                </button>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-secundario size-11 min-h-11 p-0 max-sm:ml-2" data-carrusel-siguiente aria-label="Taller siguiente"><span aria-hidden="true">→</span></button>
                    </div>
                    <a href="{{ route('paginas.contacto') }}" class="btn btn-primario btn-pequeno ml-auto">Reservar plaza</a>
                </div>
            </section>
        @endif
    </div>
</section>

{{-- Obras destacadas: las que tienen 'destacada' => true en resources/contenido/obras.php --}}
@if ($destacadas->isNotEmpty())
    <section class="contenedor py-20 lg:py-28" aria-labelledby="titulo-destacadas">
        <div class="flex flex-wrap items-end justify-between gap-6 mb-10 lg:mb-14">
            <h2 id="titulo-destacadas" class="titulo-seccion text-white">Obras destacadas</h2>
            <a href="{{ route('galeria') }}" class="enlace text-lg text-white hover:text-acento-claro">Ver toda la galería</a>
        </div>
        {{-- La primera, grande; las demás, en columna a su lado (o en filas si hay más de tres) --}}
        <ul class="grid sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-12 lg:gap-x-10">
            @foreach ($destacadas as $obra)
                <li @class(['sm:col-span-2 lg:row-span-2' => $loop->first && $destacadas->count() > 2])>
                    <a href="{{ route('obras.show', $obra->slug) }}" class="group block">
                        <div class="overflow-hidden rounded-3xl bg-white/10">
                            <img src="{{ $obra->imagenUrl() }}" @if ($obra->srcset()) srcset="{{ $obra->srcset() }}" sizes="(min-width: 1024px) {{ $loop->first ? '850px' : '420px' }}, 92vw" @endif alt="{{ $obra->name }}" loading="lazy" class="w-full aspect-[4/3] object-cover transition duration-700 group-hover:scale-[1.03]">
                        </div>
                        <span class="mt-4 block font-display font-bold text-xl lg:text-2xl leading-tight group-hover:text-acento-claro transition">{{ $obra->name }}</span>
                        <span class="mt-1 block text-white/75">{{ $obra->style->label() }}, {{ $obra->height }} × {{ $obra->width }} cm. {{ $obra->available ? $obra->precioTexto() : 'Vendida' }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endif

{{-- Cómo funciona un encargo --}}
<section class="contenedor py-10 lg:py-14" aria-labelledby="titulo-encargos">
    <div class="grid lg:grid-cols-[1fr_1.35fr] gap-10 lg:gap-16 items-center">
        <img src="{{ asset('images/zig2-960.webp') }}"
             srcset="{{ asset('images/zig2-480.webp') }} 480w, {{ asset('images/zig2-960.webp') }} 960w"
             sizes="(min-width: 1024px) 42vw, 92vw" width="960" height="1396" loading="lazy"
             alt="Retrato en acuarela de un hombre con gorra gris y barba canosa, mirando hacia la derecha"
             class="w-full max-w-lg lg:max-w-none h-auto rounded-3xl">
        <div>
            <h2 id="titulo-encargos" class="titulo-seccion text-white">Un cuadro pensado para ti</h2>
            <p class="mt-6 max-w-xl text-lg lg:text-xl leading-relaxed text-white/85">Un retrato, tu mascota, el paisaje de tu pueblo. Cuéntame la idea y te digo cuánto costaría, sin compromiso.</p>
            <ol class="mt-10 border-t border-white/40">
                @foreach ([
                    ['Cuéntame la idea', 'Escríbeme desde la página de contacto con las medidas y la técnica que te imaginas.'],
                    ['Recibe el presupuesto', 'Te respondo por email con el precio y los detalles.'],
                    ['Manos a la obra', 'Si te encaja, me pongo a pintar tu cuadro.'],
                ] as [$paso, $texto])
                    <li class="grid sm:grid-cols-[14rem_1fr] gap-x-6 gap-y-1 border-b border-white/20 py-5">
                        <h3 class="text-xl font-bold leading-tight">{{ $paso }}</h3>
                        <p class="text-white/85">{{ $texto }}</p>
                    </li>
                @endforeach
            </ol>
            <a href="{{ route('paginas.contacto') }}" class="btn btn-acento mt-10">Escribirme</a>
        </div>
    </div>
</section>

{{-- El artista: un paisaje suyo, su foto y el comienzo de «Sobre mí» (resources/contenido/paginas.php) --}}
<section class="contenedor py-20 lg:py-28 grid lg:grid-cols-[1.35fr_1fr] gap-10 lg:gap-16 items-center" aria-labelledby="titulo-artista">
    <img src="{{ asset('images/lago.webp') }}" width="830" height="584" loading="lazy"
         alt="Paisaje en acuarela de unas casas blancas junto a un río en calma, con hierba alta y cielo gris"
         class="w-full h-auto rounded-3xl sm:rounded-[2rem]">
    <div>
        <img src="{{ $sobreMi->fotoUrl() ?? asset('images/nandofoto-352.webp') }}" alt="Fernando Delgado, el artista"
             width="352" height="352" loading="lazy" class="size-28 lg:size-32 rounded-full object-cover">
        <h2 id="titulo-artista" class="titulo-seccion text-white mt-6">{{ $sobreMi->titulo }}</h2>
        <p class="mt-6 text-xl lg:text-2xl leading-snug whitespace-pre-line">{{ $presentacion }}</p>
        <a href="{{ route('paginas.sobre-mi') }}" class="btn btn-acento mt-8">Seguir leyendo</a>
    </div>
</section>

{{-- Frase del día (resources/js/frase.js la enseña solo si llega) --}}
<section class="contenedor pb-20 lg:pb-28" aria-labelledby="titulo-frase" data-frase hidden>
    <h2 id="titulo-frase" class="antetitulo text-acento-claro tracking-normal [font-stretch:100%]">Frase del día</h2>
    <div id="frase-del-dia" class="mt-4 max-w-4xl" aria-live="polite"></div>
</section>
@endsection
