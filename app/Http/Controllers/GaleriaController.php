<?php

namespace App\Http\Controllers;

use App\Enums\Tecnica;
use App\Enums\Tema;
use App\Galeria\Catalogo;
use App\Galeria\Obra;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

// La galería: la página (/galeria) y la API que la rellena (/api/obras), con los mismos filtros en la URL:
// ?estilo=oleo&categoria=retrato&q=gato. Un valor que no existe se ignora; sin estilo se ven todas las obras
class GaleriaController extends Controller
{
    public function index(Request $request): View
    {
        return view('galeria', $this->filtros($request));
    }

    public function api(Request $request, Catalogo $catalogo): JsonResponse
    {
        $obras = $catalogo->filtrar(...$this->filtros($request));

        return response()->json(['data' => $obras->map(fn (Obra $obra) => $obra->paraApi())->all()]);
    }

    /**
     * @return array{tecnica: ?Tecnica, tema: ?Tema, busqueda: string}
     */
    private function filtros(Request $request): array
    {
        return [
            'tecnica' => Tecnica::tryFrom($this->textoDeLaUrl($request, 'estilo')),
            'tema' => Tema::tryFrom($this->textoDeLaUrl($request, 'categoria')),
            'busqueda' => Str::limit(trim($this->textoDeLaUrl($request, 'q')), 100, ''),
        ];
    }
}
