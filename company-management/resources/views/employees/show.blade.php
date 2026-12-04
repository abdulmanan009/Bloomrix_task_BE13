@extends('layout')

@section('content')
    <h1>Employee #{{ $employee['id'] }}</h1>
    <p><strong>Name:</strong> {{ $employee['name'] }}</p>
    <p><strong>Email:</strong> {{ $employee['email'] }}</p>
    <p><strong>Department:</strong> {{ $employee['department'] }}</p>
    <a class="btn" href="{{ route('employees.edit', $employee['id']) }}">Edit</a>
    <a class="btn" href="{{ route('employees.index') }}">Back</a>
@endsection