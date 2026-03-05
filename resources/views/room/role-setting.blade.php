<!DOCTYPE html>
<html>

<head>
    <title>Setting Role</title>
    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
</head>

<body class="bg-light">

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-body">
                <h4 class="mb-3">
                    Setting Role – Room {{ $room->code }}
                </h4>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST">
                    @csrf
                    @method('PUT')
                    @foreach ($roles as $role)
                        @if ($role->name != 'Villager')
                            <div class="mb-3">
                                <label class="form-label">
                                    {{ $role->name }}
                                </label>

                                <input type="number" class="form-control" min="0"
                                    name="roles[{{ $role->id }}]" value="{{ $settings[$role->id] ?? 0 }}">
                            </div>
                        @endif
                    @endforeach

                    <div class="alert alert-info">
                        Role default / sisa pemain bisa dihitung otomatis
                    </div>

                    <button class="btn btn-primary w-100">
                        Simpan Setting
                    </button>
                </form>

            </div>
        </div>
    </div>

</body>

</html>
