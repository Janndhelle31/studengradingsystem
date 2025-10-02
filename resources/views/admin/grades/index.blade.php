@extends('layouts.admin')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Grades List</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <form action="{{ route('grades.index') }}" method="GET" class="form-inline ml-auto">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Search Student" value="{{ $search }}">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Search
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Add Import Grades Form -->
            <div class="row mt-3">
                <div class="col-md-12">
                    <form action="{{ route('grades.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="input-group mb-2">
                            <select name="subject_id" class="form-control" required>
                                <option value="">Select Subject for Import</option>
                                @foreach($allSubjectsForImport as $subject)
                                    <option value="{{ $subject->id }}">{{ $subject->descriptive_title }}</option>
                                @endforeach
                            </select>
                            <input type="file" name="file" class="form-control" required>
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-file-import"></i> Import Grades
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Student Grades Summary</h3>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Year Level</label>
                                <select class="form-control" onchange="window.location.href = this.value">
                                    @foreach($yearLevels as $level)
                                        <option value="{{ route('grades.index', ['year_level' => $level]) }}" 
                                            {{ $selectedYearLevel == $level ? 'selected' : '' }}>
                                            {{ $level }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>Year Level</th>
                                    <th>Total Subjects</th>
                                    <th>Average Grade</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($groupedGrades as $studentId => $studentGrades)
                                @php
                                    $student = $studentGrades->first()->student;
                                    $averageGrade = $studentGrades->avg('final_average');
                                @endphp
                                <tr>
                                    <td>
                                        <a href="{{ route('student.show', $student->id) }}">
                                            {{ $student->first_name }} {{ $student->middle_name }} {{ $student->last_name }}
                                        </a>
                                    </td>
                                    <td>{{ $student->year_level }}</td>
                                    <td>{{ $studentGrades->count() }}</td>
                                    <td>{{ number_format($averageGrade, 2) }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-info" type="button" data-toggle="collapse" 
                                            data-target="#studentGrades-{{ $studentId }}" aria-expanded="false">
                                            <i class="fas fa-eye"></i> View Subjects
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5" class="p-0">
                                        <div class="collapse" id="studentGrades-{{ $studentId }}">
                                            <div class="p-3">
                                                <h5>Subject Grades for {{ $student->first_name }} {{ $student->last_name }}</h5>
                                                <table class="table table-sm table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>Subject</th>
                                                            <th>Prelim</th>
                                                            <th>Midterm</th>
                                                            <th>Prefinal</th>
                                                            <th>Final</th>
                                                            <th>Final Rating</th>
                                                            <th>Remarks</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($studentGrades as $grade)
                                                        <tr>
                                                            <td>{{ $grade->subject->descriptive_title }}</td>
                                                            <td>{{ $grade->prelim_grade }}</td>
                                                            <td>{{ $grade->midterm_grade }}</td>
                                                            <td>{{ $grade->prefinal_grade }}</td>
                                                            <td>{{ $grade->final_grade }}</td>
                                                            <td>{{ $grade->final_average }}</td>
                                                            <td>
                                                                <form action="{{ route('grades.updateStatus', $grade->id) }}" method="POST">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <select name="status" onchange="this.form.submit()" class="form-control form-control-sm"
                                                                        style="color: {{ $grade->status == 'INC' ? 'orange' : ($grade->status == 'DROP' ? 'red' : 'black') }};
                                                                                font-weight: bold;">
                                                                        @php
                                                                            $calculatedStatus = '';
                                                                            if ($grade->final_average === 0 || is_null($grade->final_average)) {
                                                                                $calculatedStatus = 'No Grade Yet';
                                                                            } elseif ($grade->final_average >= 75) {
                                                                                $calculatedStatus = 'Passed';
                                                                            } else {
                                                                                $calculatedStatus = 'Failed';
                                                                            }
                                                                            $currentStatus = $grade->status ?: $calculatedStatus;
                                                                        @endphp
                                                                        <option value="Passed" {{ $currentStatus == 'Passed' ? 'selected' : '' }}>Passed</option>
                                                                        <option value="Failed" {{ $currentStatus == 'Failed' ? 'selected' : '' }}>Failed</option>
                                                                        <option value="No Grade Yet" {{ $currentStatus == 'No Grade Yet' ? 'selected' : '' }}>No Grade Yet</option>
                                                                        <option value="INC" {{ $currentStatus == 'INC' ? 'selected' : '' }}>INC</option>
                                                                        <option value="DROP" {{ $currentStatus == 'DROP' ? 'selected' : '' }}>DROP</option>
                                                                    </select>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection