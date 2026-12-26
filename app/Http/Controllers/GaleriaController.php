<?php

namespace App\Http\Controllers;

use App\Enums\Category;
use App\Enums\Style;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GaleriaController extends Controller
{
    // Los filtros llegan en la URL (/galeria?estilo=oleo&categoria=retrato&q=gato) para poder compartirlos;
    // un valor que no existe se ignora. Sin estilo se ven todas las obras (botón «Todas»)
    public function index(Request $request)
    {
        return view('galeria', [
            'estilo' => Style::tryFrom($this->textoDeLaUrl($request, 'estilo')),
            'categoria' => Category::tryFrom($this->textoDeLaUrl($request, 'categoria')),
            'busqueda' => Str::limit(trim($this->textoDeLaUrl($request, 'q')), 100, ''),
        ]);
    }
}
