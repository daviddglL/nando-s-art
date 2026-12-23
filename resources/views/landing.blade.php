@extends('layouts.app')
@section('title', "Nando's Art · Acuarelas y retratos de Fernando Delgado")
@section('description', 'Acuarelas, retratos y paisajes de Fernando Delgado. Descubre sus obras originales y pide un encargo personalizado.')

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
{{-- Portada: el retrato del turbante, a sangre, se funde con el negro de la página --}}
<section class="relative bg-noche text-white overflow-hidden">
    <div class="md:absolute md:inset-y-0 md:right-0 md:w-[56%] relative h-[62svh] md:h-auto">
        <img src="{{ asset('images/portada-retrato.webp') }}"
             srcset="{{ asset('images/portada-retrato-640.webp') }} 640w, {{ asset('images/portada-retrato.webp') }} 1175w"
             sizes="(min-width: 768px) 56vw, 100vw" width="1175" height="1545" fetchpriority="high"
             alt="Retrato en acuarela de un hombre mayor de barba blanca con un turbante rojo y naranja, sobre fondo negro"
             class="w-full h-full object-cover object-[50%_18%]">
        <div class="absolute inset-0 bg-linear-to-t from-noche via-transparent via-35% to-transparent md:bg-linear-to-r md:from-noche md:via-noche/0 md:via-40% md:to-transparent" aria-hidden="true"></div>
    </div>
    <div class="contenedor relative -mt-24 pb-14 md:mt-0 md:py-14 lg:py-20 md:min-h-[min(calc(100svh-4.5rem),52rem)] md:flex md:flex-col md:justify-end">
        <h1 class="font-display font-extrabold text-[clamp(3.25rem,10.5vw,10rem)] leading-[0.84] tracking-[-0.045em]">Fernando<br>Delgado</h1>
        <p class="mt-7 max-w-md md:max-w-xs lg:max-w-md text-lg lg:text-xl leading-relaxed text-white/85">Retratos, paisajes y encargos en acuarela, óleo y rotulador. También clases y talleres en San Pedro Alcántara.</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('galeria') }}" class="btn btn-acento">Ver la galería</a>
            <a href="{{ route('paginas.contacto') }}" class="btn btn-secundario hover:border-white hover:bg-white hover:text-tinta">Pedir un encargo</a>
        </div>
    </div>
</section>

{{-- Talleres: carrusel centrado en un taller cada vez (resources/contenido/talleres.php, JS en resources/js/carrusel.js) --}}
@if (count($talleres) > 0)
    {{-- La tarjeta empieza sobre el negro de la portada y acaba sobre el blanco --}}
    <div class="bg-linear-to-b from-noche from-[9rem] to-papel to-[9rem]">
    <section class="tarjeta @container bg-acento text-white py-10 sm:py-14 lg:py-16" aria-labelledby="titulo-talleres" aria-roledescription="carrusel" data-carrusel>
        <div class="px-6 sm:px-10 lg:px-14 flex flex-wrap items-end justify-between gap-x-12 gap-y-5">
            <h2 id="titulo-talleres" class="titulo-seccion text-white">Talleres y clases</h2>
            <p class="max-w-md text-lg">Pintura, dibujo y acuarela para todos los niveles, en San Pedro Alcántara (Marbella).</p>
        </div>

        {{-- El relleno lateral deja centrar también la primera y la última. Sin JS se ven todas iguales y se deslizan con el dedo --}}
        <ul data-carrusel-pista tabindex="0" aria-label="Talleres y clases"
            class="relative mt-8 lg:mt-10 flex gap-4 md:gap-8 overflow-x-auto snap-x snap-mandatory [--ancho:min(86cqw,62rem)] px-[calc((100%-var(--ancho))/2)] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-white">
            @foreach ($talleres as $taller)
                <li class="snap-center snap-always shrink-0 w-(--ancho) grid content-start md:content-stretch md:grid-cols-2 bg-white text-tinta rounded-3xl sm:rounded-[2rem] overflow-hidden transition duration-500 motion-reduce:transition-none data-inactiva:scale-[0.92] data-inactiva:opacity-45 data-inactiva:cursor-pointer"
                    role="group" aria-roledescription="diapositiva" aria-label="{{ $loop->iteration }} de {{ $loop->count }}: {{ $taller['titulo'] }}">
                    <img src="{{ asset('images/talleres/'.$taller['imagen']) }}" alt="{{ $taller['alt'] }}"
                         width="640" height="640" loading="lazy" class="w-full h-full aspect-[5/4] md:aspect-square object-cover">
                    <div class="flex flex-col justify-center p-6 md:p-8 lg:p-12">
                        @if (! empty($taller['etiqueta']))
                            <p class="antetitulo md:text-base">{{ $taller['etiqueta'] }}</p>
                        @endif
                        <h3 class="mt-2 font-display font-extrabold text-3xl lg:text-[2.75rem] leading-none">{{ $taller['titulo'] }}</h3>
                        <p class="mt-5 text-base lg:text-lg text-tinta-suave">{{ $taller['texto'] }}</p>
                        @if (! empty($taller['enlace']))
                            <p class="mt-6"><a href="{{ $taller['enlace'] }}" target="_blank" rel="noopener noreferrer" class="enlace">Verlo en Instagram</a></p>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="px-6 sm:px-10 lg:px-14 mt-8 flex flex-wrap items-center justify-center sm:justify-between gap-6">
            {{-- Los controles necesitan JS: carrusel.js les quita el hidden --}}
            <div class="flex items-center gap-3" data-carrusel-controles hidden>
                <button type="button" class="btn btn-secundario size-12 p-0 hover:border-white hover:bg-white hover:text-tinta" data-carrusel-anterior aria-label="Taller anterior"><span aria-hidden="true">←</span></button>
                <div class="flex">
                    @foreach ($talleres as $taller)
                        <button type="button" data-carrusel-punto aria-label="Ver {{ $taller['titulo'] }}" class="group grid place-items-center h-12 w-8">
                            <span class="block h-1.5 w-1.5 rounded-full bg-white/55 transition-all duration-300 group-hover:bg-white group-aria-[current=true]:w-7 group-aria-[current=true]:bg-white"></span>
                        </button>
                    @endforeach
                </div>
                <button type="button" class="btn btn-secundario size-12 p-0 hover:border-white hover:bg-white hover:text-tinta" data-carrusel-siguiente aria-label="Taller siguiente"><span aria-hidden="true">→</span></button>
            </div>
            <a href="{{ route('paginas.contacto') }}" class="btn bg-white text-tinta hover:bg-noche hover:text-white">Reservar plaza</a>
        </div>
    </section>
    </div>
