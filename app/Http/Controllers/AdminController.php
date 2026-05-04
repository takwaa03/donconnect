<?php
namespace App\Http\Controllers;
use App\Models\{Don, User, Reclamation, Reservation, Review};
use Illuminate\Http\Request;

class AdminController extends Controller {
    public function dashboard() {
        $stats = [
            'total_users'          => User::where('role','!=','admin')->count(),
            'total_dons'           => Don::count(),
            'dons_en_attente'      => Don::where('statut','en_attente')->count(),
            'dons_valides'         => Don::where('statut','valide')->count(),
            'total_reclamations'   => Reclamation::count(),
            'reclamations_attente' => Reclamation::where('statut','en_attente')->count(),
            'total_reviews'        => Review::count(),
            'moyenne_rating'       => round(Review::avg('rating'), 1),
        ];
        $recent_dons  = Don::with('user')->latest()->take(5)->get();
        $recent_users = User::where('role','!=','admin')->latest()->take(5)->get();
        return view('admin.dashboard', compact('stats','recent_dons','recent_users'));
    }

    public function utilisateurs(Request $request) {
        $users = User::where('role','!=','admin')
            ->when($request->search, fn($q)=>$q->where('nom','like',"%{$request->search}%")->orWhere('prenom','like',"%{$request->search}%")->orWhere('email','like',"%{$request->search}%"))
            ->latest()->paginate(15);
        return view('admin.utilisateurs', compact('users'));
    }

    public function supprimerUtilisateur(User $user) {
        if ($user->role==='admin') return back()->with('error','Impossible de supprimer un administrateur.');
        $user->delete();
        return back()->with('success','Utilisateur supprimé.');
    }

    public function toggleUtilisateur(User $user) {
        $user->update(['is_active'=>!$user->is_active]);
        return back()->with('success','Utilisateur '.($user->is_active?'activé':'désactivé').'.');
    }

    public function dons(Request $request) {
        $dons = Don::with('user')
            ->when($request->statut, fn($q)=>$q->where('statut',$request->statut))
            ->when($request->search, fn($q)=>$q->where('titre','like',"%{$request->search}%"))
            ->latest()->paginate(15);
        return view('admin.dons', compact('dons'));
    }

    public function validerDon(Don $don) { $don->update(['statut'=>'valide']); return back()->with('success','Don validé.'); }
    public function rejeterDon(Don $don) { $don->update(['statut'=>'rejete']); return back()->with('success','Don rejeté.'); }
    public function supprimerDon(Don $don) { $don->delete(); return back()->with('success','Don supprimé.'); }

    public function reclamations(Request $request) {
        $reclamations = Reclamation::with('user')
            ->when($request->statut, fn($q)=>$q->where('statut',$request->statut))
            ->latest()->paginate(15);
        return view('admin.reclamations', compact('reclamations'));
    }

    public function repondreReclamation(Request $request, Reclamation $reclamation) {
        $request->validate(['reponse_admin'=>'required|string|max:2000']);
        $reclamation->update(['reponse_admin'=>$request->reponse_admin,'statut'=>'traite']);
        return back()->with('success','Réponse envoyée.');
    }

    public function statistiques() {
        $dons_par_categorie      = Don::selectRaw('categorie, count(*) as total')->groupBy('categorie')->get();
        $dons_par_mois           = Don::selectRaw('MONTH(created_at) as mois, YEAR(created_at) as annee, count(*) as total')->groupBy('mois','annee')->orderBy('annee')->orderBy('mois')->get();
        $users_par_role          = User::selectRaw('role, count(*) as total')->groupBy('role')->get();
        $reservations_par_statut = Reservation::selectRaw('statut, count(*) as total')->groupBy('statut')->get();
        $ratings_distribution    = Review::selectRaw('rating, count(*) as total')->groupBy('rating')->orderBy('rating')->get();
        return view('admin.statistiques', compact('dons_par_categorie','dons_par_mois','users_par_role','reservations_par_statut','ratings_distribution'));
    }
}
