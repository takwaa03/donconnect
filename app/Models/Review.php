<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'don_id', 'user_id', 'reviewed_user_id',
        'rating', 'commentaire', 'is_visible',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
        'rating'     => 'integer',
    ];

    public function don() {
        return $this->belongsTo(Don::class);
    }

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewedUser() {
        return $this->belongsTo(User::class, 'reviewed_user_id');
    }

    public function getStarsHtmlAttribute(): string {
        $html = '';
        for ($i = 1; $i <= 5; $i++) {
            $html .= $i <= $this->rating
                ? '<i class="bi bi-star-fill" style="color:#FFB300"></i>'
                : '<i class="bi bi-star" style="color:#ccc"></i>';
        }
        return $html;
    }
}
