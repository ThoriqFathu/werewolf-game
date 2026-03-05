<!DOCTYPE html>
<html>

<head>
    <title>Room {{ $room->code }}</title>
    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
</head>

<body class="bg-light">
    @if (session('success'))
        <div class="alert alert-success mt-2">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger mt-2">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-body">
                <h5>Kode Room</h5>
                <h2 class="text-primary">{{ $room->code }}</h2>

                <p>Status: <strong>{{ $room->status }}</strong></p>
                <p>Pemain: {{ $room->players()->count() }} / {{ $room->max_players }}</p>

                <a href="/room/{{ $room->id }}/roles" class="btn btn-warning w-100 mb-2">
                    Setting Role
                </a>

                @if ($room->status === 'OPEN')
                    <form method="POST" action="/room/{{ $room->id }}/start">
                        @csrf
                        <button class="btn btn-danger w-100 mb-2"
                            onclick="return confirm('Mulai game dan bagikan role?')">
                            Mulai Game
                        </button>
                    </form>
                @endif
                @if ($room->status === 'STARTED')
                    <form action="/room/{{ $room->id }}/reset" method="POST"
                        onsubmit="return confirm('Reset game? Semua role akan dihapus!')">
                        @csrf
                        <button class="btn btn-danger w-100 mt-3">
                            🔄 Reset Game
                        </button>
                    </form>
                @endif


                <a href="/join" class="btn btn-success w-100 mb-2">Bagikan Link Join</a>

                <hr>

                <h6 class="mb-3">Daftar Pemain</h6>

                <ul class="list-group">
                    @foreach ($room->players as $player)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">

                                {{-- KIRI: Nama + Status --}}
                                <div>
                                    <strong>{{ $player->name }}</strong>

                                    @if (!$player->is_alive)
                                        <span class="badge bg-dark ms-2">💀 Mati</span>
                                    @else
                                        <span class="badge bg-success ms-2">Hidup</span>
                                    @endif
                                </div>

                                {{-- TENGAH: Role --}}
                                <div>
                                    @if ($room->status === 'STARTED' && $player->role)
                                        <span class="badge bg-primary">
                                            {{ $player->role->role->name }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Belum ada role
                                        </span>
                                    @endif
                                </div>

                                {{-- KANAN: Aksi --}}
                                <div>
                                    @if ($player->is_alive)
                                        <form method="POST" action="/player/{{ $player->id }}/kill"
                                            onsubmit="return confirm('Bunuh {{ $player->name }}?')" class="d-inline">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-danger">
                                                ☠️ Bunuh
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="/player/{{ $player->id }}/revive"
                                            onsubmit="return confirm('Hidupkan kembali {{ $player->name }}?')"
                                            class="d-inline">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-secondary">
                                                🔄 Hidupkan
                                            </button>
                                        </form>
                                    @endif
                                </div>

                            </div>
                        </li>
                    @endforeach
                </ul>

            </div>
        </div>
    </div>

</body>

</html>
