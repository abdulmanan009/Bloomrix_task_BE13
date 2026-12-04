@extends('layout')

@section('content')
    <h1>Add Employee</h1>
    <form action="{{ route('employees.store') }}" method="POST">
        @csrf
        <label>Name:</label>
        <input type="text" name="name" value="{{ old('name') }}">

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}">

        <label>Department:</label>
        <select name="department">
            @foreach($departments as $dept)
                <option value="{{ $dept['name'] }}">{{ $dept['name'] }}</option>
            @endforeach
        </select>

        <br><br>
        <button class="btn" type="submit">Save</button>
        <a class="btn" href="{{ route('employees.index') }}">Cancel</a>
    </form>
@endsection