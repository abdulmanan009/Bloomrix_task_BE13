@extends('layout')

@section('content')
    <h1>Department #{{ $department['id'] }}</h1>
    <p><strong>Name:</strong> {{ $department['name'] }}</p>
    <p><strong>Head:</strong> {{ $department['head'] }}</p>
    <a class="btn" href="{{ route('departments.edit', $department['id']) }}">Edit</a>
    <a class="btn" href="{{ route('departments.index') }}">Back</a>
@endsection