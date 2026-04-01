<div id="accordian">
        <ul class="show-dropdown main-navbar">
            <div class="navbar-header text-white">
                <h3>Admin</h3>
            </div>
            <div class="space mt-3"></div>

            <div class="selector-active">
                <div class="top"></div>
                <div class="bottom"></div>
            </div>
            <li class="{{ Request::is('admin/home') ? 'active' : '' }}">
                <a href="{{ route('admin.perawat') }}"><i class="fa fa-user"></i>Perawat</a>
            </li>
            <li class="{{ Request::is('admin/jadwal') ? 'active' : '' }}">
                <a href="{{ route('admin.jadwal') }}"><i class="far fa-calendar-alt"></i>Jadwal Perawat</a>
            </li>
            <li class="{{ Request::is('admin/cuti') ? 'active' : '' }}">
                <a href="{{ route('admin.cuti') }}"><i class="fa fa-user-check"></i>Validasi Cuti</a>
            </li>
            <li>
                <a href="#" data-bs-toggle="modal" data-bs-target="#generateJadwalModal"><i class="far fa-chart-bar"></i>Generate Jadwal</a>
            </li>
            <li>
                <a href="{{ route('logout') }}"><i class="fas fa-sign-out-alt"></i>Log Out</a>
            </li>
        </ul>
    </div>