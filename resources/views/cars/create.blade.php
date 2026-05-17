<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.add_car') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-body">
            <h1 class="mb-4">{{ __('messages.add_car') }}</h1>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('cars.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">{{ __('messages.registration_number') }}</label>
                    <input
                        type="text"
                        name="reg_number"
                        class="form-control @error('reg_number') is-invalid @enderror"
                        value="{{ old('reg_number') }}"
                    >
                    @error('reg_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('messages.brand') }}</label>
                    <input
                        type="text"
                        name="brand"
                        class="form-control @error('brand') is-invalid @enderror"
                        value="{{ old('brand') }}"
                    >
                    @error('brand')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('messages.model') }}</label>
                    <input
                        type="text"
                        name="model"
                        class="form-control @error('model') is-invalid @enderror"
                        value="{{ old('model') }}"
                    >
                    @error('model')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('messages.owner') }}</label>
                    <select name="owner_id" class="form-select @error('owner_id') is-invalid @enderror">
                        <option value="">{{ __('messages.select_owner') }}</option>
                        @foreach($owners as $owner)
                            <option value="{{ $owner->id }}" {{ old('owner_id') == $owner->id ? 'selected' : '' }}>
                                {{ $owner->name }} {{ $owner->surname }}
                            </option>
                        @endforeach
                    </select>
                    @error('owner_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('messages.photos') }}</label>
                    <input
                        type="file"
                        name="photos[]"
                        multiple
                        class="form-control @error('photos.*') is-invalid @enderror"
                    >
                    @error('photos.*')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">{{ __('messages.save') }}</button>
                    <a href="{{ route('cars.index') }}" class="btn btn-secondary">{{ __('messages.back') }}</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
