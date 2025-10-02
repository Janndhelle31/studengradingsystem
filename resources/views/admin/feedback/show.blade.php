@extends('layouts.admin')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Feedback Details</h3>
                            <div class="card-tools">
                                <a href="{{ route('feedback.index') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-arrow-left"></i> Back to List
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    {{-- Display Student Name --}}
                                    <strong><i class="fas fa-user mr-1"></i> Name</strong>
                                    <p class="text-muted">
                                        @if($feedback->student)
                                            {{ $feedback->student->first_name }} {{ $feedback->student->last_name }}
                                        @else
                                            Anonymous
                                        @endif
                                    </p>
                                    <hr>

                                    {{-- Display User Email --}}
                                    <strong><i class="fas fa-envelope mr-1"></i> Email</strong>
                                    <p class="text-muted">
                                        @if($feedback->student && $feedback->student->user)
                                            {{ $feedback->student->user->email }}
                                        @else
                                            N/A
                                        @endif
                                    </p>
                                    <hr>

                                    {{-- Display Satisfaction --}}
                                    <strong><i class="fas fa-star mr-1"></i> Satisfaction</strong>
                                    <p class="text-muted">{{ $feedback->satisfaction }}</p>
                                    <hr>

                                    {{-- Display Student ID --}}
                                    <strong><i class="fas fa-id-card mr-1"></i> Student ID</strong>
                                    <p class="text-muted">
                                        @if($feedback->student)
                                            {{ $feedback->student->student_id }}
                                        @else
                                            N/A
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-6">
                                   
                                    {{-- Display Comments --}}
                                    <strong><i class="fas fa-comment mr-1"></i> Comments</strong>
                                    <p class="text-muted">{{ $feedback->comments }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <small class="text-muted">Submitted on: {{ $feedback->created_at->format('F d, Y, h:i A') }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
