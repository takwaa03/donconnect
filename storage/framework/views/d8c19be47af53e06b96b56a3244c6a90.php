<?php $__env->startSection('title','Gestion des Avis'); ?>
<?php $__env->startSection('content'); ?>


<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="stat-card green"><div class="d-flex justify-content-between align-items-start"><div><h3><?php echo e($stats['total']); ?></h3><p class="mb-0 opacity-75">Total avis</p></div><i class="bi bi-star-fill" style="font-size:2.5rem;opacity:.5"></i></div></div></div>
    <div class="col-md-3"><div class="stat-card orange"><div class="d-flex justify-content-between align-items-start"><div><h3><?php echo e($stats['moyenne']); ?><small style="font-size:1.2rem">/5</small></h3><p class="mb-0 opacity-75">Note moyenne</p></div><i class="bi bi-award-fill" style="font-size:2.5rem;opacity:.5"></i></div></div></div>
    <div class="col-md-3"><div class="stat-card blue"><div class="d-flex justify-content-between align-items-start"><div><h3><?php echo e($stats['visibles']); ?></h3><p class="mb-0 opacity-75">Visibles</p></div><i class="bi bi-eye-fill" style="font-size:2.5rem;opacity:.5"></i></div></div></div>
    <div class="col-md-3"><div class="stat-card red"><div class="d-flex justify-content-between align-items-start"><div><h3><?php echo e($stats['masques']); ?></h3><p class="mb-0 opacity-75">Masqués</p></div><i class="bi bi-eye-slash-fill" style="font-size:2.5rem;opacity:.5"></i></div></div></div>
</div>

<div class="card p-4">
    
    <form method="GET" class="d-flex gap-3 mb-4 flex-wrap">
        <select name="rating" class="form-select" style="max-width:160px">
            <option value="">Toutes les notes</option>
            <?php for($i=5;$i>=1;$i--): ?>
            <option value="<?php echo e($i); ?>" <?php echo e(request('rating')==$i?'selected':''); ?>><?php echo e($i); ?> étoile<?php echo e($i>1?'s':''); ?></option>
            <?php endfor; ?>
        </select>
        <select name="visibility" class="form-select" style="max-width:160px">
            <option value="">Tous</option>
            <option value="visible" <?php echo e(request('visibility')=='visible'?'selected':''); ?>>Visibles</option>
            <option value="masque" <?php echo e(request('visibility')=='masque'?'selected':''); ?>>Masqués</option>
        </select>
        <button type="submit" class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Filtrer</button>
        <a href="<?php echo e(route('admin.reviews')); ?>" class="btn btn-outline-secondary">Tout afficher</a>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Évaluateur</th>
                    <th>Don évalué</th>
                    <th>Donateur évalué</th>
                    <th>Note</th>
                    <th>Commentaire</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="<?php echo e(!$review->is_visible ? 'table-secondary' : ''); ?>">
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px;background:#e8f5e9;color:#2E7D5E;font-weight:700;font-size:.8rem"><?php echo e(substr($review->user->prenom,0,1)); ?></div>
                            <span style="font-size:.85rem"><?php echo e($review->user->full_name); ?></span>
                        </div>
                    </td>
                    <td>
                        <a href="<?php echo e(route('dons.show',$review->don)); ?>" target="_blank" style="font-size:.85rem;color:#2E7D5E;text-decoration:none">
                            <?php echo e(Str::limit($review->don->titre,30)); ?>

                        </a>
                    </td>
                    <td style="font-size:.85rem"><?php echo e($review->reviewedUser->full_name); ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-1">
                            <?php echo $review->stars_html; ?>

                            <strong class="ms-1"><?php echo e($review->rating); ?>/5</strong>
                        </div>
                    </td>
                    <td style="font-size:.85rem;max-width:200px">
                        <?php echo e($review->commentaire ? Str::limit($review->commentaire,60) : '—'); ?>

                    </td>
                    <td style="font-size:.8rem;color:#888"><?php echo e($review->created_at->format('d/m/Y')); ?></td>
                    <td>
                        <?php if($review->is_visible): ?>
                            <span class="badge bg-success">Visible</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Masqué</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <form method="POST" action="<?php echo e(route('admin.reviews.toggle',$review)); ?>">
                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                <button class="btn btn-sm <?php echo e($review->is_visible ? 'btn-warning' : 'btn-success'); ?>"
                                    title="<?php echo e($review->is_visible ? 'Masquer' : 'Afficher'); ?>">
                                    <i class="bi bi-<?php echo e($review->is_visible ? 'eye-slash' : 'eye'); ?>-fill"></i>
                                </button>
                            </form>
                            <form method="POST" action="<?php echo e(route('admin.reviews.supprimer',$review)); ?>" onsubmit="return confirm('Supprimer cet avis ?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash-fill"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">Aucun avis trouvé</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-3"><?php echo e($reviews->withQueryString()->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\donconnect_v2\donconnect\resources\views/admin/reviews.blade.php ENDPATH**/ ?>