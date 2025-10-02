<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: rgb(250, 248, 248);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(15, 0, 83, 0.1);
            border-top: 6px solid navy;
            border-bottom: 6px solid navy;
        }
        .btn-primary {
            width: 100%;
            border-radius: 50px;
            background-color: darkblue;
            border: none;
        }
        .btn-primary:hover {
            background-color: blue;
        }
        .form-check-label {
            font-size: 14px;
        }
        .logo {
            display: block;
            max-width: 100px;
            margin: 0 auto 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="text-center">
                    <img src="{{ asset('image/logo.png') }}" alt="Logo" class="logo">
                </div>
                <div class="card p-4">
                    <div class="card-header text-center bg-white border-0">
                        <h3 class="mb-0 text-dark">Sign up</h3>
                    </div>

                    <!-- Display Success Message -->
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Display Error Messages -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="card-body">
                        <form action="{{ route('signup.store') }}" method="POST">
                            @csrf

                            <!-- First Name Field -->
                            <div class="mb-3">
                                <label for="first_name">First Name</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                            </div>

                            <!-- Middle Name Field -->
                            <div class="mb-3">
                                <label for="middle_name">Middle Name</label>
                                <input type="text" class="form-control" id="middle_name" name="middle_name" value="{{ old('middle_name') }}">
                            </div>

                            <!-- Last Name Field -->
                            <div class="mb-3">
                                <label for="last_name">Last Name</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                            </div>

                            <!-- Email Field -->
                            <div class="mb-3">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                            </div>

                            <!-- Phone Number Field -->
                            <div class="mb-3">
                                <label for="student_id">Student ID</label>
                                <input type="number" class="form-control" id="student_id" name="student_id" value="{{ old('student_id') }}" required>
                            </div>

                            <!-- Password Field -->
                            <div class="mb-3">
                                <label for="password">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>

                            <!-- Password Confirmation Field -->
                            <div class="mb-3">
                                <label for="password_confirmation">Confirm Password</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                            </div>

                            <button type="submit" class="btn btn-primary">Sign Up</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
