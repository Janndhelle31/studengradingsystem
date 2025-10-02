@extends('layouts.admin')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Student</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <button type="button" class="btn btn-primary mb-3" onclick="window.location='{{ route('student.index') }}'">Back to List</button>

    <form action="{{ route('student.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="first_name">First Name</label>
            <input type="text" class="form-control" name="first_name" value="{{ $student->first_name }}" required>
        </div>

        <div class="form-group">
            <label for="middle_name">Middle Name</label>
            <input type="text" class="form-control" name="middle_name" value="{{ $student->middle_name }}">
        </div>

        <div class="form-group">
            <label for="last_name">Last Name</label>
            <input type="text" class="form-control" name="last_name" value="{{ $student->last_name }}" required>
        </div>

        <div class="form-group">
            <label for="student_id">Student ID</label>
            <input type="text" class="form-control" name="student_id" value="{{ $student->student_id }}" required>
        </div>

        <div class="form-group">
            <label for="gender">Gender</label>
            <select class="form-control" name="gender" required>
                <option value="Male" {{ $student->gender == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ $student->gender == 'Female' ? 'selected' : '' }}>Female</option>
            </select>
        </div>

        <div class="form-group">
            <label for="birthplace">Birthplace</label>
            <input type="text" class="form-control" name="birthplace" value="{{ $student->birthplace }}">
        </div>

        <div class="form-group">
            <label for="mother">Mother's Name</label>
            <input type="text" class="form-control" name="mother" value="{{ $student->mother }}">
        </div>

        <div class="form-group">
            <label for="father">Father's Name</label>
            <input type="text" class="form-control" name="father" value="{{ $student->father }}">
        </div>

        <div class="form-group">
            <label for="year_level">Year Level</label>
            <input type="text" class="form-control" name="year_level" value="{{ $student->year_level }}" required>
        </div>

        <div class="form-group">
            <label for="section">Section</label>
            <input type="text" class="form-control" name="section" value="{{ $student->section }}" required>
        </div>



        <button type="submit" class="btn btn-primary">Update Student</button>
    </form>
</div>
@endsection
