<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.owners_list') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ __('messages.owners_list') }}</h1>

        <div class="d-flex gap-2">
            <a href="{{ route('lang.switch', 'lt') }}" class="btn btn-outline-dark btn-sm">LT</a>
            <a href="{{ route('lang.switch', 'en') }}" class="btn btn-outline-dark btn-sm">EN</a>
            <a href="{{ route('cars.index') }}" class="btn btn-secondary">{{ __('messages.cars') }}</a>

            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('owners.create') }}" class="btn btn-primary">{{ __('messages.add_owner') }}</a>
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
                        <th>{{ __('messages.id') }}</th>
                        <th>{{ __('messages.name') }}</th>
                        <th>{{ __('messages.surname') }}</th>
                        <th>{{ __('messages.phone') }}</th>
                        <th>{{ __('messages.email') }}</th>
                        <th>{{ __('messages.address') }}</th>
                        <th width="180">{{ __('messages.actions') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($owners as $owner)
                        <tr>
                            <td>{{ $owner->id }}</td>
                            <td>{{ $owner->name }}</td>
                            <td>{{ $owner->surname }}</td>
                            <td>{{ $owner->phone }}</td>
                            <td>{{ $owner->email }}</td>
                            <td>{{ $owner->address }}</td>
                            <td>
                                @auth
                                    @if(auth()->user()->role === 'admin')
                                        <a href="{{ route('owners.edit', $owner) }}" class="btn btn-warning btn-sm">{{ __('messages.edit') }}</a>

                                        <form action="{{ route('owners.destroy', $owner) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('{{ __('messages.are_you_sure') }}')">
                                                {{ __('messages.delete') }}
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">{{ __('messages.no_owners_found') }}</td>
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
