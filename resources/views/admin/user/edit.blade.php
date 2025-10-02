@extends('layouts.admin')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit User</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <button type="button" class="btn btn-primary mb-3" onclick="window.location='{{ route('user.index') }}'">Back to List</button>

    <form action="{{ route('user.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" class="form-control" id="username" name="username" value="{{ $user->username }}" required>
        </div>

        <!-- <div class="form-group">
            <label for="first_name">First Name</label>
            <input type="text" class="form-control" id="first_name" name="first_name" 
                value="{{ $user->student ? $user->student->first_name : $user->first_name }}" required>
        </div>

        <div class="form-group">
            <label for="middle_name">Middle Name</label>
            <input type="text" class="form-control" id="middle_name" name="middle_name" 
                value="{{ $user->student ? $user->student->middle_name : $user->middle_name }}">
        </div>

        <div class="form-group">
            <label for="last_name">Last Name</label>
            <input type="text" class="form-control" id="last_name" name="last_name" 
                value="{{ $user->student ? $user->student->last_name : $user->last_name }}" required>
        </div> -->

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}" required>
        </div>

        <div class="form-group">
            <label for="password">New Password (Leave blank if unchanged)</label>
            <input type="password" class="form-control" id="password" name="password">
        </div>

        <div class="form-group">
            <label for="user_role">Role</label>
            <select class="form-control" id="user_role" name="user_role" required>
                <option value="admin" {{ $user->user_role == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="student" {{ $user->user_role == 'student' ? 'selected' : '' }}>Student</option>
            </select>
        </div>

        <div id="student-fields" style="display: {{ $user->user_role == 'student' ? 'block' : 'none' }};">
            <div class="form-group">
                <label for="year_level">Year Level</label>
                <input type="text" class="form-control" id="year_level" name="year_level" 
                    value="{{ $user->student ? $user->student->year_level : '' }}">
            </div>

            <div class="form-group">
                <label for="section">Section</label>
                <input type="text" class="form-control" id="section" name="section" 
                    value="{{ $user->student ? $user->student->section : '' }}">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Update User</button>
    </form>
</div>

<script>
    document.getElementById('user_role').addEventListener('change', function() {
        document.getElementById('student-fields').style.display = this.value === 'student' ? 'block' : 'none';
    });
</script>
@endsection
