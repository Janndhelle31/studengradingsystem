@extends('layouts.admin')

@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Users List</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('user.create') }}"  class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Add User
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        
        <div class="container-fluid">

            <div class="card">
                
                <div class="card-header">
                    <h3 class="card-title">All Registered Users</h3>
                </div>

                <div class="card-body">
        {!! $users->links('pagination::bootstrap-4') !!}
        <small>Total Users: {{ \App\Models\User::count() }}</small>

                    <table class="table table-bordered table-striped" id="studentsTable">
                        <thead>
                            <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Actions</th>
                            </tr>
                        </thead>
        <tbody>
            @foreach ($users as $user)
            <tr>
                @if ($user->user_role == 'program_head')
                <td>Admin</td>
                @else
                <td>{{ $user->student->first_name ?? ''}} {{ $user->middle_name }} {{ $user->last_name }}</td>
                @endif

                <td>{{ $user->email }}</td>
              
                <td>
                    <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('user.destroy', $user->id) }}" method="POST" style="display: inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{!! $users->links('pagination::bootstrap-4') !!}

<div class="card-footer">
                </div>
@endsection
