<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingPaymentStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public const PAID = 'paid';

    public const FAILED = 'failed';

    public const PAID_AFTER_CANCELLATION = 'paid_after_cancellation';

    public function __construct(
        private readonly Booking $booking,
        public readonly string $outcome,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->greeting('Halo '.$notifiable->name)
            ->line('Destinasi: '.$this->booking->wisata_nama)
            ->line('Kode pesanan: '.$this->booking->code)
            ->line('Total: Rp '.number_format($this->booking->total_price, 0, ',', '.'));

        if ($this->outcome === self::PAID_AFTER_CANCELLATION) {
            return $message
                ->subject('Pembayaran diterima setelah pesanan dibatalkan')
                ->line('Pembayaran masuk setelah pesanan dibatalkan. Status pesanan tetap dibatalkan.')
                ->line('Silakan hubungi pengelola situs untuk tindak lanjut pengembalian dana.');
        }

        if ($this->outcome === self::PAID) {
            return $message
                ->subject('Pembayaran pesanan berhasil')
                ->line('Pembayaran berhasil diterima dan tiket Anda sudah aktif.')
                ->line('Tanggal kunjungan: '.$this->booking->visit_date->format('d/m/Y'))
                ->action('Lihat pesanan', route('bookings.index'));
        }

        return $message
            ->subject('Pembayaran pesanan belum berhasil')
            ->line('Pembayaran tidak berhasil atau sudah kedaluwarsa. Pesanan belum aktif.')
            ->line('Silakan buka aplikasi untuk melihat status pesanan dan memesan kembali jika diperlukan.')
            ->action('Lihat pesanan', route('bookings.index'));
    }
}
