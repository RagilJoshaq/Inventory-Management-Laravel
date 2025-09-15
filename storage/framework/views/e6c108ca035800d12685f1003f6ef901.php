<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang - Aplikasi Stok Toko</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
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
                        <a class="nav-link active" aria-current="page" href="<?php echo e(route('barang.index')); ?>">Daftar Barang</a>
                    <?php if(auth()->guard()->check()): ?>
    <li class="nav-item">
        <form action="<?php echo e(route('logout')); ?>" method="POST" style="display:inline;">
            <?php echo csrf_field(); ?>
            <button class="nav-link btn btn-link" type="submit" style="">Logout</button>
        </form>
    </li>
<?php else: ?>
    <li class="nav-item">
        <a href="<?php echo e(route('show.login')); ?>" class="nav-link">Login</a>
    </li>
    <li class="nav-item">
        <a href="<?php echo e(route('show.register')); ?>" class="nav-link">Register</a>
    </li>
<?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss='alert' aria-label='Close'></button>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Daftar Barang</h1>
            <a href="<?php echo e(route('barang.create')); ?>" class="btn btn-success">Tambah Barang Baru</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Harga Satuan</th>
                        <th>Quantitas</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $barangs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $barang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e(($barangs->currentPage() - 1) * $barangs->perPage() + $loop->iteration); ?></td>
                            <td><?php echo e($barang->kode); ?></td>
                            <td><?php echo e($barang->nama_barang); ?></td>
                            <td>Rp <?php echo e(number_format($barang->harga_satuan, 0, ',', '.')); ?></td>
                            <td><?php echo e($barang->quantitas); ?></td>
                            <td>
                                <?php if($barang->foto): ?>
                                    <img src="<?php echo e(asset('storage/' . $barang->foto)); ?>" 
                                    alt="<?php echo e($barang->nama_barang); ?>" 
                                    width="75" class="img-thumbnail">
                                 <?php else: ?>
                                    Tidak ada foto
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo e(route('barang.show', $barang->id)); ?>" class="btn btn-info btn-sm me-1 mb-1">Lihat</a>
                                <a href="<?php echo e(route('barang.edit', $barang->id)); ?>" class="btn btn-warning btn-sm me-1 mb-1">Edit</a>
                                <form action="<?php echo e(route('barang.destroy', $barang->id)); ?>" method="POST" style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini: <?php echo e(addslashes(htmlspecialchars($barang->nama_barang))); ?>?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data barang.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-center">
            <?php echo e($barangs->links()); ?>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html><?php /**PATH C:\laragon\www\tugass\inventaris\resources\views/barang/index.blade.php ENDPATH**/ ?>