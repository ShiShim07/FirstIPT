@extends('layouts.app')

@section('content')
    <h1>All Students</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Student Number</th>
                <th>First Name</th>
                <th>Last Name</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->student_number }}</td>
                <td>{{ $student->firstname }}</td>
                <td>{{ $student->lastname }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection