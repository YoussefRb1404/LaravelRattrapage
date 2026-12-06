<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class CustomResetPassword extends ResetPassword
{
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Réinitialisez votre mot de passe TraceVerte')
            ->greeting('Bonjour')
            ->line('Vous recevez cet e-mail après une demande de réinitialisation du mot de passe de votre compte TraceVerte.')
            ->action('Réinitialiser mon mot de passe', url(route('password.reset', ['token' => $this->token, 'email' => $notifiable->getEmailForPasswordReset()], false)))
            ->line('Ce lien expirera dans 60 minutes.')
            ->line('Si vous n’avez pas demandé cette réinitialisation, ignorez simplement cet e-mail.')
            ->salutation('TraceVerte — Transparence de la ferme à l’assiette');
    }
}
