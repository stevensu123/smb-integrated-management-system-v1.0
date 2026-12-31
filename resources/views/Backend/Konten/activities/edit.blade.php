@extends('layouts.app')
@section('page_title', 'Edit Activity')

@section('content')
<div class="card card-info card-outline mb-4">
    <div class="card-header">
        <div class="card-title">Edit Activity</div>
        <a href="{{ route('activities.index', ['slug' => request()->route('slug')]) }}"
           class="btn btn-sm btn-secondary float-end">
            Kembali
        </a>
    </div>

    <div class="card-body">
        <form action="{{ route('activities.update', ['slug' => request()->route('slug'), 'activity' => $activity]) }}"
              method="POST">
            @csrf
            @method('PUT')

            {{-- TITLE --}}
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title', $activity->title) }}"
                       required>
            </div>

            {{-- DESCRIPTION --}}
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description"
                          class="form-control"
                          rows="4"
                          required>{{ old('description', $activity->description) }}</textarea>
            </div>

            {{-- SEARCH ICON --}}
            <div class="mb-3">
                <label class="form-label">Search Icon</label>
                <input type="text"
                       id="icon-search"
                       class="form-control"
                       placeholder="Search icon...">
            </div>

            {{-- ICON RESULTS --}}
            <div id="icon-results"
                 class="d-grid gap-2"
                 style="grid-template-columns: repeat(auto-fill, 60px); margin-top:10px;">
            </div>

            {{-- SELECTED + CURRENT ICON --}}
            <div class="mb-3">
                <label class="form-label">Icon</label>

                <div class="d-flex align-items-center gap-3">

                    {{-- ICON BARU --}}
                    <div id="selected-icon"
                         class="flex-fill border rounded p-3 text-center"
                         style="min-height:80px;">
                    </div>

                    {{-- PEMBATAS --}}
                    <div class="vr"></div>

                    {{-- ICON LAMA --}}
                    <div class="border rounded p-3 text-center"
                         style="min-width:100px;">
                        <div class="fw-bold mb-2">Current</div>
                        <img src="{{ $activity->icon_class }}" width="40">
                        <div style="font-size:10px">
                            {{ $activity->icon_name }}
                        </div>
                    </div>

                </div>

                <button type="button"
                        id="reset-icon"
                        class="btn btn-sm btn-warning mt-2">
                    Reset Icon
                </button>
            </div>

            {{-- HIDDEN --}}
            <input type="hidden"
                   name="icon_class"
                   id="icon-class"
                   value="{{ old('icon_class', $activity->icon_class) }}">

            <input type="hidden"
                   name="icon_name"
                   id="icon-name"
                   value="{{ old('icon_name', $activity->icon_name) }}">

            {{-- ICON COLOR --}}
            <div class="mb-3">
                <label class="form-label">Icon Color</label>
                <input type="text"
                       name="icon_color"
                       class="form-control"
                       value="{{ old('icon_color', $activity->icon_color) }}">
            </div>

            {{-- LINK --}}
            <div class="mb-3">
                <label class="form-label">Link</label>
                <input type="text"
                       name="link"
                       class="form-control"
                       value="{{ old('link', $activity->link) }}">
            </div>

            {{-- ORDER --}}
            <div class="mb-3">
                <label class="form-label">Order</label>
                <input type="number"
                       name="order_no"
                       class="form-control"
                       value="{{ old('order_no', $activity->order_no) }}"
                       readonly>
            </div>

            {{-- STATUS --}}
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="is_active" class="form-select">
                    <option value="1" {{ $activity->is_active ? 'selected' : '' }}>
                        Active
                    </option>
                    <option value="0" {{ !$activity->is_active ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>
            </div>

            <button class="btn btn-primary">
                Update
            </button>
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

// tampilkan icon awal di selected
if (iconClassInput.value) {
    selectedIcon.innerHTML = `
        <div class="border rounded p-2 text-center">
            <img src="${iconClassInput.value}" width="40">
            <div style="font-size:10px">${iconNameInput.value}</div>
        </div>
    `;
}

iconSearch.addEventListener('input', async function () {
    const query = this.value.trim();
    if (!query) {
        iconResults.innerHTML = '';
        return;
    }

    const res = await axios.get('{{ route('activities.icons', ['slug' => request()->route('slug')]) }}', {
        params: { q: query }
    });

    iconResults.innerHTML = '';

    res.data.forEach(icon => {
        const div = document.createElement('div');
        div.className = 'icon-item border rounded p-1 text-center';
        div.style.cursor = 'pointer';

        div.innerHTML = `
            <img src="${icon.preview_url}" width="40">
            <div style="font-size:10px">${icon.name}</div>
        `;

        div.onclick = () => {
            iconClassInput.value = icon.preview_url;
            iconNameInput.value  = icon.name;

            selectedIcon.innerHTML = `
                <div class="border rounded p-2 text-center border-primary">
                    <img src="${icon.preview_url}" width="40">
                    <div style="font-size:10px">${icon.name}</div>
                </div>
            `;
        };

        iconResults.appendChild(div);
    });
});

resetIconBtn.addEventListener('click', () => {
    iconClassInput.value = '';
    iconNameInput.value = '';
    selectedIcon.innerHTML = '';
});
</script>

<style>
.vr {
    width: 1px;
    background: #dee2e6;
    height: 80px;
}
</style>
@endpush
