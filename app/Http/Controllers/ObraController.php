<?php

namespace App\Http\Controllers;

use App\Galeria\Catalogo;
use Illuminate\View\View;

class ObraController extends Controller
{
    // Ficha pública de una obra (/obras/{slug})
    public function __invoke(Catalogo $catalogo, string $slug): View
    {
        $obra = $catalogo->buscar($slug) ?? abort(404);

        return view('obras.show', [
            'obra' => $obra,
            'relacionadas' => $catalogo->relacionadas($obra),
        ]);
    }
}
