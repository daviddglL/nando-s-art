<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Lo común a los formularios de la web: cualquiera puede enviarlos, sin cuenta.
// El límite está en el throttle 'contacto' y en el campo trampa
abstract class FormularioPublicoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            // Campo trampa (honeypot): está oculto, así que solo lo rellenan los bots
            'web' => 'prohibited',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['nombre' => 'nombre', 'mensaje' => 'mensaje', 'telefono' => 'teléfono', 'clase' => 'clase'];
    }
}
