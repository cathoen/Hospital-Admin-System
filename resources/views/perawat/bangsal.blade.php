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

        .date-btn:hover {
            background: #ffc107;
            color: black;
        }

        .form-control {
            cursor: pointer;
            margin-top: 10px;
        }

        .accordion {
            --bs-accordion-border-color: #eeedf0;
            --bs-accordion-active-color: black;
            --bs-accordion-active-bg: #d3cee0;
            --bs-accordion-btn-focus-border-color: none;
            --bs-accordion-btn-focus-box-shadow: 0;
        }

        .accordion-item {
            background-color: #f0f0f0;
            border: 1px solid #ccc;
        }

        .accordion-item:hover,
        .accordion-item:focus {
            background-color: rgba(240, 240, 240, 0.7);
        }

        .accordion-button {
            background-color: #f0f0f0;
            color: #333;
            cursor: pointer;
            border-bottom: 1px solid #ccc;
            border-radius: 20px;
        }

        .accordion-body {
            background-color: rgba(240, 240, 240, 0.7);
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
        }

        .accordion-button:hover,
        .accordion-button:focus {
            background-color: rgba(240, 240, 240, 0.7);
            box-shadow: transparent !important;
            border: transparent !important;
        }

        .accordion-collapse {
            background-color: #fff;
            border-top: 1px solid #ccc;
        }

        .accordion-button:not(.collapsed) {
            background-color: var(--bs-accordion-border-color) !important;
        }

        .cuti {
            background-color: rgb(217, 217, 217) !important;
        }

        .substitute {
            background-color: rgb(255, 230, 163) !important;
        }
        .box-container {
            padding: 20px;
            border-radius: 10px;
            width: 600px;
            margin: auto;
            background-color: #E0EDF9;
        }
        .card-container {
            padding-bottom: 35px;
        }
    </style>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
@endsection

@section('content')
    @include('perawat.components.navbar')

    <div class="box-container">
        <div class="container py-5 d-flex flex-column justify-content-center align-items-center">
            <h1>Jadwal Bangsal</h1>
            <div id="date-container">
                <input type="text" class="form-control mb-2" id="datepicker" placeholder="Pilih tanggal..." readonly>
            </div>
        </div>
        <div class="container card-container mt-0">
            <div class="row d-flex justify-content-center align-items-center" id="jadwal_card">
            </div>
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
        });

        function fetchJadwalsByDate(date) {
            $.ajax({
                url: '{{ route('perawat.getBangsalByDate') }}',
                type: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                data: JSON.stringify({
                    date: date
                }),
                success: function(response) {
                    console.log(response);
                    var jadwal_card = $('#jadwal_card');
                    jadwal_card.empty();

                    if (response.length === 0) {
                        jadwal_card.append(`
                            <div class="col-12 text-center">
                                <p>Anda libur hari ini.</p>
                            </div>
                        `);
                    } else {
                        var firstShift = response[0].shift;

                        if (firstShift === 4) {
                            jadwal_card.append(`
                            <div class="col-12 text-center">
                                <p class="result">Anda libur hari ini.</p>
                            </div>
                        `);
                        } else {
                        response.forEach(function(jadwal) {
                            var kepala;
                            console.log(jadwal)
                            if (jadwal.perawats[0].pivot.kepala === 1) {
                                kepala = "Kepala Bangsal";
                            } else {
                                kepala = "Anggota";
                            }
                            const bangsalGroups = [];
                            jadwal.perawats.forEach(perawat => {
                                bangsalGroups.push(`<li class="list-group-item">${perawat.nama_perawat}</li>`);  // Wrap each nurse name in <li> tags
                                console.log(perawat.nama_perawat);
                            });

                            var cardHtml = `
                                <div class="col-md-8 px-5 px-md-2 px-lg-5 my-2 my-md-0">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title mb-2">Bangsal ${jadwal.perawats[0].pivot.nama_bangsal}</h5>
                                            <p class="card-text m-0">Shift: ${jadwal.shift}</p>
                                            <ul class="list-group">
                                                ${bangsalGroups.join('')}  
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            `;




                            jadwal_card.append(cardHtml);
                        });
                    }
                    }
                },
                error: function() {
                    alert('Failed to fetch data. Please try again.');
                }
            });
        }
    </script>

@endsection
