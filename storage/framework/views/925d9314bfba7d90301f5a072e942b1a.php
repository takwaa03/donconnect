<?php $__env->startSection('title','Réclamations'); ?>
<?php $__env->startSection('content'); ?>
<div class="card p-4">
    <form method="GET" class="d-flex gap-3 mb-4">
        <select name="statut" class="form-select" style="max-width:180px">
            <option value="">Tous statuts</option>
            <option value="en_attente" <?php echo e(request('statut')=='en_attente'?'selected':''); ?>>En attente</option>
            <option value="traite" <?php echo e(request('statut')=='traite'?'selected':''); ?>>Traité</option>
            <option value="ferme" <?php echo e(request('statut')=='ferme'?'selected':''); ?>>Fermé</option>
        </select>
        <button type="submit" class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Filtrer</button>
    </form>
    <?php $__empty_1 = true; $__currentLoopData = $reclamations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card mb-3 p-3" style="border-radius:12px;border:1px solid #eee">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
                <h6 class="fw-600 mb-1"><?php echo e($rec->sujet); ?></h6>
                <small class="text-muted"><i class="bi bi-person me-1"></i><?php echo e($rec->user->full_name); ?> &nbsp;•&nbsp; <i class="bi bi-calendar me-1"></i><?php echo e($rec->created_at->format('d/m/Y H:i')); ?></small>
            </div>
            <?php echo $rec->statut_badge; ?>

        </div>
        <p class="text-muted mb-3" style="font-size:.9rem"><?php echo e($rec->message); ?></p>
        <?php if($rec->reponse_admin): ?>
            <div class="alert alert-success py-2 mb-3"><strong><i class="bi bi-reply me-2"></i>Réponse admin :</strong><br><?php echo e($rec->reponse_admin); ?></div>
        <?php endif; ?>
        <?php if($rec->statut === 'en_attente'): ?>
        <form method="POST" action="<?php echo e(route('admin.reclamations.repondre',$rec)); ?>"><?php echo csrf_field(); ?>
            <div class="d-flex gap-2">
                <textarea name="reponse_admin" class="form-control" rows="2" placeholder="Votre réponse..." required></textarea>
                <button type="submit" class="btn btn-primary px-3"><i class="bi bi-send-fill"></i></button>
            </div>
        </form>
        <?php endif; ?>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="text-center text-muted py-4"><i class="bi bi-chat-left-text" style="font-size:3rem;color:#ccc"></i><p class="mt-2">Aucune réclamation</p></div>
    <?php endif; ?>
    <div class="mt-3"><?php echo e($reclamations->withQueryString()->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\donconnect_v2\donconnect\resources\views/admin/reclamations.blade.php ENDPATH**/ ?>