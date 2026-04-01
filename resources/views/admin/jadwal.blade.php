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

    .date-btn:hover {
        background: #ffc107;
        color: black;
    }

    .form-control {
        cursor: pointer;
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

    @media screen and (max-width: 1250px) {
        .navbar{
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

        .container{
            padding-top: 5.3rem !important;
        }

        .sidebar {
            width: 20vw;
            background-color: var(--biru);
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
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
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
            text: '{{ session("success") }}'
        });
    </script>
@elseif (session()->has('error'))
    <script>
        Swal.fire({
            title: 'Gagal !',
            icon: 'error',
            text: '{{ session("error") }}'
        });
    </script>
@endif

<div class="container py-5 d-flex flex-column justify-content-center align-items-center">
    <h1>Jadwal Perawat</h1>
    <div id="date-container">
        <input type="text" class="form-control mb-2" id="datepicker" placeholder="Pilih tanggal..." readonly>
    </div>

    <div id="jadwal-cards" class="w-100 mt-3"></div>
</div>
@endsection

@section('script')
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<script>
    $(document).ready(function () {
        // extract dates
        var availableDates = @json($dates);

        $('#datepicker').datepicker({
            dateFormat: 'yy-mm-dd',
            beforeShowDay: function (date) {
                var formattedDate = $.datepicker.formatDate('yy-mm-dd', date);
                return [availableDates.includes(formattedDate)];
            },
            defaultDate: new Date(availableDates[0]),
            onSelect: function (dateText) {
                fetchJadwalsByDate(dateText);
            }
        });
    });

    function fetchJadwalsByDate(date) {
        $.ajax({
            url: '{{ route('admin.jadwal.getPerawat') }}',
            type: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            data: JSON.stringify({
                date: date
            }),
            success: function (data) {
                const jadwalCards = $('#jadwal-cards');
                jadwalCards.empty();

                if (data.length > 0) {
                    data.forEach(jadwal => {
                        const accordion = $('<div class="accordion accordion-flush mb-3">');

                        // Accordion
                        const accordionItem = $('<div class="accordion-item">');
                        const accordionHeader = $('<h2 class="accordion-header">').html(
                            `<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse${jadwal.shift}" aria-expanded="false" aria-controls="collapse${jadwal.shift}">
                                        <h6 class="m-0">${jadwal.shift === 4 ? 'Libur' : 'Shift ' + jadwal.shift}</h6>
                                    </button>`
                        );
                        const accordionBody = $(
                            `<div id="collapse${jadwal.shift}" class="accordion-collapse collapse" aria-labelledby="heading${jadwal.shift}" data-bs-parent="#accordionExample">`
                        );
                        const cardBody = $('<div class="accordion-body">');

                        if (jadwal.shift === 4) {
                            if (jadwal.perawats.length > 0) {
                                const groupHtml = jadwal.perawats.map(perawat => `
                                        <li class="list-group-item">
                                            ${perawat.nama_perawat}
                                        </li>
                                    `).join('');

                                const groupCard = $(`
                                        <div class="card-body">
                                            <ul class="list-group">
                                                ${groupHtml}
                                            </ul>
                                        </div>
                                    `);

                                cardBody.append(groupCard);
                            } else {
                                cardBody.html('<p>Tidak ada perawat yang libur.</p>');
                            }
                        } else {
                            const bangsalGroups = {};

                            // Group perawat by bangsal
                            jadwal.perawats.forEach(perawat => {
                                const bangsalId = perawat.pivot.bangsal_id;
                                if (!bangsalGroups[bangsalId]) {
                                    bangsalGroups[bangsalId] = [];
                                }
                                bangsalGroups[bangsalId].push(perawat);
                            });

                            // Check bangsal
                            const bangsalIds = Object.keys(bangsalGroups);
                            if (bangsalIds.length > 0) {
                                // Render each bangsal group
                                bangsalIds.forEach(bangsalId => {
                                    const nurses = bangsalGroups[bangsalId];
                                    const namaBangsal = nurses[0].pivot.nama_bangsal;

                                    nurses.sort((a, b) => a.pivot.cuti - b.pivot.cuti);
                                    nurses.sort((c, d) => d.pivot.kepala - c.pivot.kepala);

                                    const groupHtml = nurses.map(nurse => `
                                            <li class="list-group-item ${nurse.pivot.cuti === 3 ? 'cuti' : ''} ${nurse.pivot.cuti === 4 ? 'substitute' : ''}">
                                                ${nurse.pivot.cuti === 3 ? '<b>Cuti: </b>' : ''} ${nurse.pivot.cuti === 4 ? '<b>Substitute: </b>' : ''} ${nurse.nama_perawat} ${nurse.pivot.kepala === 1 ? '- <b>Kepala Bangsal</b>' : ''}
                                            </li>
                                        `).join('');

                                    const groupCard = $(`
                                            <div class="card mb-3">
                                                <div class="card-header">
                                                    <h6 class="m-0">${namaBangsal}</h6>
                                                </div>
                                                <div class="card-body">
                                                    <ul class="list-group">
                                                        ${groupHtml}
                                                    </ul>
                                                </div>
                                            </div>
                                        `);

                                    cardBody.append(groupCard);
                                });
                            } else {
                                cardBody.html('<p>Tidak ada jadwal untuk shift ini.</p>');
                            }
                        }

                        accordionBody.append(cardBody);
                        accordionItem.append(accordionHeader);
                        accordionItem.append(accordionBody);
                        accordion.append(accordionItem);
                        jadwalCards.append(accordion);
                    });
                } else {
                    jadwalCards.html('<p>Tidak ada jadwal untuk tanggal ini.</p>');
                }
            },
            error: function (error) {
                console.error('Error:', error);
            }
        });
    }
</script>
<script src="{{ asset('js/navbar1.js') }}"></script>
@endsection