<!DOCTYPE html>
<html>

<head>
    <title>Buat Room</title>
    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-body">
                <h4 class="mb-3">Buat Room Werewolf</h4>

                <form method="POST" action="/room">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Jumlah Pemain</label>
                        <input type="number" name="max_players" class="form-control" min="3" max="20"
                            required>
                    </div>

                    <button class="btn btn-primary w-100">Buat Room</button>
                </form>
            </div>
        </div>
    </div>

</body>

</html>
