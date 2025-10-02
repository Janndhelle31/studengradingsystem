@extends('layouts.admin')

@section('content')

<div class="container">
    <h1 class="mb-4">Edit Subject</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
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

    <form action="{{ route('subject.update', $subject->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="course_no">Course No</label>
            <input type="text" class="form-control" id="course_no" name="course_no" 
                   value="{{ old('course_no', $subject->course_no) }}" required>
        </div>

        <div class="form-group">
            <label for="descriptive_title">Descriptive Title</label>
            <input type="text" class="form-control" id="descriptive_title" name="descriptive_title" 
                   value="{{ old('descriptive_title', $subject->descriptive_title) }}" required>
        </div>

        <div class="form-group">
            <label for="units">Units</label>
            <input type="number" class="form-control" id="units" name="units" 
                   value="{{ old('units', $subject->units) }}" required>
        </div>

        <div class="form-group">
            <label for="year_level">Year Level</label>
            <input type="number" class="form-control" id="year_level" name="year_level" 
                   value="{{ old('year_level', $subject->year_level) }}" required>
        </div>

        <div class="form-group">
            <label for="pre_requisite">Pre-requisite</label>
            <input type="text" class="form-control" id="pre_requisite" name="pre_requisite" 
                   value="{{ old('pre_requisite', $subject->pre_requisite) }}">
        </div>

        {{-- Dropdown for School Year --}}
        <div class="form-group">
            <label for="school_year_id">School Year</label>
            <select class="form-control" id="school_year_id" name="school_year_id" required>
                <option value="">-- Select School Year --</option>
                @foreach ($schoolYears as $sy)
                    <option value="{{ $sy->id }}" 
                        {{ $subject->school_year_id == $sy->id ? 'selected' : '' }}>
                        {{ $sy->school_year }} - Semester {{ $sy->semester }}
                        <!-- @if($sy->is_current) (Current) @endif -->
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Subject</button>
    </form>
</div>

@endsection
