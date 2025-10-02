<aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-color:rgb(0, 7, 99);">
    <div class="sidebar">
        <!-- Sidebar user panel with school year info -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <img src="{{ asset('image/logo.png') }}" class="img-circle" alt="Logo" style="width: 45px; height: 45px; object-fit: contain;">
            <div class="info ml-3">
                <a href="#" class="d-block" style="color: #fff; font-weight: bold;">Admin Panel</a>
                @php
                    $currentYear = DB::table('school_years')
                                    ->where('is_current', 'yes')
                                    ->first();
                @endphp
                @if($currentYear)
                <span class="d-block text-light" style="font-size: 12px; margin-top: 3px;">
                    <i class="fas fa-calendar-alt mr-1"></i>
                    {{ $currentYear->school_year }} | {{ ucfirst($currentYear->semester) }}
                </span>
                @endif
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('admindashboard') }}" class="nav-link {{ request()->is('admindashboard*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item has-treeview {{ request()->is('student*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Students <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('student.index') }}" class="nav-link {{ request()->is('student') ? 'active' : '' }}">
                                <i class="fa fa-list nav-icon"></i>
                                <p>List of Students</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('student.create') }}" class="nav-link {{ request()->is('student/create') ? 'active' : '' }}">
                                <i class="fa fa-user nav-icon"></i>
                                <p>Add Student</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview {{ request()->is('subject*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-book"></i>
                        <p>Subjects <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('subject.index') }}" class="nav-link {{ request()->is('subject') ? 'active' : '' }}">
                                <i class="fa fa-list nav-icon"></i>
                                <p>List of Subjects</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('subject.create') }}" class="nav-link {{ request()->is('subject/create') ? 'active' : '' }}">
                                <i class="fa fa-plus nav-icon"></i>
                                <p>Add Subject</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('subject.sysettings') }}" class="nav-link {{ request()->is('subject/sysettings') ? 'active' : '' }}">
                                <i class="fa fa-cogs nav-icon"></i> {{-- Changed icon to cogs for settings --}}
                                <p>School Year Setting</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="{{ route('grades.index') }}" class="nav-link {{ request()->is('grades') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-graduation-cap"></i>
                        <p>Grades</p>
                    </a>
                </li>
           <li class="nav-item">
                <a href="{{ route('feedback.index') }}" class="nav-link {{ request()->is('feedback*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-comments"></i>
                    <p>Feedback</p>
                </a>
            </li>
                <li class="nav-item has-treeview {{ request()->is('user*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-user-cog"></i>
                        <p>Users Management <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('user.index') }}" class="nav-link {{ request()->is('user') ? 'active' : '' }}">
                                <i class="fa fa-users nav-icon"></i>
                                <p>List of Users</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('user.create') }}" class="nav-link {{ request()->is('user/create') ? 'active' : '' }}">
                                <i class="fa fa-plus nav-icon"></i>
                                <p>Add User</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="{{ route('logs.index') }}" class="nav-link {{ request()->is('logs') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-history"></i>
                        <p>Login Logs</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>
                </li>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </ul>
        </nav>
    </div>
</aside>

<style>
    /* AdminLTE specific adjustments if needed */
    .main-sidebar {
        /* Already set to rgb(0, 7, 99) in inline style, can be moved here */
        /* background-color: rgb(0, 7, 99); */
    }

    .user-panel .image {
        padding: 0.5rem; /* Give some space around the logo */
    }

    .user-panel .info {
        padding-left: 0.5rem; /* Adjust space between logo and text */
    }

    /* Style for the current school year display */
    .current-school-year-info {
        margin-top: 10px;
        margin-bottom: 10px;
        padding: 8px 15px; /* Added padding for better appearance */
        background-color: rgba(255, 255, 255, 0.15); /* Slightly more visible background */
        border-radius: 7px; /* Slightly more rounded corners */
        text-align: center;
        margin-left: 10px; /* Adjust left/right margins to match sidebar padding */
        margin-right: 10px;
        box-shadow: inset 0 1px 3px rgba(0,0,0,0.2); /* Subtle inner shadow for depth */
    }

    .current-school-year-info p {
        color: #e0e0e0; /* Lighter white for text */
        font-size: 0.8rem; /* Slightly smaller font for compactness */
        margin-bottom: 3px; /* Reduce space between lines */
    }

    .current-school-year-info p:last-child {
        margin-bottom: 0; /* No margin below the last paragraph */
    }

    /* Customizing active link for a slightly different look (optional) */
    .nav-sidebar .nav-item > .nav-link.active {
        background-color: rgba(255, 255, 255, 0.2); /* Lighter background for active state */
        color: #ffffff !important; /* Ensure white text */
        border-radius: 5px; /* Slightly rounded active items */
    }

    /* Adjust padding for sub-menu items if needed for consistency */
    .nav-treeview .nav-item .nav-link {
        padding-left: 2.2rem; /* Indent sub-menu items */
    }

    /* Ensure icons in sub-menus are visible */
    .nav-treeview .nav-icon {
        font-size: 0.8rem; /* Make sub-menu icons slightly smaller */
    }
</style>