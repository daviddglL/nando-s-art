@php
    // Los datos de contacto salen de resources/contenido/paginas.php
    $contacto = \App\Galeria\Pagina::leer(\App\Galeria\Pagina::CONTACTO);
@endphp
<footer class="bg-noche text-white/75 rounded-t-[1.75rem] sm:rounded-t-[2.5rem]">
    <div class="contenedor py-16 lg:py-24 grid gap-12 md:grid-cols-[2fr_1fr_1fr]">
        <div>
            <p class="font-display text-4xl md:text-6xl font-extrabold leading-none tracking-tight text-white [font-stretch:112%]">Encarga tu cuadro</p>
            <a href="{{ route('paginas.contacto') }}" class="btn btn-acento mt-8">Pedir un presupuesto</a>
        </div>

        <div>
            <h2 class="text-base font-semibold tracking-normal text-white mb-4 [font-stretch:100%]">La web</h2>
            <ul class="space-y-2 pointer-coarse:space-y-0">
                <li><a href="{{ route('galeria') }}" class="hover:text-white pointer-coarse:inline-block pointer-coarse:py-2.5">Galería</a></li>
                <li><a href="{{ route('paginas.sobre-mi') }}" class="hover:text-white pointer-coarse:inline-block pointer-coarse:py-2.5">Sobre mí</a></li>
                <li><a href="{{ route('paginas.contacto') }}" class="hover:text-white pointer-coarse:inline-block pointer-coarse:py-2.5">Contacto</a></li>
            </ul>
        </div>

        <div>
            <h2 class="text-base font-semibold tracking-normal text-white mb-4 [font-stretch:100%]">Contacto</h2>
            <ul class="space-y-2 pointer-coarse:space-y-0">
                @if ($contacto->email)
                    <li><a href="mailto:{{ $contacto->email }}" class="hover:text-white break-all pointer-coarse:inline-block pointer-coarse:py-2.5">{{ $contacto->email }}</a></li>
                @endif
                @if ($contacto->instagram)
                    <li>
                        <a href="{{ $contacto->instagram }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 hover:text-white pointer-coarse:py-2.5" aria-label="Instagram de Nando's Art ({{ $contacto->usuarioInstagram() }})">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5A4.25 4.25 0 0 0 7.75 20.5h8.5A4.25 4.25 0 0 0 20.5 16.25v-8.5A4.25 4.25 0 0 0 16.25 3.5h-8.5zm4.25 3.25a5.25 5.25 0 1 1 0 10.5 5.25 5.25 0 0 1 0-10.5zm0 1.5a3.75 3.75 0 1 0 0 7.5 3.75 3.75 0 0 0 0-7.5zm6 1.25a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/></svg>
                            {{ $contacto->usuarioInstagram() }}
                        </a>
                    </li>
                @endif
                @if ($contacto->ubicacion)
                    <li>{{ $contacto->ubicacion }}</li>
                @endif
            </ul>
        </div>
    </div>
    <div class="border-t border-white/20">
        <div class="contenedor py-6 flex flex-col sm:flex-row gap-2 justify-between text-sm text-white/60">
            <p>© {{ date('Y') }} Nando's Art · Fernando Delgado. Todos los derechos reservados.</p>
            <p>Acuarela, óleo, rotulador y dibujo. Obras originales y por encargo.</p>
        </div>
    </div>
</footer>
