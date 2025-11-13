<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #FFF1CB;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }
        h2 {
            color: #FF8F8F;
            font-weight: 700;
        }
        .btn-success {
            background-color: #E45A92;
            border: none;
        }
        .btn-success:hover {
            background-color: #FFFCB8;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card p-4">
                <h2 class="text-center mb-4">Tambah Mahasiswa</h2>

                {{-- Alert error --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Terjadi kesalahan!</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('mahasiswa.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama mahasiswa" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">NIM</label>
                        <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Semester</label>
                        <input type="number" name="semester" class="form-control" placeholder="Masukkan semester" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Foto (Opsional)</label>
                        <input type="file" name="foto" class="form-control">
                        <small class="text-muted">Format yang diterima: JPG, JPEG, PNG (maks. 2MB)</small>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary px-4">← Kembali</a>
                        <button type="submit" class="btn btn-success px-4">💾 Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
