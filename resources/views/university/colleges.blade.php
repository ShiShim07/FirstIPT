@extends('layouts.app')

@section('content')
    <h1>All Colleges</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>College Name</th>
            </tr>
        </thead>
        <tbody>
            @foreach($colleges as $college)
            <tr>
                <td>{{ $college->id }}</td>
                <td>{{ $college->college }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection