@extends('layout')

@section('content')
    <h1>Departments</h1>
    <a class="btn" href="{{ route('departments.create') }}">+ Add Department</a>

    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Head</th><th>Actions</th>
        </tr>
        @forelse($departments as $dept)
            <tr>
                <td>{{ $dept['id'] }}</td>
                <td>{{ $dept['name'] }}</td>
                <td>{{ $dept['head'] }}</td>
                <td>
                    <a class="btn" href="{{ route('departments.show', $dept['id']) }}">View</a>
                    <a class="btn" href="{{ route('departments.edit', $dept['id']) }}">Edit</a>
                    <form action="{{ route('departments.destroy', $dept['id']) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">No departments found.</td></tr>
        @endforelse
    </table>
@endsection