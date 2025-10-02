@extends('layouts.student')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="card shadow rounded-4 border-0">
                {{-- Card Header --}}
                <div class="card-header bg-primary text-white rounded-top-4 d-flex align-items-center">
                    <i class="fas fa-book-open me-2 fs-4"></i>
                    <h4 class="mb-0">Subject Details</h4>
                </div>

                {{-- Card Body --}}
                <div class="card-body px-4 py-3">
                    {{-- Subject Information --}}
                    <section class="mb-4">
                        <div class="row mb-3">
                            <label class="col-sm-4 fw-semibold text-secondary">Subject Code:</label>
                            <div class="col-sm-8">{{ $subjectLoad->subject->course_no ?? 'N/A' }}</div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-4 fw-semibold text-secondary">Subject Name:</label>
                            <div class="col-sm-8">{{ $subjectLoad->subject->descriptive_title ?? 'N/A' }}</div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-4 fw-semibold text-secondary">Credits:</label>
                            <div class="col-sm-8">{{ $subjectLoad->subject->units ?? 'N/A' }}</div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-4 fw-semibold text-secondary">Teacher:</label>
                            <div class="col-sm-8">{{ $subjectLoad->teacher->user->name ?? 'N/A' }}</div>
                        </div>
                    </section>

                    {{-- Grades Section --}}
                    <hr>
                    <h5 class="text-muted mb-3">Grades</h5>
                    <div class="border rounded p-3 bg-light">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span class="fw-semibold">First Grading:</span>
                                <span>{{ $subjectLoad->prelim_grade ?? 'N/A' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span class="fw-semibold">Second Grading:</span>
                                <span>{{ $subjectLoad->midterm_grade ?? 'N/A' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span class="fw-semibold">Third Grading:</span>
                                <span>{{ $subjectLoad->prefinal_grade ?? 'N/A' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span class="fw-semibold">Fourth Grading:</span>
                                <span>{{ $subjectLoad->final_grade ?? 'N/A' }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                {{-- Card Footer --}}
                <div class="card-footer text-end bg-white rounded-bottom-4">
                    <a href="{{ route('student.subjects') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
