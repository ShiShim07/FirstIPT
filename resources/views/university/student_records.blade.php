@extends('layouts.app')

@section('content')
    <h1>Full Student Records</h1>
    <table>
        <thead>
            <tr>
                <th>Student Number</th>
                <th>Name</th>
                <th>Program</th>
                <th>College</th>
                <th>Level</th>
                <th>Adviser</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $record)
            <tr>
                <td>{{ $record->student->student_number }}</td>
                <td>{{ $record->student->firstname }} {{ $record->student->lastname }}</td>
                <td>{{ $record->program->program }}</td>
                <td>{{ $record->college->college }}</td>
                <td>{{ $record->level->level }}</td>
                <td>{{ $record->adviser->firstname }} {{ $record->adviser->lastname }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection