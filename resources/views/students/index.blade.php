<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Index</title>
</head>
<body>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Course</th>
        </tr>
        @foreach($student as $student)
        <tr>   
            <td>{{$student->id}}</td>
            <td>{{$student->lastname}}, {{$student-.firstname}}</td>
            <td>{{$student->course}}</td>
        </tr>

        
    </table>
</body>
</html>