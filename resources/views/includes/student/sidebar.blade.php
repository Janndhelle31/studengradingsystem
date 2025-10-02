<aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-color: rgb(0, 7, 99);">
    <div class="sidebar">
        <!-- Sidebar User Panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <img src="{{ asset('image/logo.png') }}" class="img-fluid" alt="Logo">
            <div class="info ml-3">
                <a href="#" class="d-block text-white font-weight-bold">Student Panel</a>
            </div>
        </div>

        <style>
            .user-panel {
                background-size: cover;
                border-radius: 8px;
                padding: 10px;
                box-shadow: 0 4px 8px rgba(0, 9, 139, 0.1);
                position: relative;
            }
        </style>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('studentdashboard') }}" class="nav-link {{ request()->is('studentdashboard*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Student Profile -->
                <li class="nav-item">
                    <a href="{{ route('student.profile') }}" class="nav-link {{ request()->is('student/profile*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user"></i>
                        <p>My Profile</p>
                    </a>
                </li>

                <!-- Enrolled Subjects -->
                <li class="nav-item">
                    <a href="{{ route('student.subjects') }}" class="nav-link {{ request()->is('student/subjects*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-book"></i>
                        <p>My Subjects</p>
                    </a>
                </li>

                <!-- View Grades -->
                <li class="nav-item">
                    <a href="{{ route('student.grades') }}" class="nav-link {{ request()->is('student/grades*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <p>My Grades</p>
                    </a>
                </li>

                <!-- Logout -->
                <li class="nav-item">
                    <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>
                </li>

                <!-- Hidden Logout Form -->
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </ul>
        </nav>
    </div>
</aside>
