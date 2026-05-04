<?php
namespace App\Http\Controllers;
use App\Models\{Don, Reservation, Review};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonController extends Controller {
    public function index(Request $request) {
        $dons = Don::with('user')->where('statut','valide')
            ->when($request->search, fn($q)=>$q->where('titre','like',"%{$request->search}%")->orWhere('description','like',"%{$request->search}%"))
            ->when($request->categorie, fn($q)=>$q->where('categorie',$request->categorie))
            ->when($request->ville, fn($q)=>$q->where('ville','like',"%{$request->ville}%"))
            ->latest()->paginate(12);
        $dons_carte = Don::where('statut','valide')->whereNotNull('latitude')->whereNotNull('longitude')->get(['id','titre','ville','latitude','longitude','image','categorie','is_anonymous']);
        $categories = Don::distinct()->pluck('categorie')->filter()->values();
        return view('visiteur.index', compact('dons','dons_carte','categories'));
    }

    public function show(Don $don) {
        if ($don->statut !== 'valide' && (!Auth::check() || Auth::user()->role === 'visiteur')) abort(404);
        $don->load('user');
        $reviews = Review::with('user')->where('don_id',$don->id)->where('is_visible',true)->latest()->get();
        $deja_reserve    = false;
        $peut_reviewer   = false;
        $a_deja_reviewe  = false;
        if (Auth::check()) {
            $deja_reserve   = $don->reservations()->where('user_id',Auth::id())->exists();
            $peut_reviewer  = Reservation::where('don_id',$don->id)->where('user_id',Auth::id())->where('statut','accepte')->exists();
            $a_deja_reviewe = Review::where('don_id',$don->id)->where('user_id',Auth::id())->exists();
        }
        return view('visiteur.show', compact('don','reviews','deja_reserve','peut_reviewer','a_deja_reviewe'));
    }

    public function reserver(Request $request, Don $don) {
        if (!Auth::check()) return redirect()->route('login');
        if ($don->statut !== 'valide') return back()->with('error','Ce don n\'est plus disponible.');
        if (Reservation::where('don_id',$don->id)->where('user_id',Auth::id())->exists()) return back()->with('error','Vous avez déjà réservé ce don.');
        $request->validate(['message'=>'nullable|string|max:500']);
        Reservation::create(['don_id'=>$don->id,'user_id'=>Auth::id(),'message'=>$request->message,'statut'=>'en_attente']);
        return back()->with('success','Réservation envoyée ! Le donateur va vous contacter.');
    }

    public function carte() {
        $dons = Don::where('statut','valide')->whereNotNull('latitude')->whereNotNull('longitude')->with('user')->get();
        return view('visiteur.carte', compact('dons'));
    }
}
