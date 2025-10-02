@extends('layouts.admin')

@section('content')
<div class="content-wrapper">
    {{-- Content Header (Page header) --}}
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-12 d-flex align-items-center">
                    <h1>Subjects List</h1>
                </div>
            </div>
        </div>
    </section>

    {{-- Main content --}}
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Registered Subjects</h3>
                </div>

                {{-- Alert messages --}}
                @if (session('success'))
                    <div class="alert alert-success mt-3 mx-3 rounded">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger mt-3 mx-3 rounded">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card-body">
                    {{-- Actions and Filters section, now compact in one row --}}
                    <div class="card-tools d-flex justify-content-between align-items-center mb-3 flex-wrap">

                        {{-- Left-aligned action buttons and imports --}}
                        <div class="d-flex flex-wrap align-items-center mb-0 mb-md-0">
                            {{-- Add New Subject Button --}}
                            <a href="{{ route('subject.create') }}" class="btn btn-primary btn-sm mr-1 mb-0 rounded" title="Add New Subject">
                                <i class="fas fa-plus"></i>
                            </a>
                            {{-- Assign Subject Loads Button --}}
                            <form action="{{ route('assign.subject.loads') }}" method="POST" class="form-inline mr-1 mb-0">
                                @csrf
                                <button type="submit" class="btn btn-info btn-sm rounded" title="Assign Subject Loads">
                                    <i class="fas fa-plus-square"></i>
                                </button>
                            </form>
                            {{-- Import button to trigger modal --}}
                            <button type="button" class="btn btn-success btn-sm rounded" data-toggle="modal" data-target="#importModal" title="Import">
                                <i class="fas fa-file-import"></i>
                            </button>
                        </div>
                        
                        {{-- Right-aligned search and filters --}}
                        <div class="d-flex flex-wrap align-items-center justify-content-end">
                            {{-- Search Form --}}
                            <form action="{{ route('subject.index') }}" method="GET" class="form-inline mr-1 mb-0">
                                <div class="input-group input-group-sm">
                                    <input type="text" name="search" class="form-control rounded-l" placeholder="Search" value="{{ request('search') }}">
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-primary rounded-r">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                    @if(request('year_level'))
                                        <input type="hidden" name="year_level" value="{{ request('year_level') }}">
                                    @endif
                                    @if($selectedSchoolYearId)
                                        <input type="hidden" name="school_year_id" value="{{ $selectedSchoolYearId }}">
                                    @endif
                                </div>
                            </form>
                            
                            {{-- Filter by Forms --}}
                            <form action="{{ route('subject.index') }}" method="GET" class="form-inline mb-0">
                                <select name="year_level" class="form-control form-control-sm mr-1 rounded" onchange="this.form.submit()">
                                    <option value="">All Year Levels</option>
                                    <option value="1" {{ request('year_level') == 1 ? 'selected' : '' }}>1st Year</option>
                                    <option value="2" {{ request('year_level') == 2 ? 'selected' : '' }}>2nd Year</option>
                                    <option value="3" {{ request('year_level') == 3 ? 'selected' : '' }}>3rd Year</option>
                                    <option value="4" {{ request('year_level') == 4 ? 'selected' : '' }}>4th Year</option>
                                </select>
                                <select name="school_year_id" class="form-control form-control-sm rounded" onchange="this.form.submit()">
                                    <option value="">All School Years</option>
                                    @foreach($schoolYears as $schoolYear)
                                        <option value="{{ $schoolYear->id }}" {{ $selectedSchoolYearId == $schoolYear->id ? 'selected' : '' }}>
                                            {{ $schoolYear->school_year }} - {{ $schoolYear->semester }}
                                        </option>
                                    @endforeach
                                </select>
                                @if(request('search'))
                                    <input type="hidden" name="search" value="{{ request('search') }}">
                                @endif
                            </form>
                        </div>
                    </div>
                    
                    {{-- Table --}}
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="subjectsTable">
                            <thead>
                                <tr>
                                    <th>Course No</th>
                                    <th>Descriptive Title</th>
                                    <th>Units</th>
                                    <th>Year Level</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($subjects as $subject)
                                <tr>
                                    <td>{{ $subject->course_no }}</td>
                                    <td>{{ $subject->descriptive_title }}</td>
                                    <td>{{ $subject->units }}</td>
                                    {{-- Display the correct text for the year level --}}
                                    <td>
                                        @if($subject->year_level == 1) 1st Year
                                        @elseif($subject->year_level == 2) 2nd Year
                                        @elseif($subject->year_level == 3) 3rd Year
                                        @elseif($subject->year_level == 4) 4th Year
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('subject.show', $subject->id) }}" class="btn btn-info btn-sm rounded" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('subject.edit', $subject->id) }}" class="btn btn-warning btn-sm rounded" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger btn-sm rounded delete-subject-btn" data-subject-id="{{ $subject->id }}" title="Delete">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">No subjects found for the selected school year and filters.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                {{-- Pagination --}}
                <div class="card-footer clearfix">
                    {!! $subjects->appends(request()->query())->links('pagination::bootstrap-4') !!}
                </div>
            </div>
        </div>
    </section>
</div>

{{-- Import Confirmation Modal --}}
<div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content rounded">
            <form action="{{ route('subjects.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-success text-white rounded-t">
                    <h5 class="modal-title" id="importModalLabel">Import Subjects</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="importSchoolYear">Select School Year</label>
                        <select name="school_year_id" class="form-control" id="importSchoolYearModal" required>
                            <option value="">Select School Year...</option>
                            @foreach($schoolYears as $schoolYear)
                                <option value="{{ $schoolYear->id }}">
                                    {{ $schoolYear->school_year }} - {{ $schoolYear->semester }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="importYearLevel">Select Year Level (Optional)</label>
                        <select name="year_level" class="form-control" id="importYearLevel">
                            <option value="">Select Year Level...</option>
                            <option value="1">1st Year</option>
                            <option value="2">2nd Year</option>
                            <option value="3">3rd Year</option>
                            <option value="4">4th Year</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="importSubjectFile">Choose File</label>
                        <div class="custom-file">
                            <input type="file" name="file" class="custom-file-input" id="importSubjectFile" required>
                            <label class="custom-file-label" for="importSubjectFile">Choose file</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success rounded">
                        <i class="fas fa-file-import"></i> Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Custom Delete Confirmation Modal --}}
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
                Are you sure you want to delete this subject? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary rounded" data-dismiss="modal">Cancel</button>
                <form id="deleteSubjectForm" method="POST" style="display:inline;">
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
    // Handle the custom delete confirmation modal
    $(document).ready(function() {
        $('.delete-subject-btn').on('click', function() {
            const subjectId = $(this).data('subject-id');
            const formAction = `{{ url('admin/subjects') }}/${subjectId}`; // Adjust URL if needed
            $('#deleteSubjectForm').attr('action', formAction);
            $('#deleteConfirmationModal').modal('show');
        });

        // Update the custom file input label when a file is selected inside the modal
        $('#importSubjectFile').on('change', function() {
            var fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').html(fileName);
        });
    });
</script>
@endpush
