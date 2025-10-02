@extends('layouts.admin')

@section('content')

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="text-center">Subject Details</h4>
                </div>

                <div class="card-body">
                    <p><strong>Course No:</strong> {{ $subject->course_no }}</p>
                    <p><strong>Title:</strong> {{ $subject->descriptive_title }}</p>
                    <p><strong>Units:</strong> {{ $subject->units }}</p>

                    {{-- Display related school year details --}}
                    <p><strong>School Year:</strong> {{ $subject->schoolYear->school_year ?? 'N/A' }}</p>
                    <p><strong>Semester:</strong> {{ $subject->schoolYear->semester ?? 'N/A' }}</p>
                    <!-- <p><strong>Current:</strong> 
                        @if(isset($subject->schoolYear->is_current))
                            {{ $subject->schoolYear->is_current ? 'Yes' : 'No' }}
                        @else
                            N/A
                        @endif
                    </p> -->

                    <p><strong>Year Level:</strong> {{ $subject->year_level }}</p>
                    <p><strong>Pre-requisite:</strong> {{ $subject->pre_requisite ?? 'None' }}</p>

                    <div class="mt-3">
                        <a href="{{ route('subject.index') }}" class="btn btn-secondary">Back</a>
                        <a href="{{ route('subject.edit', $subject->id) }}" class="btn btn-primary">Edit</a>

                        <form action="{{ route('subject.destroy', $subject->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
