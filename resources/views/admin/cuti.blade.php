@extends('admin.layout.main')

@section('head')
<link rel="stylesheet" href="{{ asset('css/navbar1.css') }}">
<style>
    .content {
        margin-left: 20vw;
        height: 100vh;
        overflow-x: hidden;
        overflow-y: scroll;
    }

    table button svg {
        height: 20px;
        width: 15px;
    }

    table .btn{
        padding: 0 !important;
    }

    .btn-validate {
        background-color: #bce6d2;
        height: 35px;
        width: 45px;
    }

    .btn-validate:hover {
        background-color: none;
        border: 2px solid #8fb3a2;
        height: 35px;
        width: 45px;
    }

    .btn-tolak {
        background-color: #f2acac;
        height: 35px;
        width: 45px;
    }

    .btn-tolak:hover {
        background-color: none;
        border: 2px solid #cc7474;
        height: 35px;
        width: 45px;
    }


    @media screen and (max-width: 1250px) {
        .navbar {
            width: 100vw;
        }

        .navbar1 {
            display: none;
        }

        .navbar2 {
            display: contents;
        }

        .content {
            margin-left: 0;
            width: 100vw;
        }

        .container {
            padding-top: 5.3rem !important;
        }

        .sidebar {
            width: 20vw;
            background-color: var(--ungu);
            height: 100vh;
            position: fixed;
        }

        .sidebar .nav-link {
            color: white;
            margin: 10px 0;
        }

        .nav-admin {
            font-family: 'Palanquin Dark', sans-serif;
        }

        .navbar-toggler {
            border-color: white;
        }

        .navbar-toggler-icon {
            background-image: url('data:image/svg+xml;charset=utf8,%3Csvg viewBox="0 0 30 30" xmlns="http://www.w3.org/2000/svg"%3E%3Cpath stroke="rgba%28255, 255, 255, 1%29" stroke-width="2" linecap="round" linejoin="round" d="M4 7h22M4 15h22M4 23h22"/%3E%3C/svg%3E');
        }
    }
</style>
@endsection

@section('navbar')
<div class="navbar1">
    @include('admin.components.navbar')
</div>
<div class="navbar2">
    @include('admin.components.navbar2')
</div>
@endsection

