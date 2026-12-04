@extends('layout')

@section('content')
    <h1>Add Department</h1>
    <form action="{{ route('departments.store') }}" method="POST">
        @csrf
        <label>Name:</label>
        <input type="text" name="name" value="{{ old('name') }}">

        <label>Head:</label>
        <input type="text" name="head" value="{{ old('head') }}">

        <br><br>
        <button class="btn" type="submit">Save</button>
        <a class="btn" href="{{ route('departments.index') }}">Cancel</a>
    </form>
@endsection