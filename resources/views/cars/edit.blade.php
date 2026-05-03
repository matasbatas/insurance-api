<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.edit_car') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-body">
            <h1 class="mb-4">{{ __('messages.edit_car') }}</h1>

            <form action="{{ route('cars.update', $car) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">{{ __('messages.registration_number') }}</label>
                    <input type="text" name="reg_number" class="form-control" value="{{ old('reg_number', $car->reg_number) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('messages.brand') }}</label>
                    <input type="text" name="brand" class="form-control" value="{{ old('brand', $car->brand) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('messages.model') }}</label>
                    <input type="text" name="model" class="form-control" value="{{ old('model', $car->model) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('messages.owner') }}</label>
                    <select name="owner_id" class="form-select">
                        @foreach($owners as $owner)
                            <option value="{{ $owner->id }}" {{ old('owner_id', $car->owner_id) == $owner->id ? 'selected' : '' }}>
                                {{ $owner->name }} {{ $owner->surname }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">{{ __('messages.update') }}</button>
                    <a href="{{ route('cars.index') }}" class="btn btn-secondary">{{ __('messages.back') }}</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
