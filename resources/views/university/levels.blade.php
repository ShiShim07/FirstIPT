@extends('layouts.app')

@section('content')
    <h1>All Levels</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Level Name</th>
            </tr>
        </thead>
        <tbody>
            @foreach($levels as $level)
            <tr>
                <td>{{ $level->id }}</td>
                <td>{{ $level->level }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection