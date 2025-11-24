<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Brand</title>

    <!-- Bootstrap CSS -->
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" 
        rel="stylesheet"
    >
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Tambah Brand</h4>
        </div>

        <div class="card-body">
            <form action="/brands" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Brand</label>
                    <input 
                        type="text" 
                        name="nama_brand" 
                        class="form-control" 
                        placeholder="Masukkan nama brand" 
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Brand</label>
                    <select name="jenis_brand" class="form-select" required>
                        <option value="laptop">Laptop</option>
                        <option value="hp">HP</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan
                </button>
                <a href="/brands" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script 
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>
