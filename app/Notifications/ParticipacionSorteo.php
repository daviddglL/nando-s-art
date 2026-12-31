<?php

namespace App\Notifications;

use App\Support\Markdown;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

// Aviso al artista: alguien participa en el sorteo del mes desde /sorteo
class ParticipacionSorteo extends Notification
{
    public function __construct(public string $mes, public string $obra, public string $nombre, public string $email) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            // Siempre empieza igual: buscando «Sorteo enero 2027» en el correo salen todos los participantes del mes
            ->subject("Sorteo {$this->mes}: {$this->nombre}")
            ->replyTo($this->email, $this->nombre)
            ->greeting('Nueva participación en el sorteo')
            ->line('Sorteo: '.Markdown::escapar($this->mes).', «'.Markdown::escapar($this->obra).'»')
            ->line('Nombre: '.Markdown::escapar($this->nombre))
            ->line('Email: '.Markdown::escapar($this->email))
            ->line('Ha aceptado las bases. Guarda este correo hasta el sorteo: la web no guarda la lista.')
            ->salutation('Nando\'s Art');
    }
}
