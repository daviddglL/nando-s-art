<?php

namespace App\Galeria;

use App\Enums\Tecnica;
use App\Enums\Tema;
use Illuminate\Support\Collection;
use InvalidArgumentException;

// Una obra de la galería, tal como está escrita en resources/contenido/obras.php
final class Obra
{
    use TieneImagen;

    private const OBLIGATORIOS = ['slug', 'titulo', 'descripcion', 'tecnica', 'tema', 'alto', 'ancho', 'imagen'];

    /**
     * @param  Collection<int, Foto>  $imagenes  fotos adicionales (detalles, otros ángulos)
     */
    public function __construct(
        public readonly string $slug,
        public readonly string $titulo,
        public readonly string $descripcion,
        public readonly Tecnica $tecnica,
        public readonly Tema $tema,
        public readonly float $alto,
        public readonly float $ancho,
        public readonly string $imagen,
        public readonly ?int $anio = null,
        public readonly ?float $precio = null,
        public readonly bool $vendida = false,
        public readonly bool $destacada = false,
        public readonly Collection $imagenes = new Collection,
    ) {}

    /**
     * Crea la obra a partir de un bloque del fichero de contenido. Si falta algo o está mal escrito,
     * lanza una excepción que dice qué obra y qué campo hay que corregir.
     *
     * @param  array<string, mixed>  $datos
     */
    public static function desdeArray(array $datos): self
    {
        $nombre = $datos['titulo'] ?? $datos['slug'] ?? 'sin título';

        foreach (self::OBLIGATORIOS as $campo) {
            if (! isset($datos[$campo]) || $datos[$campo] === '') {
                throw new InvalidArgumentException("A la obra «{$nombre}» le falta el campo «{$campo}» en resources/contenido/obras.php");
            }
        }

        return new self(
            slug: (string) $datos['slug'],
            titulo: (string) $datos['titulo'],
            descripcion: (string) $datos['descripcion'],
            tecnica: Tecnica::tryFrom((string) $datos['tecnica'])
                ?? throw new InvalidArgumentException("La técnica «{$datos['tecnica']}» de la obra «{$nombre}» no existe. Valen: ".implode(', ', Tecnica::valores())),
            tema: Tema::tryFrom((string) $datos['tema'])
                ?? throw new InvalidArgumentException("El tema «{$datos['tema']}» de la obra «{$nombre}» no existe. Valen: ".implode(', ', Tema::valores())),
            alto: (float) $datos['alto'],
            ancho: (float) $datos['ancho'],
            imagen: (string) $datos['imagen'],
            anio: isset($datos['año']) ? (int) $datos['año'] : null,
            precio: isset($datos['precio']) ? (float) $datos['precio'] : null,
            vendida: (bool) ($datos['vendida'] ?? false),
            destacada: (bool) ($datos['destacada'] ?? false),
            imagenes: collect($datos['imagenes'] ?? [])->map(fn ($imagen) => new Foto((string) $imagen))->values(),
        );
    }

    public function url(): string
    {
        return route('obras.show', $this->slug);
    }

    /**
     * La foto principal y después las adicionales, en el orden del fichero.
     *
     * @return Collection<int, Obra|Foto>
     */
    public function todasLasFotos(): Collection
    {
        /** @var Collection<int, Obra|Foto> $fotos */
        $fotos = collect([$this])->concat($this->imagenes);

        return $fotos;
    }

    // «30 × 40 cm», sin ceros de más («29,7 × 42 cm»)
    public function medidas(): string
    {
        $cm = fn (float $valor) => str_replace('.', ',', (string) $valor);

        return "{$cm($this->alto)} × {$cm($this->ancho)} cm";
    }

    public function precioTexto(): string
    {
        return $this->precio === null
            ? 'Precio a consultar'
            : number_format($this->precio, 2, ',', '.').' €';
    }

    // Fecha del fichero de la foto: el sitemap la usa como «última modificación»
    public function modificada(): ?int
    {
        return is_file($this->rutaImagen()) ? (int) filemtime($this->rutaImagen()) : null;
    }

    /**
     * Lo que la galería (resources/js/galeria) recibe de cada obra por la API.
     *
     * @return array<string, mixed>
     */
    public function paraApi(): array
    {
        return [
            'slug' => $this->slug,
            'titulo' => $this->titulo,
            'tecnica' => $this->tecnica->value,
            'tecnica_texto' => $this->tecnica->etiqueta(),
            'tema' => $this->tema->value,
            'tema_texto' => $this->tema->etiqueta(),
            'medidas' => $this->medidas(),
            'precio_texto' => $this->precioTexto(),
            'vendida' => $this->vendida,
            'imagen_url' => $this->imagenUrl(),
            'srcset' => $this->srcset(),
            'url' => $this->url(),
        ];
    }
}
