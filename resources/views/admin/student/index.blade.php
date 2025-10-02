@extends('layouts.admin')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-md-6 col-12 d-flex align-items-center">
                    <h1>Students List</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                @if(session('success'))
                    <div class="alert alert-success m-3 rounded">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger m-3 rounded">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="card-header">
                    <h3 class="card-title">All Registered Students</h3>
                </div>

                <div class="card-body">
                    {{-- Action and Filter Controls --}}
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div class="d-flex flex-wrap align-items-center mb-2">
                            <a href="{{ route('student.create') }}" class="btn btn-primary btn-sm rounded mr-2 mb-1">
                                <i class="fas fa-plus"></i> Add New Student
                            </a>
                            <form action="{{ route('students.import') }}" method="POST" enctype="multipart/form-data" class="form-inline mb-1">
                                @csrf
                                <div class="input-group input-group-sm mr-2">
                                    <div class="custom-file">
                                        <input type="file" name="file" class="custom-file-input rounded-l" id="importStudentFile" required>
                                        <label class="custom-file-label" for="importStudentFile">Choose file</label>
                                    </div>
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-success rounded-r">
                                            <i class="fas fa-file-import"></i> Import
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        {{-- Search and Filter Form --}}
                        <div class="d-flex flex-wrap align-items-center mb-2">
                            <form action="{{ route('student.index') }}" method="GET" class="form-inline mr-2 mb-1">
                                <strong class="mr-2 d-none d-sm-block">Filter by:</strong>
                                <select name="year_level" class="form-control form-control-sm rounded mr-2" onchange="this.form.submit()">
                                    <option value="">Year Level</option>
                                    <option value="1st" {{ request('year_level') == '1st' ? 'selected' : '' }}>First Year</option>
                                    <option value="2nd" {{ request('year_level') == '2nd' ? 'selected' : '' }}>Second Year</option>
                                    <option value="3rd" {{ request('year_level') == '3rd' ? 'selected' : '' }}>Third Year</option>
                                    <option value="4th" {{ request('year_level') == '4th' ? 'selected' : '' }}>Fourth Year</option>
                                </select>
                                
                                {{-- NEW GENDER FILTER --}}
                                <select name="gender" class="form-control form-control-sm rounded mr-2" onchange="this.form.submit()">
                                    <option value="">Gender</option>
                                    <option value="Male" {{ request('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ request('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                </select>
                                
                                <select name="semester" class="form-control form-control-sm rounded" onchange="this.form.submit()">
                                    <option value="">Semester</option>
                                    <option value="first" {{ request('semester') == 'first' ? 'selected' : '' }}>First Semester</option>
                                    <option value="second" {{ request('semester') == 'second' ? 'selected' : '' }}>Second Semester</option>
                                </select>

                                {{-- Hidden fields to maintain other filters on form submit --}}
                                @if(request('search'))
                                    <input type="hidden" name="search" value="{{ request('search') }}">
                                @endif
                            </form>
                            
                            <form action="{{ route('student.index') }}" method="GET" class="form-inline mb-1">
                                <div class="input-group input-group-sm">
                                    <input type="text" name="search" class="form-control rounded-l" placeholder="Search" value="{{ request('search') }}" style="width: 200px;">
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-primary rounded-r">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                    @if(request('year_level'))
                                        <input type="hidden" name="year_level" value="{{ request('year_level') }}">
                                    @endif
                                    @if(request('semester'))
                                        <input type="hidden" name="semester" value="{{ request('semester') }}">
                                    @endif
                                    @if(request('gender'))
                                        <input type="hidden" name="gender" value="{{ request('gender') }}">
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped m-0">
                            <thead class="text-center">
                                <tr>
                                    <th style="width: 5%;">#</th>
                                    <th style="width: 25%;">Student Name</th>
                                    <th style="width: 15%;">Year Level</th>
                                    <th style="width: 15%;">Section</th>
                                    <th style="width: 25%;">Email</th>
                                    <th style="width: 15%;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($students as $index => $student)
                                <tr>
                                    <td>{{ ($students->currentPage() - 1) * $students->perPage() + $loop->iteration }}</td>
                                    <td>{{ $student->first_name }} {{ $student->middle_name }} {{ $student->last_name }}</td>
                                    <td>{{ $student->year_level ?? 'N/A' }}</td>
                                    <td>{{ $student->section ?? 'N/A' }}</td>
                                    <td>{{ $student->user->email ?? 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('student.show', $student->id) }}" class="btn btn-info btn-sm rounded">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('student.edit', $student->id) }}" class="btn btn-warning btn-sm rounded">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger btn-sm rounded delete-student-btn" data-student-id="{{ $student->id }}">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">No Students Found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer clearfix">
                    {!! $students->appends(request()->query())->links('pagination::bootstrap-4') !!}
                    <small>Showing {{ $students->firstItem() }} to {{ $students->lastItem() }} of {{ $students->total() }} students</small>
                </div>
            </div>
        </div>
    </section>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content rounded">
            <div class="modal-header bg-danger text-white rounded-t">
                <h5 class="modal-title" id="deleteConfirmationModalLabel">Confirm Deletion</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this student? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary rounded" data-dismiss="modal">Cancel</button>
                <form id="deleteStudentForm" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Custom file input label update
    $('#importStudentFile').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName);
    });

    // Delete confirmation modal trigger
    $(document).ready(function() {
        $('.delete-student-btn').on('click', function() {
            const studentId = $(this).data('student-id');
            const formAction = `{{ url('admin/students') }}/${studentId}`;
            $('#deleteStudentForm').attr('action', formAction);
            $('#deleteConfirmationModal').modal('show');
        });
    });
</script>
@endpush