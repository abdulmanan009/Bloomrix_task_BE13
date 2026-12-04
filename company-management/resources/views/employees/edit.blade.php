@extends('layout')

@section('content')
    <h1>Edit Employee #{{ $employee['id'] }}</h1>
    <form action="{{ route('employees.update', $employee['id']) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Name:</label>
        <input type="text" name="name" value="{{ old('name', $employee['name']) }}">

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email', $employee['email']) }}">

        <label>Department:</label>
        <select name="department">
            @foreach($departments as $dept)
                <option value="{{ $dept['name'] }}" {{ $employee['department'] === $dept['name'] ? 'selected' : '' }}>
                    {{ $dept['name'] }}
                </option>
            @endforeach
        </select>

        <br><br>
        <button class="btn" type="submit">Update</button>
        <a class="btn" href="{{ route('employees.index') }}">Cancel</a>
    </form>
@endsection

