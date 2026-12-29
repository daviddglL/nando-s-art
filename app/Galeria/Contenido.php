<?php

namespace App\Galeria;

use InvalidArgumentException;

/**
 * Lee los ficheros de resources/contenido/ (obras, páginas, talleres): cada uno devuelve un array de PHP.
 * Así se edita la web sin base de datos ni panel, y con OPcache leerlos no cuesta nada.
 */
final class Contenido
{
    public static function ruta(string $nombre): string
    {
        return resource_path("contenido/{$nombre}.php");
    }

    /**
     * @return array<array-key, mixed>
     */
    public static function leer(string $ruta): array
    {
        $datos = is_file($ruta) ? require $ruta : null;

        return is_array($datos)
            ? $datos
            : throw new InvalidArgumentException("{$ruta} no existe o no devuelve una lista (return [ ... ];)");
    }
}
