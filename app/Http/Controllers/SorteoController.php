<?php

namespace App\Http\Controllers;

use App\Galeria\Catalogo;
use App\Galeria\Sorteo;
use App\Http\Requests\ParticiparSorteoRequest;
use App\Notifications\ParticipacionSorteo;
use App\Support\Buzon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

// Sorteo mensual de una obra (/sorteo): cada participación llega por email al artista. No se guarda nada.
class SorteoController extends Controller
{
    public function mostrar(Catalogo $catalogo): View
    {
        return view('sorteo', ['sorteo' => Sorteo::actual($catalogo), 'bases' => Sorteo::bases()]);
    }

    public function participar(ParticiparSorteoRequest $request): RedirectResponse
    {
        $sorteo = $request->sorteo();
        abort_if($sorteo === null, 404); // sin sorteo la validación ya falla

        $error = Buzon::entregar(new ParticipacionSorteo(
            $sorteo->nombre(),
            $sorteo->obra->titulo,
            $request->string('nombre')->toString(),
            $request->string('email')->toString(),
        ));

        return $error
            ? to_route('sorteo')->withInput()->with('error', $error)
            : to_route('sorteo')->with('success', "¡Ya participas en el sorteo de {$sorteo->nombre()}! Si ganas, te escribiré al email que has puesto.");
    }
}
