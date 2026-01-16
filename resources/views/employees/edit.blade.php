<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">

    <h3>Edit Employee</h3>

    <form method="POST" action="{{ route('employees.update',$employee->id) }}">
        @csrf

        <div class="mb-3">
            <input class="form-control" name="name" value="{{ old('name', $employee->name) }}" placeholder="Name">
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <input class="form-control" name="email" value="{{ old('email', $employee->email) }}" placeholder="Email">
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <input class="form-control" name="phone" value="{{ old('phone', $employee->phone) }}" placeholder="Phone">
            @error('phone')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>


        <button class="btn btn-success">Update</button>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Back</a>
    </form>

</div>
</body>
</html>
