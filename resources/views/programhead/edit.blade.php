@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Grades for {{ $student->name }}</h2>
    <form action="{{ route('programhead.updateGrades', $student->id) }}" method="POST">
        @csrf
        @foreach ($grades as $grade)
            <div class="form-group">
                <label>{{ $grade->subject->name }}</label>
                <input type="number" name="grades[{{ $grade->id }}][first_grade]" value="{{ $grade->first_grade }}" class="form-control" placeholder="First Grade">
                <input type="number" name="grades[{{ $grade->id }}][second_grade]" value="{{ $grade->second_grade }}" class="form-control" placeholder="Second Grade">
                <input type="number" name="grades[{{ $grade->id }}][third_grade]" value="{{ $grade->third_grade }}" class="form-control" placeholder="Third Grade">
                <input type="number" name="grades[{{ $grade->id }}][fourth_grade]" value="{{ $grade->fourth_grade }}" class="form-control" placeholder="Fourth Grade">
            </div>
        @endforeach
        <button type="submit" class="btn btn-primary">Update Grades</button>
    </form>
</div>
@endsection
