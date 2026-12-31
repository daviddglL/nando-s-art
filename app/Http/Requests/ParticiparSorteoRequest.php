<?php

namespace App\Http\Requests;

use App\Galeria\Catalogo;
use App\Galeria\Sorteo;
use Illuminate\Validation\Rule;

// Participar en el sorteo del mes desde /sorteo
class ParticiparSorteoRequest extends FormularioPublicoRequest
{
    public function sorteo(): ?Sorteo
    {
        return Sorteo::actual(app(Catalogo::class));
    }

    public function rules(): array
    {
        return [
            ...parent::rules(),
            // El del formulario: si el sorteo ha cerrado con la página abierta, no se apunta a nadie al siguiente sin saberlo
            'mes' => ['required', 'string', Rule::in(array_filter([$this->sorteo()?->clave()]))],
            'bases' => 'accepted',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'mes.*' => 'Ese sorteo ya ha terminado.',
            'bases.accepted' => 'Para participar tienes que aceptar las bases.',
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('sorteo').'#formulario';
    }
}
