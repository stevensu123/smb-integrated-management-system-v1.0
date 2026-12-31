@extends('layouts.app')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <div class="card card-info card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <div class="card-title">Kirim Pesan</div>
            <a href="{{ route('dashboard.index', ['slug' => request()->route('slug')]) }}" class="btn btn-primary float-end">Kembali</a>
        </div>
        <!--end::Header-->
        <!--begin::Body-->
        <div class="card-body">

            <form id="sendForm">

                {{-- DEVICE --}}
                <div class="mb-3">
                    <label class="form-label">Device</label>

                    <select id="device" class="form-select">

                        @foreach ($devices as $d)
                            <option value="{{ $d['device'] }}" data-token="{{ $d['token'] }}">

                                {{ $d['device'] }} ({{ $d['name'] ?? '-' }})

                            </option>
                        @endforeach

                    </select>
                </div>


                {{-- TARGET TYPE --}}
                <div class="mb-3">
                    <label class="form-label">Select Target</label>

                    <select id="targetType" class="form-select">
                        <option value="group">Whatsapp Group</option>
                        <option value="contact">Contact</option>
                        <option value="all">All Contact</option>
                    </select>

                </div>


                {{-- GROUP SECTION --}}
                <div class="mb-3" id="groupSection">

                    <label class="form-label">Whatsapp Group</label>

                    <div class="input-group">

                        <input type="text" id="target_name" class="form-control" placeholder="Belum pilih group"
                            readonly>

                        <input type="hidden" id="target_id">

                        <button type="button" class="btn btn-outline-primary" onclick="openGroupModal()">

                            Select Group

                        </button>

                    </div>

                </div>


                {{-- CONTACT SECTION --}}
                <div class="mb-3 d-none" id="contactSection">

                    <label class="form-label">Contact</label>

                    <select id="contactSelect" class="form-control" multiple="multiple" style="width:100%">
                    </select>

                </div>

                <div class="mb-3">
                    <label class="form-label">Send Mode</label>

                    <select id="sendMode" class="form-select">
                        <option value="now">Send Now</option>
                        <option value="schedule">Schedule</option>
                        <option value="split">Split Schedule</option>
                    </select>
                </div>

                <div class="mb-3 d-none" id="scheduleSection">

                    <label class="form-label">Schedule Time</label>

                    <input type="datetime-local" id="schedule" class="form-control">

                </div>


                <div class="mb-3 d-none" id="splitSection">

                    <label class="form-label">Split Schedule</label>

                    <div id="splitContainer">

                        <!-- Split pertama tanpa tombol remove -->
                        <div class="input-group mb-2 split-item">

                            <select class="form-control split-target" style="max-width:120px"></select>

                            <input type="datetime-local" class="form-control split-time">

                        </div>

                    </div>

                    <button type="button" class="btn btn-success" id="addSplit">
                        Add Split
                    </button>

                </div>

                {{-- FILE --}}
                <div class="mb-3">

                    <label class="form-label">File</label>

                    <input type="file" class="form-control" name="file"id="file">

                </div>



                {{-- MESSAGE --}}
                <div class="mb-3">

                    <label class="form-label">Message</label>

                    <textarea id="message" class="form-control" rows="5" placeholder="Write your message">
                                </textarea>

                </div>

                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-primary w-100" onclick="sendMessage()">
                        Send Message
                    </button>
                     <a href="{{ route('devices.index', ['slug' => request()->route('slug')]) }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                </div>
            </form>

        </div>
    </div>


    {{-- GROUP MODAL --}}
    <div class="modal fade" id="groupModal">

        <div class="modal-dialog modal-lg">

            <div class="modal-content">

                <div class="modal-header">

                    <h5>Select Group</h5>

                </div>

                <div class="modal-body">

                    <table class="table table-sm">

                        <tbody id="groupList"></tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>
@endsection



