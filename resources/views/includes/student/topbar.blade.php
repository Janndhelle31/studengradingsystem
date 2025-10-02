<nav class="main-header navbar navbar-expand navbar">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link text-darkblue toggle-menu" data-widget="pushmenu" href="#">
                <i class="fas fa-bars"></i>
            </a>
        </li>
        @if(Auth::check())
    <span class="nav-link text-darkblue font-weight-bold">
        {{ Auth::user()->student->first_name }} {{ Auth::user()->student->middle_name }} {{ Auth::user()->student->last_name }}
    </span>
@endif
        </li>
    </ul>
</nav>

<style>
   
    .navbar-dark .nav-link {
        color: #fff !important; /* White text */
    }
    .navbar-dark .nav-link:hover {
        color:rgb(35, 0, 189) !important; /* Light red on hover */
    }
    .toggle-menu:hover {
        color:rgb(58, 0, 192) !important; /* Light red on hover */
    }
</style>
