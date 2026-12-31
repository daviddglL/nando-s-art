<?php

namespace App\Http\Controllers;

use App\Galeria\Taller;
use App\Http\Requests\InscribirseClaseRequest;
use App\Notifications\InscripcionClase;
use App\Support\Buzon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Inscripción a las clases y talleres (/clases): la solicitud llega por email al artista. No se guarda nada.
class ClasesController extends Controller
{
    public function mostrar(Request $request): View
    {
        $clases = Taller::conInscripcion();
        $pedida = $this->textoDeLaUrl($request, 'clase');

        return view('clases', [
            'clases' => $clases,
            // Desde el carrusel se llega con ?clase=slug y sale ya elegida; si solo hay una, también
            'elegida' => $clases->has($pedida) ? $pedida : ($clases->count() === 1 ? $clases->keys()->first() : null),
        ]);
    }

    public function inscribirse(InscribirseClaseRequest $request): RedirectResponse
    {
        $clase = Taller::conInscripcion()->get($request->string('clase')->toString());
        abort_if($clase === null, 404); // la validación ya lo comprueba

        $error = Buzon::entregar(new InscripcionClase(
            $clase->titulo,
            $request->string('nombre')->toString(),
            $request->string('email')->toString(),
            $request->string('telefono')->toString(),
            $request->string('mensaje')->toString(),
        ));

        return $error
            ? to_route('clases')->withInput()->with('error', $error)
            : to_route('clases')->with('success', "¡Gracias! He recibido tu solicitud para «{$clase->titulo}». Te escribiré para confirmarte la plaza.");
    }
}
