<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?php echo e(route('home')); ?>"><i class="bi bi-gift-fill me-2" style="color:#4CAF82"></i>DonConnect</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" href="<?php echo e(route('home')); ?>"><i class="bi bi-house me-1"></i>Accueil</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('carte') ? 'active' : ''); ?>" href="<?php echo e(route('carte')); ?>"><i class="bi bi-map me-1"></i>Carte</a></li>
            </ul>
            <ul class="navbar-nav">
                <?php if(auth()->guard()->guest()): ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('login')); ?>"><i class="bi bi-box-arrow-in-right me-1"></i>Connexion</a></li>
                    <li class="nav-item"><a class="btn btn-primary ms-2" href="<?php echo e(route('register')); ?>"><i class="bi bi-person-plus me-1"></i>S'inscrire</a></li>
                <?php else: ?>
                    <?php if(Auth::user()->role === 'etudiant'): ?>
                        <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('etudiant.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('etudiant.dashboard')); ?>"><i class="bi bi-speedometer2 me-1"></i>Mon espace</a></li>
                        <li class="nav-item"><a class="btn btn-primary ms-2" href="<?php echo e(route('etudiant.dons.creer')); ?>"><i class="bi bi-plus-circle me-1"></i>Publier un don</a></li>
                    <?php elseif(Auth::user()->role === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo e(route('admin.dashboard')); ?>"><i class="bi bi-shield-fill me-1"></i>Administration</a></li>
                    <?php endif; ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px;background:#2E7D5E;color:#fff;font-weight:700;font-size:.8rem"><?php echo e(substr(Auth::user()->prenom,0,1)); ?></div>
                            <?php echo e(Auth::user()->prenom); ?>

                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="border-radius:12px;border:none;min-width:220px">
                            <?php if(Auth::user()->role === 'etudiant'): ?>
                                <li><a class="dropdown-item py-2" href="<?php echo e(route('etudiant.profil')); ?>"><i class="bi bi-person me-2" style="color:#2E7D5E"></i>Mon profil</a></li>

                                
                                <li><hr class="dropdown-divider"></li>
                            <?php endif; ?>
                            <li>
                                <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
                                    <button type="submit" class="dropdown-item py-2 text-danger"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<?php /**PATH C:\xampp\htdocs\donconnect_v2\donconnect\resources\views/partials/navbar.blade.php ENDPATH**/ ?>