@endif

{{-- Obras destacadas: las que tienen 'destacada' => true en resources/contenido/obras.php --}}
@if ($destacadas->isNotEmpty())
    <section class="contenedor py-20 lg:py-28" aria-labelledby="titulo-destacadas">
        <div class="flex flex-wrap items-end justify-between gap-6 mb-10 lg:mb-14">
            <h2 id="titulo-destacadas" class="titulo-seccion">Obras destacadas</h2>
            <a href="{{ route('galeria') }}" class="enlace text-lg">Ver toda la galería</a>
        </div>
        {{-- La primera, grande; las demás, en columna a su lado (o en filas si hay más de tres) --}}
        <ul class="grid sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-12 lg:gap-x-10">
            @foreach ($destacadas as $obra)
                <li @class(['sm:col-span-2 lg:row-span-2' => $loop->first && $destacadas->count() > 2])>
                    <a href="{{ route('obras.show', $obra->slug) }}" class="group block">
                        <div class="overflow-hidden rounded-3xl bg-papel-oscuro">
                            <img src="{{ $obra->imagenUrl() }}" @if ($obra->srcset()) srcset="{{ $obra->srcset() }}" sizes="(min-width: 1024px) {{ $loop->first ? '850px' : '420px' }}, 92vw" @endif alt="{{ $obra->name }}" loading="lazy" class="w-full aspect-[4/3] object-cover transition duration-700 group-hover:scale-[1.03]">
                        </div>
                        <span class="mt-4 block font-display font-bold text-xl lg:text-2xl leading-tight group-hover:text-acento transition">{{ $obra->name }}</span>
                        <span class="mt-1 block text-tinta-suave">{{ $obra->style->label() }}, {{ $obra->height }} × {{ $obra->width }} cm. {{ $obra->available ? $obra->precioTexto() : 'Vendida' }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endif

{{-- Cómo funciona un encargo --}}
<section class="tarjeta bg-lago" aria-labelledby="titulo-encargos">
    <div class="grid lg:grid-cols-[1fr_1.25fr] gap-10 lg:gap-16 p-6 sm:p-10 lg:p-14 items-center">
        <img src="{{ asset('images/zig2-960.webp') }}"
             srcset="{{ asset('images/zig2-480.webp') }} 480w, {{ asset('images/zig2-960.webp') }} 960w"
             sizes="(min-width: 1024px) 42vw, 92vw" width="960" height="1396" loading="lazy"
             alt="Retrato en acuarela de un hombre con gorra gris y barba canosa, mirando hacia la derecha"
             class="w-full max-w-lg lg:max-w-none h-auto rounded-3xl">
        <div>
            <h2 id="titulo-encargos" class="titulo-seccion">Un cuadro pensado para ti</h2>
            <p class="mt-6 max-w-xl text-lg lg:text-xl leading-relaxed">Un retrato, tu mascota, el paisaje de tu pueblo. Cuéntame la idea y te digo cuánto costaría, sin compromiso.</p>
            <ol class="mt-10 border-t-2 border-tinta">
                @foreach ([
                    ['Cuéntame la idea', 'Escríbeme desde la página de contacto con las medidas y la técnica que te imaginas.'],
                    ['Recibe el presupuesto', 'Te respondo por email con el precio y los detalles.'],
                    ['Manos a la obra', 'Si te encaja, me pongo a pintar tu cuadro.'],
                ] as [$paso, $texto])
                    <li class="grid sm:grid-cols-[14rem_1fr] gap-x-6 gap-y-1 border-b border-tinta/30 py-5">
                        <h3 class="text-xl font-bold leading-tight">{{ $paso }}</h3>
                        <p>{{ $texto }}</p>
                    </li>
                @endforeach
            </ol>
            <a href="{{ route('paginas.contacto') }}" class="btn btn-primario mt-10">Escribirme</a>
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
        <h2 id="titulo-artista" class="titulo-seccion mt-6">{{ $sobreMi->titulo }}</h2>
        <p class="mt-6 text-xl lg:text-2xl leading-snug whitespace-pre-line">{{ $presentacion }}</p>
        <a href="{{ route('paginas.sobre-mi') }}" class="btn btn-primario mt-8">Seguir leyendo</a>
    </div>
</section>

{{-- Frase del día (resources/js/frase.js la enseña solo si llega) --}}
<section class="tarjeta bg-papel-oscuro mb-20 lg:mb-28 p-6 sm:p-10 lg:p-14" aria-labelledby="titulo-frase" data-frase hidden>
    <h2 id="titulo-frase" class="antetitulo tracking-normal [font-stretch:100%]">Frase del día</h2>
    <div id="frase-del-dia" class="mt-4 max-w-4xl" aria-live="polite"></div>
</section>
@endsection
