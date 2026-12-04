@extends('layout')

@section('content')
    <h1>Employees</h1>
    <a class="btn" href="{{ route('employees.create') }}">+ Add Employee</a>

    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Department</th><th>Actions</th>
        </tr>
        @forelse($employees as $emp)
            <tr>
                <td>{{ $emp['id'] }}</td>
                <td>{{ $emp['name'] }}</td>
                <td>{{ $emp['email'] }}</td>
                <td>{{ $emp['department'] }}</td>
                <td>
                    <a class="btn" href="{{ route('employees.show', $emp['id']) }}">View</a>
                    <a class="btn" href="{{ route('employees.edit', $emp['id']) }}">Edit</a>
                    <form action="{{ route('employees.destroy', $emp['id']) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No employees found.</td></tr>
        @endforelse
    </table>
@endsection