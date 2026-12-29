<?php

namespace App\Galeria;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use InvalidArgumentException;

// Diapositiva del carrusel «Talleres y clases» de la portada (resources/contenido/talleres.php)
final class Taller
{
    public const CARPETA = 'images/talleres';

    public function __construct(
        public readonly string $titulo,
        public readonly string $texto,
        public readonly string $imagen,
        public readonly string $alt,
        public readonly ?string $etiqueta = null,
        public readonly ?string $enlace = null,
        public readonly ?CarbonImmutable $hasta = null,
    ) {}

    /**
     * Los talleres que siguen en pie: uno con 'hasta' deja de salir al día siguiente de esa fecha.
     *
     * @return Collection<int, self>
     */
    public static function vigentes(?string $fichero = null): Collection
    {
        return collect(Contenido::leer($fichero ?? Contenido::ruta('talleres')))
            ->map(fn (array $datos) => self::desdeArray($datos))
            ->reject(fn (self $taller) => $taller->hasta?->endOfDay()->isPast() ?? false)
            ->values();
    }

    /**
     * @param  array<string, string|null>  $datos
     */
    public static function desdeArray(array $datos): self
    {
        foreach (['titulo', 'texto', 'imagen', 'alt'] as $campo) {
            if (empty($datos[$campo])) {
                $nombre = $datos['titulo'] ?? 'sin título';
                throw new InvalidArgumentException("Al taller «{$nombre}» le falta el campo «{$campo}» en resources/contenido/talleres.php");
            }
        }

        return new self(
            titulo: (string) $datos['titulo'],
            texto: (string) $datos['texto'],
            imagen: (string) $datos['imagen'],
            alt: (string) $datos['alt'],
            etiqueta: ($datos['etiqueta'] ?? null) ?: null,
            enlace: ($datos['enlace'] ?? null) ?: null,
            hasta: empty($datos['hasta']) ? null : CarbonImmutable::parse((string) $datos['hasta']),
        );
    }

    public function rutaImagen(): string
    {
        return public_path(self::CARPETA.'/'.$this->imagen);
    }

    public function imagenUrl(): string
    {
        return asset(self::CARPETA.'/'.rawurlencode($this->imagen));
    }
}
