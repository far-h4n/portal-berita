<?php $__env->startSection('title', 'WartaNusantara - Portal Berita Terkini'); ?>

<?php $__env->startSection('content'); ?>
<div class="row mb-4 align-items-center">
    <div class="col-md-7">
        <h2 class="fw-bold mb-1">Berita Terkini</h2>
        <p class="text-muted mb-0">Informasi akurat dan terpercaya seputar teknologi, nasional, ekonomi, dan olahraga.</p>
    </div>
    <div class="col-md-5 mt-3 mt-md-0">
        <form action="<?php echo e(route('home')); ?>" method="GET" class="d-flex gap-2">
            <?php if(request('category')): ?>
                <input type="hidden" name="category" value="<?php echo e(request('category')); ?>">
            <?php endif; ?>
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" class="form-control" placeholder="Cari judul berita...">
            <button type="submit" class="btn btn-dark">Cari</button>
        </form>
    </div>
</div>

<div class="mb-4 d-flex flex-wrap gap-2">
    <a href="<?php echo e(route('home')); ?>" class="btn btn-sm <?php echo e(!request('category') ? 'btn-dark' : 'btn-outline-dark'); ?>">Semua</a>
    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('home', ['category' => $category->slug])); ?>" class="btn btn-sm <?php echo e(request('category') === $category->slug ? 'btn-dark' : 'btn-outline-dark'); ?>">
            <?php echo e($category->name); ?> (<?php echo e($category->articles_count); ?>)
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="row g-4">
    <?php $__empty_1 = true; $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 card-article">
                <?php if($article->thumbnail): ?>
                    <img src="<?php echo e(asset('storage/' . $article->thumbnail)); ?>" class="card-img-top" alt="<?php echo e($article->title); ?>">
                <?php else: ?>
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="bi bi-image fs-1"></i>
                    </div>
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge bg-warning text-dark"><?php echo e($article->category->name); ?></span>
                        <small class="text-muted ms-2"><?php echo e($article->published_at?->format('d M Y')); ?></small>
                    </div>
                    <h5 class="card-title fw-bold">
                        <a href="<?php echo e(route('articles.show', $article->slug)); ?>" class="text-decoration-none text-dark">
                            <?php echo e($article->title); ?>

                        </a>
                    </h5>
                    <p class="card-text text-muted small flex-grow-1"><?php echo e($article->excerpt); ?></p>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
                        <span class="text-muted"><i class="bi bi-person"></i> <?php echo e($article->author->name); ?></span>
                        <a href="<?php echo e(route('articles.show', $article->slug)); ?>" class="fw-semibold text-decoration-none">Baca &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12">
            <div class="alert alert-info">Belum ada artikel berita yang dipublikasikan.</div>
        </div>
    <?php endif; ?>
</div>

<div class="mt-4">
    <?php echo e($articles->links('pagination::bootstrap-5')); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\portal-berita\resources\views/public/index.blade.php ENDPATH**/ ?>