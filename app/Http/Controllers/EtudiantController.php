<?php
namespace App\Http\Controllers;
use App\Models\{Don, Reclamation, Reservation, Review};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Storage, Hash};

class EtudiantController extends Controller {
    public function dashboard() {
        $user = Auth::user();
        $mes_dons = Don::where('user_id',$user->id)->latest()->take(5)->get();
        $mes_reservations = Reservation::with('don')->where('user_id',$user->id)->latest()->take(5)->get();
        $stats = [
            'dons_publies'  => Don::where('user_id',$user->id)->count(),
            'dons_valides'  => Don::where('user_id',$user->id)->where('statut','valide')->count(),
            'reservations'  => Reservation::where('user_id',$user->id)->count(),
            'reclamations'  => Reclamation::where('user_id',$user->id)->count(),
        ];
        return view('etudiant.dashboard', compact('mes_dons','mes_reservations','stats'));
    }

    public function profil() { return view('etudiant.profil', ['user'=>Auth::user()]); }

    public function updateProfil(Request $request) {
        $user = Auth::user();
        $data = $request->validate(['nom'=>'required|string|max:100','prenom'=>'required|string|max:100','telephone'=>'nullable|string|max:20','adresse'=>'nullable|string|max:255','avatar'=>'nullable|image|max:2048']);
        if ($request->hasFile('avatar')) {
            if ($user->avatar) Storage::delete('public/'.$user->avatar);
            $data['avatar'] = $request->file('avatar')->store('avatars','public');
        }
        if ($request->filled('password')) {
            $request->validate(['password'=>'confirmed|min:8']);
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);
        return back()->with('success','Profil mis à jour.');
    }

    // ── DONS ──────────────────────────────────────────────────
    public function mesDons() {
        $dons = Don::where('user_id',Auth::id())->withCount('reservations')->latest()->paginate(10);
        return view('etudiant.mes-dons', compact('dons'));
    }

    public function creerDon() { return view('etudiant.creer-don'); }

    public function publierDon(Request $request) {
        $data = $request->validate([
            'titre'=>'required|string|max:200','description'=>'required|string|max:2000',
            'categorie'=>'required|string','etat_objet'=>'required|in:neuf,bon_etat,acceptable',
            'ville'=>'required|string|max:100','latitude'=>'nullable|numeric','longitude'=>'nullable|numeric',
            'image'=>'nullable|image|max:5120','is_anonymous'=>'nullable|boolean',
        ]);
        $data['user_id']      = Auth::id();
        $data['statut']       = 'en_attente';
        $data['is_anonymous'] = $request->boolean('is_anonymous');
        if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('dons','public');
        Don::create($data);
        return redirect()->route('etudiant.mes-dons')->with('success','Don publié ! En attente de validation.');
    }

    public function editDon(Don $don) {
        $this->authorize('update',$don);
        return view('etudiant.edit-don', compact('don'));
    }

    public function updateDon(Request $request, Don $don) {
        $this->authorize('update',$don);
        $data = $request->validate([
            'titre'=>'required|string|max:200','description'=>'required|string|max:2000',
            'categorie'=>'required|string','etat_objet'=>'required|in:neuf,bon_etat,acceptable',
            'ville'=>'required|string|max:100','latitude'=>'nullable|numeric','longitude'=>'nullable|numeric',
            'image'=>'nullable|image|max:5120','is_anonymous'=>'nullable|boolean',
        ]);
        $data['is_anonymous'] = $request->boolean('is_anonymous');
        if ($request->hasFile('image')) {
            if ($don->image) Storage::delete('public/'.$don->image);
            $data['image'] = $request->file('image')->store('dons','public');
        }
        $don->update($data);
        return redirect()->route('etudiant.mes-dons')->with('success','Don mis à jour.');
    }

    public function supprimerDon(Don $don) {
        $this->authorize('delete',$don);
        if ($don->image) Storage::delete('public/'.$don->image);
        $don->delete();
        return back()->with('success','Don supprimé.');
    }

    // ── RÉSERVATIONS ──────────────────────────────────────────
    public function gererReservations(Don $don) {
        $this->authorize('update',$don);
        $reservations = $don->reservations()->with('user')->latest()->get();
        return view('etudiant.reservations', compact('don','reservations'));
    }

    public function accepterReservation(Reservation $reservation) {
        $this->authorize('update',$reservation->don);
        $reservation->update(['statut'=>'accepte']);
        $reservation->don->update(['statut'=>'reserve']);
        $reservation->don->reservations()->where('id','!=',$reservation->id)->update(['statut'=>'refuse']);
        return back()->with('success','Réservation acceptée.');
    }

    public function refuserReservation(Reservation $reservation) {
        $this->authorize('update',$reservation->don);
        $reservation->update(['statut'=>'refuse']);
        return back()->with('success','Réservation refusée.');
    }

    // ── HISTORIQUE DES RÉSERVATIONS ───────────────────────────
    public function historiqueReservations() {
        $reservations = Reservation::with(['don.user','don.reviews'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
        return view('etudiant.historique-reservations', compact('reservations'));
    }

    // ── RÉCLAMATIONS ──────────────────────────────────────────
    public function mesReclamations() {
        $reclamations = Reclamation::where('user_id',Auth::id())->latest()->paginate(10);
        return view('etudiant.reclamations', compact('reclamations'));
    }

    public function creerReclamation() { return view('etudiant.creer-reclamation'); }

    public function publierReclamation(Request $request) {
        $data = $request->validate(['sujet'=>'required|string|max:200','message'=>'required|string|max:2000']);
        $data['user_id'] = Auth::id();
        Reclamation::create($data);
        return redirect()->route('etudiant.reclamations')->with('success','Réclamation envoyée.');
    }
}
