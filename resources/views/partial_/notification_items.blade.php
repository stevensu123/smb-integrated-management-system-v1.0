@forelse ($notifications as $notification)
    @php
        $data = $notification->data ?? [];
        $isRead = $notification->read_at !== null;
    @endphp
    <a href="#"
        class="dropdown-item notification-item {{ $isRead ? '' : 'fw-semibold' }}"
        data-id="{{ $notification->id }}"
        data-url="{{ route('notifications.read', ['slug' => request()->route('slug'), 'id' => $notification->id]) }}"
        id="notif-{{ $notification->id }}"
        role="button"
        aria-label="Tandai notifikasi sebagai dibaca">
        <div class="d-flex align-items-start">
            <div class="flex-shrink-0">
                <i class="{{ $data['icon'] ?? 'bi bi-info-circle' }} text-{{ $data['color'] ?? 'secondary' }} fs-4 me-3"></i>
            </div>
            <div class="flex-grow-1 min-width-0">
                <div class="d-flex justify-content-between gap-2">
                    <span class="dropdown-item-title">{{ $data['title'] ?? 'Notifikasi' }}</span>
                    @unless ($isRead)
                        <span class="badge text-bg-primary">Baru</span>
                    @endunless
                </div>
                <p class="small mb-1 text-wrap">{!! str_replace(
                    ['&lt;strong&gt;', '&lt;/strong&gt;', '&lt;b&gt;', '&lt;/b&gt;', '&lt;br&gt;'],
                    ['<strong>', '</strong>', '<b>', '</b>', '<br>'],
                    e($data['message'] ?? 'Tidak ada isi pesan.')
                ) !!}</p>
                <div class="d-flex justify-content-between text-secondary small">
                    <span><i class="bi bi-person me-1"></i>{{ $data['by_user'] ?? 'Sistem' }}</span>
                    <time class="notif-time" datetime="{{ $notification->created_at->toIso8601String() }}">
                        {{ $notification->created_at->diffForHumans() }}
                    </time>
                </div>
            </div>
        </div>
    </a>
    @if (!$loop->last)
        <div class="dropdown-divider my-1"></div>
    @endif
@empty
    <div class="dropdown-item text-center text-muted py-3">
        <i class="bi bi-bell-slash d-block fs-4 mb-1"></i>
        Tidak ada notifikasi baru
    </div>
@endforelse
