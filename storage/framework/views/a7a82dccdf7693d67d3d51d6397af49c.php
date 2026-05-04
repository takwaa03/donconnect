<?php $__env->startSection('title','Historique des Réservations'); ?>
<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="<?php echo e(route('etudiant.dashboard')); ?>" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-arrow-left"></i></a>
        <h3 class="fw-700 mb-0" style="color:#1A1A2E">
            <i class="bi bi-clock-history me-2" style="color:#4CAF82"></i>Historique des réservations
        </h3>
    </div>

    <?php if($reservations->isEmpty()): ?>
        <div class="text-center py-5">
            <i class="bi bi-bookmark" style="font-size:5rem;color:#ccc"></i>
            <h5 class="mt-3 text-muted">Aucune réservation pour l'instant</h5>
            <a href="<?php echo e(route('home')); ?>" class="btn btn-primary mt-3">Parcourir les dons</a>
        </div>
    <?php else: ?>
    <div class="row g-4">
        <?php $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-12">
            <div class="card p-4">
                <div class="row align-items-center">
                    
                    <div class="col-auto">
                        <?php if($res->don->image): ?>
                            <img src="<?php echo e(asset('storage/'.$res->don->image)); ?>" style="width:80px;height:80px;object-fit:cover;border-radius:12px" alt="">
                        <?php else: ?>
                            <div style="width:80px;height:80px;background:#e8f5e9;border-radius:12px;display:flex;align-items:center;justify-content:center">
                                <i class="bi bi-gift" style="font-size:2rem;color:#4CAF82"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    
                    <div class="col">
                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">
                            <div>
                                <h6 class="fw-600 mb-1">
                                    <a href="<?php echo e(route('dons.show',$res->don)); ?>" style="color:#1A1A2E;text-decoration:none">
                                        <?php echo e($res->don->titre); ?>

                                    </a>
                                </h6>
                                <div class="d-flex gap-3 flex-wrap">
                                    <small class="text-muted"><i class="bi bi-tag me-1"></i><?php echo e($res->don->categorie); ?></small>
                                    <?php if($res->don->ville): ?><small class="text-muted"><i class="bi bi-geo-alt me-1"></i><?php echo e($res->don->ville); ?></small><?php endif; ?>
                                    <small class="text-muted"><i class="bi bi-person me-1"></i><?php echo e($res->don->auteur_nom); ?></small>
                                </div>

                                
                                <?php if(!$res->don->is_anonymous): ?>
                                    <?php $nbAvis = $res->don->user->reviewsRecus()->where('is_visible',true)->count(); ?>
                                    <?php if($nbAvis > 0): ?>
                                    <div class="mt-1">
                                        <?php echo $res->don->user->stars_html; ?>

                                        <small class="text-muted ms-1">(<?php echo e($res->don->user->moyenne_rating); ?>/5 — <?php echo e($nbAvis); ?> avis)</small>
                                    </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>

                            
                            <div class="text-end">
                                <?php echo $res->statut_badge; ?>

                                <div class="mt-1"><small class="text-muted"><i class="bi bi-calendar me-1"></i><?php echo e($res->created_at->format('d/m/Y')); ?></small></div>
                            </div>
                        </div>

                        
                        <?php if($res->message): ?>
                            <div class="mt-2 px-3 py-2" style="background:#f8f9fa;border-radius:8px;font-size:.85rem">
                                <i class="bi bi-chat-quote me-1 text-muted"></i><em><?php echo e($res->message); ?></em>
                            </div>
                        <?php endif; ?>

                        
                        <?php if($res->statut === 'accepte'): ?>
                            <?php
                                $aDejaReviewe = \App\Models\Review::where('don_id',$res->don->id)->where('user_id',Auth::id())->exists();
                            ?>
                            <div class="mt-3">
                                <?php if($aDejaReviewe): ?>
                                    <span class="badge bg-success"><i class="bi bi-star-fill me-1"></i>Avis déjà publié</span>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-outline-warning" data-bs-toggle="collapse" data-bs-target="#reviewForm<?php echo e($res->id); ?>">
                                        <i class="bi bi-star me-1"></i>Laisser un avis
                                    </button>
                                    <div class="collapse mt-3" id="reviewForm<?php echo e($res->id); ?>">
                                        <div class="p-3" style="background:#fffdf0;border-radius:10px;border:1.5px solid #ffe082">
                                            <form method="POST" action="<?php echo e(route('dons.review',$res->don)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <div class="mb-3">
                                                    <label class="form-label fw-500">Note *</label>
                                                    <div class="d-flex gap-2 star-group" id="stars-<?php echo e($res->id); ?>">
                                                        <?php for($i=1;$i<=5;$i++): ?>
                                                            <i class="bi bi-star-fill star-btn" data-val="<?php echo e($i); ?>" data-group="<?php echo e($res->id); ?>" style="font-size:1.8rem;cursor:pointer;color:#ccc;transition:color .1s"></i>
                                                        <?php endfor; ?>
                                                    </div>
                                                    <input type="hidden" name="rating" id="ratingInput-<?php echo e($res->id); ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-500">Commentaire (optionnel)</label>
                                                    <textarea name="commentaire" class="form-control" rows="2" placeholder="Partagez votre expérience..."></textarea>
                                                </div>
                                                <button type="submit" class="btn btn-warning btn-sm"><i class="bi bi-send me-1"></i>Publier</button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        <?php echo e($reservations->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
// Star rating for each form
document.querySelectorAll('.star-btn').forEach(star => {
    const group = star.dataset.group;
    const groupStars = document.querySelectorAll(`.star-btn[data-group="${group}"]`);
    const input = document.getElementById(`ratingInput-${group}`);

    star.addEventListener('mouseover', () => {
        groupStars.forEach(s => s.style.color = s.dataset.val <= star.dataset.val ? '#FFB300' : '#ccc');
    });
    star.addEventListener('mouseout', () => {
        const val = input ? input.value : 0;
        groupStars.forEach(s => s.style.color = s.dataset.val <= val ? '#FFB300' : '#ccc');
    });
    star.addEventListener('click', () => {
        if(input) input.value = star.dataset.val;
        groupStars.forEach(s => s.style.color = s.dataset.val <= star.dataset.val ? '#FFB300' : '#ccc');
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\donconnect_v2\donconnect\resources\views/etudiant/historique-reservations.blade.php ENDPATH**/ ?>