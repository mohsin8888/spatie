<!DOCTYPE html>
<html>
<head>
    <title>Employees</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Employees</h1>
        <div>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary me-2">
                <i class="bi bi-house-door"></i> Dashboard
            </a>
            <a href="{{ route('employees.create') }}" class="btn btn-primary">
                Add Employee
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Action</th>
        </tr>
        @foreach($employees as $emp)
        <tr>
            <td>{{ $emp->id }}</td>
            <td>{{ $emp->name }}</td>
            <td>{{ $emp->email }}</td>
            <td>{{ $emp->phone }}</td>
            
            <td>
                <a href="{{ route('employees.edit',$emp->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <a href="{{ route('employees.delete',$emp->id) }}"
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        @endforeach
    </table>

</div>
</body>
</html>
