@extends('perawat.layout.main')

@section('head')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Verdana', sans-serif;
        }
        body {
            display: flex;
            min-height: 100vh;
            background-color: aliceblue;
            flex-direction: column;
        }
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            /* padding: 10px 80px; */
            justify-content: space-between;
            align-items: center;
            z-index: 99;
        }
        .navigation .tgh {
            position: relative;
            font-size: 1.1em;
            color: #162938;
            text-decoration: none;
            font-weight: 500;
            margin-left: 20px;
        }
        .navigation .tgh::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -6px;
            width: 100%;
            height: 3px;
            background: #162938;
            border-radius: 3px;
            transform-origin: left;
            transform: scaleX(0);
            transition: transform .3s;
        }
        .navigation .tgh:hover::after {
            transform: scaleX(1);
        }
        .navigation .blkg {
            width: 130px;
            height: 50px;
            background: transparent;
            border: 2px solid #162938;
            outline: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1.1em;
            color: #162938;
            font-weight: 500;
            margin-left: 40px;
            transition: .5s;
        }
        .navigation .blkg:hover {
            background: #162938;
            color: aliceblue;
        }
        .navigation .blkg2 {
            font-size: 1.1em;
            color: #162938;
            font-weight: 500;
        }
        .navigation .blkg2:hover {
            color: aliceblue;
        }
        .transparent-navbar {
            background-color: #c6e0f5 !important;
            border: none;
        }
        .container {
            margin-top: 30px;
        }

        .form-control {
            cursor: pointer;
        }
        .btn-reqCuti {
            text-align: center; 
            width: 100%;
            background-color: #c6e0f5;
            color: #162938;
            border: none;
        }
    </style>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
@endsection

@section('content')
    @include('perawat.components.navbar')
    <div class="container py-5 d-flex flex-column justify-content-center align-items-center">
        <h2>{{ $title }}</h2>

        <div class="form-group w-50 mt-4">
            <div id="date-container">
                <input type="text" class="form-control mb-2" id="datepicker" placeholder="Pilih tanggal..." readonly>
            </div>

            <select id="shift" class="form-control">
                <option value="0" selected disabled>Pilih Shift</option>
            </select>

            <button type="submit" class="btn btn-primary btn-reqCuti mt-2">Request</button>
        </div>


        <h2 class="mt-5">Cuti yang diajukan</h2>
        <div class="table-container w-100 mt-4">
            @if ($jadwals->isEmpty())
                <p class="text-center">Anda tidak pernah mengajukan cuti</p>
            @else
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Bangsal</th>
                            <th>Shift</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jadwals as $jadwal)
                            @foreach ($jadwal->perawats as $perawat)
                                <tr>
                                    <td>{{ $jadwal->tanggal }}</td>
                                    <td>{{ $perawat->pivot->nama_bangsal }}</td>
                                    <td>{{ $jadwal->shift }}</td>
                                    <td>
                                        @if ($perawat->pivot->cuti == 1)
                                            Pending
                                        @elseif ($perawat->pivot->cuti == 2)
                                            Rejected
                                        @elseif ($perawat->pivot->cuti == 3)
                                            Accepted
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection

@section('script')
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script>
        $(document).ready(function() {
            var availableDates = @json($dates);

            $('#datepicker').datepicker({
                dateFormat: 'yy-mm-dd',
                beforeShowDay: function(date) {
                    var formattedDate = $.datepicker.formatDate('yy-mm-dd', date);
                    return [availableDates.includes(formattedDate)];
                },
                defaultDate: new Date(availableDates[0]),
                onSelect: function(dateText) {
                    fetchJadwalsByDate(dateText);
                }
            });

            $(document).on('click', '.btn-reqCuti', function() {
                var selectedShift = $('#shift').val();
                if (!selectedShift) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Please input all required fields!',
                        showCancelButton: false,
                    })
                    return;
                }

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
                            url: '{{ route('perawat.cuti.ajukanCuti') }}',
                            type: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            data: JSON.stringify({
                                jadwal_id: selectedShift
                            }),
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: 'Berhasil request cuti!'
                                }).then(() => {
                                    window.location.reload();
                                });
                            },
                            error: function(response) {
                                var message = response.responseJSON && response
                                    .responseJSON.message ?
                                    response.responseJSON.message :
                                    'Gagal request cuti. Silakan coba lagi.';
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: message,
                                });
                            }
                        });
                    }
                });


            });
        });

        function fetchJadwalsByDate(date) {
            $.ajax({
                url: '{{ route('perawat.getJadwalForReqCuti') }}',
                type: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                data: JSON.stringify({
                    date: date
                }),
                success: function(response) {
                    $('#shift').empty();
                    $('#shift').append('<option value="">Pilih Shift</option>');

                    if (response.length > 0) {
                        response.forEach(function(jadwal) {
                            jadwal.perawats.forEach(function(perawat) {
                                var optionText =
                                    `Shift ${jadwal.shift}, Bangsal ${perawat.pivot.nama_bangsal}`;
                                var optionValue =
                                    `${jadwal.id}`;
                                $('#shift').append(new Option(optionText, optionValue));
                            });
                        });
                    }
                }
            });
        }
    </script>
@endsection
