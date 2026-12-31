<?php

namespace App\Support;

use App\Galeria\Pagina;
use Illuminate\Notifications\Notification as Aviso;
use Illuminate\Support\Facades\Notification;
use RuntimeException;
use Throwable;

// El correo del artista: aquí llegan los formularios de la web (contacto, sorteo y clases). No se guarda nada.
final class Buzon
{
    // Se envía en el momento (sin colas): devuelve null si ha llegado y, si no, qué decirle a quien escribe
    public static function entregar(Aviso $aviso): ?string
    {
        // CONTACTO_EMAIL en .env y, si no, el email público de resources/contenido/paginas.php
        $emailPublico = Pagina::leer(Pagina::CONTACTO)->email;
        $destino = config('contacto.email') ?: $emailPublico;

        try {
            if (! $destino) {
                throw new RuntimeException('No hay adónde enviar los formularios de la web: falta CONTACTO_EMAIL');
            }

            Notification::route('mail', $destino)->notifyNow($aviso);

            return null;
        } catch (Throwable $e) {
            report($e);

            return 'No se ha podido enviar el mensaje. Inténtalo dentro de un rato'
                .($emailPublico ? " o escríbeme directamente a {$emailPublico}" : '').'.';
        }
    }
}
