<nav class="navbar navbar-expand-lg bg-body-tertiary transparent-navbar">
    <div class="container-fluid">
        <a class="navbar-brand mx-2" href="#">Rumah Sakit Bahagia</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse navigation" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item mx-2">
                    <a class="nav-link tgh" aria-current="page" href="{{ route('perawat.index') }}">Home</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link tgh" href="{{ route('perawat.jadwal') }}">My Schedule</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link tgh" href="{{ route('perawat.cuti') }}">Request Cuti</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link tgh" href="{{ route('perawat.bangsal') }}">Bangsal</a>
                </li>
                <li class="nav-item mx-2">
                    <button class="blkg"><a class="nav-link blkg2" href="{{ route('logout') }}">Log Out</a></button>
                </li>
            </ul>
        </div>
    </div>
</nav>
