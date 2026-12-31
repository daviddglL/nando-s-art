@extends('layouts.app')
@section('title', "Clases y talleres · Nando's Art")
@section('description', 'Apúntate a las clases y talleres de pintura y dibujo de Fernando Delgado en San Pedro Alcántara, Marbella.')

{{-- Las clases: las de resources/contenido/talleres.php con 'inscripcion' => true --}}
@section('content')
<article class="contenedor py-16 md:py-24">
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_1.15fr] gap-14 lg:gap-20 items-start">
        <div>
            <p class="antetitulo">Taller de arte · San Pedro Alcántara</p>
            <h1 class="titulo-pagina mt-3">Apúntate a clase</h1>
            @if ($clases->isEmpty())
                <p class="mt-6 texto-largo">Ahora mismo no hay ninguna clase con inscripción abierta. Escríbeme y te cuento cuándo es la próxima.</p>
                <a href="{{ route('paginas.contacto') }}" class="btn btn-primario mt-8">Escribirme</a>
            @else
                <p class="mt-6 texto-largo">Elige la clase, déjame tus datos y te escribo para confirmarte la plaza.</p>
                <ul class="mt-10 border-t border-linea">
                    @foreach ($clases as $slug => $clase)
                        <li class="flex gap-5 border-b border-linea py-6">
                            <img src="{{ $clase->imagenUrl() }}" alt="{{ $clase->alt }}" width="640" height="640" class="size-20 sm:size-28 shrink-0 rounded-lg object-cover">
                            <div class="min-w-0">
                                @if ($clase->etiqueta) <p class="antetitulo">{{ $clase->etiqueta }}</p> @endif
                                <h2 class="mt-1 font-display text-xl leading-snug">{{ $clase->titulo }}</h2>
                                <p class="mt-2 text-sm text-tinta-suave">{{ $clase->texto }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        @if ($clases->isNotEmpty())
            {{-- La solicitud llega por email al artista (ClasesController); no se guarda nada --}}
            <form id="formulario" method="POST" action="{{ route('clases.inscribirse') }}" class="lamina space-y-5 scroll-mt-28">
                @csrf
                <div>
                    <h2 class="font-display text-3xl">Inscripción</h2>
                    <p class="mt-1 text-sm text-tinta-tenue">La plaza queda reservada cuando te lo confirme.</p>
                </div>
                <div>
                    <label for="campo-clase" class="etiqueta">Clase</label>
                    <select id="campo-clase" name="clase" required class="campo">
                        <option value="">Elige una…</option>
                        @foreach ($clases as $slug => $clase)
                            <option value="{{ $slug }}" @selected(old('clase', $elegida) === $slug)>{{ $clase->titulo }}</option>
                        @endforeach
                    </select>
                    @error('clase') <p class="error-campo">{{ $message }}</p> @enderror
                </div>
                <x-campo nombre="nombre" etiqueta="Nombre" required maxlength="100" autocomplete="name" />
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <x-campo nombre="email" etiqueta="Email" tipo="email" required maxlength="255" autocomplete="email" />
                    <x-campo nombre="telefono" etiqueta="Teléfono (opcional)" tipo="tel" maxlength="30" autocomplete="tel" />
                </div>
                <div>
                    <label for="campo-mensaje" class="etiqueta">¿Algo que deba saber? (opcional)</label>
                    <textarea id="campo-mensaje" name="mensaje" rows="4" maxlength="2000" placeholder="El turno que prefieres, tu nivel, cuántos venís…" class="campo">{{ old('mensaje') }}</textarea>
                    @error('mensaje') <p class="error-campo">{{ $message }}</p> @enderror
                </div>
                <x-acepto nombre="privacidad">Acepto que se usen estos datos para gestionar mi inscripción y contestarme.</x-acepto>
                <x-trampa />
                <button type="submit" class="btn btn-primario w-full sm:w-auto">Enviar inscripción</button>
            </form>
        @endif
    </div>
</article>
@endsection
