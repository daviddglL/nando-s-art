<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\HttpClientException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

// Frase del día de la portada. Se cachea hasta medianoche y no deja la página colgada si el servicio externo falla.
// El fallo también se recuerda unos minutos: si no, cada visita esperaría 3 segundos y muchas a la vez tumbarían la web.
class FraseController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $frase = Cache::get('frase-del-dia');

        if (! $frase && ! Cache::has('frase-del-dia-fallo')) {
            try {
                $response = Http::timeout(3)->get('https://frasedeldia.azurewebsites.net/api/phrase');
                $frase = $response->successful() ? $this->limpiar($response->json()) : null;
            } catch (HttpClientException $e) {
                report($e);
            }

            $frase
                ? Cache::put('frase-del-dia', $frase, now()->endOfDay())
                : Cache::put('frase-del-dia-fallo', true, now()->addMinutes(10));
        }

        return $frase
            ? response()->json($frase)
            : response()->json(['message' => 'No se pudo cargar la frase del día'], 503);
    }

    /**
     * Del servicio externo solo se aceptan dos textos cortos: si algún día responde otra cosa, no llega a la web.
     *
     * @return array{phrase: string, author: string|null}|null
     */
    private function limpiar(mixed $datos): ?array
    {
        $frase = is_array($datos) ? ($datos['phrase'] ?? null) : null;
        if (! is_string($frase) || trim($frase) === '' || mb_strlen($frase) > 500) {
            return null;
        }

        $autor = $datos['author'] ?? null;

        return ['phrase' => $frase, 'author' => is_string($autor) ? mb_substr($autor, 0, 100) : null];
    }
}
