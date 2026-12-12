<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PelangganBaruNotification extends Notification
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
            ->subject('Selamat Bergabung sebagai Member LaFemme Florist!')
            ->greeting('Halo, ' . $notifiable->nama_pelanggan . '!')
            ->line('Selamat! Data Anda telah terdaftar sebagai pelanggan resmi LaFemme Florist.')
            ->line('Nama: ' . $notifiable->nama_pelanggan)
            ->line('Email: ' . $notifiable->email)
            ->line('No. HP: ' . $notifiable->no_hp)
            ->action('Lihat Katalog Buket', url('/'))
            ->salutation('Terima kasih, LaFemme Florist');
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
