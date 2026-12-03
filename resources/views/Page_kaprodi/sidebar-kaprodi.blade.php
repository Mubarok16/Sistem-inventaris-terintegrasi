<!-- Sidebar -->
<ul class="navbar-nav sidebar sidebar-light accordion" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/dashboard/mahasiswa') }}">
        <div class="sidebar-brand-icon">
            <img src="{{ asset('images/logo_ft.png') }}">
        </div>
        <div class="sidebar-brand-text mx-3">SIPRA</div> {{-- Sistem inteGrasi peMinjaman sarana prasarana dan Agenda kegiatan --}}
    </a>
    <hr class="sidebar-divider my-0">
    <li class="nav-item {{ $halaman === 'contentDashborKaprodi' ? 'bg-gray-200' : '' }}">
        <a class="nav-link" href="{{ route('dashboard-kaprodi') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>
    <hr class="sidebar-divider">
    <div class="sidebar-heading">
        Features
    </div>
    <li class="nav-item {{ $halaman === 'contentDataBarang' ? 'bg-gray-200' : '' }}">
        <a class="nav-link" href="{{ route('data-barang-kaprodi') }}">
            <i class="fas fa-fw fa-boxes"></i>
            <span>Data Barang</span>
        </a>
    </li>
    <li class="nav-item {{ $halaman === 'contentDataRuangan' ? 'bg-gray-200' : '' }}">
        <a class="nav-link" href="{{ route('data-ruangan-kaprodi') }}">
            <i class="fas fa-fw fa-door-open"></i>
            <span>Data Ruangan</span>
        </a>
    </li>
    <li class="nav-item {{ $halaman === 'contentPengadaanBarang' ? 'bg-gray-200' : '' }}">
        <a class="nav-link" href="{{ route('pengadaan-barang-kaprodi') }}">
            <i class="fas fa-fw fa-truck-loading"></i>
            <span>Pengadaan Barang</span>
        </a>
    </li>
    <li class="nav-item {{ $halaman === 'contentPerawatanBarang' ? 'bg-gray-200' : '' }}">
        <a class="nav-link collapsed" href="{{ route('page-pengajuan-perawatan-barang-kaprodi') }}">
            <i class="fas fa-fw fa-wrench"></i>
            <span>Perawatan Barang dan Ruang</span>
        </a>
        <div id="collapseForm" class="collapse" aria-labelledby="headingForm" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Forms</h6>
                <a class="collapse-item" href="form_basics.html">Form Basics</a>
                <a class="collapse-item" href="form_advanceds.html">Form Advanceds</a>
            </div>
        </div>
    </li>
</ul>
<!-- Sidebar -->
