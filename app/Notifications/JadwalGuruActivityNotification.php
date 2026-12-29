<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class JadwalGuruActivityNotification extends Notification
{
    use Queueable;

    protected $action;
    protected $jadwal;

    /**
     * Create a new notification instance.
     */
    public function __construct($action, $jadwal)
    {
        $this->action = $action;
        $this->jadwal = $jadwal;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toDatabase($notifiable)
    {
        $jadwal = $this->jadwal;

        // pastikan relasi ada
        $jadwal->loadMissing(['guru', 'mapel', 'kelas', 'sesi']);

        $guruNama  = $jadwal->guru?->nama ?? '-';
        $mapelNama = $jadwal->mapel?->nama_mapel ?? '-';
        $kelasNama  = $jadwal->kelas?->nama_kelas ?? '-';
        $sesi       = $jadwal->sesi->nama?? '-';

        $tanggal = $jadwal->tanggal
            ? \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d F Y')
            : '-';
        $messages = [
            'insert' => [
                'message' =>
                'Jadwal guru <strong>' . $guruNama . '</strong><br>' .
                    'Mapel <b>' . $mapelNama . '</b> · Kelas <b>' . $kelasNama . '</b><br>' .
                    'Tanggal <b>' . $tanggal . '</b> · Sesi <b>' . $sesi . '</b> ' .
                    'telah <b>ditambahkan</b>.',
                'icon' => 'bi bi-calendar-plus',
                'color' => 'success',
            ],
            'update' => [
                'message' =>
                'Jadwal guru <strong>' . $guruNama . '</strong> telah <b>diubah</b><br>' .
                    'Mapel <b>' . $mapelNama . '</b> · Kelas <b>' . $kelasNama . '</b><br>' .
                    'Tanggal <b>' . $tanggal . '</b> · Sesi <b>' . $sesi . '</b>.',
                'icon' => 'bi bi-calendar-check',
                'color' => 'warning',
            ],
            'delete' => [
                'message' =>
                'Jadwal guru <strong>' . $guruNama . '</strong><br>' .
                    'Mapel <b>' . $mapelNama . '</b> · Kelas <b>' . $kelasNama . '</b><br>' .
                    'Tanggal <b>' . $tanggal . '</b> · Sesi <b>' . $sesi . '</b> ' .
                    'telah <b>dihapus</b>.',
                'icon' => 'bi bi-calendar-x',
                'color' => 'danger',
            ],
        ];

        $info = $messages[$this->action];

        return [
            'title' => 'Aktivitas Jadwal Guru',
            'message' => $info['message'],
            'icon' => $info['icon'],
            'color' => $info['color'],
            'action' => $this->action,
            'jadwal_id' => $jadwal->id,
            'by_user' => auth()->user()->name ?? null,
        ];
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
