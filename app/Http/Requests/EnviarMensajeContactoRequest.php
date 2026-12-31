<?php

namespace App\Http\Requests;

// Escribir al artista desde /contacto
class EnviarMensajeContactoRequest extends FormularioPublicoRequest
{
    public function rules(): array
    {
        return [...parent::rules(), 'mensaje' => 'required|string|min:10|max:5000'];
    }
}
