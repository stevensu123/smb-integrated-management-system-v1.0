@extends('layouts.app')

@section('content')
    <div class="card card-info card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <div class="card-title">Kirim Pesan</div>
            <a href="{{ route('dashboard.index', ['slug' => request()->route('slug')]) }}" class="btn btn-primary float-end">Kembali</a>
        </div>
        <!--end::Header-->
        <!--begin::Body-->
        <div class="card-body">
            <form id="addDeviceForm">
                @csrf

                <div class="mb-3">
                    <label>Nama Device</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Nomor WhatsApp</label>
                    <input type="text" name="device" class="form-control" required>
                </div>

                <div class="form-check">
                    <input type="checkbox" id="autoread" class="form-check-input">
                    <label class="form-check-label">Auto Read</label>
                </div>

                <div class="form-check">
                    <input type="checkbox" id="personal" class="form-check-input">
                    <label class="form-check-label">Reply Personal</label>
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" id="group" class="form-check-input">
                    <label class="form-check-label">Reply Group</label>
                </div>

                <button id="submitBtn" class="btn btn-primary w-100">
                    Tambah Device
                </button>
                 <a href="{{ route('devices.index', ['slug' => request()->route('slug')]) }}" class="btn btn-secondary  w-100 mt-1">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
            </form>

            <div id="responseBox" class="alert mt-3 d-none"></div>
        </div>
    </div>

    <div class="modal fade" id="webhookModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header bg-warning">
                    <h5>Webhook Belum Aktif</h5>
                </div>

                <div class="modal-body">
                    Silahkan aktifkan webhook device terlebih dahulu
                </div>

                <div class="modal-footer">
                    <button class="btn btn-success" id="activateWebhook">
                        Aktifkan Webhook
                    </button>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.getElementById('addDeviceForm').addEventListener('submit', async function(e) {
            e.preventDefault()

            const btn = document.getElementById('submitBtn')
            const box = document.getElementById('responseBox')

            btn.disabled = true
            btn.innerHTML = '⏳ Memproses...'

            const data = {
                name: document.querySelector('[name=name]').value,
                device: document.querySelector('[name=device]').value,
                autoread: document.getElementById('autoread').checked,
                personal: document.getElementById('personal').checked,
                group: document.getElementById('group').checked,
            }

            try {
                const response = await fetch("{{ route('fonnte.add-device', ['slug' => request()->route('slug')]) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    body: JSON.stringify(data)
                })

                const result = await response.json()

                box.classList.remove('d-none')

                if (result.status) {
                    box.className = 'alert alert-success mt-3'
                    box.innerHTML = '✅ ' + result.message

                    console.log('DEVICE DATA:', result.device) // 🔥 debug

                    // ✅ CEK WEBHOOK SETELAH INSERT
                    if (result.device.webhook_status == 0) {

                        console.log('WEBHOOK BELUM AKTIF')

                        const modalEl = document.getElementById('webhookModal')

                        if (!modalEl) {
                            console.error('MODAL NOT FOUND ❌')
                            return
                        }

                        const modal = new bootstrap.Modal(modalEl)
                        modal.show()

                        document.getElementById('activateWebhook').onclick = function() {
                            activateWebhook(result.device.device_number)
                        }
                    }
                } else {
                    box.className = 'alert alert-danger mt-3'
                    box.innerHTML = '❌ Gagal'
                }

                console.log(result) // debug optional

            } catch {
                box.className = 'alert alert-danger mt-3'
                box.innerHTML = '❌ Server error'
            }

            btn.disabled = false
            btn.innerHTML = 'Tambah Device'
        })
    </script>
    <script>
        function activateWebhook(deviceId) {

            console.log('AKTIFKAN WEBHOOK:', deviceId);

            fetch("{{ url(request()->route('slug') . '/fonnte/set-webhook') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        device_id: deviceId
                    })
                })
                .then(res => res.json())
                .then(res => {

                    console.log('SET WEBHOOK RESPONSE:', res);

                    if (res.status) {

                        alert('Webhook berhasil diaktifkan');

                        const modal = bootstrap.Modal.getInstance(
                            document.getElementById('webhookModal')
                        );

                        modal.hide();
                        window.location.href = "{{ route('devices.index', ['slug' => request()->route('slug')]) }}";
                    } else {
                        alert(res.message || 'Gagal set webhook');
                    }

                })
                .catch(err => {
                    console.error(err);
                    alert('Terjadi error');
                });
        }
    </script>
@endpush
