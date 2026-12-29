<?php

namespace App\Enums;

// Técnica de una obra ('tecnica' en resources/contenido/obras.php). Es la única lista: los filtros,
// la API y los colores de la galería salen de aquí. Para añadir una basta con un caso nuevo y sus colores
enum Tecnica: string
{
    use ConValores;

    case Acuarela = 'acuarela';
    case Rotulador = 'rotulador';
    case Oleo = 'oleo';
    case Sketch = 'sketch';
    case Papel = 'papel';
    case Lienzo = 'lienzo';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Acuarela => 'Acuarela',
            self::Rotulador => 'Rotulador',
            self::Oleo => 'Óleo',
            self::Sketch => 'Sketch',
            self::Papel => 'Papel',
            self::Lienzo => 'Lienzo',
        };
    }

    // Tinte del papel de la galería cuando esta técnica está seleccionada
    public function fondo(): string
    {
        return match ($this) {
            self::Acuarela => 'bg-[#e6eef1]',
            self::Rotulador => 'bg-[#f2ecd6]',
            self::Oleo => 'bg-[#f2e1da]',
            self::Sketch => 'bg-[#eae8e3]',
            self::Papel => 'bg-[#e5ece0]',
            self::Lienzo => 'bg-[#ebe4ee]',
        };
    }

    // Clases del botón de filtro cuando está activo: un tono oscuro del mismo color que el tinte
    public function clasesBoton(): string
    {
        return match ($this) {
            self::Acuarela => 'bg-[#2c5870] text-white hover:bg-[#21465a]',
            self::Rotulador => 'bg-[#76590f] text-white hover:bg-[#5e470b]',
            self::Oleo => 'bg-[#8c3d1f] text-white hover:bg-[#713118]',
            self::Sketch => 'bg-[#3a3732] text-white hover:bg-[#25231f]',
            self::Papel => 'bg-[#44603d] text-white hover:bg-[#354c30]',
            self::Lienzo => 'bg-[#5a3e6a] text-white hover:bg-[#473153]',
        };
    }
}
