<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;


class DemandeLogementAcceptee extends Notification
{
    use Queueable;

    protected $etudiant;

    public function __construct($etudiant)
    {
        $this->etudiant = $etudiant;
    }

    public function via($notifiable)
    {
        return ['mail', 'database']; // ou ['database', 'mail'] si tu veux aussi enregistrer en DB
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Votre demande de logement a été acceptée')
                    ->greeting('Bonjour ' . $this->etudiant->prenom)
                    ->line('Nous vous informons que votre demande de logement a été acceptée.')
                    ->action('Voir ma demande', url('/etudiant/demandes'))
                    ->line('Merci de votre confiance !');
    }

     public function toDatabase($notifiable)
    {
        return [
            'message' => 'Votre demande de logement a été acceptée.',
            'etudiant_id' => $this->etudiant->etudiant_id,
            'url' => url('/etudiant/chambre'),
        ];
    }
}