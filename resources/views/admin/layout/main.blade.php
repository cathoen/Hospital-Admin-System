<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
        </script>

    {{-- JQuery --}}
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
        </script>
    <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.5.1.js"></script>

    {{-- AJAX --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    {{-- SweetAlert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Datatable --}}
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap5.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js">
    </script>
    <script type="text/javascript" charset="utf8"
        src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js">
        </script>
    <script src="https://cdn.datatables.net/buttons/1.7.0/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.print.min.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Palanquin+Dark:wght@400;500;600;700&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
        rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    

    <style>
        :root {
            --biru: #5161ce;
            --ungu-muda: #37428c;
        }

        body {
            font-family: 'Roboto', sans-serif;
            width: 100vw;
        }

        .navbar {
            width: 20vw;
            background-color: var(--biru) !important;
        }

        .navbar1 {
            display: contents;
        }

        .navbar2 {
            display: none;
        }

        h1 {
            font-family: 'Palanquin Dark', sans-serif;
        }

        thead tr th {
            background-color: var(--biru) !important;
            color: white !important;
        }

        .content {
            padding: 0 5vw;
            width: 80vw;
        }
    </style>

    @yield('head')

    <title>Admin | {{ $title }}</title>
</head>

<body>
    @yield('navbar')

    <div class="content">
        @yield('content')
        @include('admin.components.generate_jadwal')
    </div>
</body>

<script>
     function loadPage(url) {
        $.ajax({
            url: url,
            method: 'GET',
            success: function (response) {
                $('.content').html(response);
                window.history.pushState({ url: url }, '', url);
                // Inisialisasi ulang komponen yang diperlukan di sini
                initializeComponents();
            },
            error: function () {
                alert('The page could not be loaded.');
            }
        });
    }

    $(document).on('click', 'a.ajax-link', function (e) {
        e.preventDefault();
        var url = $(this).attr('href');
        loadPage(url);
    });

    window.onpopstate = function (event) {
        if (event.state) {
            loadPage(event.state.url);
        }
    };

    function initializeComponents() {
        // Inisialisasi ulang komponen yang diperlukan di sini
        // Contoh:
        // $('.datatable').DataTable();
    }

    $(document).ready(function() {
        // Inisialisasi awal komponen
        initializeComponents();
    });
</script>
@yield('script')

</html>
