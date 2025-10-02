@extends('layouts.student')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">My Subjects</h2>
    </div>

    <div class="card shadow-sm rounded-4">
        <div class="card-body">
            @if($subjects->isEmpty())
                <div class="text-center text-muted py-5">
                    <i class="bi bi-journal-x" style="font-size: 2rem;"></i>
                    <p class="mt-2">No subjects found.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Subject Code</th>
                                <th>Subject Name</th>
                                <th>Credits</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($subjects as $subject)
                            <tr>
                                <td>{{ $subject->subject->course_no ?? 'N/A' }}</td>
                                <td>{{ $subject->subject->descriptive_title ?? 'N/A' }}</td>
                                <td>{{ $subject->subject->units ?? 'N/A' }}</td>
                                <td class="text-center">
                                    {{-- Add your route if available --}}
                                    <a href="{{ route('student.subject.view', $subject->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                    {{-- <a href="#" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-download"></i> Syllabus
                                    </a> --}}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
