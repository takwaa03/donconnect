<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'DonConnect'); ?> - Plateforme de Dons</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--primary:#2E7D5E;--primary-light:#4CAF82;--secondary:#FF8C42;--dark:#1A1A2E;--light-bg:#F8FAF9}
        body{font-family:'Poppins',sans-serif;background:var(--light-bg)}
        .navbar{background:#fff;box-shadow:0 2px 15px rgba(0,0,0,0.08)}
        .navbar-brand{font-weight:700;font-size:1.5rem;color:var(--primary)!important}
        .nav-link{color:#555!important;font-weight:500;transition:color .2s}
        .nav-link:hover,.nav-link.active{color:var(--primary)!important}
        .btn-primary{background:var(--primary);border-color:var(--primary)}
        .btn-primary:hover{background:var(--primary-light);border-color:var(--primary-light)}
        .btn-outline-primary{color:var(--primary);border-color:var(--primary)}
        .btn-outline-primary:hover{background:var(--primary);color:#fff}
        .card{border:none;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.06);transition:transform .2s,box-shadow .2s}
        .card:hover{transform:translateY(-4px);box-shadow:0 8px 30px rgba(0,0,0,0.12)}
        .badge-cat{background:var(--primary-light);color:#fff;padding:4px 10px;border-radius:20px;font-size:.75rem}
        .don-img{width:100%;height:200px;object-fit:cover;border-radius:12px 12px 0 0}
        .hero{background:linear-gradient(135deg,var(--primary) 0%,var(--primary-light) 100%);color:#fff;padding:80px 0}
        .hero h1{font-size:3rem;font-weight:700}
        #map,#miniMap{height:500px;border-radius:16px}
        .form-control,.form-select{border-radius:10px;border:1.5px solid #e0e0e0}
        .form-control:focus,.form-select:focus{border-color:var(--primary);box-shadow:0 0 0 0.2rem rgba(46,125,94,0.15)}
        footer{background:var(--dark);color:rgba(255,255,255,0.7);padding:40px 0 20px}
        .alert{border-radius:12px;border:none}
        .fw-500{font-weight:500}.fw-600{font-weight:600}.fw-700{font-weight:700}
    </style>
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>
<?php echo $__env->make('partials.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php if(session('success')): ?>
<div class="container mt-3">
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i><?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>
<?php if(session('error')): ?>
<div class="container mt-3">
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle me-2"></i><?php echo e(session('error')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>

<?php echo $__env->yieldContent('content'); ?>
<?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\donconnect_v2\donconnect\resources\views/layouts/app.blade.php ENDPATH**/ ?>