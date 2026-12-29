<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    // Parámetro de texto de la URL. Si llega como lista (?q[]=x) se ignora en vez de dar un error 500
    protected function textoDeLaUrl(Request $request, string $clave): string
    {
        $valor = $request->query($clave);

        return is_string($valor) ? $valor : '';
    }
}
