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
    <div class="card shadow-sm mx-auto" style="max-width: 900px;">
        <div class="card-body">
            <h1 class="mb-4">{{ __('messages.edit_car') }}</h1>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('cars.update', $car) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">{{ __('messages.registration_number') }}</label>
                    <input
                        type="text"
                        name="reg_number"
                        class="form-control @error('reg_number') is-invalid @enderror"
                        value="{{ old('reg_number', $car->reg_number) }}"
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
                        value="{{ old('brand', $car->brand) }}"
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
                        value="{{ old('model', $car->model) }}"
                    >
                    @error('model')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('messages.owner') }}</label>
                    <select name="owner_id" class="form-select @error('owner_id') is-invalid @enderror">
                        @foreach($owners as $owner)
                            <option value="{{ $owner->id }}" {{ old('owner_id', $car->owner_id) == $owner->id ? 'selected' : '' }}>
                                {{ $owner->name }} {{ $owner->surname }}
                            </option>
                        @endforeach
                    </select>
                    @error('owner_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">{{ __('messages.current_photos') }}</label>

                    @if($car->photos->count())
                        <div class="row">
                            @foreach($car->photos as $photo)
                                <div class="col-md-4 mb-3">
                                    <div class="card">
                                        <img src="{{ asset('storage/' . $photo->photo) }}" class="card-img-top" style="height: 220px; object-fit: cover;" alt="Car photo">
                                        <div class="card-body">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="delete_photos[]" value="{{ $photo->id }}" id="photo{{ $photo->id }}">
                                                <label class="form-check-label" for="photo{{ $photo->id }}">
                                                    {{ __('messages.delete_photo') }}
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">{{ __('messages.no_photos_found') }}</p>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('messages.upload_new_photos') }}</label>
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
                    <button type="submit" class="btn btn-primary">{{ __('messages.update') }}</button>
                    <a href="{{ route('cars.index') }}" class="btn btn-secondary">{{ __('messages.back') }}</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
