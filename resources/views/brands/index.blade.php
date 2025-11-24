<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Brand</title>

    <!-- Bootstrap -->
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" 
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Daftar Brand</h2>
        <a href="/brands/create" class="btn btn-primary">+ Tambah Brand</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama Brand</th>
                        <th>Jenis Brand</th>
                        <th style="width: 160px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($brands as $b)
                        <tr>
                            <td>{{ $b->id }}</td>
                            <td>{{ $b->nama_brand }}</td>
                            <td>{{ ucfirst($b->jenis_brand) }}</td>
                            <td>

                                <a 
                                    href="/brands/{{ $b->id }}/edit" 
                                    class="btn btn-sm btn-warning me-1"
                                >
                                    Edit
                                </a>

                                <form 
                                    action="/brands/{{ $b->id }}" 
                                    method="POST" 
                                    style="display:inline-block;"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button 
                                        type="submit" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')"
                                    >
                                        Hapus
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

</div>

<script 
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>
