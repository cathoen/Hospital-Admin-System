<nav class="navbar navbar-dark navbar-expand-lg bg-dark fixed-top">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item mx-2">
                    <a class="text-white nav-link" href="{{ route('admin.perawat') }}">Perawat</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="text-white nav-link" href="{{ route('admin.jadwal') }}">Jadwal Perawat</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="text-white nav-link" href="{{ route('admin.cuti') }}">Validasi Cuti</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="text-white nav-link" href="" data-bs-toggle="modal"
                        data-bs-target="#generateJadwalModal">Generate Jadwal</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="text-white nav-link" href="{{ route('logout') }}">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>