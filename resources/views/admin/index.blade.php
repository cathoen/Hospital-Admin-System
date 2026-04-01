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

    .add-perawat-button {
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: var(--biru);
        border: none;
        color: white;
        padding: 10px 20px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        font-size: 16px;
        margin: 4px 2px;
        cursor: pointer;
        border-radius: 20px;
    }

    .add-icon {
        width: 20px;
        height: 20px;
        margin-right: 8px;
    }

    .add-perawat-button:hover {
        background-color: var(--ungu-muda);
    }


    table button svg {
        height: 20px;
        width: 15px;
    }

    .btn-edit {
        background-color: #bce6d2;
        height: 35px;
        width: 45px;
    }

    .btn-edit:hover {
        background-color: none;
        border: 2px solid #8fb3a2;
        height: 35px;
        width: 45px;
    }

    .btn-hapus {
        background-color: #f2acac;
        height: 35px;
        width: 45px;
    }

    .btn-hapus:hover {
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


@if (session()->has('success'))
    <script>
        Swal.fire({
            title: 'Berhasil !',
            icon: 'success',
            text: '{{ session('success') }}'
        });
    </script>
@elseif (session()->has('error'))
    <script>
        Swal.fire({
            title: 'Error !',
            icon: 'error',
            text: '{{ session('error') }}'
        });

        // $(document).ready(function() {
        //     $('#addPerawatModal').modal('show');
        // });
    </script>
@endif

<div class="container py-5">
    <div class="d-flex flex-row justify-content-between">
        <h1 class="d-inline">List Perawat</h1>
        <button class="add-perawat-button d-inline btn btn-primary h-25">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" class="add-icon">
                <path d="M12 5v14M5 12h14" stroke="#fff" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
            Add New Perawat
        </button>
    </div>

    <h5 class="text-center mt-2">Filter Sertifikasi : </h5>
    {{-- Tolong buatin dropdown filter makasi --}}
    <div class="d-flex justify-content-center mb-5">
        <select id="filterSertifikasi" class="form-select w-25">
            <option value="">All</option>
            <option value="ICU">ICU</option>
            <option value="Bayi">Bayi</option>
            <option value="Klinik Gigi">Klinik Gigi</option>
        </select>
    </div>

    <div class="table-responsive mt-1">
        <table id="perawatTable" class="table table-striped">
            <thead class="text-center" style="background-color: var(--ungu) !important;">
                <tr>
                    <th>No</th>
                    <th>Nama Perawat</th>
                    <th>Lama Kerja (tahun)</th>
                    <th>Sertifikasi</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody class="my-1">
                @foreach ($perawats as $perawat)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $perawat->nama_perawat }}</td>
                        <td>{{ $perawat->lama_kerja }}</td>
                        <td>
                            @foreach ($perawat->sertifikasis as $sertifikasi)
                                @if ($loop->iteration == count($perawat->sertifikasis))
                                    {{ $sertifikasi->nama_sertifikasi }}
                                @else
                                    {{ $sertifikasi->nama_sertifikasi . ', ' }}
                                @endif
                            @endforeach
                        </td>
                        <td class="text-center align-items-center">
                            <button class="delete-button btn btn-hapus" data-perawat="{{ $perawat->id }}">
                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path d="M10 11V17" stroke="#ad2323" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                        <path d="M14 11V17" stroke="#ad2323" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                        <path d="M4 7H20" stroke="#ad2323" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                        <path d="M6 7H12H18V18C18 19.6569 16.6569 21 15 21H9C7.34315 21 6 19.6569 6 18V7Z"
                                            stroke="#ad2323" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                        <path d="M9 5C9 3.89543 9.89543 3 11 3H13C14.1046 3 15 3.89543 15 5V7H9V5Z"
                                            stroke="#ad2323" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                    </g>
                                </svg>
                            </button>
                            <button class="update-button btn btn-edit" data-perawat="{{ $perawat->id }}">
                                <svg width="256px" height="256px" viewBox="0 0 24.00 24.00"
                                    xmlns="http://www.w3.org/2000/svg" fill="#29ae38" stroke="#29ae38">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <title></title>
                                        <g id="Complete">
                                            <g id="edit">
                                                <g>
                                                    <path d="M20,16v4a2,2,0,0,1-2,2H4a2,2,0,0,1-2-2V6A2,2,0,0,1,4,4H8"
                                                        fill="none" stroke="#217a51" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke-width="1.8"></path>
                                                    <polygon fill="none"
                                                        points="12.5 15.8 22 6.2 17.8 2 8.3 11.5 8 16 12.5 15.8"
                                                        stroke="#217a51" stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.8"></polygon>
                                                </g>
                                            </g>
                                        </g>
                                    </g>
                                </svg>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

