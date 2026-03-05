<!DOCTYPE html>
<html>

<head>
    <title>Kartu Saya</title>
    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
</head>

<body class="bg-dark text-white">

    <div class="container mt-5">
        <div class="card text-center shadow-lg">
            <div class="card-body">
                <h5 class="text-muted">Nama Pemain</h5>
                <h3 class="mb-4">{{ $player->name }}</h3>

                <h5 class="text-muted">Peran Anda</h5>
                <h1 class="display-4 text-danger">
                    {{ strtoupper($role->name) }}
                </h1>

                <p class="mt-3 text-muted">
                    {{ $role->description }}
                </p>
            </div>
        </div>
    </div>

</body>

</html>
