<!DOCTYPE html>
<html>

<head>
    <title>Join Werewolf</title>
    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-body">
                <h4 class="mb-3 text-center">Join Game Werewolf</h4>

                @if ($errors->any())
                    <div class="alert alert-danger text-center">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="/join">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Kode Room</label>
                        <input type="text" name="code" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Pemain</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <button class="btn btn-success w-100">
                        Join
                    </button>
                </form>
            </div>
        </div>
    </div>

</body>

</html>
