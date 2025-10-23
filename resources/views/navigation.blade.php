<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" height="40" class="me-2">
            <span class="fw-bold text-primary">Ekstra Sekolah</span>
        </a>

        <!-- Toggle Button untuk Mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Navigation Links (Center) -->
            <ul class="navbar-nav mx-auto">
                <!-- Beranda -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}">Beranda</a>
                </li>

                <!-- Modul Anggota -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarAnggota" role="button" 
                       data-bs-toggle="dropdown" aria-expanded="false">
                        Anggota
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarAnggota">
                        <li><a class="dropdown-item" href="{{ route('anggota.index') }}">Daftar Anggota</a></li>
                        <li><a class="dropdown-item" href="{{ route('anggota.create') }}">Tambah Anggota</a></li>
                    </ul>
                </li>

                <!-- Modul Kegiatan -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarKegiatan" role="button" 
                       data-bs-toggle="dropdown" aria-expanded="false">
                        Kegiatan
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarKegiatan">
                        <li><a class="dropdown-item" href="{{ route('kegiatan.index') }}">Daftar Kegiatan</a></li>
                        <li><a class="dropdown-item" href="{{ route('jadwal.index') }}">Jadwal Kegiatan</a></li>
                        <li><a class="dropdown-item" href="{{ route('kehadiran.index') }}">Kehadiran</a></li>
                    </ul>
                </li>

                <!-- Modul Materi -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarMateri" role="button" 
                       data-bs-toggle="dropdown" aria-expanded="false">
                        Materi
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarMateri">
                        <li><a class="dropdown-item" href="{{ route('materi.index') }}">Daftar Materi</a></li>
                        <li><a class="dropdown-item" href="{{ route('materi.kategori') }}">Kategori Materi</a></li>
                    </ul>
                </li>

                <!-- Modul Pengumuman & Dokumentasi -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarInfo" role="button" 
                       data-bs-toggle="dropdown" aria-expanded="false">
                        Informasi
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarInfo">
                        <li><a class="dropdown-item" href="{{ route('pengumuman.index') }}">Pengumuman</a></li>
                        <li><a class="dropdown-item" href="{{ route('dokumentasi.index') }}">Dokumentasi</a></li>
                        <li><a class="dropdown-item" href="{{ route('prestasi.index') }}">Prestasi</a></li>
                    </ul>
                </li>

                <!-- Modul Diskusi -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDiskusi" role="button" 
                       data-bs-toggle="dropdown" aria-expanded="false">
                        Diskusi
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDiskusi">
                        <li><a class="dropdown-item" href="{{ route('diskusi.index') }}">Forum Diskusi</a></li>
                        <li><a class="dropdown-item" href="{{ route('diskusi.create') }}">Buat Topik Baru</a></li>
                    </ul>
                </li>
            </ul>

            <!-- Login Button (Right) -->
            <div class="d-flex">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                @else
                    <div class="dropdown">
                        <a class="btn btn-outline-primary dropdown-toggle" href="#" role="button" 
                           id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
                            <li><a class="dropdown-item" href="{{ route('profile') }}">Profil</a></li>
                            <li><a class="dropdown-item" href="{{ route('settings') }}">Pengaturan</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>

<style>
    .navbar {
        padding: 0.75rem 0;
    }
    
    .navbar-brand {
        font-size: 1.25rem;
    }
    
    .nav-link {
        padding: 0.5rem 1rem;
        font-weight: 500;
        color: #495057;
        transition: color 0.3s ease;
    }
    
    .nav-link:hover {
        color: #0d6efd;
    }
    
    .dropdown-menu {
        border: none;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        margin-top: 0.5rem;
    }
    
    .dropdown-item {
        padding: 0.5rem 1.5rem;
        transition: background-color 0.3s ease;
    }
    
    .dropdown-item:hover {
        background-color: #f8f9fa;
        color: #0d6efd;
    }
</style>