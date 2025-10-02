@extends('layouts.student')

@section('title', 'My Profile')

@section('content')

<div class="content-header">
    <div class="container">
        <div class="row mb-2">
            <div class="col-sm-12">
                <h1 class="m-0 text-dark text-center"><i class="fas fa-user-circle mr-2"></i>Student Profile</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8"> {{-- Adjusted column width for better readability on wider screens --}}
                <div class="card card-primary card-outline"> {{-- AdminLTE card styles --}}
                    <div class="card-header">
                        <h3 class="card-title text-primary"><i class="fas fa-info-circle mr-1"></i> My Information</h3>
                        <div class="card-tools">
                            <a href="{{ route('student.profile.edit') }}" class="btn btn-tool btn-sm btn-primary"> {{-- Styled edit button --}}
                                <i class="fas fa-edit mr-1"></i> Edit Profile
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        {{-- Personal Information --}}
                        <h5 class="mb-3 text-secondary"><i class="fas fa-user-alt mr-2"></i> Personal Details</h5>
                        <div class="row mb-4 border-bottom pb-3"> {{-- Subtle separator and padding --}}
                            <div class="col-sm-6 mb-2">
                                <strong>Student ID:</strong><br>
                                <span class="text-muted">{{ $user->student->student_id ?? 'N/A' }}</span>
                            </div>
                            <div class="col-sm-6 mb-2">
                                <strong>Username:</strong><br>
                                <span class="text-muted">{{ $user->username ?? 'N/A' }}</span>
                            </div>
                            <div class="col-sm-6 mb-2">
                                <strong>Full Name:</strong><br>
                                <span class="text-muted">{{ $user->student->first_name ?? 'N/A' }} {{ $user->student->middle_name ?? '' }} {{ $user->student->last_name ?? '' }}</span>
                            </div>
                            <div class="col-sm-6 mb-2">
                                <strong>Email:</strong><br>
                                <span class="text-muted">{{ $user->email ?? 'N/A' }}</span>
                            </div>
                            <div class="col-sm-6 mb-2">
                                <strong>Gender:</strong><br>
                                <span class="text-muted">{{ $user->student->gender ?? 'N/A' }}</span>
                            </div>
                            <div class="col-sm-6 mb-2">
                                <strong>Birthplace:</strong><br>
                                <span class="text-muted">{{ $user->student->birthplace ?? 'N/A' }}</span>
                            </div>
                        </div>

                        {{-- Family Background --}}
                        <h5 class="mb-3 text-secondary"><i class="fas fa-users mr-2"></i> Family Background</h5>
                        <div class="row mb-4 border-bottom pb-3">
                            <div class="col-sm-6 mb-2">
                                <strong>Father's Name:</strong><br>
                                <span class="text-muted">{{ $user->student->father ?? 'N/A' }}</span>
                            </div>
                            <div class="col-sm-6 mb-2">
                                <strong>Mother's Name:</strong><br>
                                <span class="text-muted">{{ $user->student->mother ?? 'N/A' }}</span>
                            </div>
                        </div>

                        {{-- Academic Information --}}
                        <h5 class="mb-3 text-secondary"><i class="fas fa-school mr-2"></i> Academic Information</h5>
                        <div class="row">
                            <div class="col-sm-6 mb-2">
                                <strong>High School:</strong><br>
                                <span class="text-muted">{{ $user->student->highschool ?? 'N/A' }}</span>
                            </div>
                            <div class="col-sm-3 mb-2">
                                <strong>Year Level:</strong><br>
                                <span class="text-muted">{{ $user->student->year_level ?? 'N/A' }}</span>
                            </div>
                            <div class="col-sm-3 mb-2">
                                <strong>Section:</strong><br>
                                <span class="text-muted">{{ $user->student->section ?? 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                    {{-- No direct footer needed for the edit button as it's in card-tools now --}}
                </div>
            </div>
        </div>
    </div>
</section>

@endsection