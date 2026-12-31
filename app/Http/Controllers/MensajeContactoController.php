<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnviarMensajeContactoRequest;
use App\Notifications\MensajeContacto;
use App\Support\Buzon;
use Illuminate\Http\RedirectResponse;

// Formulario de /contacto: el mensaje llega por email al artista. No se guarda nada.
class MensajeContactoController extends Controller
{
    public function __invoke(EnviarMensajeContactoRequest $request): RedirectResponse
    {
        $datos = $request->safe()->only(['nombre', 'email', 'mensaje']);
        $volver = redirect()->to(route('paginas.contacto').'#formulario-contacto');

        $error = Buzon::entregar(new MensajeContacto($datos['nombre'], $datos['email'], $datos['mensaje']));

        return $error
            ? $volver->withInput()->with('error', $error)
            : $volver->with('success', '¡Gracias! Tu mensaje ha llegado. Te responderé lo antes posible.');
    }
}
