<aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-color: #33658A">

    <!-- Brand Logo -->
    <a href="/" class="brand-link pl-3">
        <img src="{{ asset ('/img/me.png') }}" alt="Bapenda ME" class="brand-image">
        <span class="brand-text font-weight-light p-nav">E-SPPD ME</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel d-flex">
            <div class="row my-3">
                <div class="col-12 d-flex justify-content-center">
                    @if(auth()->user()->avatar && Storage::exists(auth()->user()->avatar))
                    <img class="rounded-circle" width="160px" height="260px" src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="User Avatar">
                    @else
                    <img class="img-circle elevation-2" src="{{ asset(auth()->user()->avatar) }}">
                    @endif
                </div>

                <div class="col-12 d-flex justify-content-center mt-2">
                    <div class="info">
                        <a href="{{ route('profile') }}" class="d-block">{{ auth()->user()->name }}</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navbar -->
        <nav class="nav mt-4">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <!-- Add icons to the links using the .nav-icon class
                    with font-awesome or any other icon font library -->
                <li class="nav-item menu-open">
                    <a href="/" class="nav-link {{ ($tittle === "Dashboard") ? 'active' : '' }}">
                        <i class="bi bi-speedometer mr-3"></i>
                        <p class="p-nav">
                            DASHBOARD
                        </p>
                    </a>
                </li>

                <!-- Kepegaiwaian -->
                {{-- @can('admin') --}}
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-people-fill mr-3"></i>
                        <p class="p-nav">
                            KEPEGAWAIAN
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="{{ route('golongan.index') }}" class="nav-link {{ Request::is('golongan*') ? 'active' : '' }}"><i class="nav-icon bi bi-sort-alpha-up pl-4"></i>
                                <p class="p-subnav">Golongan</p>
                            </a></li>
                        <li class="nav-item"><a href="{{ route('jabatan.index') }}" class="nav-link {{ Request::is('jabatan*') ? 'active' : '' }}"><i class="nav-icon bi bi-sort-up pl-4"></i>
                                <p class="p-subnav">Jabatan</p>
                            </a></li>
                        <li class="nav-item"><a href="{{ route('pegawai.index') }}" class="nav-link {{ Request::is('pegawai*') ? 'active' : '' }}"><i class="nav-icon bi bi-person-plus-fill pl-4"></i>
                                <p class="p-subnav">Data Pegawai</p>
                            </a></li>
                        <li class="nav-item"><a href="{{ route('divisi.index') }}" class="nav-link {{ Request::is('divisi*') ? 'active' : '' }}"><i class="nav-icon bi bi-display-fill pl-4"></i>
                                <p class="p-subnav">Data Bidang</p>
                            </a></li>
                    </ul>
                </li>
                {{-- @endcan --}}
                <!-- /.Kepegawaian -->

                <!-- Kegiatan Master -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-wallet-fill mr-3"></i>
                        <p class="p-nav">
                            MASTER KEGIATAN
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="{{ route('kegiatan.index') }}" class="nav-link {{ Request::is('kegiatan*') ? 'active' : '' }}"><i class="nav-icon bi bi-table pl-4"></i>
                                <p class="p-subnav"> Anggaran Kegiatan </p>
                            </a></li>
                    </ul>
                </li>
                <!-- /.Kegiatan Master -->

                <!-- Rincian Master -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-journal-bookmark-fill mr-3"></i>
                        <p class="p-nav">
                            MASTER RINCIAN
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="{{ route('acuan_biaya.index') }}" class="nav-link {{ Request::is('acuan_biaya*') ? 'active' : '' }}"><i class="nav-icon bi bi-tags-fill pl-4"></i>
                                <p class="p-subnav"> Biaya Harian </p>
                            </a></li>
                        <li class="nav-item"><a href="{{ route('acuan_transportasi.index') }}" class="nav-link {{ Request::is('acuan_transportasi*') ? 'active' : '' }}"><i class="nav-icon bi bi-car-front-fill pl-4"></i>
                                <p class="p-subnav"> Biaya Transportasi </p>
                            </a></li>
                        <li class="nav-item"><a href="{{ route('bbm.index') }}" class="nav-link {{ Request::is('bbm*') ? 'active' : '' }}"><i class="nav-icon bi bi-fuel-pump-fill pl-4"></i>
                                <p class="p-subnav"> Biaya BBM </p>
                            </a></li>
                        <li class="nav-item"><a href="{{ route('penginapan.index') }}" class="nav-link {{ Request::is('penginapan*') ? 'active' : '' }}"><i class="nav-icon bi bi-buildings-fill pl-4"></i>
                                <p class="p-subnav"> Biaya Hotel </p>
                            </a></li>
                    </ul>
                </li>
                <!-- /.Rincian Master -->

                <!-- Dasar Hukum Master -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-award-fill mr-3"></i>
                        <p class="p-nav">
                            DASAR HUKUM
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="{{ route('dasar_hukum.index') }}" class="nav-link {{ Request::is('dasar_hukum*') ? 'active' : '' }}"><i class="nav-icon bi bi-card-checklist pl-4"></i>
                                <p class="p-subnav"> Dasar Hukum </p>
                            </a></li>
                    </ul>
                </li>
                <!-- /.Dasar Hukum Master -->

                <!-- SPPD -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-folder-fill mr-3"></i>
                        <p class="p-nav">
                            SPPD
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="{{ route('sppd.index') }}" class="nav-link {{ Request::is('sppd*') ? 'active' : '' }}"><i class="nav-icon bi bi-window-plus pl-4"></i>
                                <p class="p-subnav"> Input SPPD </p>
                            </a></li>
                        <li class="nav-item"><a href="{{ route('cetak_surat.index') }}" class="nav-link {{ Request::is('cetak_surat*') ? 'active' : '' }}"><i class="nav-icon bi bi-printer-fill pl-4"></i>
                                <p class="p-subnav"> Cetak SPPD </p>
                            </a></li>
                        <li class="nav-item"><a href="{{ route('laporan') }}" class="nav-link {{ Request::is('laporan*') ? 'active' : '' }}"><i class="nav-icon bi bi-file-earmark-text-fill pl-4"></i>
                                <p class="p-subnav"> Laporan SPPD </p>
                            </a></li>
                    </ul>
                </li>
                <!-- /.SPPD -->

                <!-- Agenda -->
                {{-- <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-copy"></i>
                        <p>
                        Pengagenda
                        <i class="bi bi-file-earmark-plus"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="{{ route('kegiatan.index') }}" class="nav-link {{ Request::is('user*') ? 'active' : '' }}"><i class="nav-icon bi bi-table pl-4"></i>
                <p class="pl-4"> Master Kegiatan </p></a></li>
                <li class="nav-item"><a href="/add_sppd" class="nav-link {{ Request::is('user*') ? 'active' : '' }}"><i class="nav-icon bi bi-window-plus pl-4"></i>
                        <p class="pl-4"> Input SPPD </p>
                    </a></li>
                <li class="nav-item"><a href="/print_sppd" class="nav-link {{ Request::is('user*') ? 'active' : '' }}"><i class="nav-icon bi bi-printer-fill pl-4"></i>
                        <p class="pl-4"> Cetak SPPD </p>
                    </a></li>
                <li class="nav-item"><a href="/report_sppd" class="nav-link {{ Request::is('user*') ? 'active' : '' }}"><i class="nav-icon bi bi-file-earmark-text-fill pl-4"></i>
                        <p class="pl-4"> Laporan SPPD </p>
                    </a></li>
            </ul>
            </li> --}}
            <!-- /.Agenda -->

            <!-- Laporan Surat -->
            {{-- <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-stack pl-1"></i>
                            <p class="pl-1">
                            Arsip Surat
                            <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="/add" class="nav-link {{ Request::is('user*') ? 'active' : '' }}"><i class="nav-icon bi bi-envelope-fill pl-4"></i>
            <p class="pl-4">Surat Masuk</p></a></li>
            <li class="nav-item"><a href="/calender" class="nav-link {{ Request::is('user*') ? 'active' : '' }}"><i class="nav-icon bi bi-envelope-open-fill pl-4"></i>
                    <p class="pl-4">Surat Keluar</p>
                </a></li>
            </ul>
            </li> --}}
            <!-- /.Laporan Surat -->
            </ul>
        </nav>
        <!-- /.Navbar -->

    </div>
    <!-- /.sidebar -->

</aside>