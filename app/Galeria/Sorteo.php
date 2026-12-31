<?php

namespace App\Galeria;

use Carbon\CarbonImmutable;
use InvalidArgumentException;

// Sorteo mensual de una obra (resources/contenido/sorteo.php)
final class Sorteo
{
    /**
     * @param  CarbonImmutable  $mes  el día 1 de su mes
     */
    public function __construct(public readonly CarbonImmutable $mes, public readonly Obra $obra) {}

    // El primero que no ha terminado (se participa hasta el último día de su mes), o null si no queda ninguno
    public static function actual(Catalogo $catalogo, ?string $fichero = null): ?self
    {
        return collect(self::contenido($fichero)['sorteos'] ?? [])
            ->map(fn (array $datos) => self::desdeArray($datos, $catalogo))
            ->reject(fn (self $sorteo) => $sorteo->cierre()->isPast())
            ->sortBy(fn (self $sorteo) => $sorteo->clave())
            ->first();
    }

    /**
     * @return list<string>
     */
    public static function bases(?string $fichero = null): array
    {
        return array_values(self::contenido($fichero)['bases'] ?? []);
    }

    /**
     * @param  array<string, string>  $datos
     */
    public static function desdeArray(array $datos, Catalogo $catalogo): self
    {
        $mes = $datos['mes'] ?? '';
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mes)) {
            throw new InvalidArgumentException("El mes «{$mes}» de resources/contenido/sorteo.php tiene que ser como '2027-01'");
        }

        $slug = $datos['obra'] ?? '';
        $obra = $catalogo->buscar($slug)
            ?? throw new InvalidArgumentException("La obra «{$slug}» del sorteo de {$mes} no está en resources/contenido/obras.php");

        return new self(CarbonImmutable::parse($mes.'-01'), $obra);
    }

    public function cierre(): CarbonImmutable
    {
        return $this->mes->endOfMonth();
    }

    // «2027-01»
    public function clave(): string
    {
        return $this->mes->format('Y-m');
    }

    // «enero 2027»
    public function nombre(): string
    {
        return $this->mes->locale('es')->isoFormat('MMMM YYYY');
    }

    // «31 de enero»
    public function ultimoDia(): string
    {
        return $this->cierre()->locale('es')->isoFormat('D [de] MMMM');
    }

    /**
     * @return array<string, mixed>
     */
    private static function contenido(?string $fichero): array
    {
        return Contenido::leer($fichero ?? Contenido::ruta('sorteo'));
    }
}
