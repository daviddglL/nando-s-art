@extends('layouts.app')
@section('title', "Sorteo mensual · Nando's Art")
@section('description', 'Cada mes sorteo una de mis obras originales. Déjame tu nombre y tu email para participar.')

{{-- La obra y las bases: resources/contenido/sorteo.php --}}
@section('content')
<article class="contenedor py-16 md:py-24">
    <div class="max-w-3xl">
        <p class="antetitulo">{{ $sorteo ? "Sorteo de {$sorteo->nombre()}" : 'Sorteo mensual' }}</p>
        <h1 class="titulo-pagina mt-3">Una obra, cada mes</h1>
        <p class="mt-6 texto-largo">
            @if ($sorteo)
                Cada mes sorteo una de mis obras entre quienes se apuntan. Este es el cuadro que te puedes llevar ahora.
            @else
                Ahora mismo no hay ningún sorteo abierto. Vuelve pronto: en cuanto elija la próxima obra, saldrá aquí.
            @endif
        </p>
    </div>

    @error('mes') <p role="alert" class="aviso aviso-error mt-8">{{ $message }}</p> @enderror

    @if ($sorteo)
        <div class="mt-12 grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-20 items-start">
            <a href="{{ $sorteo->obra->url() }}" class="group block w-full max-w-md mx-auto lg:max-w-none">
                <div class="marco">
                    <img src="{{ $sorteo->obra->imagenUrl() }}" @if ($sorteo->obra->srcset()) srcset="{{ $sorteo->obra->srcset() }}" sizes="(min-width: 1024px) 480px, 90vw" @endif alt="{{ $sorteo->obra->titulo }}" class="w-full aspect-[4/5] object-cover">
                </div>
                <span class="mt-4 block font-display text-2xl leading-snug group-hover:text-acento transition">{{ $sorteo->obra->titulo }}</span>
                <span class="mt-1 block text-sm text-tinta-tenue">{{ $sorteo->obra->tecnica->etiqueta() }}@if ($sorteo->obra->medidas()) · {{ $sorteo->obra->medidas() }}@endif</span>
            </a>

            <div class="min-w-0 space-y-10">
                <form id="formulario" method="POST" action="{{ route('sorteo.participar') }}" class="lamina space-y-5 scroll-mt-28">
                    @csrf
                    <input type="hidden" name="mes" value="{{ $sorteo->clave() }}">
                    <div>
                        <h2 class="font-display text-3xl">Quiero participar</h2>
                        <p class="mt-1 text-sm text-tinta-tenue">Tienes hasta el {{ $sorteo->ultimoDia() }}.</p>
                    </div>
                    <x-campo nombre="nombre" etiqueta="Nombre" required maxlength="100" autocomplete="name" />
                    <x-campo nombre="email" etiqueta="Email" tipo="email" ayuda="Ahí te escribiré si ganas." required maxlength="255" autocomplete="email" />
                    <x-acepto nombre="bases">He leído y acepto <a href="#bases" class="enlace">las bases del sorteo</a>.</x-acepto>
                    <x-trampa />
                    <button type="submit" class="btn btn-primario w-full sm:w-auto">Participar</button>
                </form>

                <section id="bases" class="scroll-mt-28" aria-labelledby="titulo-bases">
                    <h2 id="titulo-bases" class="font-display text-2xl">Bases del sorteo</h2>
                    <ul class="mt-4 list-disc pl-5 space-y-2 text-tinta-suave marker:text-acento">
                        @foreach ($bases as $base)
                            <li>{{ $base }}</li>
                        @endforeach
                    </ul>
                </section>
            </div>
        </div>
    @else
        <a href="{{ route('galeria') }}" class="btn btn-primario mt-8">Ver la galería</a>
    @endif
</article>
@endsection
