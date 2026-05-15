<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suivi extends Model
{
    use HasFactory;

    protected $fillable = [
        'paiement_id',
        'etat',
        'commentaire',
        'date_suivi',
    ];

    protected $casts = [
        'date_suivi' => 'date',
    ];

    // =========================
    // RELATION AVEC PAIEMENT
    // =========================
    public function paiement()
    {
        return $this->belongsTo(Paiement::class);
    }
}