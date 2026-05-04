<?php $__env->startSection('title','Statistiques'); ?>
<?php $__env->startSection('content'); ?>
<div class="row g-4">
    <div class="col-md-6"><div class="card p-4"><h6 class="fw-600 mb-3"><i class="bi bi-pie-chart me-2" style="color:#2E7D5E"></i>Dons par catégorie</h6><canvas id="chartCat" height="250"></canvas></div></div>
    <div class="col-md-6"><div class="card p-4"><h6 class="fw-600 mb-3"><i class="bi bi-bar-chart me-2" style="color:#2E7D5E"></i>Dons par mois</h6><canvas id="chartMois" height="250"></canvas></div></div>
    <div class="col-md-4"><div class="card p-4"><h6 class="fw-600 mb-3"><i class="bi bi-people me-2" style="color:#2E7D5E"></i>Utilisateurs par rôle</h6><canvas id="chartRoles" height="220"></canvas></div></div>
    <div class="col-md-4"><div class="card p-4"><h6 class="fw-600 mb-3"><i class="bi bi-bookmark me-2" style="color:#2E7D5E"></i>Réservations par statut</h6><canvas id="chartRes" height="220"></canvas></div></div>
    <div class="col-md-4"><div class="card p-4"><h6 class="fw-600 mb-3"><i class="bi bi-star me-2" style="color:#FFB300"></i>Distribution des notes</h6><canvas id="chartRatings" height="220"></canvas></div></div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script>
const colors=['#2E7D5E','#4CAF82','#FF8C42','#F4E04D','#42A5F5','#EF5350','#AB47BC','#26A69A'];
new Chart(document.getElementById('chartCat'),{type:'doughnut',data:{labels:<?php echo json_encode($dons_par_categorie->pluck('categorie'), 15, 512) ?>,datasets:[{data:<?php echo json_encode($dons_par_categorie->pluck('total'), 15, 512) ?>,backgroundColor:colors}]},options:{responsive:true,plugins:{legend:{position:'bottom'}}}});
const mL=['Jan','Fév','Mar','Avr','Mai','Juin','Juil','Aoû','Sep','Oct','Nov','Déc'];
const mD=<?php echo json_encode($dons_par_mois, 15, 512) ?>;
new Chart(document.getElementById('chartMois'),{type:'bar',data:{labels:mD.map(d=>mL[d.mois-1]+' '+d.annee),datasets:[{label:'Dons',data:mD.map(d=>d.total),backgroundColor:'#2E7D5E',borderRadius:8}]},options:{responsive:true,plugins:{legend:{display:false}}}});
new Chart(document.getElementById('chartRoles'),{type:'pie',data:{labels:<?php echo json_encode($users_par_role->pluck('role'), 15, 512) ?>,datasets:[{data:<?php echo json_encode($users_par_role->pluck('total'), 15, 512) ?>,backgroundColor:['#1A1A2E','#2E7D5E','#FF8C42']}]},options:{responsive:true,plugins:{legend:{position:'bottom'}}}});
new Chart(document.getElementById('chartRes'),{type:'bar',data:{labels:<?php echo json_encode($reservations_par_statut->pluck('statut'), 15, 512) ?>,datasets:[{data:<?php echo json_encode($reservations_par_statut->pluck('total'), 15, 512) ?>,backgroundColor:['#F57C00','#2E7D5E','#EF5350'],borderRadius:8}]},options:{responsive:true,plugins:{legend:{display:false}},indexAxis:'y'}});
const rD=<?php echo json_encode($ratings_distribution, 15, 512) ?>;
const ratingLabels=['1 ⭐','2 ⭐','3 ⭐','4 ⭐','5 ⭐'];
const ratingColors=['#EF5350','#FF8C42','#FFB300','#8BC34A','#2E7D5E'];
const ratingData=[0,0,0,0,0];
rD.forEach(r=>{ ratingData[r.rating-1]=r.total; });
new Chart(document.getElementById('chartRatings'),{type:'bar',data:{labels:ratingLabels,datasets:[{data:ratingData,backgroundColor:ratingColors,borderRadius:8}]},options:{responsive:true,plugins:{legend:{display:false}}}});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\donconnect_v2\donconnect\resources\views/admin/statistiques.blade.php ENDPATH**/ ?>