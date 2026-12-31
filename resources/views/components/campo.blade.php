@props(['nombre', 'etiqueta', 'tipo' => 'text', 'ayuda' => null])
{{-- Campo de texto con su etiqueta y su error; los demás atributos van al input --}}
<div>
    <label for="campo-{{ $nombre }}" class="etiqueta">{{ $etiqueta }}</label>
    <input id="campo-{{ $nombre }}" type="{{ $tipo }}" name="{{ $nombre }}" value="{{ old($nombre) }}" {{ $attributes->class('campo') }}
        @error($nombre) aria-invalid="true" aria-describedby="error-{{ $nombre }}" @enderror>
    @if ($ayuda) <p class="ayuda">{{ $ayuda }}</p> @endif
    @error($nombre) <p id="error-{{ $nombre }}" class="error-campo">{{ $message }}</p> @enderror
</div>
