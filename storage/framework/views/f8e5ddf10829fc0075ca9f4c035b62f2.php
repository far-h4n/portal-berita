<?php $__env->startSection('title', 'Dashboard Redaksi'); ?>

<?php $__env->startSection('content'); ?>
<h3 class="fw-bold mb-4">Dashboard Redaksi</h3>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body">
                <div class="small">Total Artikel</div>
                <h2 class="fw-bold mb-0"><?php echo e($stats['articles']); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body">
                <div class="small">Kategori</div>
                <h2 class="fw-bold mb-0"><?php echo e($stats['categories']); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-warning text-dark">
            <div class="card-body">
                <div class="small">Penulis</div>
                <h2 class="fw-bold mb-0"><?php echo e($stats['authors']); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-info text-white">
            <div class="card-body">
                <div class="small">Komentar Masuk</div>
                <h2 class="fw-bold mb-0"><?php echo e($stats['comments']); ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">Artikel Terbaru</span>
        <a href="<?php echo e(route('admin.articles.create')); ?>" class="btn btn-primary btn-sm">+ Tulis Artikel</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $latestArticles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($item->title); ?></td>
                    <td><?php echo e($item->category->name); ?></td>
                    <td><?php echo e($item->author->name); ?></td>
                    <td>
                        <span class="badge <?php echo e($item->status === 'published' ? 'bg-success' : 'bg-secondary'); ?>">
                            <?php echo e(ucfirst($item->status)); ?>

                        </span>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\portal-berita\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>