<?php

namespace App\Enums;

// Tema de una obra ('tema' en resources/contenido/obras.php). Para añadir uno basta con un caso nuevo aquí
enum Tema: string
{
    use ConValores;

    case Retrato = 'retrato';
    case Paisaje = 'paisaje';
    case Abstracto = 'abstracto';
    case Urbano = 'urbano';
    case Otro = 'otro';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Retrato => 'Retrato',
            self::Paisaje => 'Paisaje',
            self::Abstracto => 'Abstracto',
            self::Urbano => 'Urbano',
            self::Otro => 'Otro',
        };
    }
}
