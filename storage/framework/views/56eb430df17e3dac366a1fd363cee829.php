<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Barang: <?php echo e($barang->nama_barang); ?> - Aplikasi Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="<?php echo e(route('barang.index')); ?>">Aplikasi Stok Toko</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('barang.index')); ?>">Daftar Barang</a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo e(route('show.login')); ?>" class="nav-link">Login</a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo e(route('show.register')); ?>" class="nav-link">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4 main-content-container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h1 class="mb-0">Detail Barang</h1>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo e($barang->nama_barang); ?></h5>
                        <h6 class="card-subtitle mb-2 text-muted">Kode: <?php echo e($barang->kode); ?></h6>
                        
                        <?php if($barang->foto): ?>
                            <div class="my-3 text-center">
                                <img src="<?php echo e(asset('storage/' . $barang->foto)); ?>" alt="<?php echo e($barang->nama_barang); ?>" width="75" class="img-thumbnail">
                            </div>
                        <?php endif; ?>

                        <p class="card-text"><strong>Deskripsi:</strong><br>
                            <?php echo nl2br(e($barang->deskripsi)) ?: '-'; ?>

                        </p>
                        
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><strong>Harga Satuan:</strong> Rp <?php echo e(number_format($barang->harga_satuan, 0, ',', '.')); ?></li>
                            <li class="list-group-item"><strong>Quantitas Stok:</strong> <?php echo e($barang->quantitas); ?></li>
                            <li class="list-group-item"><strong>Ditambahkan Pada:</strong> <?php echo e($barang->created_at ? $barang->created_at->format('d M Y, H:i:s') : '-'); ?></li>
                            <li class="list-group-item"><strong>Terakhir Diperbarui:</strong> <?php echo e($barang->updated_at ? $barang->updated_at->format('d M Y, H:i:s') : '-'); ?></li>
                        </ul>
                    </div>
                    <div class="card-footer text-muted">
                        <a href="<?php echo e(route('barang.index')); ?>" class="btn btn-secondary btn-sm">Kembali ke Daftar</a>
                        <a href="<?php echo e(route('barang.edit', $barang->id)); ?>" class="btn btn-warning btn-sm">Edit Barang Ini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\laragon\www\tugass\inventaris\resources\views/barang/show.blade.php ENDPATH**/ ?>