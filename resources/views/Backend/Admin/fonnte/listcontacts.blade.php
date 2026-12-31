@extends('layouts.app')

@section('content')
    <style>
        /* ===== TABLE HEADER ===== */
        .table-header {
            display: flex;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            color: #6b7280;
            padding: 14px 16px;
            letter-spacing: .06em;
            background: none;

            /* GARIS & SHADOW BAWAH */
            border-bottom: 1px solid #e5e7eb;
            box-shadow: 0 6px 6px -6px rgba(0, 0, 0, .15);
        }

        /* ===== ROW ITEM ===== */
        .device-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px;
            transition: background .2s ease;
        }

        .device-row:hover {
            background: #f9fafb;
        }

        /* ===== BUTTON ===== */
        .btn-soft {
            border-radius: 10px;
            padding: 6px 14px;
            font-size: 13px;
            box-shadow: 0 6px 14px rgba(0, 0, 0, .10);
            transition: all .2s ease-in-out;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: none;
        }

        .btn-soft:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(0, 0, 0, .15);
        }

        .btn-soft svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
        }

        .btn-connect {
            background: linear-gradient(135deg, #22c55e, #4ade80);
            color: #fff;
        }

        .btn-edit {
            background: linear-gradient(135deg, #0d6efd, #60a5fa);
            color: #fff;
        }

        .btn-delete {
            background: linear-gradient(135deg, #ef4444, #f87171);
            color: #fff;
        }

        .badge-status {
            padding: 4px 8px;
            font-size: 11px;
            border-radius: 999px;
            display: inline-block;
            margin-top: 5px;
        }

        .rounded-circle {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: inline-block;

        }
    </style>
    <div class="container-fluid">

     
        {{-- INFO BOX --}}
        <div class="row">

            {{-- TOTAL DEVICE --}}
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon text-bg-primary shadow-sm">
                        <i class="bi bi-phone-fill"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Device</span>
                        <span class="info-box-number" id="totalDevice">
                            {{ $totalDevice }}
                            <small>Device</small>
                        </span>
                    </div>
                </div>
            </div>

            {{-- TOTAL CONNECTED --}}
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon text-bg-success shadow-sm">
                        <i class="bi bi-wifi"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Connected</span>
                        <span class="info-box-number" id="totalConnect">
                            {{ $totalConnect }}
                            <small>Online</small>
                        </span>
                    </div>
                </div>
            </div>

            {{-- TOTAL MESSAGE --}}
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon text-bg-warning shadow-sm">
                        <i class="bi bi-chat-dots-fill"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Message</span>
                        <span class="info-box-number" id="totalMessage">
                            <span class="info-box-number">
                                {{ $totalMessage }}
                                <small>Pesan</small>
                            </span>

                        </span>
                    </div>
                </div>
            </div>

            {{-- TOTAL OFFLINE (OPSIONAL) --}}
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon text-bg-danger shadow-sm">
                        <i class="bi bi-wifi-off"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Offline</span>
                        <span class="info-box-number">
                            {{ $totalDevice - $totalConnect }}
                            <small>Offline</small>
                        </span>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <div class="card card-info card-outline mb-4">
        <div class="card-header">
            <h5 class="mb-0">📱 Device WhatsApp (Fonnte)</h5>
        </div>

        <div class="card-body">

            {{-- SEARCH --}}
            <div class="mb-3">
                <input type="text" class="form-control" placeholder="Search device...">
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-0">

                    {{-- HEADER --}}
                    <div class="table-header">
                        <div style="width:25%">Device</div>
                        <div style="width:25%">Package</div>
                        <div class="text-end" style="width:40%">Action</div>
                    </div>

                    {{-- DATA --}}
                    @forelse ($devices as $device)
                        <div class="device-row border-bottom">

                            {{-- DEVICE INFO --}}
                            <div style="width:25%">
                                <h2 class="h4 mb-0" style="font-weight: 600;">
                                    <svg class="icon icon-xs text-gray-600" fill="currentColor" viewBox="0 -5 20 40"
                                        xmlns="http://www.w3.org/2000/svg" style="width: 15px;">
                                        <path
                                            d="M24 8.2c0-.318-.126-.623-.351-.849-.226-.225-.531-.351-.849-.351h-6.6c-.318 0-.623.126-.849.351-.225.226-.351.531-.351.849v13.6c0 .318.126.623.351.849.226.225.531.351.849.351h6.6c.318 0 .623-.126.849-.351.225-.226.351-.531.351-.849v-13.6zm-11 14.8h-8l2.599-3h5.401v3zm6.5-1c-.553 0-1-.448-1-1s.447-1 1-1c.552 0 .999.448.999 1s-.447 1-.999 1zm3.5-3v-9.024h-7v9.024h7zm-2-14h-2v-2h-17v13h11v2h-13v-17h21v4zm-.5 4c.276 0 .5-.224.5-.5s-.224-.5-.5-.5h-2c-.276 0-.5.224-.5.5s.224.5.5.5h2z">
                                        </path>
                                    </svg>
                                    {{ $device['device'] ?? '-' }}
                                </h2>



                                <div class="d-flex align-items-center">
                                    <h4 class="h6 " style="font-weight: 300;">
                                        <svg class="icon icon-xs text-gray-600" fill="currentColor" viewBox="0 -10 30 40"
                                            xmlns="http://www.w3.org/2000/svg" style="width:18px">
                                            <path
                                                d="M12 2c2.757 0 5 2.243 5 5.001 0 2.756-2.243 5-5 5s-5-2.244-5-5c0-2.758 2.243-5.001 5-5.001zm0-2c-3.866 0-7 3.134-7 7.001 0 3.865 3.134 7 7 7s7-3.135 7-7c0-3.867-3.134-7.001-7-7.001zm6.369 13.353c-.497.498-1.057.931-1.658 1.302 2.872 1.874 4.378 5.083 4.972 7.346h-19.387c.572-2.29 2.058-5.503 4.973-7.358-.603-.374-1.162-.811-1.658-1.312-4.258 3.072-5.611 8.506-5.611 10.669h24c0-2.142-1.44-7.557-5.631-10.647z">
                                            </path>
                                        </svg>
                                        {{ $device['name'] ?? '-' }}
                                    </h4>
                                </div>


                                @if (($device['status'] ?? '') === 'connect')
                                    <span id="status-{{ $device['device'] }}"
                                        class="badge-status bg-success text-white">Connected</span>
                                @else
                                    <span id="status-{{ $device['device'] }}"
                                        class="badge-status bg-danger text-white">Disconnect</span>
                                @endif
                            </div>

                            {{-- PACKAGE INFO --}}
                            <div style="width:25%">
                                <h4 class="h6 mb-0" toggle="tooltip" data-bs-placement="top" title="Device's package">
                                    <svg class="icon icon-xs text-gray-600 " fill="currentColor" viewBox="0 -5 25 40"
                                        xmlns="http://www.w3.org/2000/svg" style="width: 15px;">
                                        <path
                                            d="M12 0l-11 6v12.131l11 5.869 11-5.869v-12.066l-11-6.065zm7.91 6.646l-7.905 4.218-7.872-4.294 7.862-4.289 7.915 4.365zm-16.91 1.584l8 4.363v8.607l-8-4.268v-8.702zm10 12.97v-8.6l8-4.269v8.6l-8 4.269z">
                                        </path>
                                    </svg>
                                    {{ $device['package'] ?? 'Free' }}
                                </h4>

                                <div class="d-flex align-items-center quota" toggle="tooltip" data-bs-placement="top"
                                    title="Device's quota">
                                    <svg class="icon icon-xs text-gray-600" fill="currentColor" viewBox="0 -10 30 40"
                                        xmlns="http://www.w3.org/2000/svg" style="width: 20px;">
                                        <path
                                            d="M0 12l11 3.1 7-8.1-8.156 5.672-4.312-1.202 15.362-7.68-3.974 14.57-3.75-3.339-2.17 2.925v-.769l-2-.56v7.383l4.473-6.031 4.527 4.031 6-22z">
                                        </path>
                                    </svg>
                                    {{ number_format($device['quota'] ?? 0, 0, ',', '.') }} message
                                </div>


                                <div class="d-flex align-items-center expired" toggle="tooltip" data-bs-placement="top"
                                    title="Device's expiration date">
                                    <div class="bg-success dot rounded-circle me-1" id="expired"></div>
                                    @if (!empty($device['expired']))
                                        {{ \Carbon\Carbon::createFromTimestamp($device['expired'])->locale('id')->translatedFormat('d F Y') }}
                                    @else
                                        -
                                    @endif
                                </div>


                            </div>

                            {{-- ACTION --}}


                            <div class="text-end" style="width:40%">

                                <a href="{{ route('fonnte.contacts.create', ['slug' => request()->route('slug'), 'device' => $device['device']]) }}"
                                    class="btn btn-soft btn-sm"
                                    style="background:linear-gradient(135deg,#8b5cf6,#a78bfa);color:white;">
                                    + Contact
                                </a>
                                
                                <button class="btn btn-soft btn-sm btn-group"
                                    data-url="{{ route('fonnte.devices.groups', ['slug' => request()->route('slug'), 'device' => $device['device']]) }}">
                                    Lihat Group
                                </button>


                                {{-- CONNECT --}}
                                <a href="#" class="btn btn-soft btn-connect btn-sm me-1" data-bs-toggle="modal"
                                    data-bs-target="#connectModal" data-device-id="{{ $device['device'] }}">
                                    Connect
                                </a>


                                {{-- EDIT --}}
                                <a href="#" class="btn btn-soft btn-edit btn-sm me-1">
                                    <svg fill="none" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16.862 3.487a2.1 2.1 0 013.651 1.493v3.54L8.3 20.733l-4.43.492.492-4.43L16.862 3.487z" />
                                    </svg>
                                    Edit
                                </a>

                                {{-- DELETE --}}
                                <button class="btn btn-soft btn-delete btn-sm"
                                    onclick="confirmDelete('{{ $device['id'] ?? '' }}')">
                                    <svg fill="none" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6 7h12M9 7V4h6v3M10 11v6M14 11v6M5 7l1 13h12l1-13" />
                                    </svg>
                                    Delete
                                </button>

                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted">
                            Belum ada device
                        </div>
                    @endforelse

                </div>
            </div>

            {{-- <div class="mt-3 text-muted small">
                Total Device: <strong>{{ $totalDevice ?? 0 }}</strong>
            </div> --}}

        </div>
    </div>


    <div class="modal fade" id="connectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 shadow">

                <div class="modal-header border-0">
                    <h5 class="modal-title fw-semibold">Connect Device</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center">
                    <p class="text-muted mb-4">
                        Pilih metode untuk menghubungkan device WhatsApp
                    </p>
                    @if (count($devices) > 0)
                        {{-- QR BUTTON --}}
                        <button class="btn btn-soft btn-connect w-100 mb-3"
                            onclick="connectWithQR('{{ route('devices.qr', ['slug' => request()->route('slug'), 'device' => $device['device']]) }}')">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z" />
                            </svg>
                            Connect via QR Code
                        </button>
                    @else
                        <div>No devices found</div>
                    @endif

                    {{-- NUMBER BUTTON --}}
                    <button class="btn btn-soft btn-edit w-100" onclick="connectWithNumber()">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5h18M3 12h18M3 19h18" />
                        </svg>
                        Connect via Number
                    </button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="qrModal"tabindex="-1" aria-labelledby="connectModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="connectModalLabel">Connect via QR Code</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div id="qrContainer">QR Code akan muncul di sini...</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="groupModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5>List WhatsApp Group</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <table class="table table-bordered">

                        <thead>
                            <tr>
                                <th>Nama Group</th>
                                <th>ID Group</th>
                            </tr>
                        </thead>

                        <tbody id="groupList"></tbody>

                    </table>

                </div>

            </div>
        </div>
    </div>
    </div>
    {!! empty($devices) ? '<p>no device</p>' : '<pre>' . json_encode($devices, JSON_PRETTY_PRINT) . '</pre>' !!}


@endsection




@push('scripts')

@endpush
