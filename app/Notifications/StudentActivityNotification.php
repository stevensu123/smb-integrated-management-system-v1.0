<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StudentActivityNotification extends Notification
{
    use Queueable;
    protected $action;
    protected $studentData;
    /**
     * Create a new notification instance.
     */
    public function __construct($action, $studentData)
    {
        $this->action = $action;
        $this->studentData = $studentData;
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
    public function toDatabase($notifiable)
    {
        $messages = [
            'insert' => [
                'message' => 'Siswa <strong>' . e($this->studentData['nama']) . '</strong> telah <b>ditambahkan</b>.',
                'icon' => 'bi bi-person-plus',
                'color' => 'success',
            ],
            'update' => [
                'message' => 'Data siswa <strong>' . e($this->studentData['nama']) . '</strong> telah <b>diubah</b>.',
                'icon' => 'bi bi-pencil-square',
                'color' => 'warning',
            ],
            'delete' => [
                'message' => 'Data siswa <strong>' . e($this->studentData['nama']) . '</strong> telah <b>dihapus</b>.',
                'icon' => 'bi bi-trash',
                'color' => 'danger',
            ],
            'status_active' => [
                'message' => 'Status siswa <strong>' . e($this->studentData['nama']) . '</strong> telah <b>diaktifkan</b>.',
                'icon' => 'bi bi-check-circle',
                'color' => 'primary',
            ],
            'status_in_active' => [
                'message' => 'Status siswa <strong>' . e($this->studentData['nama']) . '</strong> telah <b>dinonaktifkan</b>.',
                'icon' => 'bi bi-x-circle',
                'color' => 'danger',
            ],
            'status_cuti' => [
                'message' => 'Status siswa <strong>' . e($this->studentData['nama']) . '</strong> telah <b>diubah ke cuti</b>.',
                'icon' => 'bi bi-moon',
                'color' => 'secondary',
            ],
            'approved' => [ // Tambahan di sini
                'message' => 'Siswa <strong>' . e($this->studentData['nama']) . '</strong> telah <b>disetujui</b>.',
                'icon' => 'bi bi-hand-thumbs-up',
                'color' => 'info',
            ],
            'rejected' => [
    'message' => 'Siswa <strong>' . e($this->studentData['nama']) . '</strong> telah <b>ditolak</b>.',
    'icon' => 'bi bi-hand-thumbs-down',
    'color' => 'danger',
],
        ];

        $info = $messages[$this->action] ?? [
            'message' => 'Aktivitas tidak diketahui.',
            'icon' => 'bi bi-info-circle',
            'color' => 'secondary',
        ];

        return [
            'title' => 'Aktivitas Data Siswa',
            'message' => $info['message'],
            'icon' => $info['icon'],
            'color' => $info['color'],
            'action' => $this->action,
            'siswa_id' => $this->studentData['id'] ?? null,
            'by_user' => auth()->user()->name ?? null,
        ];
    }
    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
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
