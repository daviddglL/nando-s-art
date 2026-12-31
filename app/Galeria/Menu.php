<?php

namespace App\Galeria;

/**
 * Enlaces del menú principal y del pie: Inicio, Galería, Clases, Sorteo y una entrada por cada página de
 * resources/contenido/paginas.php, en su orden. Una página nueva sale aquí sola.
 */
final class Menu
{
    /**
     * @return list<array{ruta: string, texto: string, activa: list<string>}> activa: rutas que lo marcan como página actual
     */
    public static function enlaces(): array
    {
        return [
            ['ruta' => 'landing', 'texto' => 'Inicio', 'activa' => ['landing']],
            ['ruta' => 'galeria', 'texto' => 'Galería', 'activa' => ['galeria', 'obras.*']],
            ['ruta' => 'clases', 'texto' => 'Clases', 'activa' => ['clases']],
            ['ruta' => 'sorteo', 'texto' => 'Sorteo', 'activa' => ['sorteo']],
            ...Pagina::todas()->map(fn (Pagina $pagina) => [
                'ruta' => $pagina->nombreRuta(),
                'texto' => $pagina->titulo,
                'activa' => [$pagina->nombreRuta()],
            ])->values()->all(),
        ];
    }
}
