<?php

namespace App\Galeria;

use App\Enums\Tecnica;
use App\Enums\Tema;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Las obras de la galería, leídas de resources/contenido/obras.php (sin base de datos).
 * Se registra como singleton (AppServiceProvider): el fichero se lee una vez por petición.
 */
class Catalogo
{
    // Obras destacadas que caben en la portada
    public const MAX_DESTACADAS = 6;

    /** @var Collection<int, Obra>|null */
    private ?Collection $obras = null;

    /** @var Collection<string, Obra>|null las mismas, por slug (buscar una no recorre la lista) */
    private ?Collection $porSlug = null;

    public function __construct(private readonly string $fichero) {}

    /**
     * Todas las obras, en el orden del fichero.
     *
     * @return Collection<int, Obra>
     */
    public function todas(): Collection
    {
        if ($this->obras !== null) {
            return $this->obras;
        }

        $obras = collect(array_values(Contenido::leer($this->fichero)))->map(fn (array $obra) => Obra::desdeArray($obra));

        $repetidos = $obras->countBy('slug')->filter(fn (int $veces) => $veces > 1)->keys();
        if ($repetidos->isNotEmpty()) {
            throw new InvalidArgumentException('Hay obras con el mismo slug: '.$repetidos->implode(', '));
        }

        $this->porSlug = $obras->keyBy('slug');

        return $this->obras = $obras;
    }

    public function buscar(string $slug): ?Obra
    {
        $this->todas();

        return $this->porSlug?->get($slug);
    }

    /**
     * Las que tienen 'destacada' => true, como mucho MAX_DESTACADAS (salen en la portada).
     *
     * @return Collection<int, Obra>
     */
    public function destacadas(): Collection
    {
        return $this->todas()->where('destacada', true)->take(self::MAX_DESTACADAS)->values();
    }

    /**
     * Otras obras de la misma técnica, para seguir navegando desde una ficha.
     *
     * @return Collection<int, Obra>
     */
    public function relacionadas(Obra $obra, int $cuantas = 4): Collection
    {
        return $this->todas()
            ->filter(fn (Obra $otra) => $otra->tecnica === $obra->tecnica && $otra->slug !== $obra->slug)
            ->take($cuantas)
            ->values();
    }

    /**
     * Filtros de la galería: técnica, tema y texto (en el título o la descripción, sin distinguir mayúsculas ni tildes).
     *
     * @return Collection<int, Obra>
     */
    public function filtrar(?Tecnica $tecnica = null, ?Tema $tema = null, string $busqueda = ''): Collection
    {
        $texto = self::normalizar($busqueda);

        return $this->todas()
            ->when($tecnica, fn (Collection $obras) => $obras->where('tecnica', $tecnica))
            ->when($tema, fn (Collection $obras) => $obras->where('tema', $tema))
            ->when($texto !== '', fn (Collection $obras) => $obras->filter(
                fn (Obra $obra) => str_contains(self::normalizar($obra->titulo.' '.$obra->descripcion), $texto),
            ))
            ->values();
    }

    private static function normalizar(string $texto): string
    {
        return Str::lower(Str::ascii(trim($texto)));
    }
}
