<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Admin - <?php echo $__env->yieldContent('title','DonConnect'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--primary:#2E7D5E;--dark:#1A1A2E}
        body{font-family:'Poppins',sans-serif;background:#F0F4F2}
        .sidebar{background:var(--dark);min-height:100vh;width:260px;position:fixed;top:0;left:0;z-index:1000;overflow-y:auto}
        .sidebar-brand{padding:24px 20px;border-bottom:1px solid rgba(255,255,255,0.1)}
        .sidebar-brand h4{color:#4CAF82;font-weight:700;margin:0}
        .sidebar .nav-link{color:rgba(255,255,255,0.65)!important;padding:10px 20px;border-radius:8px;margin:2px 10px;font-size:.9rem;transition:all .2s;display:flex;align-items:center;gap:8px}
        .sidebar .nav-link:hover,.sidebar .nav-link.active{background:var(--primary);color:#fff!important}
        .nav-section{color:rgba(255,255,255,0.3);font-size:.7rem;font-weight:600;text-transform:uppercase;padding:16px 20px 6px;letter-spacing:1px}
        .main-content{margin-left:260px;padding:30px;min-height:100vh}
        .topbar{background:#fff;border-radius:12px;padding:16px 24px;margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 10px rgba(0,0,0,0.05)}
        .topbar h5{font-weight:600;color:var(--dark);margin:0}
        .card{border:none;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.06)}
        .stat-card{border-radius:16px;padding:24px;color:#fff;border:none}
        .stat-card.green{background:linear-gradient(135deg,#2E7D5E,#4CAF82)}
        .stat-card.orange{background:linear-gradient(135deg,#F57C00,#FFB300)}
        .stat-card.blue{background:linear-gradient(135deg,#1565C0,#42A5F5)}
        .stat-card.red{background:linear-gradient(135deg,#C62828,#EF5350)}
        .stat-card h3{font-size:2.2rem;font-weight:700;margin-bottom:4px}
        .table th{background:#F8FAF9;color:#555;font-weight:600;font-size:.85rem;border:none}
        .table td{vertical-align:middle;border-color:#F0F4F2}
        .btn{border-radius:8px;font-size:.85rem}.badge{font-size:.75rem;padding:5px 10px;border-radius:20px}
        .form-control,.form-select{border-radius:8px}
        .fw-500{font-weight:500}.fw-600{font-weight:600}
    </style>
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-brand">
        <h4><i class="bi bi-gift-fill me-2"></i>DonConnect</h4>
        <small style="color:rgba(255,255,255,0.4)">Administration</small>
    </div>
    <nav class="py-3">
        <div class="nav-section">Principal</div>
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>"><i class="bi bi-speedometer2"></i>Tableau de bord</a>
        <a href="<?php echo e(route('admin.statistiques')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.statistiques') ? 'active' : ''); ?>"><i class="bi bi-bar-chart-fill"></i>Statistiques</a>
        <div class="nav-section">Gestion</div>
        <a href="<?php echo e(route('admin.utilisateurs')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.utilisateurs*') ? 'active' : ''); ?>"><i class="bi bi-people-fill"></i>Utilisateurs</a>
        <a href="<?php echo e(route('admin.dons')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dons*') ? 'active' : ''); ?>"><i class="bi bi-gift-fill"></i>Dons</a>
        <a href="<?php echo e(route('admin.reclamations')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.reclamations*') ? 'active' : ''); ?>"><i class="bi bi-chat-left-text-fill"></i>Réclamations</a>
        <a href="<?php echo e(route('admin.reviews')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.reviews*') ? 'active' : ''); ?>"><i class="bi bi-star-fill"></i>Avis &amp; Notes</a>
        <div class="nav-section">Compte</div>
        <a href="" class="nav-link" ><i class="bi bi-eye-fill"></i>Voir l'archive </a>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="nav-link w-100 text-start" style="background:none;border:none;cursor:pointer">
                <i class="bi bi-box-arrow-right"></i>Déconnexion
            </button>
        </form>
    </nav>
</div>
<div class="main-content">
    <div class="topbar">
        <h5><?php echo $__env->yieldContent('title','Tableau de bord'); ?></h5>
        <div class="d-flex align-items-center gap-3">
            <?php if(session('success')): ?><span class="badge bg-success"><i class="bi bi-check-circle me-1"></i><?php echo e(session('success')); ?></span><?php endif; ?>
            <?php if(session('error')): ?><span class="badge bg-danger"><?php echo e(session('error')); ?></span><?php endif; ?>
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle bg-success d-flex align-items-center justify-content-center" style="width:38px;height:38px;color:#fff;font-weight:700"><?php echo e(substr(Auth::user()->prenom,0,1)); ?></div>
                <span style="font-size:.85rem;font-weight:500"><?php echo e(Auth::user()->full_name); ?></span>
            </div>
        </div>
    </div>
    <?php echo $__env->yieldContent('content'); ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\donconnect_v2\donconnect\resources\views/layouts/admin.blade.php ENDPATH**/ ?>