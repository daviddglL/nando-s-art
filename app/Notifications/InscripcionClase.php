<?php

namespace App\Notifications;

use App\Support\Markdown;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

// Aviso al artista: alguien pide plaza en una clase o taller desde /clases
class InscripcionClase extends Notification
{
    public function __construct(
        public string $clase,
        public string $nombre,
        public string $email,
        public string $telefono = '',
        public string $mensaje = '',
    ) {}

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
            ->subject("Inscripción a «{$this->clase}»: {$this->nombre}")
            ->replyTo($this->email, $this->nombre)
            ->greeting('Nueva inscripción')
            ->line('Clase: '.Markdown::escapar($this->clase))
            ->line('Nombre: '.Markdown::escapar($this->nombre))
            ->line('Email: '.Markdown::escapar($this->email))
            ->lineIf($this->telefono !== '', 'Teléfono: '.Markdown::escapar($this->telefono))
            ->lineIf($this->mensaje !== '', '«'.Markdown::escapar($this->mensaje).'»')
            ->line('Para confirmarle la plaza, responde a este correo.')
            ->salutation('Nando\'s Art');
    }
}
