<?php $__env->startSection('title','Utilisateurs'); ?>
<?php $__env->startSection('content'); ?>
<div class="card p-4">
    <form method="GET" class="d-flex gap-3 mb-4">
        <input type="text" name="search" class="form-control" placeholder="Rechercher..." value="<?php echo e(request('search')); ?>" style="max-width:300px">
        <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Chercher</button>
        <a href="<?php echo e(route('admin.utilisateurs')); ?>" class="btn btn-outline-secondary">Réinitialiser</a>
    </form>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>#</th><th>Utilisateur</th><th>Email</th><th>Téléphone</th><th>Rôle</th><th>Statut</th><th>Inscrit</th><th>Actions</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="text-muted" style="font-size:.85rem"><?php echo e($user->id); ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#e8f5e9;color:#2E7D5E;font-weight:700;font-size:.85rem;flex-shrink:0"><?php echo e(substr($user->prenom,0,1)); ?></div>
                            <div><strong style="font-size:.9rem"><?php echo e($user->full_name); ?></strong></div>
                        </div>
                    </td>
                    <td style="font-size:.85rem"><?php echo e($user->email); ?></td>
                    <td style="font-size:.85rem"><?php echo e($user->telephone ?? '-'); ?></td>
                    <td><span class="badge <?php echo e($user->role==='admin'?'bg-dark':'bg-primary'); ?>"><?php echo e(ucfirst($user->role)); ?></span></td>
                    <td><span class="badge <?php echo e($user->is_active?'bg-success':'bg-danger'); ?>"><?php echo e($user->is_active?'Actif':'Inactif'); ?></span></td>
                    <td style="font-size:.8rem;color:#888"><?php echo e($user->created_at->format('d/m/Y')); ?></td>
                    <td>
                        <div class="d-flex gap-1">
                            <form method="POST" action="<?php echo e(route('admin.utilisateurs.toggle',$user)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                <button class="btn btn-sm <?php echo e($user->is_active?'btn-warning':'btn-success'); ?>" title="<?php echo e($user->is_active?'Désactiver':'Activer'); ?>"><i class="bi bi-<?php echo e($user->is_active?'pause-fill':'play-fill'); ?>"></i></button>
                            </form>
                            <form method="POST" action="<?php echo e(route('admin.utilisateurs.supprimer',$user)); ?>" onsubmit="return confirm('Supprimer ?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash-fill"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">Aucun utilisateur trouvé</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-3"><?php echo e($users->withQueryString()->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\donconnect_v2\donconnect\resources\views/admin/utilisateurs.blade.php ENDPATH**/ ?>