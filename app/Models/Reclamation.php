<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reclamation extends Model {
    use HasFactory;
    protected $fillable = ['user_id','sujet','message','statut','reponse_admin'];
    public function user() { return $this->belongsTo(User::class); }
    public function getStatutBadgeAttribute(): string {
        return match($this->statut) {
            'en_attente' => '<span class="badge bg-warning text-dark">En attente</span>',
            'traite'     => '<span class="badge bg-success">Traité</span>',
            'ferme'      => '<span class="badge bg-secondary">Fermé</span>',
            default      => '<span class="badge bg-light">Inconnu</span>',
        };
    }
}
