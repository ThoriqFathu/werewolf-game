<!DOCTYPE html>
<html>

<head>
    <title>Menunggu Game</title>
    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow text-center">
            <div class="card-body">
                <h4>Menunggu Game Dimulai</h4>
                <p>Room <strong>{{ $room->code }}</strong></p>
                <p class="text-muted">Silakan tunggu host memulai game</p>
                <button class="btn btn-secondary mt-3" onclick="location.reload()">
                    Refresh
                </button>
            </div>
        </div>
    </div>

</body>

</html>
