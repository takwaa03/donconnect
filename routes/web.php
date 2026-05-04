<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController, AdminController, EtudiantController, DonController, ReviewController};

// PUBLIC
Route::get('/', [DonController::class, 'index'])->name('home');
Route::get('/dons/{don}', [DonController::class, 'show'])->name('dons.show');
Route::get('/carte', [DonController::class, 'carte'])->name('carte');
Route::post('/dons/{don}/reserver', [DonController::class, 'reserver'])->name('dons.reserver')->middleware('auth');
Route::post('/dons/{don}/review', [ReviewController::class, 'store'])->name('dons.review')->middleware('auth');

// AUTH
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ADMIN
Route::prefix('admin')->name('admin.')->middleware(['auth','role:admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/utilisateurs', [AdminController::class, 'utilisateurs'])->name('utilisateurs');
    Route::delete('/utilisateurs/{user}', [AdminController::class, 'supprimerUtilisateur'])->name('utilisateurs.supprimer');
    Route::patch('/utilisateurs/{user}/toggle', [AdminController::class, 'toggleUtilisateur'])->name('utilisateurs.toggle');
    Route::get('/dons', [AdminController::class, 'dons'])->name('dons');
    Route::patch('/dons/{don}/valider', [AdminController::class, 'validerDon'])->name('dons.valider');
    Route::patch('/dons/{don}/rejeter', [AdminController::class, 'rejeterDon'])->name('dons.rejeter');
    Route::delete('/dons/{don}', [AdminController::class, 'supprimerDon'])->name('dons.supprimer');
    Route::get('/reclamations', [AdminController::class, 'reclamations'])->name('reclamations');
    Route::post('/reclamations/{reclamation}/repondre', [AdminController::class, 'repondreReclamation'])->name('reclamations.repondre');
    Route::get('/statistiques', [AdminController::class, 'statistiques'])->name('statistiques');
    // Reviews
    Route::get('/reviews', [ReviewController::class, 'adminIndex'])->name('reviews');
    Route::patch('/reviews/{review}/toggle', [ReviewController::class, 'toggleVisibility'])->name('reviews.toggle');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.supprimer');
});

// ÉTUDIANT
Route::prefix('etudiant')->name('etudiant.')->middleware(['auth','role:etudiant'])->group(function () {
    Route::get('/dashboard', [EtudiantController::class, 'dashboard'])->name('dashboard');
    Route::get('/profil', [EtudiantController::class, 'profil'])->name('profil');
    Route::put('/profil', [EtudiantController::class, 'updateProfil'])->name('profil.update');
    Route::get('/mes-dons', [EtudiantController::class, 'mesDons'])->name('mes-dons');
    Route::get('/dons/creer', [EtudiantController::class, 'creerDon'])->name('dons.creer');
    Route::post('/dons', [EtudiantController::class, 'publierDon'])->name('dons.publier');
    Route::get('/dons/{don}/edit', [EtudiantController::class, 'editDon'])->name('dons.edit');
    Route::put('/dons/{don}', [EtudiantController::class, 'updateDon'])->name('dons.update');
    Route::delete('/dons/{don}', [EtudiantController::class, 'supprimerDon'])->name('dons.supprimer');
    Route::get('/dons/{don}/reservations', [EtudiantController::class, 'gererReservations'])->name('reservations');
    Route::patch('/reservations/{reservation}/accepter', [EtudiantController::class, 'accepterReservation'])->name('reservations.accepter');
    Route::patch('/reservations/{reservation}/refuser', [EtudiantController::class, 'refuserReservation'])->name('reservations.refuser');
    Route::get('/historique-reservations', [EtudiantController::class, 'historiqueReservations'])->name('historique-reservations');
    Route::get('/reclamations', [EtudiantController::class, 'mesReclamations'])->name('reclamations');
    Route::get('/reclamations/creer', [EtudiantController::class, 'creerReclamation'])->name('reclamations.creer');
    Route::post('/reclamations', [EtudiantController::class, 'publierReclamation'])->name('reclamations.publier');
});
