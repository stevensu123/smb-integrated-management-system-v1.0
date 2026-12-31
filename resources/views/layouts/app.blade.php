<!doctype html>
<html lang="en">
<!--begin::Head-->

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AdminLTE | Dashboard v2</title>
    <!--begin::Primary Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="title" content="AdminLTE | Dashboard v2" />
    <meta name="author" content="ColorlibHQ" />
    <meta name="description"
        content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS." />
    <meta name="keywords"
        content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard" />
    <!--end::Primary Meta Tags-->
    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
        integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" />
    <!--end::Fonts-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css"
        integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg=" crossorigin="anonymous" />
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI=" crossorigin="anonymous" />
    <!--end::Third Party Plugin(Bootstrap Icons)-->
    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="{{ smart_asset('Admin_dashboard/dist/css/adminlte.css') }}" />
    <!--end::Required Plugin(AdminLTE)-->
    <!-- apexcharts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
        integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0=" crossorigin="anonymous" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <!-- Scripts -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.3/css/buttons.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.min.css">
    <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.11.1/dist/echo.iife.js"></script>
    <script src=" https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Pickadate CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pickadate@3.6.4/lib/compressed/themes/default.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pickadate@3.6.4/lib/compressed/themes/default.time.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Toastr for Notifications -->
    <link rel="stylesheet" href="{{ smart_asset('vendor/flasher/toastr.min.css') }}">

    <link rel="stylesheet" href="{{ smart_asset('vendor/flasher/flasher.min.css') }}">
@stack('css')

