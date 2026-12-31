@extends('layouts.app')
@section('page_title', 'Data Activities')

@section('content')
    <div class="card card-info card-outline mb-4">
        <!-- Header -->
        <div class="card-header">
            <div class="card-title">Daftar Activities</div>
            <a href="{{ route('activities.index', ['slug' => request()->route('slug')]) }}" class="btn btn-sm btn-secondary float-end">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
        <!-- Body -->
        <div class="card-body">
            <form action="{{ route('activities.store', ['slug' => request()->route('slug')]) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Search Icon</label>
                    <input type="text" id="icon-search" class="form-control" placeholder="Search icon...">
                    <input type="hidden" name="icon_name" id="icon-name">
                </div>

                <div id="icon-results" class="d-grid gap-2"
                    style="grid-template-columns: repeat(auto-fill, 60px); margin-top:10px;">
                    <!-- icons akan muncul di sini -->
                </div>
                <div class="mb-3">
                    <label class="form-label">Selected Icon</label>
                    <div id="selected-icon" style="min-height: 60px;"></div>
                    <button type="button" id="reset-icon" class="btn btn-sm btn-warning mt-2">Reset Icon</button>
                </div>
                <input type="hidden" name="icon_class" id="icon-class">

                <div class="mb-3">
                    <label class="form-label">Icon Color</label>
                    <input type="text" name="icon_color" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Link</label>
                    <input type="text" name="link" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Order</label>
                    <input type="number" id="order_no" name="order_no" class="form-control" value="0" min="0"
                        readonly onkeydown="return false" onwheel="return false">
                </div>

                <div class="mb-3">
                    <label for="is_active" class="form-label">Status</label>
                    <select name="is_active" id="is_active" class="form-select">
                        <option value="1" selected>Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>


                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.5.0/axios.min.js"></script>

    <script>
        const iconSearch = document.getElementById('icon-search');
        const iconResults = document.getElementById('icon-results');
        const iconClassInput = document.getElementById('icon-class');
        const iconNameInput = document.getElementById('icon-name');
        const selectedIcon = document.getElementById('selected-icon');
        const resetIconBtn = document.getElementById('reset-icon');

        iconSearch.addEventListener('input', async function() {
            const query = this.value.trim();
            if (!query) {
                iconResults.innerHTML = '';
                return;
            }

            iconResults.innerHTML = '<div class="text-muted">Loading...</div>';

            try {
                const res = await axios.get('{{ route('activities.icons', ['slug' => request()->route('slug')]) }}', {
                    params: {
                        q: query
                    }
                });

                iconResults.innerHTML = '';

                res.data.forEach(icon => {
                    const div = document.createElement('div');
                    div.className = 'icon-item border rounded p-1 text-center';
                    div.style.cursor = 'pointer';

                    const img = document.createElement('img');
                    img.src = icon.preview_url;
                    img.style.width = '40px';

                    const name = document.createElement('div');
                    name.style.fontSize = '10px';
                    name.innerText = icon.name;

                    div.appendChild(img);
                    div.appendChild(name);

                    div.onclick = () => {
                        // SIMPAN URL PNG
                        iconClassInput.value = icon.preview_url;
                        iconNameInput.value = icon.name;

                        selectedIcon.innerHTML = `
                    <div class="border rounded p-2 text-center border-primary">
                        <img src="${icon.preview_url}" width="40">
                        <div style="font-size:10px">${icon.name}</div>
                    </div>
                `;
                    };

                    iconResults.appendChild(div);
                });

            } catch (err) {
                iconResults.innerHTML = '<div class="text-danger">Gagal load icon</div>';
                console.error(err);
            }
        });

        resetIconBtn.addEventListener('click', () => {
            iconClassInput.value = '';
            iconNameInput.value = '';
            selectedIcon.innerHTML = '';
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const orderInput = document.getElementById('order_no');

            fetch('{{ route('activities.check-order-zero', ['slug' => request()->route('slug')]) }}', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    orderInput.value = data.suggestedOrder;
                    orderInput.setAttribute('data-fixed', data.suggestedOrder);
                });

            // Kalau ada yang maksa ubah via JS / DevTools
            orderInput.addEventListener('input', function() {
                orderInput.value = orderInput.dataset.fixed;
            });
        });
    </script>

    <style>
        /* hover effect dan highlight */
        #icon-results .icon-item:hover {
            border: 2px solid #007bff;
            background-color: #f0f8ff;
        }

        #icon-results .border-primary {
            border: 2px solid #007bff !important;
            background-color: #e7f1ff;
        }
    </style>
@endpush
