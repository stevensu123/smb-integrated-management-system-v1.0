@extends('layouts.app')
@section('page_title', 'Data Kelas')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* hide select */
        select.dropdown {
            display: none;
        }

        /* wrapper khusus */
        .custom-select-wrapper {
            position: relative;
            width: 100%;
        }

        /* select box */
        .dropdown-select {
            padding: 12px 16px;
            width: 100%;
            /* ✅ ubah ini */
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            cursor: pointer;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* SVG icon */
        .dropdown-icon {
            width: 20px;
            height: 20px;
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        /* rotate icon */
        .dropdown-select.active .dropdown-icon {
            transform: rotate(180deg);
        }

        /* menu */
        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            z-index: 1000;
            /* ✅ ubah ini */
            margin-top: 8px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);

            opacity: 0;
            transform: translateY(-15px) scale(0.95);
            pointer-events: none;

            transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .dropdown-select {
            box-sizing: border-box;
        }

        .dropdown-menu {
            box-sizing: border-box;
        }

        /* show (spring feel) */
        .dropdown-menu.show {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        /* search */
        .dropdown-menu input {
            width: 100%;
            padding: 12px;
            border: none;
            background: #f0f0f0;
            outline: none;
            border-radius: 8px 8px 0 0;
        }

        /* list */
        .dropdown-menu-inner {
            max-height: 200px;
            overflow-y: auto;
        }

        /* item */
        .dropdown-menu-item {
            padding: 12px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .dropdown-menu-item:hover {
            background: #eee;
        }

        .dropdown-menu-item.is-select {
            background: #3b82f6;
            color: white;
        }


        .heading {
            text-align: center;
        }

        button,
        .button {
            position: relative;
            display: inline-block;
            color: white;
            padding: 0.75rem 2rem;
            margin: 0 auto;
            background-color: #374d72;
            border: none;
            width: 100%;
            font-weight: bold;
            font-size: 1.2rem;
            text-align: center;
            -webkit-transition: all 0.3s;
            -moz-transition: all 0.3s;
            transition: all 0.3s;
        }

        button:hover,
        .button:hover {
            background-color: #374d72;
        }

        button:hover:before,
        button:hover:after,
        .button:hover:before,
        .button:hover:after {
            color: #4cc4cf;
        }

        button:after,
        button:before,
        .button:after,
        .button:before {
            -webkit-transition: all 0.3s;
            -moz-transition: all 0.3s;
            transition: all 0.3s;
        }

     /* LAYOUT */
.tabs {
    display: flex;
}

.tab-list {
    width: 220px;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

/* BUTTON */
.tab-toggle {
    width: 100%;
    padding: 12px 15px;
    background: #3c4f6e;
    color: white;
    border: none;
    text-align: left;
    cursor: pointer;

    display: flex;
    justify-content: space-between;
    align-items: center;

    transition: all 0.3s ease;
}

/* HOVER */
.tab-toggle:hover {
    background: #2f3f5c;
}

/* ACTIVE */
.tab-toggle.active {
    background: #ffffff;
    color: #3c4f6e;
    border-left: 4px solid #3c4f6e;
}

/* ICON */
.arrow {
    transition: transform 0.3s ease;
}

/* ICON ANIMATION */
.tab-toggle.active .arrow {
    transform: translateX(5px); /* geser dikit */
}

/* CONTENT AREA */
.tab-content {
    flex: 1;
    margin-left: 20px;
    padding: 20px;
    background: #f4f6f9;
    position: relative;
    overflow: hidden;
}

/* CONTENT ANIMATION */
.content {
    position: absolute;
    width: 100%;
    opacity: 0;
    transform: translateX(20px);
    transition: all 0.4s ease;
}

/* ACTIVE CONTENT */
.content.active {
    position: relative;
    opacity: 1;
    transform: translateX(0);
}

        /* ANTI OVERFLOW */
        .card-body {
            overflow: hidden;
        }
    </style>
    <div class="card card-info card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <div class="card-title">Laporan Absensi</div>
        </div>
        <!--end::Header-->
        <!--begin::Body-->
        <div class="card-body">

            <div class="tabs">

                <!-- LEFT TAB -->
                <div class="tab-list">
                    <button class="tab-toggle active" data-tab="tab1">Laporan Persatu Bulan
                          <i class="fas fa-chevron-right"></i>
                    </button>
                    <button class="tab-toggle" data-tab="tab2">Laporan PerTriwulan
                         <i class="fas fa-chevron-right"></i>
                    </button>
                    <button class="tab-toggle" data-tab="tab3">Comming soon
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>

                <!-- RIGHT CONTENT -->
                <div class="tab-content">
                    <div class="content active" id="tab1">
                        <h4>Tab 1 Content</h4>
                        <form name="countries" class="form" id="form">
                            <div class="row">
                                <h1>Filter Waktu</h1>
                                <hr>
                                <div class="col-md-6 mb-3">
                                    <div class="custom-select-wrapper">
                                        <label class="form-label">Bulan</label>
                                        <select id="bulan" name="bulan" class="form-select dropdown">
                                            <option disabled selected>Pilih Bulan</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="custom-select-wrapper">
                                        <label class="form-label">Tahun</label>
                                        <select id="tahun" name="tahun" class="form-select dropdown">
                                            <option disabled selected>Pilih Tahun</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <h1>Filter Akademik</h1>
                                <hr>
                                <div class="col-md-4 mb-3">
                                    <div class="custom-select-wrapper">
                                        <label class="form-label">Kelas</label>
                                        <select id="kelas" name="kelas" class="form-select dropdown">
                                            <option value="">Pilih Kelas</option>
                                            @foreach ($kelas as $k)
                                                <option value="{{ $k->id }}">
                                                    {{ $k->nama_kelas }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="custom-select-wrapper">
                                        <label class="form-label">Mapel</label>
                                        <select id="mapel" name="mapel" class="form-select dropdown">
                                            <option value="">Pilih Mata Pelajaran</option>
                                            @foreach ($mapel as $m)
                                                <option value="{{ $m->id }}">
                                                    {{ $m->nama_mapel }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="custom-select-wrapper">
                                        <label class="form-label">Sesi</label>
                                        <select id="sesi" name="sesi" class="form-select dropdown">
                                            <option value="">Pilih Sesi Pelajaran</option>
                                            @foreach ($sesi as $s)
                                                <option value="{{ $s->id }}">
                                                    {{ $s->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <h1>Filter Guru Siswa</h1>
                                <hr>
                                <div class="col-md-6 mb-3">
                                    <div class="custom-select-wrapper">
                                        <label class="form-label">Guru</label>
                                        <select id="guru" name="guru" class="form-select dropdown">
                                            <option value="">Pilih Guru</option>
                                            @foreach ($guru as $s)
                                                <option value="{{ $s->id }}">
                                                    {{ $s->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="custom-select-wrapper">
                                        <label class="form-label">Siswa</label>
                                        <select id="siswa" name="siswa" class="form-select dropdown">
                                            <option value="">Pilih Siswa</option>
                                            @foreach ($siswa as $s)
                                                <option value="{{ $s->id }}">
                                                    {{ $s->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <hr>

                            <button type="button" onclick="exportPdf()" class="btn btn-danger">
                                Export PDF
                            </button>
                        </form>
                    </div>

                    <div class="content" id="tab2">
                        <h4>Tab 2 Content</h4>
                    </div>

                    <div class="content" id="tab3">
                        <h4>Tab 3 Content</h4>
                    </div>
                </div>

            </div>

            <!--begin::Row-->

            <!--end::Row-->
        </div>
    </div>
@endsection

@push('scripts')
    {{-- <script>
        const filters = ["kelas", "guru", "mapel", "sesi"];

        // =========================
        // EVENT FILTER
        // =========================
        filters.forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener("change", updateFilter);
            }
        });

        function updateFilter() {
            console.log("FILTER JALAN 🔥");

            const params = new URLSearchParams();

            filters.forEach(id => {
                const val = document.getElementById(id).value;

                // ❗ skip kalau kosong
                if (val && val !== "") {
                    params.append(id, val);
                }
            });

            fetch(`${@json(url(request()->route('slug') . '/filter-absensi'))}?${params.toString()}`)
                .then(res => res.json())
                .then(data => {
                    console.log("DATA:", data);

                    updateSelect("kelas", data.kelas, "nama_kelas");
                    updateSelect("guru", data.guru, "nama");
                    updateSelect("mapel", data.mapel, "nama_mapel");
                    updateSelect("sesi", data.sesi, "nama");

                    refreshDropdown();
                })
                .catch(err => console.error("ERROR:", err));
        }

        // =========================
        // UPDATE SELECT
        // =========================
        function updateSelect(id, items, label) {
            const select = document.getElementById(id);
            if (!select) return;

            const currentValue = select.value;

            select.innerHTML = `<option value="">Pilih</option>`;

            let found = false;

            items.forEach(item => {
                if (item.id == currentValue) found = true;
                select.innerHTML += `<option value="${item.id}">${item[label]}</option>`;
            });

            if (items.length === 1) {
                // auto select hanya kalau 1 data
                select.value = String(items[0].id);
            } else {
                // kalau lebih dari 1, reset biar user pilih sendiri
                select.value = "";
            }

            // update label dropdown custom
            const custom = select.nextElementSibling;
            if (custom && custom.classList.contains("dropdown-select")) {
                const selectedOption = select.options[select.selectedIndex];
                if (selectedOption) {
                    custom.querySelector("span").textContent = selectedOption.text;
                }
            }
        }

        // =========================
        // REFRESH DROPDOWN
        // =========================
        function refreshDropdown() {
            document.querySelectorAll(".dropdown-select").forEach(el => el.remove());
            document.querySelectorAll(".dropdown-menu").forEach(el => el.remove());

            document.querySelectorAll("select.dropdown").forEach(createDropdown);
        }
    </script> --}}
    <script>
      $(document).ready(function () {
    $('.tab-toggle').click(function () {
        let target = $(this).data('tab');

        if ($(this).hasClass('active')) return;

        $('.tab-toggle').removeClass('active');
        $(this).addClass('active');

        $('.content').removeClass('active');

        setTimeout(() => {
            $('#' + target).addClass('active');
        }, 100);
    });
});
        function exportPdf() {
            const bulan = document.getElementById("bulan").value;
            const tahun = document.getElementById("tahun").value;

            if (!bulan || !tahun) {
                alert("Bulan dan Tahun wajib dipilih!");
                return;
            }

            const params = new URLSearchParams();

            ["kelas", "guru", "mapel", "sesi", "bulan", "tahun"].forEach(id => {
                const val = document.getElementById(id).value;
                if (val) params.append(id, val);
            });

            window.location.href = `/export-absensi?${params.toString()}`;
        }
    </script>
    <script>
        const filters = ["kelas", "guru", "mapel", "sesi", "bulan", "tahun"];

        // =========================
        // EVENT FILTER
        // =========================
        filters.forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener("change", updateFilter);
            }
        });

        let isUpdating = false;
        let isInitializing = false;
        let isTabSwitching = false;

        window.addEventListener("blur", () => {
            isTabSwitching = true;
        });

        window.addEventListener("focus", () => {
            setTimeout(() => {
                isTabSwitching = false;
            }, 200);
        });

        function updateFilter(e) {
            if (isUpdating || isInitializing || isTabSwitching) return;

            const changedId = e.target.id;

            const params = new URLSearchParams();

            filters.forEach(id => {
                const val = document.getElementById(id).value;
                if (val) params.append(id, val);
            });

            fetch(`${@json(url(request()->route('slug') . '/filter-absensi'))}?${params.toString()}`)
                .then(res => res.json())
                .then(data => {

                    // 🔥 CEK apakah semua kosong
                    const isEmpty =
                        data.kelas.length === 0 &&
                        data.guru.length === 0 &&
                        data.mapel.length === 0 &&
                        data.sesi.length === 0;

                    if (isEmpty) {

                        // 🔥 BALIKIN VALUE YANG DIPILIH (UNDO)
                        document.getElementById(changedId).value = "";

                        // 🔥 ALERT
                        Swal.fire({
                            icon: "warning",
                            title: "Data tidak ditemukan",
                            text: "Guru ini belum memiliki jadwal / absensi",
                            confirmButtonColor: "#3085d6"
                        });

                        return; // ❗ STOP di sini (jangan update dropdown)
                    }

                    isUpdating = true;

                    const isTimeFilter = ["bulan", "tahun"].includes(changedId);

                    if (!isTimeFilter) {
                        updateSelect("kelas", data.kelas, "nama_kelas", changedId);
                        updateSelect("guru", data.guru, "nama", changedId);
                        updateSelect("mapel", data.mapel, "nama_mapel", changedId);
                        updateSelect("sesi", data.sesi, "nama", changedId);

                        refreshDropdown();
                    }

                    isUpdating = false;
                });
        }

        // =========================
        // UPDATE SELECT (FIX UTAMA)
        // =========================
        function updateSelect(id, items, label, changedId) {
            const select = document.getElementById(id);
            if (!select) return;

            const currentValue = select.value;

            // reset option
            select.innerHTML = `<option value="">Pilih</option>`;

            items.forEach(item => {
                select.innerHTML += `<option value="${item.id}">${item[label]}</option>`;
            });

            // 🔥 CEGAH auto select dari bulan & tahun
            const isTimeFilter = changedId === "bulan" || changedId === "tahun";

            if (!isTimeFilter && items.length === 1) {
                // ✅ hanya auto select kalau bukan bulan/tahun
                select.value = String(items[0].id);
            } else {
                // ✅ pertahankan pilihan lama kalau masih ada
                if (currentValue) {
                    const stillExist = items.find(item => item.id == currentValue);
                    if (stillExist) {
                        select.value = currentValue;
                    }
                }
            }

            // update custom dropdown label
            const custom = select.nextElementSibling;
            if (custom && custom.classList.contains("dropdown-select")) {
                const selectedOption = select.options[select.selectedIndex];
                custom.querySelector("span").textContent =
                    selectedOption?.text || "Pilih";
            }
        }

        // =========================
        // REFRESH DROPDOWN
        // =========================
        function refreshDropdown() {
            document.querySelectorAll(".dropdown-select").forEach(el => el.remove());
            document.querySelectorAll(".dropdown-menu").forEach(el => el.remove());

            document.querySelectorAll("select.dropdown").forEach(createDropdown);
        }
    </script>
    <script>
        // =========================
        // GENERATE TAHUN
        // =========================
        function generateTahun(selectId, before = 1, after = 3) {
            const select = document.getElementById(selectId);
            if (!select) return;

            const currentYear = new Date().getFullYear();

            for (let year = currentYear - before; year <= currentYear + after; year++) {
                const option = document.createElement("option");
                option.value = year;
                option.textContent = year;

                if (year === currentYear) {
                    option.selected = true;
                }

                select.appendChild(option);
            }
        }

        generateTahun("tahun");


        // =========================
        // GENERATE BULAN
        // =========================
        const bulan = [
            "Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];

        const selectBulan = document.getElementById("bulan");

        bulan.forEach((nama, index) => {
            const option = document.createElement("option");
            option.value = String(index + 1).padStart(2, "0");
            option.textContent = nama;
            selectBulan.appendChild(option);
        });


        // =========================
        // CUSTOM DROPDOWN
        // =========================
        document.querySelectorAll("select.dropdown").forEach(createDropdown);

        function createDropdown(select) {
            if (!select || !select.options) return;

            const options = Array.from(select.options);

            const selected = document.createElement("div");
            selected.className = "dropdown-select";

            const label = document.createElement("span");
            label.textContent = options[select.selectedIndex]?.textContent || options[0].textContent;

            const icon = document.createElementNS("http://www.w3.org/2000/svg", "svg");
            icon.setAttribute("viewBox", "0 0 24 24");
            icon.classList.add("dropdown-icon");

            const path = document.createElementNS("http://www.w3.org/2000/svg", "path");
            path.setAttribute("d", "M6 9l6 6 6-6");
            path.setAttribute("stroke", "currentColor");
            path.setAttribute("stroke-width", "2");
            path.setAttribute("fill", "none");

            icon.appendChild(path);

            selected.appendChild(label);
            selected.appendChild(icon);

            const menu = document.createElement("div");
            menu.className = "dropdown-menu";

            const search = document.createElement("input");
            search.placeholder = "Search...";

            const list = document.createElement("div");
            list.className = "dropdown-menu-inner";

            menu.appendChild(search);
            menu.appendChild(list);

            select.after(selected);
            selected.after(menu);

            options.forEach((opt) => {
                const item = document.createElement("div");
                item.className = "dropdown-menu-item";
                item.textContent = opt.textContent;
                item.dataset.value = opt.value;

                if (opt.selected) item.classList.add("is-select");

                item.onclick = () => {
                    label.textContent = opt.textContent;
                    select.value = opt.value;

                    list.querySelectorAll(".dropdown-menu-item")
                        .forEach(el => el.classList.remove("is-select"));

                    item.classList.add("is-select");

                    closeDropdown();

                    updateFilter({
                        target: select
                    }); // 🔥 langsung panggil
                };

                list.appendChild(item);
            });

            selected.onclick = () => {
                menu.classList.toggle("show");
                selected.classList.toggle("active");
                search.focus();
            };

            function closeDropdown() {
                menu.classList.remove("show");
                selected.classList.remove("active");
            }

            search.oninput = () => {
                const val = search.value.toLowerCase();
                list.querySelectorAll(".dropdown-menu-item").forEach(item => {
                    item.style.display = item.textContent.toLowerCase().includes(val) ?
                        "block" :
                        "none";
                });
            };

            document.addEventListener("click", (e) => {
                if (e.target !== selected && !menu.contains(e.target)) {
                    closeDropdown();
                }
            });
        }
    </script>
@endpush
