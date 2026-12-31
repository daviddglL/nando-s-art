@props(['nombre'])
{{-- Casilla obligatoria; el texto va dentro --}}
<div>
    <label class="flex items-start gap-3 text-sm text-tinta-suave cursor-pointer">
        <input type="checkbox" name="{{ $nombre }}" value="1" required @checked(old($nombre)) class="mt-0.5 size-5 shrink-0 accent-acento">
        <span>{{ $slot }}</span>
    </label>
    @error($nombre) <p class="error-campo">{{ $message }}</p> @enderror
</div>
