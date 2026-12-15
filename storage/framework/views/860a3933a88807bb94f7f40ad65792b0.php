<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Daftar Buku</h2>
            <p class="text-muted mb-0">Kelola data koleksi buku perpustakaan.</p>
        </div>
        <a href="<?php echo e(route('buku.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Buku
        </a>
    </div>

    
    <div class="card shadow-sm mb-3">
        <div class="card-body py-3">
            <form action="<?php echo e(url()->current()); ?>" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0"
                            placeholder="Cari judul, penulis..." value="<?php echo e(request('search')); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="penerbit" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Penerbit</option>
                        <?php $__currentLoopData = $listPenerbit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($p); ?>" <?php echo e(request('penerbit') === $p ? 'selected' : ''); ?>><?php echo e($p); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="tersedia" <?php echo e(request('status') === 'tersedia' ? 'selected' : ''); ?>>Stok Tersedia
                        </option>
                        <option value="habis" <?php echo e(request('status') === 'habis' ? 'selected' : ''); ?>>Stok Habis</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="sort" class="form-select" onchange="this.form.submit()">
                        <option value="">Urutkan: Terbaru</option>
                        <option value="judul_asc" <?php echo e(request('sort') === 'judul_asc' ? 'selected' : ''); ?>>Judul (A - Z)
                        </option>
                        <option value="judul_desc" <?php echo e(request('sort') === 'judul_desc' ? 'selected' : ''); ?>>Judul (Z - A)
                        </option>
                        <option value="tahun_desc" <?php echo e(request('sort') === 'tahun_desc' ? 'selected' : ''); ?>>Tahun (Terbaru)
                        </option>
                        <option value="tahun_asc" <?php echo e(request('sort') === 'tahun_asc' ? 'selected' : ''); ?>>Tahun (Terlama)
                        </option>
                        <option value="stok_desc" <?php echo e(request('sort') === 'stok_desc' ? 'selected' : ''); ?>>Stok Terbanyak
                        </option>
                    </select>
                </div>
                <div class="col-md-1 d-flex">
                    <?php if(request('search') || request('penerbit') || request('status') || request('sort')): ?>
                        <a href="<?php echo e(url()->current()); ?>" class="btn btn-outline-danger w-100" title="Reset Semua Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    <?php else: ?>
                        <button type="submit" class="btn btn-primary w-100" title="Terapkan">
                            <i class="bi bi-funnel"></i>
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3" style="width: 50px;">No</th>
                            <th style="width: 80px;">Sampul</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th class="text-center">Tahun</th>
                            <th class="text-center">Stok</th>
                            <th class="text-end pe-3" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $buku; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="ps-3 text-muted"><?php echo e($buku->firstItem() + $index); ?></td>

                                <td>
                                    <?php if($item->cover): ?>
                                        <img src="<?php echo e(asset('storage/' . $item->cover)); ?>" alt="Sampul" class="rounded shadow-sm"
                                            style="width: 48px; height: 65px; object-fit: cover;">
                                    <?php else: ?>
                                        <span class="badge bg-secondary">No Cover</span>
                                    <?php endif; ?>
                                </td>

                                <td class="fw-semibold text-dark"><?php echo e($item->judul); ?></td>
                                <td><?php echo e($item->penulis); ?></td>
                                <td><?php echo e($item->penerbit); ?></td>
                                <td class="text-center"><?php echo e($item->tahun_terbit); ?></td>
                                <td class="text-center">
                                    <?php if($item->stok > 0): ?>
                                        <span class="badge bg-secondary px-2 py-1"><?php echo e($item->stok); ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-dark px-2 py-1">Habis (0)</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-3">
                                    <a href="<?php echo e(route('buku.show', $item->id)); ?>" class="btn btn-sm btn-outline-secondary me-1"
                                        title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?php echo e(route('buku.edit', $item->id)); ?>" class="btn btn-sm btn-outline-secondary me-1"
                                        title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?php echo e(route('buku.destroy', $item->id)); ?>" method="POST" class="d-inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini beserta berkas gambarnya?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <?php if(request('search')): ?>
                                        Buku dengan kata kunci <strong>"<?php echo e(request('search')); ?>"</strong> tidak ditemukan.
                                    <?php else: ?>
                                        Belum ada data buku tersedia.
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php if($buku->hasPages()): ?>
            <div class="card-footer bg-white py-3 d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Menampilkan <?php echo e($buku->firstItem() ?? 0); ?> - <?php echo e($buku->lastItem() ?? 0); ?> dari <?php echo e($buku->total()); ?> buku
                </small>
                <div>
                    <?php echo e($buku->links('pagination::bootstrap-5')); ?>

                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Documents\DOCUMENT TELKOM\list matkul\SEM 3\pengembangan app web\W10_PAW_NADRAH ATHA FANNANI\MODUL4_PRAKTIKUM-PAW\resources\views/buku/index.blade.php ENDPATH**/ ?>