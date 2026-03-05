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
                <h4 class="mb-3">Tambah</h4>
                <form method="POST" action="{{ isset($role) ? '/roles/' . $role->id : '/roles' }}">
                    @csrf
                    @if (isset($role))
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label>Nama Role</label>
                        <input type="text" name="name" class="form-control" value="{{ $role->name ?? '' }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control">{{ $role->description ?? '' }}</textarea>
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" name="is_active" class="form-check-input"
                            {{ isset($role) && $role->is_active ? 'checked' : '' }}>
                        <label class="form-check-label">Aktif</label>
                    </div>

                    <button class="btn btn-primary">Simpan</button>
                    <a href="/roles" class="btn btn-secondary">Batal</a>
                </form>

            </div>
        </div>
    </div>

</body>

</html>
