<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cars list</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Cars list</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('owners.index') }}" class="btn btn-secondary">Owners</a>

            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('cars.create') }}" class="btn btn-primary">Add Car</a>
                @endif
            @endauth
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Reg Number</th>
                        <th>Brand</th>
                        <th>Model</th>
                        <th>Owner</th>
                        <th width="180">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($cars as $car)
                        <tr>
                            <td>{{ $car->id }}</td>
                            <td>{{ $car->reg_number }}</td>
                            <td>{{ $car->brand }}</td>
                            <td>{{ $car->model }}</td>
                            <td>{{ $car->owner->name ?? '' }} {{ $car->owner->surname ?? '' }}</td>
                            <td>
                                @auth
                                    @if(auth()->user()->role === 'admin')
                                        <a href="{{ route('cars.edit', $car) }}" class="btn btn-warning btn-sm">Edit</a>

                                        <form action="{{ route('cars.destroy', $car) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No cars found.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