@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const sendMode = document.getElementById('sendMode');
            const scheduleSection = document.getElementById('scheduleSection');
            const splitSection = document.getElementById('splitSection');

            sendMode.addEventListener('change', function() {

                scheduleSection.classList.add('d-none');
                splitSection.classList.add('d-none');

                if (this.value === 'schedule') {
                    scheduleSection.classList.remove('d-none');
                }

                if (this.value === 'split') {
                    scheduleSection.classList.add('d-none'); // schedule disembunyikan
                    splitSection.classList.remove('d-none');
                }

            });

            /* =========================
                        UPDATE TARGET DROPDOWN
                        ========================= */

            function updateSplitTargets() {

                const contacts = $('#contactSelect').val() || [];
                const total = contacts.length;

                document.querySelectorAll('.split-target').forEach(select => {

                    const current = select.value;
                    select.innerHTML = '';

                    for (let i = 1; i <= total; i++) {

                        const option = document.createElement('option');
                        option.value = i;
                        option.text = 'Target ' + i;

                        select.appendChild(option);
                    }

                    if (current && current <= total) {
                        select.value = current;
                    }

                });

            }



            document.getElementById('addSplit').addEventListener('click', function() {

                const html = `
                <div class="input-group mb-2 split-item">

                    <select class="form-control split-target" style="max-width:120px"></select>

                    <input type="datetime-local"
                        class="form-control split-time">

                    <button type="button"
                            class="btn btn-danger removeSplit">
                        Remove
                    </button>

                </div>
                `;

                document.getElementById('splitContainer')
                    .insertAdjacentHTML('beforeend', html);

                updateSplitTargets();

            });

            document.addEventListener('click', function(e) {

                if (e.target.classList.contains('removeSplit')) {
                    e.target.closest('.split-item').remove();
                }

            });

            /* =========================
            TARGET TYPE SWITCH
            ========================= */

            const targetType =
                document.getElementById('targetType');

            targetType.addEventListener('change', function() {

                const groupSection =
                    document.getElementById('groupSection');

                const contactSection =
                    document.getElementById('contactSection');

                if (this.value === 'group') {

                    groupSection.classList.remove('d-none');
                    contactSection.classList.add('d-none');

                }

                if (this.value === 'contact') {

                    groupSection.classList.add('d-none');
                    contactSection.classList.remove('d-none');

                    initSelect2Contacts();

                }

                if (this.value === 'all') {

                    groupSection.classList.add('d-none');
                    contactSection.classList.add('d-none');

                }

            });

            targetType.dispatchEvent(new Event('change'));



            /* =========================
            SELECT2 CONTACT
            ========================= */

            function initSelect2Contacts() {

                if ($('#contactSelect').hasClass('select2-hidden-accessible')) {
                    return;
                }

                $('#contactSelect').select2({

                    placeholder: 'Pilih contact',

                    ajax: {

                        url: "{{ route('fonnte.devices.contacts', ['slug' => request()->route('slug')]) }}",

                        dataType: 'json',

                        delay: 250,

                        data: function(params) {

                            return {
                                search: params.term
                            };

                        },

                        processResults: function(data) {

                            return {
                                results: data.map(item => ({
                                    id: item.number,
                                    text: item.name ?
                                        item.name + ' (' + item.number + ')' : item.number
                                }))
                            };

                        }

                    }

                });

            }





            $('#contactSelect').on('change', function() {
                updateSplitTargets();
            });
            setTimeout(function() {
                updateSplitTargets();
            }, 200);

            /* =========================
            OPEN GROUP MODAL
            ========================= */

            window.openGroupModal = async function() {

                const device =
                    document.getElementById('device').value;

                try {

                    const res =
                        await fetch(`/${@json(request()->route('slug'))}/fonnte/devices/${device}/groups`);

                    const json =
                        await res.json();

                    let html = '';

                    if (!json.data || json.data.length === 0) {

                        html = `
                        <tr>
                        <td colspan="2" class="text-center">
                        Tidak ada group
                        </td>
                        </tr>
                        `;

                    } else {

                        json.data.forEach(g => {

                            html += `
                        <tr>

                        <td>${g.name}</td>

                        <td>

                        <button
                        class="btn btn-sm btn-primary"
                        onclick="selectGroup('${g.id}','${g.name.replace(/'/g,"\\'")}')">

                        Select

                        </button>

                        </td>

                        </tr>
                        `;

                        });

                    }

                    document.getElementById('groupList').innerHTML = html;

                    new bootstrap.Modal(
                        document.getElementById('groupModal')
                    ).show();

                } catch (err) {

                    alert('Gagal mengambil group');

                }

            };



            /* =========================
            SELECT GROUP
            ========================= */

            window.selectGroup = function(id, name) {

                document.getElementById('target_name').value = name;

                document.getElementById('target_id').value = id;

                bootstrap.Modal
                    .getInstance(document.getElementById('groupModal'))
                    .hide();

            };



            /* =========================
            SEND MESSAGE
            ========================= */

            window.sendMessage = async function() {

                const formData = new FormData();

                const deviceSelect =
                    document.getElementById('device');

                const device =
                    deviceSelect.value;

                const token =
                    deviceSelect.options[
                        deviceSelect.selectedIndex
                    ].dataset.token;

                formData.append('device', device);
                formData.append('token', token);

                const targetType =
                    document.getElementById('targetType').value;

                formData.append('targetType', targetType);


                /* GROUP */

                if (targetType === 'group') {

                    formData.append(
                        'target',
                        document.getElementById('target_id').value
                    );

                }


                /* CONTACT */

                if (targetType === 'contact') {

                    const contacts = $('#contactSelect').val();

                    if (!contacts || contacts.length === 0) {
                        alert('Silakan pilih contact terlebih dahulu');
                        return;
                    }

                    formData.append(
                        'contacts',
                        JSON.stringify(contacts)
                    );

                }


                /* ALL */

                if (targetType === 'all') {

                    formData.append('target', 'ALL');

                }


                formData.append(
                    'message',
                    document.getElementById('message').value
                );


                /* FILE */

                const fileInput =
                    document.getElementById('file');

                if (fileInput.files.length > 0) {

                    formData.append(
                        'file',
                        fileInput.files[0]
                    );

                }


                /* =========================
                SEND MODE (SCHEDULE / SPLIT)
                ========================= */

                const mode = document.getElementById('sendMode').value;
                formData.append('mode', mode);

                const schedule = document.getElementById('schedule').value;

                if (schedule) {

                    const timestamp = Math.floor(
                        new Date(schedule).getTime() / 1000
                    );

                    formData.append('schedule', timestamp);

                }

                if (mode === 'split') {

                    const splits = [];

                    document.querySelectorAll('.split-item')
                        .forEach(row => {

                            const target = row.querySelector('.split-target').value;
                            const time = row.querySelector('.split-time').value;

                            if (target && time) {

                                const timestamp = Math.floor(
                                    new Date(time).getTime() / 1000
                                );

                                splits.push({
                                    target: target,
                                    schedule: timestamp
                                });

                            }

                        });

                    formData.append('split', JSON.stringify(splits));

                }

                try {

                    const res =
                        await fetch("{{ route('fonnte.send.group', ['slug' => request()->route('slug')]) }}", {

                            method: 'POST',

                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },

                            body: formData

                        });

                    const json =
                        await res.json();

                    if (json.status) {

                        alert('Message berhasil dikirim');

                    } else {

                        alert('Gagal mengirim');

                    }

                } catch (err) {

                    alert('Terjadi kesalahan');

                }

            };

        });
    </script>
@endpush
