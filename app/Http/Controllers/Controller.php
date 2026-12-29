<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    // Parámetro de texto de la URL. Si llega como lista (?q[]=x) se ignora en vez de dar un error 500
    protected function textoDeLaUrl(Request $request, string $clave): string
    {
        $valor = $request->query($clave);

        return is_string($valor) ? $valor : '';
    }
}
