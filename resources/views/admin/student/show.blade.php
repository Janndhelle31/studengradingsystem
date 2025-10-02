@extends('layouts.admin')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"></div>
            </div>
        </div>
    </section>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h3>Student Details</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Student ID</th>
                        <td>{{ $student->student_id ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Username</th>
                        <td>{{ $student->user->username ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Full Name</th>
                        <td>{{ $student->first_name }} 
                            {{ $student->middle_name }} 
                            {{ $student->last_name }}
                        </td>
                    </tr>
                    <tr>
                        <th>Year Level</th>
                        <td>{{ $student->year_level }}</td>
                    </tr>
                    <tr>
                        <th>Section</th>
                        <td>{{ $student->section }}</td>
                    </tr>
                   
                    <tr>
                        <th>Email</th>
                        <td>{{ $student->user->email ?? 'N/A' }}</td>
                    </tr>
                </table>

                <br>

                <h4>Enrolled Subjects</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Subject Code</th>
                            <th>Descriptive Title</th>
                            <th>Prelim </th>
                            <th>Midterm </th>
                            <th>Pre Final </th>
                            <th>Final</th>
                            <th>Average</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($student->studentSubjectLoads as $load)
                            <tr>
                                <td>{{ $load->subject->course_no ?? 'N/A' }}</td>
                                <td>{{ $load->subject->descriptive_title ?? 'N/A' }}</td>
                                <td>{{ $load->prelim_grade ?? 'N/A' }}</td>
                                <td>{{ $load->midterm_grade ?? 'N/A' }}</td>
                                <td>{{ $load->prefinal_grade ?? 'N/A' }}</td>
                                <td>{{ $load->final_grade ?? 'N/A' }}</td>
                                <td>{{ $load->final_average ?? 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No subjects enrolled.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <br>
                <a href="{{ route('student.index') }}" class="btn btn-primary">Back to List</a>
            </div>
        </div>
    </div>
</div>
@endsection
