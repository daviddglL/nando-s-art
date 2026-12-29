<?php

namespace App\Http\Controllers;

use App\Galeria\Catalogo;
use App\Galeria\Pagina;
use App\Galeria\Taller;
use Illuminate\View\View;

// Portada (/): presentación del artista (de su página «Sobre mí»), el carrusel de talleres y las obras destacadas
class PortadaController extends Controller
{
    public function __invoke(Catalogo $catalogo): View
    {
        return view('landing', [
            'destacadas' => $catalogo->destacadas(),
            'talleres' => Taller::vigentes(),
            'sobreMi' => Pagina::leer(Pagina::SOBRE_MI),
            'contacto' => Pagina::leer(Pagina::CONTACTO),
        ]);
    }
}
