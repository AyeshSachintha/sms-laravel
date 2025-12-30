<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: DejaVu Sans; font-size:12px; }
        table { width:100%; border-collapse:collapse; }
        th,td { border:1px solid #000; padding:6px; }
        th { background:#eee; }
    </style>
</head>
<body>

<h3 style="text-align:center">Teacher List</h3>

<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Gender</th>
        <th>Phone</th>
        <th>DOB</th>
        <th>Subjects</th>
        <th>Grades</th>
    </tr>
    </thead>
    <tbody>
    @foreach($teachers as $t)
        <tr>
            <td>{{ $t->teacher_id }}</td>
            <td>{{ $t->teacher_name }}</td>
            <td>{{ $t->gender }}</td>
            <td>{{ $t->phone }}</td>
            <td>{{ $t->dob }}</td>
            <td>{{ $t->subjects->pluck('subject_name')->join(', ') }}</td>
            <td>{{ $t->grades->pluck('grade_name')->join(', ') }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

</body>
</html>
