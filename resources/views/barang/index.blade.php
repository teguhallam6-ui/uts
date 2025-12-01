<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Barang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">📋 Daftar Barang</h2>

        <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#barangModal" id="btnAddBarang">
            ➕ Tambah Barang
        </button>

        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID Barang</th>
                    <th>Nomor Barang</th>
                    <th>Nama Barang</th>
                    <th width="200px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($barangs as $barang)
                <tr>
                    <td>{{ $barang->id }}</td>
                    <td>{{ $barang->nomor_barang }}</td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>
                        <button type="button" 
                            class="btn btn-warning btn-sm me-2 btnEditBarang" 
                            data-bs-toggle="modal" 
                            data-bs-target="#barangModal" 
                            data-id="{{ $barang->id }}"
                            data-nomor="{{ $barang->nomor_barang }}"
                            data-nama="{{ $barang->nama_barang }}">
                            Edit
                        </button>
                        
                        <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus barang {{ $barang->nama_barang }}?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="modal fade" id="barangModal" tabindex="-1" aria-labelledby="barangModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="barangForm" method="POST" action="{{ route('barang.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="barangModalLabel">Tambah Barang Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="methodPut"></div> 
                        
                        <div class="mb-3">
                            <label for="nomor_barang" class="form-label">Nomor Barang</label>
                            <input type="text" name="nomor_barang" class="form-control" id="nomor_barang" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama_barang" class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control" id="nama_barang" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-success text-white">
                <strong class="me-auto">Pemberitahuan</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body" id="toast-message">
                </div>
        </div>
    </div>
    
    <script type="module">
        const toastEl = document.getElementById('liveToast');
        const toastBootstrap = bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 2000 });
    
        @if ($message = Session::get('success'))
            document.getElementById('toast-message').innerText = "{{ $message }}";
            toastBootstrap.show();
        @endif
        
        const barangForm = document.getElementById('barangForm');
        const modalTitle = document.getElementById('barangModalLabel');
        const methodPut = document.getElementById('methodPut');
        const storeRoute = "{{ route('barang.store') }}";
    
        document.getElementById('barangModal').addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget; 

            barangForm.reset();
            barangForm.action = storeRoute;
            modalTitle.innerText = 'Tambah Barang Baru';
            methodPut.innerHTML = ''; 
            
            if (button && button.classList.contains('btnEditBarang')) {

                const barangId = button.getAttribute('data-id');
                const nomorBarang = button.getAttribute('data-nomor');
                const namaBarang = button.getAttribute('data-nama');

                modalTitle.innerText = 'Edit Barang: ' + namaBarang;
                barangForm.action = "{{ url('barang') }}/" + barangId;
                
                methodPut.innerHTML = `<input type="hidden" name="_method" value="PUT">`;

                document.getElementById('nomor_barang').value = nomorBarang;
                document.getElementById('nama_barang').value = namaBarang;
            }
        });
    </script>
</body>
</html>