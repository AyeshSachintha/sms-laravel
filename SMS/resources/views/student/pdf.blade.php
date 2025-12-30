<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans; font-size: 12px; }
        table { width:100%; border-collapse:collapse; }
        th, td { border:1px solid #000; padding:5px; text-align:center; }
    </style>
</head>
<body>

<h3 style="text-align:center;">Student List</h3>

<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Gender</th>
        <th>Phone</th>
        <th>DOB</th>
        <th>Address</th>
        <th>Grade</th>
        <th>Course</th>
    </tr>
    </thead>
    <tbody>
    @foreach($students as $s)
        <tr>
            <td>{{ $s->student_id }}</td>
            <td>{{ $s->student_name }}</td>
            <td>{{ $s->gender }}</td>
            <td>{{ $s->phone }}</td>
            <td>{{ $s->dob }}</td>
            <td>{{ $s->address }}</td>
            <td>{{ $s->grade->grade_name ?? '-' }}</td>
            <td>{{ $s->course->course_name ?? '-' }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

</body>
</html>
