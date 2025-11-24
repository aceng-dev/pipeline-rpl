<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Brand</title>

    <!-- Bootstrap CSS -->
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" 
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-sm">
        <div class="card-header bg-warning text-white">
            <h4 class="mb-0">Edit Brand</h4>
        </div>

        <div class="card-body">
            <form action="/brands/{{ $brand->id }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Brand</label>
                    <input 
                        type="text" 
                        name="nama_brand" 
                        value="{{ $brand->nama_brand }}" 
                        class="form-control" 
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Brand</label>
                    <select name="jenis_brand" class="form-select" required>
                        <option value="laptop" {{ $brand->jenis_brand == 'laptop' ? 'selected' : '' }}>Laptop</option>
                        <option value="hp" {{ $brand->jenis_brand == 'hp' ? 'selected' : '' }}>HP</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="/brands" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>

</div>

<script 
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>
