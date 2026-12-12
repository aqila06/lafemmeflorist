<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegisterResetLinkNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Registrasi Berhasil - LaFemme Florist')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Akun Anda berhasil terdaftar di LaFemme Florist.')
            ->line('Email: ' . $notifiable->email)
            ->line('Jika Anda ingin mengatur ulang kata sandi akun Anda, silakan klik tombol di bawah ini:')
            ->action('Reset Password', url('/forgot-password'))
            ->salutation('Salam hangat, LaFemme Florist');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
