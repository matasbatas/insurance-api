<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.edit_owner') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-body">
            <h1 class="mb-4">{{ __('messages.edit_owner') }}</h1>

            <form action="{{ route('owners.update', $owner) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">{{ __('messages.name') }}</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $owner->name) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('messages.surname') }}</label>
                    <input type="text" name="surname" class="form-control" value="{{ old('surname', $owner->surname) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('messages.phone') }}</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $owner->phone) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('messages.email') }}</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $owner->email) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('messages.address') }}</label>
                    <input type="text" name="address" class="form-control" value="{{ old('address', $owner->address) }}">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">{{ __('messages.update') }}</button>
                    <a href="{{ route('owners.index') }}" class="btn btn-secondary">{{ __('messages.back') }}</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