</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
        <!--begin::Header-->
        @include('partial_.navbar')
        <!--end::Header-->
        <!--begin::Sidebar-->
        @include('partial_.sidebar')
        <!--end::Sidebar-->
        <!--begin::App Main-->
        <main class="app-main">
            <!--begin::App Content Header-->
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">@yield('page_title', 'Dashboard')</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                @yield('breadcrumbs')
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="app-content">
                <!--begin::Container-->
                <div class="container-fluid">
                    <!-- Info boxes -->
                    @yield('content')
                    <!--end::Row-->
                </div>
                <!--end::Container-->
            </div>
            <!--end::App Content-->
        </main>
        <!--end::App Main-->
        <!--begin::Footer-->
        <footer class="app-footer">
            <!--begin::To the end-->
            <div class="float-end d-none d-sm-inline">Anything you want</div>
            <!--end::To the end-->
            <!--begin::Copyright-->
            <strong>
                Copyright &copy; 2014-2024&nbsp;
                <a href="https://adminlte.io" class="text-decoration-none">AdminLTE.io</a>.
            </strong>
            All rights reserved.
            <!--end::Copyright-->
        </footer>
        <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->

    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.bootstrap5.min.js"></script>

    <script src="https://cdn.datatables.net/buttons/3.2.3/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.3/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.min.js"></script>
    <script src="/vendor/datatables/buttons.server-side.js"></script>



    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
        integrity="sha256-dghWARbRe2eLlIJ56wNB+b760ywulqK3DzZYEpsg2fQ=" crossorigin="anonymous"></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <!-- Pickadate JS -->
    <script src="https://cdn.jsdelivr.net/npm/pickadate@3.6.4/lib/compressed/picker.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/pickadate@3.6.4/lib/compressed/picker.time.js"></script>

    <script src="{{ smart_asset('vendor/flasher/toastr.min.js') }}"></script>

    <!-- ⬇️ Tambahkan ini SEBELUM flasher-toastr -->
    <script src="{{ smart_asset('vendor/flasher/flasher.min.js') }}"></script>

    <!-- ⬇️ Baru ini -->
    <script src="{{ smart_asset('vendor/flasher/flasher-toastr.min.js') }}"></script>

    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="{{ smart_asset('Admin_Dashboard/dist/js/adminlte.js') }}"></script>

    <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
    <script>
        const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
        const Default = {
            scrollbarTheme: 'os-theme-light',
            scrollbarAutoHide: 'leave',
            scrollbarClickScroll: true,
        };
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
            if (sidebarWrapper && typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== 'undefined') {
                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: Default.scrollbarTheme,
                        autoHide: Default.scrollbarAutoHide,
                        clickScroll: Default.scrollbarClickScroll,
                    },
                });
            }
        });
    </script>
    @php
        $currentBranchSlug = request()->route('slug');
        $notificationLatestUrl = $currentBranchSlug
            ? route('notifications.latest', ['slug' => $currentBranchSlug])
            : null;
        $notificationReadAllUrl = $currentBranchSlug
            ? route('notifications.readAll', ['slug' => $currentBranchSlug])
            : null;
    @endphp
    @auth
    <script>
        (() => {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            const list = document.getElementById('notification-list');
            const badge = document.getElementById('notif-badge');
            const headerCount = document.getElementById('notif-header-count');
            const markAllButton = document.getElementById('mark-all-notifications-read');

            const updateCount = (count) => {
                const unread = Math.max(0, Number(count) || 0);
                if (badge) {
                    badge.textContent = unread;
                    badge.dataset.count = unread;
                    badge.hidden = unread === 0;
                }
                if (headerCount) headerCount.textContent = `${unread} belum dibaca`;
                if (markAllButton) markAllButton.disabled = unread === 0;
            };

            const notificationLatestUrl = @json($notificationLatestUrl);
            const notificationReadAllUrl = @json($notificationReadAllUrl);

            const refreshNotifications = async () => {
                if (!list || !notificationLatestUrl) return;
                try {
                    const response = await fetch(@json(route('notifications.latest', [
                'slug' => request()->route('slug')
            ])), {
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    });
                    if (!response.ok) throw new Error(`HTTP ${response.status}`);
                    const payload = await response.json();
                    list.innerHTML = payload.html;
                    updateCount(payload.unread_count);
                } catch (error) {
                    console.error('Gagal memperbarui notifikasi:', error);
                }
            };

            document.addEventListener('click', async (event) => {
                const item = event.target.closest('.notification-item');
                if (!item) return;

                event.preventDefault();
                if (item.dataset.processing === 'true') return;
                item.dataset.processing = 'true';

                try {
                    const response = await fetch(item.dataset.url, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                    if (!response.ok) throw new Error(`HTTP ${response.status}`);
                    const payload = await response.json();
                    if (payload.success) {
                        item.remove();
                        updateCount(payload.unread_count);
                        if (list && !list.querySelector('.notification-item')) {
                            list.innerHTML = '<div class="dropdown-item text-center text-muted py-3"><i class="bi bi-bell-slash d-block fs-4 mb-1"></i>Tidak ada notifikasi baru</div>';
                        }
                    }
                } catch (error) {
                    item.dataset.processing = 'false';
                    console.error('Gagal menandai notifikasi:', error);
                }
            });

            markAllButton?.addEventListener('click', async () => {
                if (!notificationReadAllUrl) return;
                markAllButton.disabled = true;
                try {
                    const response = await fetch(@json(route('notifications.readAll', [
        'slug' => request()->route('slug')
    ])), {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                    if (!response.ok) throw new Error(`HTTP ${response.status}`);
                    const payload = await response.json();
                    if (payload.success) {
                        updateCount(0);
                        await refreshNotifications();
                    }
                } catch (error) {
                    console.error('Gagal menandai semua notifikasi:', error);
                    markAllButton.disabled = false;
                }
            });

            // One delegated handler updates relative timestamps; no duplicate intervals per item.
            const updateRelativeTimes = () => {
                document.querySelectorAll('.notif-time[datetime]').forEach((element) => {
                    const date = new Date(element.dateTime);
                    if (!Number.isNaN(date.getTime())) {
                        element.textContent = new Intl.RelativeTimeFormat('id', { numeric: 'auto' })
                            .format(-Math.floor((Date.now() - date.getTime()) / 60000), 'minute');
                    }
                });
            };
            updateRelativeTimes();
            window.setInterval(updateRelativeTimes, 60000);

            // Realtime is optional: database notifications continue to work if Pusher is not configured.
            const pusherKey = @json(config('broadcasting.connections.pusher.key'));
            const pusherCluster = @json(config('broadcasting.connections.pusher.options.cluster'));
            if (pusherKey && pusherCluster && window.Pusher && window.Echo) {
                try {
                    const pusherClient = new Pusher(pusherKey, {
                        cluster: pusherCluster,
                        forceTLS: true
                    });
                    const echoClient = new Echo({
                        broadcaster: 'pusher',
                        client: pusherClient
                    });

                    ['students', 'mapels', 'gurus', 'jadwal-guru'].forEach((channel) => {
                        const eventNames = {
                            students: '.student.changed',
                            mapels: '.mapel.changed',
                            gurus: '.guru.changed',
                            'jadwal-guru': '.jadwal.guru.changed'
                        };
                        echoClient.channel(channel).listen(eventNames[channel], refreshNotifications);
                    });
                } catch (error) {
                    console.error('Realtime notifikasi tidak tersedia:', error);
                }
            }
        })();
    </script>
    @endauth

    <!--end::OverlayScrollbars Configure-->
    <!-- OPTIONAL SCRIPTS -->

    @include('sweetalert::alert')
    @stack('scripts')

    <!--end::Script-->
</body>
<!--end::Body-->

</html>
