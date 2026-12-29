<?php

namespace App\Http\Controllers;

use App\Galeria\Catalogo;
use App\Galeria\Pagina;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Páginas de texto de resources/contenido/paginas.php. Cada una usa resources/views/paginas/{slug}.blade.php
// si existe y, si no, la vista genérica paginas/texto.blade.php
class PaginaController extends Controller
{
    public function __invoke(Request $request, Catalogo $catalogo, string $pagina): View
    {
        $datos = ['pagina' => Pagina::leer($pagina)];

        // Desde la ficha de una obra se llega a Contacto con ?obra=slug y el mensaje sale ya empezado
        if ($pagina === Pagina::CONTACTO) {
            $obra = $catalogo->buscar($this->textoDeLaUrl($request, 'obra'));
            $datos['mensajeInicial'] = $obra ? "Hola, me interesa la obra «{$obra->titulo}». " : '';
        }

        return view($datos['pagina']->vista(), $datos);
    }
}
