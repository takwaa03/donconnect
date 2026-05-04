<?php $__env->startSection('title','Réservations'); ?>
<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="<?php echo e(route('etudiant.mes-dons')); ?>" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-arrow-left"></i></a>
        <div><h3 class="fw-700 mb-0" style="color:#1A1A2E">Réservations pour :</h3><p class="text-muted mb-0"><?php echo e($don->titre); ?></p></div>
    </div>
    <?php $__empty_1 = true; $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card mb-3 p-4">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#e8f5e9;color:#2E7D5E;font-weight:700"><?php echo e(substr($res->user->prenom,0,1)); ?></div>
                    <strong><?php echo e($res->user->full_name); ?></strong>
                </div>
                <small class="text-muted"><i class="bi bi-envelope me-1"></i><?php echo e($res->user->email); ?></small>
                <?php if($res->user->telephone): ?><small class="text-muted ms-3"><i class="bi bi-telephone me-1"></i><?php echo e($res->user->telephone); ?></small><?php endif; ?>
                <?php if($res->message): ?><p class="mt-2 mb-0" style="font-size:.9rem;background:#f8f9fa;padding:8px 12px;border-radius:8px"><i class="bi bi-chat-quote me-1" style="color:#4CAF82"></i><?php echo e($res->message); ?></p><?php endif; ?>
                <small class="text-muted d-block mt-1"><i class="bi bi-calendar me-1"></i><?php echo e($res->created_at->format('d/m/Y H:i')); ?></small>
            </div>
            <div class="d-flex flex-column align-items-end gap-2">
                <?php echo $res->statut_badge; ?>

                <?php if($res->statut === 'en_attente'): ?>
                <div class="d-flex gap-2">
                    <form method="POST" action="<?php echo e(route('etudiant.reservations.accepter',$res)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn btn-sm btn-success"><i class="bi bi-check-lg me-1"></i>Accepter</button></form>
                    <form method="POST" action="<?php echo e(route('etudiant.reservations.refuser',$res)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg me-1"></i>Refuser</button></form>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="text-center py-5"><i class="bi bi-bookmark" style="font-size:4rem;color:#ccc"></i><h5 class="mt-3 text-muted">Aucune réservation pour ce don</h5></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\donconnect_v2\donconnect\resources\views/etudiant/reservations.blade.php ENDPATH**/ ?>