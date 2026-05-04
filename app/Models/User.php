<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable {
    use HasApiTokens, HasFactory, Notifiable;
    protected $fillable = ['nom','prenom','email','password','role','telephone','adresse','avatar','is_active'];
    protected $hidden = ['password','remember_token'];
    protected $casts = ['email_verified_at'=>'datetime','password'=>'hashed','is_active'=>'boolean'];

    public function dons() { return $this->hasMany(Don::class); }
    public function reservations() { return $this->hasMany(Reservation::class); }
    public function reclamations() { return $this->hasMany(Reclamation::class); }
    public function reviewsDonnes() { return $this->hasMany(Review::class, 'user_id'); }
    public function reviewsRecus() { return $this->hasMany(Review::class, 'reviewed_user_id'); }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isEtudiant(): bool { return $this->role === 'etudiant'; }
    public function getFullNameAttribute(): string { return $this->prenom.' '.$this->nom; }

    public function getMoyenneRatingAttribute(): float {
        $reviews = $this->reviewsRecus()->where('is_visible', true);
        return $reviews->count() > 0 ? round($reviews->avg('rating'), 1) : 0;
    }

    public function getStarsHtmlAttribute(): string {
        $avg = $this->moyenne_rating;
        $html = '';
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= floor($avg)) $html .= '<i class="bi bi-star-fill" style="color:#FFB300"></i>';
            elseif ($i - $avg < 1 && $i - $avg > 0) $html .= '<i class="bi bi-star-half" style="color:#FFB300"></i>';
            else $html .= '<i class="bi bi-star" style="color:#ccc"></i>';
        }
        return $html;
    }
}
