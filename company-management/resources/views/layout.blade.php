<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Company Management</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; padding: 0 15px; }
        nav { margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #ccc; }
        nav a { margin-right: 15px; text-decoration: none; font-weight: bold; color: #2563eb; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .alert-success { background: #dcfce7; color: #166534; padding: 10px; margin-bottom: 15px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 10px; margin-bottom: 15px; }
        .btn { padding: 5px 10px; text-decoration: none; border: 1px solid #888; background: #f3f4f6; color: #111; cursor: pointer; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 100%; max-width: 400px; padding: 6px; margin-top: 4px; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('departments.index') }}">Departments</a>
        <a href="{{ route('employees.index') }}">Employees</a>
    </nav>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</body>
</html>