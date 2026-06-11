<ul class="navbar-nav sidebar sidebar-dark accordion"
    id="accordionSidebar"
    style="background-color:#3b2464;">

    {{-- BRAND --}}
    <a class="sidebar-brand d-flex align-items-center justify-content-center"
       href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height:40px;">
        </div>
        <div class="sidebar-brand-text mx-2 text-capitalize">
            Barokah Bimbel
        </div>
    </a>

    <hr class="sidebar-divider my-0">


    {{-- Dashboard --}}
    <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
    </li>


    <hr class="sidebar-divider">

    {{-- ================= ADMIN SAJA ================= --}}
    @if(auth()->user()->role == 'admin')

        <li class="nav-item {{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('pengguna.index') }}">
                <i class="fas fa-user"></i>
                <span>Data Pengguna</span>
            </a>
        </li>

    @endif


    {{-- ============ ADMIN + KEPALA ============ --}}
    @if(in_array(auth()->user()->role, ['admin','kepala']))

        {{-- Data Tentor --}}
        <li class="nav-item {{ request()->routeIs('tentor.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('tentor.index') }}">
                <i class="fas fa-chalkboard-teacher"></i>
                <span>Data Tentor</span>
            </a>
        </li>

        {{-- Kelas --}}
        <li class="nav-item {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('kelas.index') }}">
                <i class="fas fa-school"></i>
                <span>Kelas</span>
            </a>
        </li>

        {{-- Jadwal --}}
        <li class="nav-item {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('jadwal.index') }}">
                <i class="fas fa-calendar-alt"></i>
                <span>Jadwal</span>
            </a>
        </li>

        {{-- Absensi --}}
        <li class="nav-item {{ request()->routeIs('absensi.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('absensi.index') }}">
                <i class="fas fa-clipboard-check"></i>
                <span>Absensi</span>
            </a>
        </li>

        {{-- Cuti --}}
        <li class="nav-item {{ request()->routeIs('cuti.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('cuti.index') }}">
                <i class="fas fa-plane-departure"></i>
                <span>Surat Izin</span>
            </a>
        </li>

        {{-- Gaji --}}
        <li class="nav-item {{ request()->routeIs('gaji.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('gaji.index') }}">
                <i class="fas fa-money-bill-wave"></i>
                <span>Gaji</span>
            </a>
        </li>

    @endif


    <hr class="sidebar-divider d-none d-md-block">

    {{-- TOGGLER --}}
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