{{-- Modal Add Perawat --}}
<div class="modal fade" id="addPerawatModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"
    data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Perawat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.perawat.add') }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="">Nama Perawat</label>
                        <input type="text" name="nama_perawat" class="form-control" placeholder="Nama Perawat">
                    </div>
                    <div class="mb-3">
                        <label for="">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Username">
                    </div>
                    <div class="mb-3">
                        <label for="">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Password">
                    </div>
                    <div class="mb-3">
                        <label for="">Lama Bekerja</label>
                        <input type="number" name="lama_kerja" class="form-control" placeholder="Lama Bekerja">
                    </div>
                    <div>
                        <h5>Sertifikasi</h5>
                        <div class="form-check">
                            <input class="form-check-input" name="sertifikasi[]" type="checkbox" value="ICU"
                                id="flexCheckDefault">
                            <label class="form-check-label" for="flexCheckDefault">
                                ICU
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" name="sertifikasi[]" type="checkbox" value="Bayi"
                                id="flexCheckDefault">
                            <label class="form-check-label" for="flexCheckDefault">
                                Bayi
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" name="sertifikasi[]" type="checkbox" value="Klinik Gigi"
                                id="flexCheckDefault">
                            <label class="form-check-label" for="flexCheckDefault">
                                Klinik Gigi
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add Perawat</button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('script')
<script>
    $(document).ready(function () {
        var table = $('#perawatTable').DataTable();

        Search(table);

        function Search(table) {
            $(document).on('change', '#filterSertifikasi', function () {
                var filterValue = this.value;
                if (filterValue) {
                    table.column(3).search(filterValue, true, false).draw();
                } else {
                    table.column(3).search('').draw();
                }
            });
        }

        $(document).on('click', '.delete-button', function () {
            Swal.fire({
                title: 'Are you sure?',
                icon: 'warning',
                text: 'Are you sure you want to delete?',
                confirmButtonText: "Yes, delete it!",
                showCancelButton: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = '/admin/perawat/delete/' + $(this).data('perawat')
                }
            });
        });

        $(document).on('click', '.update-button', function () {
            var perawat = $(this).data('perawat');
            var modal_body = $('#addPerawatModal .modal-body');
            var sertif = ['ICU', 'Bayi', 'Klinik Gigi'];
            $.ajax({
                url: '/admin/perawat/' + perawat,
                type: 'GET',
                success: function (response) {
                    var body = '<input type="hidden" name="id" value="' + response.perawat
                        .id + '"' +
                        '><div class="mb-3">' +
                        '<label for="">Nama Perawat</label>' +
                        '<input type="text" name="nama_perawat" class="form-control" placeholder="Nama Perawat" value="' +
                        response.perawat.nama_perawat + '">' +
                        '</div><div class="mb-3">' +
                        '<label for="">Username</label>' +
                        '<input type="text" name="username" class="form-control" placeholder="Username" value="' +
                        response.perawat.username + '">' +
                        '</div><div class="mb-3">' +
                        '<label for="">New Password</label>' +
                        '<input type="password" name="password" class="form-control" placeholder="New Password">' +
                        '</div><div class="mb-3">' +
                        '<label for="">Lama Bekerja</label>' +
                        '<input type="number" name="lama_kerja" class="form-control" placeholder="Lama Bekerja" value="' +
                        response.perawat.lama_kerja + '">' +
                        '</div>' +
                        '<h5>Sertifikasi</h5>' +
                        '<div class="form-check">';

                    response.sertifikasis.forEach(sertifikasi => {
                        body = body + '<div class="form-check">' +
                            '<input class="form-check-input" name="sertifikasi[]" type="checkbox" value="' +
                            sertifikasi.nama_sertifikasi +
                            '" id="flexCheckDefault" checked>' +
                            '<label class="form-check-label" for="flexCheckDefault">' +
                            sertifikasi.nama_sertifikasi + '</label>' +
                            '</div>';

                        sertif.splice(sertif.indexOf(sertifikasi.nama_sertifikasi),
                            1);
                    });

                    sertif.forEach(sertifikasi => {
                        body = body + '<div class="form-check">' +
                            '<input class="form-check-input" name="sertifikasi[]" type="checkbox" value="' +
                            sertifikasi + '" id="flexCheckDefault">' +
                            '<label class="form-check-label" for="flexCheckDefault">' +
                            sertifikasi + '</label>' +
                            '</div>';
                    });
                    body = body + '</div>';

                    $('#addPerawatModal .modal-title').text('Update Data Perawat');
                    $('#addPerawatModal .btn-primary').text('Update Data');
                    $('#addPerawatModal form').attr('action', '/admin/perawat/update');

                    $('#addPerawatModal .modal-body').empty();
                    $('#addPerawatModal .modal-body').append(body);

                    $('#addPerawatModal').modal('show');
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                }
            });
        });

        $(document).on('click', '.add-perawat-button', function () {
            var body = '<div class="mb-3">' +
                '<label for="">Nama Perawat</label>' +
                '<input type="text" name="nama_perawat" class="form-control" placeholder="Nama Perawat">' +
                '</div><div class="mb-3">' +

                '<label for="">Username</label>' +
                '<input type="text" name="username" class="form-control" placeholder="Username">' +
                '</div><div class="mb-3">' +

                '<label for="">Password</label>' +
                '<input type="password" name="password" class="form-control" placeholder="Password">' +
                '</div><div class="mb-3">' +

                '<label for="">Lama Bekerja</label>' +
                '<input type="number" name="lama_kerja" class="form-control" placeholder="Lama Bekerja">' +
                '</div><div class="mb-3">' +

                '<h5>Sertifikasi</h5>' +
                '<div class="form-check">' +
                '<input class="form-check-input" name="sertifikasi[]" type="checkbox" value="ICU" id="flexCheckDefault">' +
                '<label class="form-check-label" for="flexCheckDefault"> ICU </label>' +
                '</div>' +
                '<div class="form-check">' +
                '<input class="form-check-input" name="sertifikasi[]" type="checkbox" value="Bayi" id="flexCheckDefault">' +
                '<label class="form-check-label" for="flexCheckDefault"> Bayi </label>' +
                '</div>' +
                '<div class="form-check">' +
                '<input class="form-check-input" name="sertifikasi[]" type="checkbox" value="Klinik Gigi" id="flexCheckDefault">' +
                '<label class="form-check-label" for="flexCheckDefault"> Klinik Gigi </label>' +
                '</div></div>';

            $('#addPerawatModal .modal-title').text('Add New Perawat');
            $('#addPerawatModal .btn-primary').text('Add Perawat');
            $('#addPerawatModal form').attr('action', '/admin/perawat');

            $('#addPerawatModal .modal-body').empty();
            $('#addPerawatModal .modal-body').append(body);

            $('#addPerawatModal').modal('show');
        });
    });

</script>

<script src="{{ asset('js/navbar1.js') }}"></script>

</script>
@endsection