@section('content')
<div class="container py-5 d-flex flex-column justify-content-center">
    <h1 class="text-center">Validasi Cuti</h1>

    <table class="table mt-4" id="table" style="width: 100%!important;">
        <thead class="text-center">
            <tr>
                <th>Bangsal</th>
                <th>Tanggal</th>
                <th>Shift</th>
                <th>Nama Perawat</th>
                <th>Sisa Cuti</th>
                <th>Posisi</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($perawats as $perawat)
                @foreach ($perawat->jadwals as $jadwal)
                    @if ($jadwal->pivot->cuti == 1)
                        <tr class="text-center align-items-center">
                            <td>{{ $bangsals[$jadwal->pivot->bangsal_id]->nama_bangsal ?? 'Unknown' }}</td>
                            <td>{{ $jadwal->tanggal }}</td>
                            <td>{{ $jadwal->shift }}</td>
                            <td>{{ $perawat->nama_perawat }}</td>
                            <td>{{ $perawat->sisa_cuti }}</td>
                            <td>
                                @if ($jadwal->pivot->kepala == 1)
                                    Kepala Bangsal
                                @else
                                    Anggota
                                @endif
                            </td>
                            <td class="text-center align-items-center">
                                <button class="btn btn-validate m-1" type="button" data-bs-toggle="modal" data-bs-target="#modal"
                                    data-perawat-cuti="{{ $perawat->id }}" data-tanggal="{{ $jadwal->tanggal }}"
                                    data-bangsal="{{ $jadwal->pivot->bangsal_id }}" data-kepala="{{ $jadwal->pivot->kepala }}"
                                    data-jadwal="{{ $jadwal->id }}">
                                    <svg fill="#29ae38" version="1.1" id="Layer_1" xmlns:x="&amp;ns_extend;" xmlns:i="&amp;ns_ai;" xmlns:graph="&amp;ns_graphs;" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="256px" height="256px" viewBox="0 0 24 24" enable-background="new 0 0 24 24" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <metadata> <sfw xmlns="&amp;ns_sfw;"> <slices> </slices> <slicesourcebounds width="505" height="984" bottomleftorigin="true" x="0" y="-984"> </slicesourcebounds> </sfw> </metadata> <g> <g> <g> <path d="M12,24C5.4,24,0,18.6,0,12S5.4,0,12,0s12,5.4,12,12S18.6,24,12,24z M12,2C6.5,2,2,6.5,2,12s4.5,10,10,10s10-4.5,10-10 S17.5,2,12,2z"></path> </g> </g> <g> <g> <path d="M11,16c-0.3,0-0.5-0.1-0.7-0.3l-3-3c-0.4-0.4-0.4-1,0-1.4s1-0.4,1.4,0l3,3c0.4,0.4,0.4,1,0,1.4C11.5,15.9,11.3,16,11,16z "></path> </g> </g> <g> <g> <path d="M11,16c-0.3,0-0.5-0.1-0.7-0.3c-0.4-0.4-0.4-1,0-1.4l6-6c0.4-0.4,1-0.4,1.4,0s0.4,1,0,1.4l-6,6C11.5,15.9,11.3,16,11,16z "></path> </g> </g> </g> </g></svg>
                                </button>
                                <button class="btn btn-tolak m-1" type="button" data-perawat="{{ $perawat->id }}"
                                    data-jadwal="{{ $jadwal->id }}">
                                    <svg fill="#ad2323" version="1.1" id="Layer_1" xmlns:x="&amp;ns_extend;" xmlns:i="&amp;ns_ai;" xmlns:graph="&amp;ns_graphs;" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="256px" height="256px" viewBox="0 0 24 24" enable-background="new 0 0 24 24" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <metadata> <sfw xmlns="&amp;ns_sfw;"> <slices> </slices> <slicesourcebounds width="505" height="984" bottomleftorigin="true" x="0" y="-984"> </slicesourcebounds> </sfw> </metadata> <g> <g> <g> <path d="M12,24C5.4,24,0,18.6,0,12S5.4,0,12,0s12,5.4,12,12S18.6,24,12,24z M12,2C6.5,2,2,6.5,2,12s4.5,10,10,10s10-4.5,10-10 S17.5,2,12,2z"></path> </g> </g> <g> <g> <path d="M8,17c-0.3,0-0.5-0.1-0.7-0.3c-0.4-0.4-0.4-1,0-1.4l8-8c0.4-0.4,1-0.4,1.4,0s0.4,1,0,1.4l-8,8C8.5,16.9,8.3,17,8,17z"></path> </g> </g> <g> <g> <path d="M16,17c-0.3,0-0.5-0.1-0.7-0.3l-8-8c-0.4-0.4-0.4-1,0-1.4s1-0.4,1.4,0l8,8c0.4,0.4,0.4,1,0,1.4C16.5,16.9,16.3,17,16,17z "></path> </g> </g> </g> </g></svg>
                                </button>
                            </td>
                        </tr>
                    @endif
                @endforeach
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal -->
<div class="modal fade" id="modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Choose Substitute</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <ul id="perawatList" class="list-group">
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function () {
        var table = $('#table').DataTable({
            "lengthMenu": [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            "scrollX": true,
            dom: "<'d-flex text-center justify-content-center'B><'row'<'col-sm-6'l><'col-sm-6'f>>" +
                "<'row'<'col-sm-12'tr>>" + "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            buttons: {
                dom: {
                    button: {
                        tag: "button",
                        className: "btn btn-dark my-2"
                    },
                    buttonLiner: {
                        tag: null
                    }
                }
            }
        });

        $(document).on('click', '.btn-validate', function () {
            var perawat_cuti = $(this).data('perawat-cuti');
            var tanggal = $(this).data('tanggal');
            var bangsalId = $(this).data('bangsal');
            var kepala = $(this).data('kepala');
            var jadwal_baru = $(this).data('jadwal');

            $.ajax({
                url: '{{ route('admin.cuti.getSubstitute') }}',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                data: {
                    tanggal: tanggal,
                    bangsal_id: bangsalId,
                    kepala: kepala,
                },
                success: function (response) {
                    var perawatList = $('#perawatList');
                    perawatList.empty();

                    if (response.length > 0) {
                        response.forEach(function (perawat) {
                            var listItem = $(
                                '<li class="list-group-item d-flex justify-content-between"><p>' +
                                perawat.nama_perawat +
                                '</p><button class="btn btn-primary btn-substitute" ' +
                                'data-perawat-id="' + perawat.id + '" ' +
                                '>Substitute</button>' +
                                '</li>');
                            listItem.find('.btn-substitute').click(function () {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Confirmation',
                                    text: 'Are you sure?',
                                    showCancelButton: true,
                                    confirmButtonColor: '#3085d6',
                                    cancelButtonColor: '#d33',
                                    confirmButtonText: 'Sure',
                                    cancelButtonText: 'Cancel'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        var perawatId = $(this)
                                            .data('perawat-id');
                                        substitutePerawat(
                                            perawatId,
                                            jadwal_baru,
                                            tanggal, bangsalId,
                                            perawat_cuti, kepala)
                                    }
                                });
                            });
                            perawatList.append(listItem);
                        });
                    } else {
                        perawatList.append(
                            '<li class="list-group-item">Tidak ada perawat yang tersedia.</li>'
                        );
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching nurses:', error);
                }
            });
        });

        function substitutePerawat(perawatId, jadwal_baru, tanggal, bangsalId, perawat_cuti, kepala) {
            $.ajax({
                url: '{{ route('admin.cuti.substitute') }}',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                data: {
                    perawat_id: perawatId,
                    jadwal_baru: jadwal_baru,
                    tanggal: tanggal,
                    bangsal_id: bangsalId,
                    perawat_cuti: perawat_cuti,
                    kepala: kepala,
                },
                success: function (response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: 'Cuti approved!',
                            showConfirmButton: false,
                            timer: 2000,
                            willClose: () => {
                                location.reload();
                            }
                        });

                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Gagal memvalidasi cuti!',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error substituting nurse:', error);
                }
            });
        }

        $(document).on('click', '.btn-tolak', function () {
            var jadwal = $(this).data('jadwal');
            var perawat = $(this).data('perawat');

            Swal.fire({
                icon: 'warning',
                title: 'Confirmation',
                text: 'Are you sure?',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sure',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('admin.cuti.tolak') }}',
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        data: {
                            perawat: perawat,
                            jadwal: jadwal
                        },
                        success: function (response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: 'Pengajuan cuti berhasil ditolak!',
                                    showConfirmButton: false,
                                    timer: 3000,
                                    willClose: () => {
                                        location.reload();
                                    }
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Gagal menolak pengajuan cuti!',
                                    confirmButtonColor: '#3085d6',
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error('Error:', error);
                        }
                    });
                }
            });


        });
    });
</script>
<script src="{{ asset('js/navbar1.js') }}"></script>
@endsection