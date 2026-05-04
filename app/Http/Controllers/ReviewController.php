<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Don;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Étudiant : soumettre un review après réservation acceptée
    public function store(Request $request, Don $don)
    {
        $request->validate([
            'rating'      => 'required|integer|min:1|max:5',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        // Vérifier que l'utilisateur a une réservation acceptée sur ce don
        $reservation = Reservation::where('don_id', $don->id)
            ->where('user_id', Auth::id())
            ->where('statut', 'accepte')
            ->first();

        if (!$reservation) {
            return back()->with('error', 'Vous devez avoir une réservation acceptée pour laisser un avis.');
        }

        // Vérifier pas de doublon
        $existe = Review::where('don_id', $don->id)->where('user_id', Auth::id())->exists();
        if ($existe) {
            return back()->with('error', 'Vous avez déjà laissé un avis pour ce don.');
        }

        Review::create([
            'don_id'          => $don->id,
            'user_id'         => Auth::id(),
            'reviewed_user_id'=> $don->user_id,
            'rating'          => $request->rating,
            'commentaire'     => $request->commentaire,
            'is_visible'      => true,
        ]);

        return back()->with('success', 'Votre avis a été publié !');
    }

    // Admin : liste tous les reviews
    public function adminIndex(Request $request)
    {
        $reviews = Review::with(['don', 'user', 'reviewedUser'])
            ->when($request->rating, fn($q) => $q->where('rating', $request->rating))
            ->when($request->visibility, fn($q) => $q->where('is_visible', $request->visibility === 'visible'))
            ->latest()
            ->paginate(20);

        $stats = [
            'total'   => Review::count(),
            'moyenne' => round(Review::avg('rating'), 1),
            'visibles'=> Review::where('is_visible', true)->count(),
            'masques' => Review::where('is_visible', false)->count(),
        ];

        return view('admin.reviews', compact('reviews', 'stats'));
    }

    // Admin : toggle visibilité
    public function toggleVisibility(Review $review)
    {
        $review->update(['is_visible' => !$review->is_visible]);
        $msg = $review->is_visible ? 'Review affiché.' : 'Review masqué.';
        return back()->with('success', $msg);
    }

    // Admin : supprimer
    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Review supprimé.');
    }
}
