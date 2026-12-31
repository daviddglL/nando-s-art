<?php

namespace App\Galeria;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Página de texto de resources/contenido/paginas.php. Cada bloque de ese fichero es una página con su propia
 * dirección (/sobre-mi, /contacto…) y sale en el menú, el pie y el sitemap: para añadir una, basta con un bloque nuevo.
 */
final class Pagina
{
    public const SOBRE_MI = 'sobre-mi';

    public const CONTACTO = 'contacto';

    // Direcciones que ya usa la web: una página con este slug no se vería nunca
    public const RESERVADAS = ['galeria', 'obras', 'clases', 'sorteo', 'api', 'sitemap.xml', 'robots.txt', 'frase-proxy', 'up', 'build', 'images'];

    public function __construct(
        public readonly string $slug,
        public readonly string $titulo,
        public readonly string $contenido,
        public readonly ?string $foto = null,
        public readonly ?string $email = null,
        public readonly ?string $telefono = null,
        public readonly ?string $instagram = null,
        public readonly ?string $ubicacion = null,
    ) {}

    /**
     * Todas las páginas, por slug y en el orden del fichero.
     *
     * @return Collection<string, self>
     */
    public static function todas(): Collection
    {
        return once(fn () => collect(Contenido::leer(Contenido::ruta('paginas')))
            ->map(fn (array $datos, string $slug) => self::desdeArray($slug, $datos)));
    }

    public static function leer(string $slug): self
    {
        return self::todas()->get($slug)
            ?? throw new InvalidArgumentException("La página «{$slug}» no está en resources/contenido/paginas.php");
    }

    /**
     * @param  array<string, string|null>  $datos
     */
    public static function desdeArray(string $slug, array $datos): self
    {
        if (! preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $slug) || in_array($slug, self::RESERVADAS, true)) {
            throw new InvalidArgumentException("La página «{$slug}» de resources/contenido/paginas.php necesita otro nombre: solo minúsculas, números y guiones, y que no sea ".implode(', ', self::RESERVADAS));
        }

        $texto = fn (string $campo) => ($datos[$campo] ?? null) ?: null;

        return new self(
            slug: $slug,
            titulo: $texto('titulo') ?? Str::headline($slug),
            contenido: (string) $texto('contenido'),
            foto: $texto('foto'),
            email: $texto('email'),
            telefono: $texto('telefono'),
            instagram: $texto('instagram'),
            ubicacion: $texto('ubicacion'),
        );
    }

    public function nombreRuta(): string
    {
        return 'paginas.'.$this->slug;
    }

    public function url(): string
    {
        return route($this->nombreRuta());
    }

    // Vista propia (resources/views/paginas/{slug}.blade.php) si la hay; si no, la genérica de texto
    public function vista(): string
    {
        return view()->exists('paginas.'.$this->slug) ? 'paginas.'.$this->slug : 'paginas.texto';
    }

    // La foto va en public/images/
    public function fotoUrl(): ?string
    {
        return $this->foto ? asset('images/'.rawurlencode($this->foto)) : null;
    }

    // Para la meta description: el primer trozo del texto, sin saltos de línea
    public function resumen(): string
    {
        return Str::limit((string) Str::of($this->contenido)->squish(), 155);
    }

    // El primer párrafo (sale en la portada)
    public function primerParrafo(int $limite = 420): string
    {
        return Str::limit(Str::before(trim($this->contenido)."\n\n", "\n\n"), $limite);
    }

    // Enlace tel: solo con los dígitos y el + inicial
    public function telefonoEnlace(): ?string
    {
        return $this->telefono ? 'tel:'.preg_replace('/[^\d+]/', '', $this->telefono) : null;
    }

    // «@usuario» a partir del enlace de Instagram
    public function usuarioInstagram(): ?string
    {
        return $this->instagram ? '@'.trim(Str::after($this->instagram, 'instagram.com/'), '/') : null;
    }
}
