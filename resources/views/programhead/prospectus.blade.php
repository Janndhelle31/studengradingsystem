<!DOCTYPE html>
<html>
<head>
    <title>Prospectus</title>
</head>
<body>
    <h2>Student Prospectus</h2>
    <p><strong>Name:</strong> {{ $student->name }}</p>
    <p><strong>ID Number:</strong> {{ $student->id_number }}</p>

    <table border="1" cellspacing="0" cellpadding="5">
        <thead>
            <tr>
                <th>Subject</th>
                <th>First Grade</th>
                <th>Second Grade</th>
                <th>Third Grade</th>
                <th>Fourth Grade</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($grades as $grade)
                <tr>
                    <td>{{ $grade->subject->name }}</td>
                    <td>{{ $grade->first_grade ?? 'N/A' }}</td>
                    <td>{{ $grade->second_grade ?? 'N/A' }}</td>
                    <td>{{ $grade->third_grade ?? 'N/A' }}</td>
                    <td>{{ $grade->fourth_grade ?? 'N/A' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
