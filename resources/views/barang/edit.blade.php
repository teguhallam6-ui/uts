<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Barang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">✏️ Edit Barang: {{ $barang->nama_barang }}</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('barang.update', $barang->id) }}" method="POST">
            @csrf
            @method('PUT') <div class="mb-3">
                <label for="nomor_barang" class="form-label">Nomor Barang</label>
                <input type="text" name="nomor_barang" value="{{ $barang->nomor_barang }}" class="form-control" id="nomor_barang" required>
            </div>
            <div class="mb-3">
                <label for="nama_barang" class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}" class="form-control" id="nama_barang" required>
            </div>
            <button type="submit" class="btn btn-success">Perbarui</button>
            <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>