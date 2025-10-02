@extends('layouts.admin')

@section('content')
<div class="container">
    <h1 class="mb-4">Create Student</h1>

    <!-- Display Success Message -->
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Display Error Messages -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <button type="button" class="btn btn-primary mb-3" onclick="window.location='{{ route('student.index') }}'">Back to List</button>

    <form action="{{ route('student.store') }}" method="POST">
        @csrf

        {{-- Student Information --}}
        <h4>Student Details</h4>

        <div class="form-group">
            <label for="first_name">First Name</label>
            <input type="text" class="form-control" id="first_name" name="first_name" value="{{ old('first_name') }}" required>
        </div>

        <div class="form-group">
            <label for="middle_name">Middle Name</label>
            <input type="text" class="form-control" id="middle_name" name="middle_name" value="{{ old('middle_name') }}">
        </div>

        <div class="form-group">
            <label for="last_name">Last Name</label>
            <input type="text" class="form-control" id="last_name" name="last_name" value="{{ old('last_name') }}" required>
        </div>

        <div class="form-group">
            <label for="student_id">Student ID</label>
            <input type="text" class="form-control" id="student_id" name="student_id" value="{{ old('student_id') }}" required>
        </div>

        <div class="form-group">
            <label for="year_level">Year Level</label>
            <input type="text" class="form-control" id="year_level" name="year_level" value="{{ old('year_level') }}" required>
        </div>

        <div class="form-group">
            <label for="section">Section</label>
            <input type="text" class="form-control" id="section" name="section" value="{{ old('section') }}" required>
        </div>

        <div class="form-group">
            <label for="birthplace">Birthplace</label>
            <input type="text" class="form-control" id="birthplace" name="birthplace" value="{{ old('birthplace') }}">
        </div>

        <div class="form-group">
            <label for="mother">Mother's Name</label>
            <input type="text" class="form-control" id="mother" name="mother" value="{{ old('mother') }}">
        </div>

        <div class="form-group">
            <label for="father">Father's Name</label>
            <input type="text" class="form-control" id="father" name="father" value="{{ old('father') }}">
        </div>

        <div class="form-group">
            <label for="highschool">Highschool</label>
            <input type="text" class="form-control" id="highschool" name="highschool" value="{{ old('highschool') }}">
        </div>

        <div class="form-group">
            <label for="gender">Gender</label>
            <select class="form-control" id="gender" name="gender" required>
                <option value="">-- Select Gender --</option>
                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
            </select>
        </div>


        <hr>

        <h4>User Account</h4>
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
        </div>
<div class="form-group">
    <label for="password">Password</label>
    <div class="input-group">
        <input type="password" class="form-control" id="password" name="password" required>
        <div class="input-group-append">
            <span class="input-group-text" style="cursor: pointer;" onclick="togglePasswordVisibility()">
                <i class="fas fa-eye" id="passwordToggleIcon"></i>
            </span>
        </div>
    </div>
</div>
        <div class="form-group">
            <label for="user_role">User Role</label>
            <select class="form-control" id="user_role" name="user_role" required>
                <option value="student" {{ old('user_role') == 'student' ? 'selected' : '' }}>Student</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Create Student</button>
    </form>
</div>
@endsection
<script>
function togglePasswordVisibility() {
    const passwordInput = document.getElementById('password');
    const icon = document.getElementById('passwordToggleIcon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>