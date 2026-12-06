<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class CustomVerifyEmail extends VerifyEmail
{
    public function toMail($notifiable): MailMessage
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Vérifiez votre adresse e-mail TraceVerte')
            ->greeting('Bienvenue dans TraceVerte')
            ->line('Confirmez votre adresse e-mail pour accéder à votre espace sécurisé.')
            ->action('Vérifier mon adresse e-mail', $verificationUrl)
            ->line('Si vous n’avez pas créé de compte TraceVerte, aucune action supplémentaire n’est nécessaire.')
            ->salutation('La ferme à l’assiette, en toute transparence — TraceVerte');
    }
}
