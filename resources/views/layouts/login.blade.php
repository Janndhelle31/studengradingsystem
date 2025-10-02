<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title> C&G Panel</title>
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- FontAwesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />

    <!-- Modern Dashboard CSS -->
    <link href="{{ asset('assets/css/material-dashboard.css?v=3.0.4') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet">

    <!-- Tailwind CSS (Optional) -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.0.3/dist/tailwind.min.css" rel="stylesheet">

    <style>
        /* Custom CSS for additional modern touches */
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f7fc;
        }

        .main-content {
            padding: 2rem;
            border-radius: 10px;
            background-color: #fff;
        }

        .dashboard-title {
            font-size: 2rem;
            color: #333;
            margin-bottom: 1.5rem;
            font-weight: 600;
        }

        .chart-container {
            margin-top: 2rem;
        }

        .card {
            border-radius: 10px;
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 20px;
        }

        .card-header {
            font-size: 1.5rem;
            font-weight: 600;
        }

        /* Responsive design for small screens */
        @media (max-width: 768px) {
            .main-content {
                padding: 1rem;
            }
        }
    </style>

</head>
<body class="bg-light">
    <div class="wrapper">
        </div>
        
        <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
            @yield('content')
        </main>

    </div>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/plugins/chartjs.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/plugins/smooth-scrollbar.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/core/popper.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/material-dashboard.min.js?v=3.0.4') }}" defer></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <script>
        // Scrollbar Initialization (optional)
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = { damping: '0.5' }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }

        // SweetAlert on session status
        @if (session('status'))
        swal("Done!", "{{session('status')}}", "success");
        @endif
    </script>
</body>
</html>
