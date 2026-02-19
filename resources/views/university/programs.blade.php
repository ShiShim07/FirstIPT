@extends('layouts.app')

@section('content')
    <h1>All Programs</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Program Name</th>
                <th>College Name</th>
            </tr>
        </thead>
        <tbody>
            @foreach($programs as $program)
            <tr>
                <td>{{ $program->id }}</td>
                <td>{{ $program->program }}</td>
                <td>{{ $program->college->college }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection