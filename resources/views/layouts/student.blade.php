<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', 'Student Dashboard')</title> {{-- Added default title for pages that don't yield one --}}

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="{{ asset('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/jqvmap/jqvmap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/summernote/summernote-bs4.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/fullcalendar/main.min.css') }}">

    <style>
        /* Ensure content and header span full width when no sidebar is present */
        .content-wrapper,
        .main-header {
            margin-left: 0 !important; /* Overrides any AdminLTE default margin */
            
        }
        .main-header .brand-link {
            display: flex;
            align-items: center;
            padding: .6rem .5rem;
        }
        .main-header .brand-image {
            float: none;
            max-height: 35px; /* Adjust as needed for logo size */
            width: auto;
            margin-right: 8px; /* Space between logo and text */
        }
        /* Hide any pushmenu button if it accidentally appears */
        .nav-item [data-widget="pushmenu"] {
            display: none !important;
        }
        /* Adjust active state for dropdown items if needed */
        .dropdown-item.active {
            background-color: #007bff; /* AdminLTE's primary color */
            color: white !important;
        }

        /* Adjust brand text color for dark navbar */
        .navbar-dark .brand-text {
            color: #fff !important;
        }
        .navbar-dark .nav-link {
            color: rgba(255, 255, 255, 0.75) !important; /* Lighter text for dark background */
        }
        .navbar-dark .nav-link.active {
            color: #fff !important; /* Active link should be white */
        }
        .navbar-dark .nav-link.dropdown-toggle {
            color: rgba(255, 255, 255, 0.75) !important;
        }
    </style>
</head>
{{-- Using 'layout-fixed' from your original design, but removing 'sidebar-mini' --}}
<body class="hold-transition layout-fixed">
<div class="wrapper">

    {{-- CHANGED: Added 'navbar-dark' and 'bg-primary' for blue background and white text --}}
    <nav class="main-header navbar navbar-expand navbar-dark bg-primary">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a href="{{ route('studentdashboard') }}" class="nav-link">
                    <span class="brand-text font-weight-light">
                        <img src="{{ asset('image/logo.png') }}" alt="Logo" class="brand-image img-circle elevation-3" >
                        {{-- Text color will be white because of navbar-dark --}}
                        <strong class="ml-2">Student Portal</strong>
                    </span>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            {{-- Dashboard Link (kept separate for direct access to main dashboard) --}}
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('studentdashboard') }}" class="nav-link {{ request()->routeIs('studentdashboard') ? 'active' : '' }}">Dashboard</a>
            </li>

            {{-- PROFILE DROPDOWN MENU --}}
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user-circle mr-1"></i> {{ Auth::user()->name ?? 'Student' }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                    <li>
                        <a class="dropdown-item {{ request()->is('student/profile*') ? 'active' : '' }}" href="{{ route('student.profile') }}">
                            <i class="fas fa-user-alt mr-2"></i> My Profile
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form-dropdown').submit();">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                        <form id="logout-form-dropdown" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </li>
            {{-- END PROFILE DROPDOWN MENU --}}
        </ul>
    </nav>

    <div class="content-wrapper">
        @yield('content')
    </div>
    <footer class="main-footer">
        <strong>Copyright &copy; {{ date('Y') }} IBA College of Mindanao Inc..</strong> All rights reserved.
    </footer>
</div>
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/jquery-ui/jquery-ui.min.js') }}"></script>
<script>
    $.widget.bridge('uibutton', $.ui.button)
</script>
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('plugins/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('plugins/sparklines/sparkline.js') }}"></script>
<script src="{{ asset('plugins/jqvmap/jquery.vmap.min.js') }}"></script>
<script src="{{ asset('plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
<script src="{{ asset('plugins/jquery-knob/jquery.knob.min.js') }}"></script>
<script src="{{ asset('plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('plugins/daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<script src="{{ asset('plugins/summernote/summernote-bs4.min.js') }}"></script>
<script src="{{ asset('plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<script src="{{ asset('dist/js/adminlte.js') }}"></script>
<script src="{{ asset('dist/js/demo.js') }}"></script>
<script src="{{ asset('plugins/fullcalendar/main.min.js') }}"></script>

{{-- Make sure this Bootstrap 5 bundle is loaded last, or at least after AdminLTE's Bootstrap 4 if there are conflicts.
     Given your existing plugins, it seems you're mixing AdminLTE (Bootstrap 4 based) with Bootstrap 5.
     This can cause issues, but we'll try to make it work.
     For dropdowns, `data-bs-toggle` works with Bootstrap 5. --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts') {{-- This allows pages extending this layout to push their own scripts --}}
</body>
</html>