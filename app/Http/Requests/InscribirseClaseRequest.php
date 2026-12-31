<?php

namespace App\Http\Requests;

use App\Galeria\Taller;
use Illuminate\Validation\Rule;

// Pedir plaza en una clase o taller desde /clases
class InscribirseClaseRequest extends FormularioPublicoRequest
{
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'clase' => ['required', 'string', Rule::in(Taller::conInscripcion()->keys())],
            'telefono' => ['nullable', 'string', 'max:30', 'regex:/^[\d\s+().-]{6,}$/'],
            'mensaje' => 'nullable|string|max:2000',
            'privacidad' => 'accepted',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'clase.required' => 'Elige una clase.',
            'clase.in' => 'Esa clase ya no admite inscripciones. Elige otra.',
            'privacidad.accepted' => 'Necesito tu permiso para usar tus datos y contestarte.',
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('clases').'#formulario';
    }
}
