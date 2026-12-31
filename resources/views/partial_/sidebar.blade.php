
@php
    // Ambil slug cabang dari URL aktif
    $slug = request()->route('slug');
@endphp

<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

    {{-- Sidebar Brand --}}
    <div class="sidebar-brand">
        <a href="{{ route('dashboard.index', ['slug' => $slug]) }}"
           class="brand-link">

            <img src=""
                 alt=""
                 class="brand-image opacity-75 shadow" />

            <span class="brand-text fw-light">
                Absensi SMB VPM
            </span>
        </a>
    </div>

    {{-- Sidebar Wrapper --}}
    <div class="sidebar-wrapper">

        <nav class="mt-2">

            <ul class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                role="menu"
                data-accordion="false">

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a href="{{ route('dashboard.index', ['slug' => $slug]) }}"
                       class="nav-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">

                        <i class="nav-icon bi bi-speedometer"></i>

                        <p>Dashboard</p>
                    </a>
                </li>


                {{-- Mata Pelajaran --}}
                <li class="nav-item">
                    <a href="{{ route('mapel.index', ['slug' => $slug]) }}"
                       class="nav-link">

                        <i class="nav-icon bi bi-palette"></i>
                        <p>Mata Pelajaran</p>
                    </a>
                </li>


                {{-- Sesi Pelajaran --}}
                <li class="nav-item">
                    <a href="{{ route('sesi.index', ['slug' => $slug]) }}"
                       class="nav-link">

                        <i class="nav-icon bi bi-palette"></i>
                        <p>Sesi Pelajaran</p>
                    </a>
                </li>


                {{-- Kelas --}}
                <li class="nav-item">
                    <a href="{{ route('kelas.index', ['slug' => $slug]) }}"
                       class="nav-link">

                        <i class="nav-icon bi bi-palette"></i>
                        <p>Kelas</p>
                    </a>
                </li>


                {{-- User Management --}}
                <li class="nav-header">USER MANAGEMENT</li>

                <li class="nav-item">

                    <a href="#" class="nav-link">

                        <i class="nav-icon bi bi-people"></i>

                        <p>
                            Siswa
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('students.index', ['slug' => $slug]) }}"
                               class="nav-link">

                                <i class="nav-icon bi bi-circle"></i>
                                <p>Data Siswa</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('student.approval', ['slug' => $slug]) }}"
                               class="nav-link">

                                <i class="nav-icon bi bi-circle"></i>
                                <p>Approval Siswa</p>
                            </a>
                        </li>

                    </ul>
                </li>


                {{-- Guru --}}
                <li class="nav-item">

                    <a href="#" class="nav-link">

                        <i class="nav-icon bi bi-person-workspace"></i>

                        <p>
                            Guru
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('guru.index', ['slug' => $slug]) }}"
                               class="nav-link">

                                <i class="nav-icon bi bi-circle"></i>
                                <p>Data Guru</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('guru.approval', ['slug' => $slug]) }}"
                               class="nav-link">

                                <i class="nav-icon bi bi-circle"></i>
                                <p>Approval Guru</p>
                            </a>
                        </li>

                    </ul>
                </li>


                {{-- Management Jadwal --}}
                <li class="nav-header">MANAGEMENT JADWAL</li>

                <li class="nav-item">

                    <a href="#" class="nav-link">

                        <i class="nav-icon bi bi-calendar-week"></i>

                        <p>
                            Jadwal Guru
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('jadwal.index', ['slug' => $slug]) }}"
                               class="nav-link">

                                <i class="nav-icon bi bi-circle"></i>
                                <p>Jadwal</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('jadwalguru.index', ['slug' => $slug]) }}"
                               class="nav-link">

                                <i class="nav-icon bi bi-circle"></i>
                                <p>Jadwal Mengajar</p>
                            </a>
                        </li>

                    </ul>
                </li>


                {{-- Konten Website --}}
                <li class="nav-header">KONTEN WEBSITE</li>

                <li class="nav-item">
                    <a href="{{ route('banner.index', ['slug' => $slug]) }}"
                       class="nav-link">

                        <i class="nav-icon bi bi-image"></i>
                        <p>Banner</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('activities.index', ['slug' => $slug]) }}"
                       class="nav-link">

                        <i class="nav-icon bi bi-stars"></i>
                        <p>Activities</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('classes.index', ['slug' => $slug]) }}"
                       class="nav-link">

                        <i class="nav-icon bi bi-easel"></i>
                        <p>Our Classes</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('about-us.index', ['slug' => $slug]) }}"
                       class="nav-link">

                        <i class="nav-icon bi bi-info-circle"></i>
                        <p>About Us</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('events.index', ['slug' => $slug]) }}"
                       class="nav-link">

                        <i class="nav-icon bi bi-calendar-event"></i>
                        <p>Event</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('galleries.index', ['slug' => $slug]) }}"
                       class="nav-link">

                        <i class="nav-icon bi bi-images"></i>
                        <p>Gallery</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('contact_information.index', ['slug' => $slug]) }}"
                       class="nav-link">

                        <i class="nav-icon bi bi-telephone"></i>
                        <p>Contact Information</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('topbarfooter.index', ['slug' => $slug]) }}"
                       class="nav-link">

                        <i class="nav-icon bi bi-layout-text-window"></i>
                        <p>Topbar and Footer</p>
                    </a>
                </li>


                {{-- WhatsApp --}}
                <li class="nav-header">WHATSAPP BROADCAST</li>

                <li class="nav-item">
                    <a href="{{ route('devices.index', ['slug' => $slug]) }}"
                       class="nav-link">

                        <i class="nav-icon bi bi-whatsapp"></i>
                        <p>Device WhatsApp</p>
                    </a>
                </li>

            </ul>

        </nav>

    </div>

</aside>
