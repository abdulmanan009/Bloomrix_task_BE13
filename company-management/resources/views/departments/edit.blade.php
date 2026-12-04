@extends('layout')

@section('content')
    <h1>Edit Department #{{ $department['id'] }}</h1>
    <form action="{{ route('departments.update', $department['id']) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Name:</label>
        <input type="text" name="name" value="{{ old('name', $department['name']) }}">

        <label>Head:</label>
        <input type="text" name="head" value="{{ old('head', $department['head']) }}">

        <br><br>
        <button class="btn" type="submit">Update</button>
        <a class="btn" href="{{ route('departments.index') }}">Cancel</a>
    </form>
@endsection