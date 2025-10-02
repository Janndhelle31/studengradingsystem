@extends('layouts.admin')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">List of User Feedback</h3>
                        </div>
                        <div class="card-body">
                            {{-- Search Form --}}
                            <form action="{{ route('feedback.index') }}" method="GET" class="mb-4">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Search by Student Name, ID" value="{{ request('search') }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit">Search</button>
                                    </div>
                                </div>
                            </form>
                            
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Student Name</th>
                                        <th>Satisfaction</th>
                                        <th>Comments</th>
                                        <th>Submitted At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($feedbacks as $feedback)
                                    <tr>
                                        {{-- Display the student's full name, or "Anonymous" if no student is linked --}}
                                        <td>
                                            @if($feedback->student)
                                                {{ $feedback->student->first_name }} {{ $feedback->student->last_name }}
                                            @else
                                                Anonymous
                                            @endif
                                        </td>
                                    
                                        <td>{{ $feedback->satisfaction }}</td>
                                        <td>{{ Str::limit($feedback->comments, 50) }}</td>
                                        <td>{{ $feedback->created_at->format('M d, Y H:i A') }}</td>
                                        <td>
                                            <a href="{{ route('feedback.show', $feedback->id) }}" class="btn btn-info btn-sm">View</a>
                                            <form action="{{ route('feedback.destroy', $feedback->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this feedback?');">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No feedback received yet.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center mt-3">
                                {{ $feedbacks->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
