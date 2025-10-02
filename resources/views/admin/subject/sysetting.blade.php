@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Create School Year and Semester</h2>
    <form action="{{ route('admin.subject.sysetting.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="school_year">School Year</label>
            <input type="text" class="form-control" id="school_year" name="school_year" placeholder="Enter school year (e.g., 2024-2025)" required>
        </div>
        <div class="form-group">
            <label for="semester">Semester</label>
            <select class="form-control" id="semester" name="semester" required>
                <option value="" disabled selected>Select Semester</option>
                <option value="1st Semester">1st Semester</option>
                <option value="2nd Semester">2nd Semester</option>
                <option value="Summer">Summer</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>

    <hr>

    <h2>School Year and Semester List</h2>
    <table class="table">
        <thead>
            <tr>
                <th>School Year</th>
                <th>Semester</th>
                <th>Current</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($schoolYears as $schoolYear)
            <tr>
                <td>{{ $schoolYear->school_year }}</td>
                <td>{{ $schoolYear->semester }}</td>
                <td>
                    @if($schoolYear->is_current == 'yes')
                        <span class="badge badge-success">Current</span>
                    @else
                        <span class="badge badge-secondary">No</span>
                    @endif
                </td>
                <td>
                    @if($schoolYear->is_current != 'yes')
                        <form action="{{ route('admin.subject.sysetting.setCurrent', $schoolYear->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-success">Set as Current</button>
                        </form>
                    @else
                        <button class="btn btn-sm btn-secondary" disabled>Active</button>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
