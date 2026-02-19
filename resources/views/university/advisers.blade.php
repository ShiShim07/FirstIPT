@extends('layouts.app')

@section('content')
    <h1>All Advisers</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
            </tr>
        </thead>
        <tbody>
            @foreach($advisers as $adviser)
            <tr>
                <td>{{ $adviser->id }}</td>
                <td>{{ $adviser->firstname }}</td>
                <td>{{ $adviser->lastname }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection