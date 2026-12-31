<style>
    .dropdown-submenu>.dropdown-menu {
        display: none;
        position: absolute;
        left: 100%;
        top: 0;
        margin-left: 0.1rem;
        z-index: 1050;
    }

    .dropdown-submenu:hover>.dropdown-menu {
        display: block;
    }
</style>
@php
    $unreadNotificationCount = auth()->user()->unreadNotifications()->count();
@endphp
<nav class="app-header navbar navbar-expand bg-body">
    <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Start Navbar Links-->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>
            <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Home</a></li>
            <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Contact</a></li>
        </ul>
        <!--end::Start Navbar Links-->
        <!--begin::End Navbar Links-->
        <ul class="navbar-nav ms-auto">
            <!--begin::Navbar Search-->
            <li class="nav-item">
                <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                    <i class="bi bi-search"></i>
                </a>
            </li>
            <!--end::Navbar Search-->
            <!-- Unified notifications dropdown -->
            @auth
                <li class="nav-item dropdown" id="notification-dropdown">
                    <a class="nav-link" data-bs-toggle="dropdown" href="#" aria-label="Notifikasi" aria-expanded="false">
                        <i class="bi bi-bell-fill"></i>
                        <span class="navbar-badge badge text-bg-danger" id="notif-badge"
                            data-count="{{ $unreadNotificationCount }}"
                            @if ($unreadNotificationCount === 0) hidden @endif>
                            {{ $unreadNotificationCount }}
                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0">
                        <div class="dropdown-header d-flex justify-content-between align-items-center">
                            <span>Notifikasi terbaru</span>
                            <span class="text-muted small" id="notif-header-count">
                                {{ $unreadNotificationCount }} belum dibaca
                            </span>
                        </div>
                        <div class="dropdown-divider m-0"></div>
                        <div id="notification-list" class="py-2" style="max-height: 360px; overflow-y: auto;">
                            @include('partial_.notification_items', [
                                'notifications' => auth()->user()->unreadNotifications()->latest()->limit(10)->get(),
                            ])
                        </div>
                        <div class="dropdown-divider m-0"></div>
                        <div class="p-2 d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-primary flex-fill"
                                id="mark-all-notifications-read"
                                @if ($unreadNotificationCount === 0) disabled @endif>
                                <i class="bi bi-check2-all me-1"></i> Tandai dibaca
                            </button>
                            <button type="button" class="btn btn-sm btn-primary flex-fill"
                                data-bs-toggle="modal" data-bs-target="#allNotificationsModal">
                                Lihat semua
                            </button>
                        </div>
                    </div>
                </li>
            @endauth
            <!--begin::Fullscreen Toggle-->
            <li class="nav-item">
                <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                    <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                    <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
                </a>
            </li>
            <!--end::Fullscreen Toggle-->
            <!--begin::User Menu Dropdown-->
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <img src="../../dist/assets/img/user2-160x160.jpg" class="user-image rounded-circle shadow"
                        alt="User Image" />
                    <span class="d-none d-md-inline">Alexander Pierce</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <!--begin::User Image-->
                    <li class="user-header text-bg-primary">
                        <img src="../../dist/assets/img/user2-160x160.jpg" class="rounded-circle shadow"
                            alt="User Image" />
                        <p>
                            Alexander Pierce - Web Developer
                            <small>Member since Nov. 2023</small>
                        </p>
                    </li>
                    <!--end::User Image-->
                    <!--begin::Menu Body-->
                    <li class="user-body">
                        <!--begin::Row-->
                        <div class="row">
                            <div class="col-4 text-center"><a href="#">Followers</a></div>
                            <div class="col-4 text-center"><a href="#">Sales</a></div>
                            <div class="col-4 text-center"><a href="#">Friends</a></div>
                        </div>
                        <!--end::Row-->
                    </li>
                    <!--end::Menu Body-->
                    <!--begin::Menu Footer-->
                    <li class="user-footer">
                        <a href="#" class="btn btn-default btn-flat">Profile</a>
                        <a href="#" class="btn btn-default btn-flat float-end"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right"></i> Sign out
                        </a>

                        <!-- Form Logout -->
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </li>
                    <!--end::Menu Footer-->
                </ul>
            </li>
            <!--end::User Menu Dropdown-->
        </ul>
        <!--end::End Navbar Links-->
    </div>
    <!--end::Container-->
</nav>
<!-- Modal: All Notifications -->
<div class="modal fade" id="allNotificationsModal" tabindex="-1" aria-labelledby="notifLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="notifLabel">Semua Notifikasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                @forelse(auth()->user()->notifications()->latest()->limit(50)->get() as $notification)
                    @php
                        $data = $notification->data;
                        $isRead = $notification->read_at !== null;
                    @endphp

                    <div class="alert alert-{{ $data['color'] ?? 'info' }} d-flex align-items-start mb-3">
                        <i class="{{ $data['icon'] ?? 'bi bi-info-circle' }} fs-4 me-3 mt-1"></i>
                        <div>
                            <strong>
                                {{ $data['title'] ?? 'Notifikasi' }}
                                @if ($isRead)
                                    <i class="bi bi-check-circle-fill text-success ms-1" title="Sudah dibaca"></i>
                                @endif
                            </strong><br>
                            {!! str_replace(
                    ['&lt;strong&gt;', '&lt;/strong&gt;', '&lt;b&gt;', '&lt;/b&gt;', '&lt;br&gt;'],
                    ['<strong>', '</strong>', '<b>', '</b>', '<br>'],
                    e($data['message'] ?? 'Tidak ada isi pesan.')
                ) !!}
                            <div class="text-muted small mt-1">
                                <i class="bi bi-clock-fill me-1"></i>
                                {{ $notification->created_at->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted">Tidak ada notifikasi.</p>
                @endforelse

            </div>
            <div class="modal-footer">
                @php
                    $unreadCount = $unreadNotificationCount;
                    $totalCount = auth()->user()->notifications()->count();
                @endphp

                @if ($unreadCount > 0 && $totalCount > 10)
                    <form action="{{ route('notifications.readAll', ['slug' => request()->route('slug')]) }}" method="POST" class="ms-auto">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-check2-circle me-1"></i> Tandai Semua Telah Dibaca
                        </button>
                    </form>
                @endif

                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
