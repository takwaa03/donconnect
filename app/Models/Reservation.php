<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model {
    use HasFactory;
    protected $fillable = ['don_id','user_id','statut','message'];
    public function don() { return $this->belongsTo(Don::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function getStatutBadgeAttribute(): string {
        return match($this->statut) {
            'en_attente' => '<span class="badge bg-warning text-dark">En attente</span>',
            'accepte'    => '<span class="badge bg-success">Acceptée</span>',
            'refuse'     => '<span class="badge bg-danger">Refusée</span>',
            default      => '<span class="badge bg-light">Inconnu</span>',
        };
    }
}
