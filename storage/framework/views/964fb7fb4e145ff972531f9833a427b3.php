<?php $__env->startSection('title','Gestion des Dons'); ?>
<?php $__env->startSection('content'); ?>
<div class="card p-4">
    <form method="GET" class="d-flex gap-3 mb-4 flex-wrap">
        <input type="text" name="search" class="form-control" placeholder="Rechercher..." value="<?php echo e(request('search')); ?>" style="max-width:250px">
        <select name="statut" class="form-select" style="max-width:180px">
            <option value="">Tous statuts</option>
            <option value="en_attente" <?php echo e(request('statut')=='en_attente'?'selected':''); ?>>En attente</option>
            <option value="valide" <?php echo e(request('statut')=='valide'?'selected':''); ?>>Validé</option>
            <option value="rejete" <?php echo e(request('statut')=='rejete'?'selected':''); ?>>Rejeté</option>
            <option value="reserve" <?php echo e(request('statut')=='reserve'?'selected':''); ?>>Réservé</option>
        </select>
        <button type="submit" class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Filtrer</button>
        <a href="<?php echo e(route('admin.dons')); ?>" class="btn btn-outline-secondary">Tout</a>
    </form>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Don</th><th>Donateur</th><th>Catégorie</th><th>Ville</th><th>Statut</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $dons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $don): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <?php if($don->image): ?><img src="<?php echo e(asset('storage/'.$don->image)); ?>" style="width:45px;height:45px;object-fit:cover;border-radius:8px">
                            <?php else: ?><div style="width:45px;height:45px;background:#e8f5e9;border-radius:8px;display:flex;align-items:center;justify-content:center"><i class="bi bi-gift" style="color:#4CAF82"></i></div><?php endif; ?>
                            <div><strong style="font-size:.85rem"><?php echo e(Str::limit($don->titre,35)); ?></strong><div style="font-size:.75rem;color:#888"><?php echo e(Str::limit($don->description,50)); ?></div></div>
                        </div>
                    </td>
                    <td style="font-size:.85rem"><?php echo e($don->user->full_name); ?></td>
                    <td><span style="font-size:.8rem;background:#e8f5e9;color:#2E7D5E;padding:3px 8px;border-radius:20px"><?php echo e($don->categorie); ?></span></td>
                    <td style="font-size:.85rem"><?php echo e($don->ville ?? '-'); ?></td>
                    <td><?php echo $don->statut_badge; ?></td>
                    <td style="font-size:.8rem;color:#888"><?php echo e($don->created_at->format('d/m/Y')); ?></td>
                    <td>
                        <div class="d-flex gap-1 flex-wrap">
                            <a href="<?php echo e(route('dons.show',$don)); ?>" class="btn btn-sm btn-outline-primary" target="_blank"><i class="bi bi-eye-fill"></i></a>
                            <?php if($don->statut === 'en_attente'): ?>
                                <form method="POST" action="<?php echo e(route('admin.dons.valider',$don)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn btn-sm btn-success" title="Valider"><i class="bi bi-check-lg"></i></button></form>
                                <form method="POST" action="<?php echo e(route('admin.dons.rejeter',$don)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn btn-sm btn-warning" title="Rejeter"><i class="bi bi-x-lg"></i></button></form>
                            <?php endif; ?>
                            <form method="POST" action="<?php echo e(route('admin.dons.supprimer',$don)); ?>" onsubmit="return confirm('Supprimer ?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-danger"><i class="bi bi-trash-fill"></i></button></form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Aucun don trouvé</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-3"><?php echo e($dons->withQueryString()->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\donconnect_v2\donconnect\resources\views/admin/dons.blade.php ENDPATH**/ ?>